<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class WeightRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'weight',
        'bmi',
        'recorded_date',
        'notes',
        'photo_path'
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'bmi' => 'decimal:2',
        'recorded_date' => 'date'
    ];

    /**
     * Get the user that owns the weight record.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the weight difference from the previous record.
     */
    public function getWeightDifferenceAttribute()
    {
        $previousRecord = self::where('user_id', $this->user_id)
            ->where('recorded_date', '<', $this->recorded_date)
            ->orderBy('recorded_date', 'desc')
            ->first();

        if ($previousRecord) {
            return $this->weight - $previousRecord->weight;
        }

        return null;
    }

    /**
     * Get the weight difference from initial weight.
     */
    public function getWeightDifferenceFromInitialAttribute()
    {
        if ($this->user && $this->user->initial_weight) {
            return $this->weight - $this->user->initial_weight;
        }

        return null;
    }

    /**
     * Scope to get records for a specific user.
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope to get records within a date range.
     */
    public function scopeInDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('recorded_date', [$startDate, $endDate]);
    }

    /**
     * Scope to get the latest record for a user.
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('recorded_date', 'desc');
    }

    /**
     * Boot method to automatically calculate BMI when creating/updating records
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($weightRecord) {
            try {
                $weightRecord->calculateAndSetBmi();
            } catch (\Exception $e) {
                // Log the error but don't prevent the record from being created
                Log::error('BMI calculation error during WeightRecord creation: ' . $e->getMessage());
            }
        });

        static::updating(function ($weightRecord) {
            try {
                $weightRecord->calculateAndSetBmi();
            } catch (\Exception $e) {
                // Log the error but don't prevent the record from being updated
                Log::error('BMI calculation error during WeightRecord update: ' . $e->getMessage());
            }
        });
    }

    /**
     * Calculate BMI based on user's height and current weight
     */
    public function calculateAndSetBmi()
    {
        try {
            if ($this->user && $this->user->height && $this->weight) {
                // Parse height value to extract numeric part (e.g., "180 cm" -> 180)
                $heightValue = $this->parseHeightValue($this->user->height);

                // Ensure both height and weight are numeric and positive
                if ($heightValue && $heightValue > 0 && is_numeric($this->weight) && $this->weight > 0) {
                    $heightInMeters = $heightValue / 100;
                    $this->bmi = round($this->weight / ($heightInMeters * $heightInMeters), 2);
                } else {
                    $this->bmi = null;
                }
            } else {
                $this->bmi = null;
            }
        } catch (\Exception $e) {
            // Log the error and set BMI to null
            Log::error('BMI calculation error: ' . $e->getMessage() . ' - Height: ' . ($this->user->height ?? 'null') . ', Weight: ' . ($this->weight ?? 'null'));
            $this->bmi = null;
        }
    }

    /**
     * Parse height value to extract numeric part
     * Handles formats like "180 cm", "180cm", "180", etc.
     */
    private function parseHeightValue($heightString)
    {
        try {
            // Return null if input is empty or null
            if (empty($heightString)) {
                return null;
            }

            // If already numeric, return as float
            if (is_numeric($heightString)) {
                return (float) $heightString;
            }

            // Extract numeric value from string like "180 cm" or "180cm"
            if (preg_match('/(\d+(?:\.\d+)?)/', $heightString, $matches)) {
                $value = (float) $matches[1];
                // Validate that the extracted value is reasonable (between 50cm and 300cm)
                if ($value >= 50 && $value <= 300) {
                    return $value;
                }
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Height parsing error: ' . $e->getMessage() . ' - Height string: ' . $heightString);
            return null;
        }
    }

    /**
     * Get BMI category based on BMI value
     */
    public function getBmiCategoryAttribute()
    {
        if (!$this->bmi) {
            return 'Unknown';
        }

        if ($this->bmi < 18.5) {
            return 'Underweight';
        } elseif ($this->bmi < 25) {
            return 'Normal weight';
        } elseif ($this->bmi < 30) {
            return 'Overweight';
        } else {
            return 'Obese';
        }
    }

    /**
     * Get BMI change from previous record
     */
    public function getBmiChangeAttribute()
    {
        $previousRecord = self::where('user_id', $this->user_id)
            ->where('recorded_date', '<', $this->recorded_date)
            ->orderBy('recorded_date', 'desc')
            ->first();

        if ($previousRecord && $previousRecord->bmi) {
            return round($this->bmi - $previousRecord->bmi, 2);
        }

        return null;
    }

    /**
     * Get BMI change from initial BMI (user's initial weight BMI)
     */
    public function getBmiChangeFromInitialAttribute()
    {
        if ($this->user && $this->user->height && $this->user->initial_weight) {
            $heightValue = $this->parseHeightValue($this->user->height);

            if ($heightValue && $heightValue > 0) {
                $heightInMeters = $heightValue / 100;
                $initialBmi = round($this->user->initial_weight / ($heightInMeters * $heightInMeters), 2);

                if ($this->bmi) {
                    return round($this->bmi - $initialBmi, 2);
                }
            }
        }

        return null;
    }
}
