<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Dispensary extends Authenticatable
{
    use SoftDeletes ,HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'city',
        'state',
        'zip_code',
        'description',
    ];
    protected $table = 'dispensaries';
    protected $guard_name = 'dispensary';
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
}
