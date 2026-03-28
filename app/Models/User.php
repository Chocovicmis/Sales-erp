<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;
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
    'email',
    'password',
    'role',
];
public function roles()
{
    return $this->belongsToMany(Role::class);
}

public function hasRole($role)
{
    return $this->roles->contains('name', $role);
}

public function hasAnyRole(array $roles)
{
    return $this->roles()->whereIn('name', $roles)->exists();
}

public function isSuperAdmin()
{
    return $this->hasRole('super_admin');
}

public function isAdmin()
{
    return $this->hasAnyRole(['super_admin', 'admin']);
}

public function isSalesUser()
{
    return $this->hasAnyRole(['super_admin', 'admin', 'sales_manager', 'sales_executive']);
}

public function isOcrUser()
{
    return $this->hasAnyRole(['super_admin', 'admin', 'ocr_user']);
}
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
        ];
    }
}
