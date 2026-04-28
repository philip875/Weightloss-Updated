<?php

namespace App\Services;

use App\Mail\PrescriptionIssuedMail;
use App\Models\Doctor;
use App\Models\Order;
use App\Models\OrderAuditLog;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\RxRecipient;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Creates a Prescription + PrescriptionItem rows for an order, renders the
 * signed PDF, writes it to storage, and records an audit log entry. Called
 * from DoctorOrderController::prescribeOrder when the prescriber confirms
 * the Rx modal.
 *
 * Every mutation happens inside a DB transaction so a PDF-render failure
 * doesn't leave a half-written Rx behind. If PDF generation fails the whole
 * thing rolls back and the caller sees an exception.
 */
class PrescriptionService
{
    /**
     * @param array<int, array{
     *     product_id?: int|null,
     *     medication_name: string,
     *     strength?: string|null,
     *     quantity: int,
     *     dose?: string|null,
     *     frequency?: string|null,
     *     route?: string|null,
     *     duration?: string|null,
     *     notes?: string|null
     * }> $items
     */
    public function issue(Order $order, Doctor $doctor, string $directions, array $items): Prescription
    {
        if (count($items) === 0) {
            throw new \InvalidArgumentException('A prescription must contain at least one item.');
        }

        return DB::transaction(function () use ($order, $doctor, $directions, $items) {
            $patient = $order->customer()->firstOrFail();

            $shippingAddress = optional($order->shippingDetails)->address_line1;
            if ($shippingAddress && optional($order->shippingDetails)->postal_code) {
                $shippingAddress .= ', ' . $order->shippingDetails->postal_code;
            }

            $prescription = Prescription::create([
                'prescription_number'             => $this->nextNumber(),
                'order_id'                        => $order->id,
                'doctor_id'                       => $doctor->id,
                'patient_id'                      => $patient->id,
                'directions'                      => $directions,
                // Prescriber identity is frozen at issue time so the PDF
                // stays trustworthy even if the doctor updates their
                // profile or re-uploads their signature later.
                'doctor_name_snapshot'            => $doctor->name,
                'doctor_title_snapshot'           => $doctor->title,
                'doctor_license_snapshot'         => $doctor->license_number,
                'doctor_signature_path_snapshot'  => $doctor->signature_path,
                'patient_name_snapshot'           => $patient->name,
                'patient_dob_snapshot'            => $patient->date_of_birth,
                'patient_address_snapshot'        => $shippingAddress ?: $patient->address,
                'issued_at'                       => now(),
                // 6 months is the standard UK private Rx validity.
                'valid_until'                     => now()->addMonths(6)->toDateString(),
            ]);

            foreach ($items as $row) {
                PrescriptionItem::create([
                    'prescription_id'  => $prescription->id,
                    'product_id'       => $row['product_id'] ?? null,
                    'medication_name'  => $row['medication_name'],
                    'strength'         => $row['strength'] ?? null,
                    'quantity'         => (int) $row['quantity'],
                    'dose'             => $row['dose'] ?? null,
                    'frequency'        => $row['frequency'] ?? null,
                    'route'            => $row['route'] ?? null,
                    'duration'         => $row['duration'] ?? null,
                    'notes'            => $row['notes'] ?? null,
                ]);
            }

            $prescription->load('items');
            $this->renderPdf($prescription);
            $this->emailToRecipients($prescription);

            OrderAuditLog::record(
                $order->id,
                'prescription.issued',
                $order->status,
                $order->status,
                [
                    'prescription_id'     => $prescription->id,
                    'prescription_number' => $prescription->prescription_number,
                    'item_count'          => $prescription->items->count(),
                ]
            );

            return $prescription;
        });
    }

    /**
     * Send the signed PDF to every active recipient configured by
     * super-admin. Failures are logged but do not roll the Rx back —
     * we'd rather the prescription stands and someone chases the email
     * than lose a signed clinical document because mail was down.
     */
    protected function emailToRecipients(Prescription $prescription): void
    {
        $recipients = RxRecipient::active()->pluck('email')->all();
        if (empty($recipients)) {
            Log::info('Prescription issued but no Rx recipients configured', [
                'prescription_id'     => $prescription->id,
                'prescription_number' => $prescription->prescription_number,
            ]);
            return;
        }

        foreach ($recipients as $email) {
            try {
                Mail::to($email)->queue(new PrescriptionIssuedMail($prescription));
            } catch (\Throwable $e) {
                Log::error('Failed to queue Rx email', [
                    'prescription_id' => $prescription->id,
                    'recipient'       => $email,
                    'error'           => $e->getMessage(),
                ]);
            }
        }

        OrderAuditLog::record(
            $prescription->order_id,
            'prescription.emailed',
            null,
            null,
            [
                'prescription_id' => $prescription->id,
                'recipient_count' => count($recipients),
                'recipients'      => $recipients,
            ]
        );
    }

    protected function renderPdf(Prescription $prescription): void
    {
        try {
            $pdf = Pdf::loadView('prescriptions.pdf', [
                'prescription' => $prescription,
                'items'        => $prescription->items,
            ])->setPaper('a4');

            $relativePath = 'prescriptions/' . $prescription->prescription_number . '.pdf';
            Storage::disk('local')->put($relativePath, $pdf->output());

            $prescription->forceFill(['pdf_path' => $relativePath])->save();
        } catch (\Throwable $e) {
            Log::error('Prescription PDF render failed', [
                'prescription_id' => $prescription->id,
                'error'           => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Sequential, human-readable prescription number: RX-YYYYMM-xxxxxx.
     * The suffix is random-ish rather than strictly sequential to avoid row
     * locking under concurrent issue; collisions are handled by retry.
     */
    protected function nextNumber(): string
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $candidate = 'RX-' . now()->format('Ym') . '-' . strtoupper(Str::random(6));
            if (!Prescription::where('prescription_number', $candidate)->exists()) {
                return $candidate;
            }
        }
        // Extremely unlikely — fall back to microtime uniqueness.
        return 'RX-' . now()->format('Ym') . '-' . strtoupper(substr(uniqid(), -8));
    }
}
