<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GpLocation;
use Illuminate\Http\Request;

class GpLocationApiController extends Controller
{
    /**
     * Search GP locations for autocomplete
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
            $gpLocation = GpLocation::findOrFail($id);
            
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
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'GP location not found'
            ], 404);
        }
    }
}

