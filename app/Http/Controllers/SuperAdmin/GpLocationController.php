<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\GpLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class GpLocationController extends Controller
{
    /**
     * Display a listing of GP locations
     */
    public function index(Request $request)
    {
        $query = GpLocation::query();

        // Search filter
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Email status filter
        if ($request->filled('email_status')) {
            if ($request->email_status === 'with_email') {
                $query->withEmail();
            } elseif ($request->email_status === 'without_email') {
                $query->withoutEmail();
            }
        }

        // City filter
        if ($request->filled('city')) {
            $query->byCity($request->city);
        }

        // Postcode filter
        if ($request->filled('postcode')) {
            $query->byPostcode($request->postcode);
        }

        // Active filter
        if ($request->filled('active')) {
            $query->active();
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'practice_name');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $gpLocations = $query->paginate(50);

        // Get statistics
        $stats = [
            'total' => GpLocation::count(),
            'with_email' => GpLocation::withEmail()->count(),
            'without_email' => GpLocation::withoutEmail()->count(),
            'active' => GpLocation::active()->count(),
        ];

        return view('superadmin.gp-locations.index', compact('gpLocations', 'stats'));
    }

    /**
     * Show the form for editing the specified GP location
     */
    public function edit($id)
    {
        $gpLocation = GpLocation::findOrFail($id);
        return view('superadmin.gp-locations.edit', compact('gpLocation'));
    }

    /**
     * Update the specified GP location
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'gp_email' => 'nullable|email|max:255',
                'phone' => 'nullable|string|max:20',
            ]);

            $gpLocation = GpLocation::findOrFail($id);
            
            $gpLocation->update([
                'gp_email' => $request->gp_email,
                'phone' => $request->phone,
            ]);

            return redirect()
                ->route('superadmin.gp-locations.index')
                ->with('success', 'GP location updated successfully!');

        } catch (\Exception $e) {
            Log::error('Error updating GP location: ' . $e->getMessage());
            return back()
                ->withErrors(['error' => 'Failed to update GP location. Please try again.'])
                ->withInput();
        }
    }

    /**
     * Update GP email via AJAX
     */
    public function updateEmail(Request $request, $id)
    {
        try {
            $request->validate([
                'gp_email' => 'required|email|max:255',
            ]);

            $gpLocation = GpLocation::findOrFail($id);
            $gpLocation->update(['gp_email' => $request->gp_email]);

            return response()->json([
                'success' => true,
                'message' => 'GP email updated successfully',
                'data' => [
                    'id' => $gpLocation->id,
                    'gp_email' => $gpLocation->gp_email,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating GP email: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update GP email'
            ], 500);
        }
    }

    /**
     * Get GP locations for autocomplete/search
     */
    public function search(Request $request)
    {
        $search = $request->get('q', '');
        $limit = $request->get('limit', 20);

        $gpLocations = GpLocation::query()
            ->active()
            ->search($search)
            ->limit($limit)
            ->get()
            ->map(function ($gp) {
                return [
                    'id' => $gp->id,
                    'text' => $gp->display_name,
                    'practice_name' => $gp->practice_name,
                    'practice_code' => $gp->practice_code,
                    'full_address' => $gp->full_address,
                    'postcode' => $gp->postcode,
                    'city' => $gp->city,
                    'phone' => $gp->phone,
                    'has_email' => $gp->hasEmail(),
                ];
            });

        return response()->json([
            'results' => $gpLocations
        ]);
    }

    /**
     * Get GP location details
     */
    public function show($id)
    {
        try {
            $gpLocation = GpLocation::with(['gpDetails.user'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $gpLocation->id,
                    'practice_code' => $gpLocation->practice_code,
                    'practice_name' => $gpLocation->practice_name,
                    'full_address' => $gpLocation->full_address,
                    'postcode' => $gpLocation->postcode,
                    'city' => $gpLocation->city,
                    'county' => $gpLocation->county,
                    'phone' => $gpLocation->phone,
                    'gp_email' => $gpLocation->gp_email,
                    'has_email' => $gpLocation->hasEmail(),
                    'registered_patients_count' => $gpLocation->gpDetails->count(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'GP location not found'
            ], 404);
        }
    }

    /**
     * Bulk update GP emails
     */
    public function bulkUpdateEmails(Request $request)
    {
        try {
            $request->validate([
                'updates' => 'required|array',
                'updates.*.id' => 'required|exists:gp_locations,id',
                'updates.*.gp_email' => 'required|email',
            ]);

            $updated = 0;
            foreach ($request->updates as $update) {
                GpLocation::where('id', $update['id'])
                    ->update(['gp_email' => $update['gp_email']]);
                $updated++;
            }

            return response()->json([
                'success' => true,
                'message' => "Successfully updated {$updated} GP email(s)"
            ]);

        } catch (\Exception $e) {
            Log::error('Error bulk updating GP emails: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to bulk update GP emails'
            ], 500);
        }
    }
}

