<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class OrderReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'reminder_days',
        'reminder_start_date',
        'reminder_end_date',
        'is_active',
        'email_status'
    ];

    protected $casts = [
        'reminder_start_date' => 'datetime',
        'reminder_end_date' => 'datetime',
        'email_status' => 'array',
        'is_active' => 'boolean'
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

 public function getRemainingTime()
{
    if (!$this->is_active) {
        return null;
    }

    $now = now();
    $endDate = Carbon::parse($this->reminder_end_date);

    if ($now->greaterThanOrEqualTo($endDate)) {
        return null;
    }

    return $now->diff($endDate);
}



    public function getTimeElapsedPercentage()
    {
        $now = Carbon::now();
        $startDate = Carbon::parse($this->reminder_start_date);
        $endDate = Carbon::parse($this->reminder_end_date);

        if ($now->lessThan($startDate)) {
            return 0;
        }

        if ($now->greaterThan($endDate)) {
            return 100;
        }

        $totalDuration = $endDate->diffInMinutes($startDate);
        $elapsedDuration = $now->diffInMinutes($startDate);

        return min(100, ($elapsedDuration / $totalDuration) * 100);
    }

    public function shouldSendEmail($percentage)
    {
        $emailStatus = $this->email_status ?? [];
        $currentPercentage = $this->getTimeElapsedPercentage();

        return $currentPercentage >= $percentage && !in_array($percentage, $emailStatus);
    }

    public function markEmailSent($percentage)
    {
        $emailStatus = $this->email_status ?? [];
        $emailStatus[] = $percentage;
        $this->update(['email_status' => array_unique($emailStatus)]);
    }

    public function isExpired()
    {
        return $this->getRemainingTime() === null;
    }

    public function getStatusText()
    {
        if (!$this->is_active) {
            return 'Inactive';
        }

        if ($this->isExpired()) {
            return 'Expired';
        }

        $percentage = $this->getTimeElapsedPercentage();
        if ($percentage >= 75) {
            return 'Critical';
        } elseif ($percentage >= 50) {
            return 'Warning';
        } else {
            return 'Active';
        }
    }
}
