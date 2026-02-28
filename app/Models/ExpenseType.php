<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExpenseType extends Model
{
    use SoftDeletes, HasFactory;
    
    protected $fillable = [
        'name_ar',
        'name_en',
        'link_to_cuttings',
        'link_to_tailors',
        'link_to_employees',
        'active',
         'account_id', // الربط بالحساب
    ];
    
    protected $casts = [
        'link_to_cuttings' => 'boolean',
        'link_to_tailors' => 'boolean',
        'link_to_employees' => 'boolean',
        'active' => 'boolean'
    ];
     // علاقة عكسية إلى الحساب
    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}