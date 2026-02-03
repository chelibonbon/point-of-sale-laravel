<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    const ROLE_SUPERADMIN = 'superadmin';
    const ROLE_ADMIN = 'admin';
    const ROLE_LEADER_KASIR = 'leader_kasir';
    const ROLE_KASIR = 'kasir';
    const ROLE_MANAJER = 'manajer';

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
        'photo',
        'permissions',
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
            // Password is no longer auto-hashed since we use MD5 manually
            'permissions' => 'array',
        ];
    }

    /**
     * Check if user has specific permission
     */
    public function hasPermission($permission)
    {
        if ($this->role === self::ROLE_SUPERADMIN) {
            return true;
        }

        // Check Role-based permissions
        $rolePermissions = RolePermission::where('role_name', $this->role)->first();
        if ($rolePermissions && is_array($rolePermissions->permissions) && in_array($permission, $rolePermissions->permissions)) {
            return true;
        }

        // Check User-specific permissions (optional override)
        if (is_array($this->permissions) && in_array($permission, $this->permissions)) {
            return true;
        }

        return false;
    }

    /**
     * Get the activity logs for the user
     */
    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }
}
