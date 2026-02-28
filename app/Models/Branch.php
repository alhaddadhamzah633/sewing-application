<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Branch extends Model
{
    use SoftDeletes, HasFactory;
    
    protected $fillable = [
        'branch_number',
        'name_ar',
        'name_en',
        'address_ar',
        'address_en',
        'tax_number',
        'phone_1',
        'phone_2',
        'email',
        'manager_phone',
        'commercial_registration_number',
        'production_supervisor_phone',
        'logo',
        'active'
    ];
    
    protected $casts = [
        'active' => 'boolean'
    ];
protected $appends = ['logo_url'];
    // Accessor ل logo_url
    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return url('branch-logos/' . $this->logo);
        }
        return null;
    }
}