<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Internal-only prescription PDF viewer.
 *
 * Prescriptions are a clinical document — they are not exposed to the
 * customer at all. Only the dispensary (to pack + label) needs access
 * through this controller; doctors use their own endpoint on
 * DoctorOrderController. Super-admin access can be added when needed.
 */
class PrescriptionPdfController extends Controller
{
    public function forDispensary($id)
    {
        $dispensary = Auth::guard('dispensary')->user();
        if (!$dispensary) {
            abort(403);
        }

        $prescription = Prescription::with('order')->findOrFail($id);

        if ($prescription->order && $prescription->order->dispensary_id
            && (int) $prescription->order->dispensary_id !== (int) $dispensary->id) {
            abort(403, 'This prescription is assigned to another dispensary.');
        }

        return $this->stream($prescription);
    }

    protected function stream(Prescription $prescription)
    {
        if (!$prescription->pdf_path || !Storage::disk('local')->exists($prescription->pdf_path)) {
            abort(404, 'Prescription PDF not found.');
        }

        return response(
            Storage::disk('local')->get($prescription->pdf_path),
            200,
            [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $prescription->prescription_number . '.pdf"',
            ]
        );
    }
}
