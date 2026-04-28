<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HasFiles;

class User extends Authenticatable implements MustVerifyEmail
{
    use  HasFactory, Notifiable, SoftDeletes, HasFiles;

    /**
     * Attributes that may be mass-assigned.
     *
     * is_active, doctor_id, and email_verified_at are intentionally excluded —
     * they must be set via direct property assignment or forceFill() so they
     * can never be written from request input.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'city',
        'state',
        'zip_code',
        'profile_photo_path',
        'date_of_birth',
        'gender',
        'height',
        'initial_weight',
        'target_weight',
        'bmi',
        'is_eligible',
        'has_completed_survey',
        'has_paid',
        'id_front',
        'id_back',
        'side_body_photo',
        'front_body_photo',
        'scale_photo',
        'selfie_photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
        'is_eligible' => 'boolean',
        'has_completed_survey' => 'boolean',
        'has_paid' => 'boolean',
    ];

    /**
     * Get the user's profile photo URL.
     */

     public function chats()
{
    return $this->hasMany(Chat::class);
}


     public function sentMessages()
     {
         return $this->morphMany(Message::class, 'sender');
     }
    public function getProfilePhotoUrlAttribute()
    {
        if ($this->profile_photo_path) {
            return asset('storage/' . $this->profile_photo_path);
        }

        return asset('assets/images/avatars/default.png');
    }

    /**
     * Get the user's profile photo.
     */
    public function profilePhoto()
    {
        return $this->morphOne(File::class, 'fileable')->where('is_main', true);
    }

    /**
     * Get all user files.
     */
    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }

    /**
     * Get the doctor that the user is assigned to.
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get all orders for the user.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
     public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    /**
     * Get the GP details for the user.
     */
    public function gpDetail()
    {
        return $this->hasOne(GpDetail::class);
    }

    /**
     * Get all weight records for the user.
     */
    public function weightRecords()
    {
        return $this->hasMany(WeightRecord::class);
    }

    /**
     * Get all payments for the user.
     */
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get all consultation answers for the user.
     */
    public function consultationAnswers()
    {
        return $this->hasMany(ConsultationUserAnswer::class);
    }

    /**
     * Get all health review notifications for the user.
     */
    public function healthReviewNotifications()
    {
        return $this->hasMany(HealthReviewNotification::class);
    }

    /**
     * Calculate and update the user's BMI.
     */
    public function calculateBmi()
    {
        if ($this->height && $this->initial_weight) {
            // Height in meters (converted from cm)
            $heightInMeters = $this->height / 100;
            // BMI = weight(kg) / (height(m) * height(m))
            $this->bmi = $this->initial_weight / ($heightInMeters * $heightInMeters);
            $this->save();
        }

        return $this->bmi;
    }
     public function getPrimaryVerificationPhotosAttribute()
    {
        $files = $this->getVerificationFiles();
        $photos = [];

        // Group by document type and get main photos
        $groupedFiles = $files->groupBy(function ($file) {
            return $file->meta_data['document_type'] ?? 'unknown';
        });

        foreach (['id_front', 'id_back', 'selfie_photo'] as $type) {
            if (isset($groupedFiles[$type])) {
                $mainFile = $groupedFiles[$type]->where('is_main', true)->first();
                if ($mainFile) {
                    $photos[$type] = $mainFile->url;
                }
            }
        }

        return $photos;
    }

    /**
     * Get the primary body photos (for display purposes)
     */
    public function getPrimaryBodyPhotosAttribute()
    {
        $files = $this->getBodyPhotos();
        $photos = [];

        // Group by photo type and get main photos
        $groupedFiles = $files->groupBy(function ($file) {
            return $file->meta_data['photo_type'] ?? 'unknown';
        });

        foreach (['side_body', 'front_body', 'scale_weight'] as $type) {
            if (isset($groupedFiles[$type])) {
                $mainFile = $groupedFiles[$type]->where('is_main', true)->first();
                if ($mainFile) {
                    $photos[$type] = $mainFile->url;
                }
            }
        }

        return $photos;
    }

    /**
     * Check if user has all required verification documents
     */
    public function hasAllVerificationDocumentsAttribute()
    {
        $requiredTypes = ['id_front', 'id_back', 'selfie_photo'];
        $availableTypes = $this->getVerificationFiles()
            ->where('is_main', true)
            ->pluck('meta_data')
            ->pluck('document_type')
            ->toArray();

        return count(array_intersect($requiredTypes, $availableTypes)) === count($requiredTypes);
    }

    /**
     * Check if user has all required body photos
     */
    public function hasAllBodyPhotosAttribute()
    {
        $requiredTypes = ['side_body', 'front_body', 'scale_weight'];
        $availableTypes = $this->getBodyPhotos()
            ->where('is_main', true)
            ->pluck('meta_data')
            ->pluck('photo_type')
            ->toArray();

        return count(array_intersect($requiredTypes, $availableTypes)) === count($requiredTypes);
    }
}
