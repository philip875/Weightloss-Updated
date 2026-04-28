<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Doctor extends Authenticatable
{
    use SoftDeletes ,HasFactory, Notifiable;

    /**
     * Attributes that may be mass-assigned.
     * is_active is excluded — admins must toggle it explicitly.
     * is_available and last_seen_at are also excluded — only flipped via
     * the availability toggle controller / activity heartbeat middleware.
     */
    protected $fillable = [
        'name',
        'title',
        'email',
        'password',
        'phone',
        'specialization',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'qualifications',
        'license_number',
        'bio',
        'signature_path',
        'max_patients',
    ];
    protected $casts = [
        'is_active' => 'boolean',
        'is_available' => 'boolean',
        'last_seen_at' => 'datetime',
    ];
    protected $table = 'doctors';
    protected $guard_name = 'doctor';
    public function chats()
    {
        return $this->hasMany(Chat::class);
    }
    public function sentMessages()
    {
        return $this->morphMany(Message::class, 'sender');
    }

    public function profilePhoto()
    {
        return $this->morphOne(File::class, 'fileable')->where('is_main', true);
    }

    /**
     * Get all dispensary files.
     */
    public function files()
    {
        return $this->morphMany(File::class, 'fileable');
    }
    public function orderComments()
{
    return $this->morphMany(OrderComment::class, 'commenter');
}

    public function assignedOrders()
    {
        return $this->hasMany(\App\Models\Order::class, 'doctor_id');
    }
}
