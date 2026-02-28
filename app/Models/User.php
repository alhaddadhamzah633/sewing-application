<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'active'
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
         'active' => 'boolean'
    ];
    // في App\Models\User.php
public function detailInvoices()
{
    return $this->hasMany(DetailInvoice::class);
}
 /** ================= علاقات الأدوار/السجلات ================= */

    // Many-to-Many مع الأدوار (ملاحظة: تستخدم مفاتيح مخصصة UserID/RoleID)
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles', 'UserID', 'RoleID')
            ->withTimestamps();
    }
     public function hasPermission(string $permissionName): bool
    {
        foreach ($this->roles as $role) {
            foreach ($role->permissions as $perm) {
                if ($perm->PermissionName === $permissionName && $perm->isActive && $perm->pivot->isActive) {
                    return true;
                }
            }
        }
        return false;
    }
       public function hasAny(array $permissionNames): bool
    {
        foreach ($permissionNames as $p) {
            if ($this->hasPermission($p)) return true;
        }
        return false;
    }
    // سجلات التدقيق
    public function auditTrails()
    {
        return $this->hasMany(AuditTrail::class, 'ChangedBy');
    }
/** ================= صلاحيـات ================= */

    public function hasRole($role)
    {
        if (is_string($role)) {
            return $this->roles->contains('RoleName', $role);
        }
        return $this->roles->contains('id', $role->id);
    }



    public function getAllPermissions()
    {
        $directPermissions = $this->permissions->pluck('PermissionName');
        $rolePermissions   = $this->roles->flatMap->permissions->pluck('PermissionName');

        return $directPermissions->merge($rolePermissions)->unique();
    }
}
