<?php

namespace App\Http\Controllers\Dispensary;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PDF; // Make sure you have dompdf or similar package installed
use App\Models\Dispensary;
use Illuminate\Http\Response;

class DispensaryController extends Controller
{
    // Your existing methods here...

/**
 * Download dispensary details as PDF
 */
public function downloadPdf($id)
{
    try {
        // Find the dispensary with related data
        $dispensary = Dispensary::with(['profilePhoto'])
            ->withCount(['products', 'orders'])
            ->findOrFail($id);

        // You can add more counts as needed
        $dispensary->pending_orders_count = $dispensary->orders()->where('status', 'pending')->count();
        $dispensary->approved_orders_count = $dispensary->orders()->where('status', 'approved')->count();
        $dispensary->rejected_orders_count = $dispensary->orders()->where('status', 'rejected')->count();

        // Load the PDF view
        $pdf = PDF::loadView('super-admin.dispensaries.pdf-template', compact('dispensary'));

        // Set PDF options
        $pdf->setPaper('A4', 'portrait');

        // Generate filename
        $filename = 'dispensary-' . strtolower(str_replace(' ', '-', $dispensary->name)) . '-' . date('Y-m-d') . '.pdf';

        // Return PDF download
        return $pdf->download($filename);

    } catch (\Exception $e) {
        // Handle error
        return redirect()->back()->with('error', 'Failed to generate PDF: ' . $e->getMessage());
    }
}

/**
 * Alternative method if you want to stream the PDF instead of downloading
 */
public function streamPdf($id)
{
    try {
        $dispensary = Dispensary::with(['profilePhoto'])
            ->withCount(['products', 'orders'])
            ->findOrFail($id);

        $dispensary->pending_orders_count = $dispensary->orders()->where('status', 'pending')->count();

        $pdf = PDF::loadView('super-admin.dispensaries.pdf-template', compact('dispensary'));
        $pdf->setPaper('A4', 'portrait');

        $filename = 'dispensary-' . strtolower(str_replace(' ', '-', $dispensary->name)) . '-' . date('Y-m-d') . '.pdf';

        // Stream PDF in browser
        return $pdf->stream($filename);

    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to generate PDF: ' . $e->getMessage());
    }
}