<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'phone',
        'avatar',
        'role',
        'storage_limit', //الحد الأقصى للمساحة المسموح للمستخدم باستخدامها.
        'storage_used',  // المساحة التي استخدمها المستخدم بالفعل.
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            "role" =>UserRole::class,
            'is_active' => 'boolean'

        ];
    }

    //  public function folders()
    // {
    //     return $this->hasMany(Folder::class);
    // }

    // public function files()
    // {
    //     return $this->hasMany(File::class);
    // }

    // public function fileShares()
    // {
    //     return $this->hasMany(FileShare::class);
    // }

    // public function favorites()
    // {
    //     return $this->hasMany(Favorite::class);
    // }
}
