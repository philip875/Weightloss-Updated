<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\WeightRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class WeightTrackingController extends Controller
{
    /**
     * Get weight tracking data for charts
     */
    public function getWeightData(Request $request)
    {
        $user = Auth::user();

        // Get ALL weight records, not just recent ones
        $weightRecords = WeightRecord::forUser($user->id)
            ->orderBy('recorded_date', 'asc')
            ->orderBy('created_at', 'asc') // Order by creation time for same date records
            ->get();

        // Prepare data for chart
        $chartData = [
            'labels' => [],
            'weights' => [],
            'weightDifferences' => [],
            'dates' => []
        ];

        // Always start with initial weight if available
        if ($user->initial_weight) {
            $chartData['labels'][] = 'Starting Weight';
            $chartData['weights'][] = (float) $user->initial_weight;
            $chartData['weightDifferences'][] = 0;
            $chartData['dates'][] = $user->created_at->format('Y-m-d');
        }

        // Add all weight records
        foreach ($weightRecords as $record) {
            $chartData['labels'][] = $record->recorded_date->format('M d');
            $chartData['weights'][] = (float) $record->weight;
            $chartData['weightDifferences'][] = $user->initial_weight ?
                (float) $user->initial_weight - (float) $record->weight : 0;
            $chartData['dates'][] = $record->recorded_date->format('Y-m-d');
        }

        // If no weight records but has initial weight, add a placeholder point
        if ($weightRecords->count() === 0 && $user->initial_weight) {
            $chartData['labels'][] = 'Add Your First Weight Record';
            $chartData['weights'][] = (float) $user->initial_weight;
            $chartData['weightDifferences'][] = 0;
            $chartData['dates'][] = Carbon::now()->format('Y-m-d');
        }

        // Calculate monthly weight loss
        $monthlyLoss = $this->calculateMonthlyLoss($user, $weightRecords);

        return response()->json([
            'status' => 'success',
            'data' => $chartData,
            'initialWeight' => $user->initial_weight,
            'currentWeight' => $weightRecords->last()?->weight ?? $user->initial_weight,
            'totalWeightLoss' => $weightRecords->last() && $user->initial_weight ?
                (float) $user->initial_weight - (float) $weightRecords->last()->weight : 0,
            'monthlyLoss' => $monthlyLoss,
            'totalRecords' => $weightRecords->count()
        ]);
    }

    /**
     * Calculate monthly weight loss
     */
    private function calculateMonthlyLoss($user, $weightRecords)
    {
        if (!$user->initial_weight || $weightRecords->count() === 0) {
            return [
                'firstMonth' => 0,
                'secondMonth' => 0,
                'averagePerMonth' => 0
            ];
        }

        $firstRecord = $weightRecords->first();
        $lastRecord = $weightRecords->last();

        if (!$firstRecord || !$lastRecord) {
            return [
                'firstMonth' => 0,
                'secondMonth' => 0,
                'averagePerMonth' => 0
            ];
        }

        $startDate = Carbon::parse($user->created_at);
        $firstRecordDate = Carbon::parse($firstRecord->recorded_date);
        $lastRecordDate = Carbon::parse($lastRecord->recorded_date);

        $totalDays = $lastRecordDate->diffInDays($startDate);
        $totalLoss = (float) $user->initial_weight - (float) $lastRecord->weight;

        $averagePerMonth = $totalDays > 0 ? ($totalLoss / $totalDays) * 30 : 0;

        // Calculate first month loss
        $firstMonthEnd = $startDate->copy()->addMonth();
        $firstMonthRecords = $weightRecords->where('recorded_date', '<=', $firstMonthEnd);
        $firstMonthLoss = $firstMonthRecords->count() > 0 ?
            (float) $user->initial_weight - (float) $firstMonthRecords->last()->weight : 0;

        // Calculate second month loss
        $secondMonthStart = $firstMonthEnd;
        $secondMonthEnd = $secondMonthStart->copy()->addMonth();
        $secondMonthRecords = $weightRecords->where('recorded_date', '>', $secondMonthStart)
            ->where('recorded_date', '<=', $secondMonthEnd);
        $secondMonthLoss = $secondMonthRecords->count() > 0 ?
            (float) $firstMonthRecords->last()->weight - (float) $secondMonthRecords->last()->weight : 0;

        return [
            'firstMonth' => round($firstMonthLoss, 1),
            'secondMonth' => round($secondMonthLoss, 1),
            'averagePerMonth' => round($averagePerMonth, 1)
        ];
    }

    /**
     * Store a new weight record
     */
    public function store(Request $request)
    {
        $request->validate([
            'weight' => 'required|numeric|min:20|max:500', // Reasonable weight range
            'recorded_date' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:500',
            'photo' => 'nullable|image|max:2048' // 2MB max
        ]);

        $user = Auth::user();

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('weight_records', 'public');
        }

        $weightRecord = WeightRecord::create([
            'user_id' => $user->id,
            'weight' => $request->weight,
            'recorded_date' => $request->recorded_date,
            'notes' => $request->notes,
            'photo_path' => $photoPath
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Weight record added successfully',
            'data' => $weightRecord->load('user')
        ]);
    }

    /**
     * Update an existing weight record
     */
    public function update(Request $request, WeightRecord $weightRecord)
    {
        // Ensure the weight record belongs to the authenticated user
        if ($weightRecord->user_id !== Auth::id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        $request->validate([
            'weight' => 'required|numeric|min:20|max:500',
            'recorded_date' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:500',
            'photo' => 'nullable|image|max:2048'
        ]);

        $photoPath = $weightRecord->photo_path;
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($photoPath && Storage::disk('public')->exists($photoPath)) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('weight_records', 'public');
        }

        $weightRecord->update([
            'weight' => $request->weight,
            'recorded_date' => $request->recorded_date,
            'notes' => $request->notes,
            'photo_path' => $photoPath
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Weight record updated successfully',
            'data' => $weightRecord->load('user')
        ]);
    }

    /**
     * Delete a weight record
     */
    public function destroy(WeightRecord $weightRecord)
    {
        // Ensure the weight record belongs to the authenticated user
        if ($weightRecord->user_id !== Auth::id()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }

        // Delete photo if exists
        if ($weightRecord->photo_path && Storage::disk('public')->exists($weightRecord->photo_path)) {
            Storage::disk('public')->delete($weightRecord->photo_path);
        }

        $weightRecord->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Weight record deleted successfully'
        ]);
    }

    /**
     * Get weight records for a user
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $perPage = $request->get('per_page', 10);

        $weightRecords = WeightRecord::forUser($user->id)
            ->latest()
            ->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'data' => $weightRecords
        ]);
    }
}
