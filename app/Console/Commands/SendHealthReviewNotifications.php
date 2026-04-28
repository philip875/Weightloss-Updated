<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\ConsultationUserAnswer;
use App\Models\HealthReviewNotification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendHealthReviewNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'health:send-review-notifications';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send monthly and quarterly health review notifications to users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting health review notification process...');
        
        $monthlySent = 0;
        $quarterlySent = 0;
        
        // Get all users who have completed initial consultation
        $users = User::whereHas('consultationAnswers', function($query) {
            $query->where(function($q) {
                $q->where('consultation_type', 'initial')
                  ->orWhereNull('consultation_type');
            });
        })->get();
        
        $this->info("Found {$users->count()} users with initial consultations");
        
        foreach ($users as $user) {
            // Get the user's first initial consultation date
            $firstConsultation = ConsultationUserAnswer::where('user_id', $user->id)
                ->where(function($query) {
                    $query->where('consultation_type', 'initial')
                          ->orWhereNull('consultation_type');
                })
                ->oldest('created_at')
                ->first();
            
            if (!$firstConsultation) {
                continue;
            }
            
            $consultationDate = $firstConsultation->consultation_date ?? $firstConsultation->created_at;
            $daysSinceConsultation = Carbon::parse($consultationDate)->diffInDays(now());
            
            // Check for monthly review (30 days)
            if ($this->shouldSendMonthlyReview($user, $consultationDate, $daysSinceConsultation)) {
                $this->sendMonthlyReviewNotification($user);
                $monthlySent++;
            }
            
            // Check for quarterly review (90 days)
            if ($this->shouldSendQuarterlyReview($user, $consultationDate, $daysSinceConsultation)) {
                $this->sendQuarterlyReviewNotification($user);
                $quarterlySent++;
            }
        }
        
        $this->info("Monthly review notifications sent: {$monthlySent}");
        $this->info("Quarterly review notifications sent: {$quarterlySent}");
        $this->info('Health review notification process completed!');
        
        return Command::SUCCESS;
    }
    
    /**
     * Check if monthly review notification should be sent
     */
    private function shouldSendMonthlyReview($user, $consultationDate, $daysSinceConsultation)
    {
        // Check if it's around 30 days (allow 1 day tolerance)
        $monthInDays = 30;
        $isMonthlyDue = ($daysSinceConsultation >= $monthInDays - 1) && ($daysSinceConsultation <= $monthInDays + 1);
        
        if (!$isMonthlyDue) {
            return false;
        }
        
        // Check if notification was already sent recently
        $recentNotification = HealthReviewNotification::where('user_id', $user->id)
            ->where('review_type', 'monthly')
            ->where('created_at', '>=', now()->subDays(7)) // Don't send again within 7 days
            ->exists();
        
        return !$recentNotification;
    }
    
    /**
     * Check if quarterly review notification should be sent
     */
    private function shouldSendQuarterlyReview($user, $consultationDate, $daysSinceConsultation)
    {
        // Check if it's around 90 days (allow 1 day tolerance)
        $quarterInDays = 90;
        $isQuarterlyDue = ($daysSinceConsultation >= $quarterInDays - 1) && ($daysSinceConsultation <= $quarterInDays + 1);
        
        if (!$isQuarterlyDue) {
            return false;
        }
        
        // Check if notification was already sent recently
        $recentNotification = HealthReviewNotification::where('user_id', $user->id)
            ->where('review_type', 'quarterly')
            ->where('created_at', '>=', now()->subDays(7)) // Don't send again within 7 days
            ->exists();
        
        return !$recentNotification;
    }
    
    /**
     * Send monthly review notification
     */
    private function sendMonthlyReviewNotification($user)
    {
        try {
            // Get user's latest order for review link
            $latestOrder = $user->orders()->latest()->first();
            
            if (!$latestOrder) {
                $this->warn("User {$user->id} has no orders, skipping notification");
                return;
            }
            
            // Send email notification
            Mail::send('emails.health-review-monthly', [
                'user' => $user,
                'orderId' => $latestOrder->id,
                'reviewUrl' => route('consultation.review-form', $latestOrder->id)
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                    ->subject('Monthly Health Review - My Weight Loss Centre');
            });
            
            // Record notification
            HealthReviewNotification::create([
                'user_id' => $user->id,
                'review_type' => 'monthly',
                'sent_at' => now(),
                'status' => 'sent'
            ]);
            
            Log::info("Monthly review notification sent to user {$user->id}");
            $this->info("  ✓ Monthly notification sent to: {$user->email}");
            
        } catch (\Exception $e) {
            Log::error("Failed to send monthly review notification to user {$user->id}: " . $e->getMessage());
            $this->error("  ✗ Failed to send to: {$user->email}");
        }
    }
    
    /**
     * Send quarterly review notification
     */
    private function sendQuarterlyReviewNotification($user)
    {
        try {
            // Get user's latest order for review link
            $latestOrder = $user->orders()->latest()->first();
            
            if (!$latestOrder) {
                $this->warn("User {$user->id} has no orders, skipping notification");
                return;
            }
            
            // Send email notification
            Mail::send('emails.health-review-quarterly', [
                'user' => $user,
                'orderId' => $latestOrder->id,
                'reviewUrl' => route('consultation.review-form', $latestOrder->id)
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                    ->subject('Quarterly Health Review - My Weight Loss Centre');
            });
            
            // Record notification
            HealthReviewNotification::create([
                'user_id' => $user->id,
                'review_type' => 'quarterly',
                'sent_at' => now(),
                'status' => 'sent'
            ]);
            
            Log::info("Quarterly review notification sent to user {$user->id}");
            $this->info("  ✓ Quarterly notification sent to: {$user->email}");
            
        } catch (\Exception $e) {
            Log::error("Failed to send quarterly review notification to user {$user->id}: " . $e->getMessage());
            $this->error("  ✗ Failed to send to: {$user->email}");
        }
    }
}
