<?php

namespace App\Mail;

use App\Models\Prescription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

/**
 * Mailable sent to the configured Rx recipients the moment a prescription
 * is issued. Carries the signed PDF as an attachment plus a short HTML
 * summary so the dispensary can triage without opening the file.
 *
 * Implements ShouldQueue-equivalent behaviour by being queued from the
 * service layer with Mail::queue() — keeps PDF rendering off the web
 * request path once a real queue worker is running.
 */
class PrescriptionIssuedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Prescription $prescription;

    public function __construct(Prescription $prescription)
    {
        $this->prescription = $prescription;
    }

    public function build()
    {
        $this->prescription->loadMissing(['items', 'order']);

        $subject = 'New prescription ' . $this->prescription->prescription_number
            . ' — ' . $this->prescription->patient_name_snapshot;

        return $this->subject($subject)
            ->view('emails.prescriptions.issued', [
                'prescription' => $this->prescription,
            ])
            ->attach(
                Storage::disk('local')->path($this->prescription->pdf_path),
                [
                    'as'   => $this->prescription->prescription_number . '.pdf',
                    'mime' => 'application/pdf',
                ]
            );
    }
}
