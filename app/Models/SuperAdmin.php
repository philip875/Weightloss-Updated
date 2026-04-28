<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class SuperAdmin extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    /**
     * Guard name required by Spatie so role / permission checks resolve
     * against the right guards block in config/auth.php.
     */
    protected string $guard_name = 'super_admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'profile_image',
        'phone_number',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function orderComments()
    {
        return $this->morphMany(OrderComment::class, 'commenter');
    }

    /**
     * Convenience — only the super-admin role (not any of the smaller staff
     * roles) sees revenue. Use analytics.revenue permission where possible
     * so finance also gets it.
     */
    public function canSeeRevenue(): bool
    {
        return $this->can('analytics.revenue');
    }
}
