<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permission extends Model
{
    use HasFactory, SoftDeletes;

    // إذا كان اسم الجدول/المفتاح مختلفاً فعّل أحد السطرين:
    // protected $table = 'permissions';
    // protected $primaryKey = 'PermissionID';

    protected $fillable = [
        'PermissionName', // مثال: 'cash_boxes.read'
        'Description',
        'isActive',
    ];

    protected $casts = [
        'isActive'   => 'boolean',
        'deleted_at' => 'datetime',
    ];

    // لو تريد إرجاع roles_count تلقائياً في JSON/Array
    protected $appends = ['roles_count'];

    /* ======================= العلاقات ======================= */
    public function roles()
    {
        // Pivot: role_permissions | أعمدة: PermissionID, RoleID, isActive
        return $this->belongsToMany(Role::class, 'role_permissions', 'PermissionID', 'RoleID')
            ->withPivot('isActive')
            ->withTimestamps();
    }

    /* ======================= Scopes ======================= */
    public function scopeActive($q)
    {
        return $q->where('isActive', true);
    }

    public function scopeSearch($q, $term)
    {
        $term = trim((string) $term);
        if ($term !== '') {
            $q->where(function ($w) use ($term) {
                $w->where('PermissionName', 'like', "%{$term}%")
                    ->orWhere('Description', 'like', "%{$term}%");
            });
        }
        return $q;
    }

    // فلتر حسب اسم الموديول قبل النقطة: ex: module('cash_boxes')
    public function scopeModule($q, string $module)
    {
        return $q->where('PermissionName', 'like', strtolower($module) . '._%')
            ->orWhere('PermissionName', strtolower($module) . '.read')
            ->orWhere('PermissionName', strtolower($module) . '.create')
            ->orWhere('PermissionName', strtolower($module) . '.update')
            ->orWhere('PermissionName', strtolower($module) . '.delete')
            ->orWhere('PermissionName', strtolower($module) . '.print');
    }

    /* ======================= Accessors ======================= */
    public function getRolesCountAttribute()
    {
        return $this->roles()->count();
    }

    /* ======================= Mutators / Boot ======================= */
    // توحيد الاسم (lowercase + استبدال - بـ _)
    public function setPermissionNameAttribute($value): void
    {
        $value = mb_strtolower((string) $value);
        $value = str_replace('-', '_', $value);
        $this->attributes['PermissionName'] = $value;
    }

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            if (isset($model->PermissionName)) {
                $model->PermissionName = mb_strtolower(str_replace('-', '_', $model->PermissionName));
            }
        });
    }
}
