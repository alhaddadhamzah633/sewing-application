<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class FiscalYear extends Model
{
    protected $fillable = ['company_id','name','start_date','end_date','is_active','is_closed'];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
        'is_active'  => 'boolean',
        'is_closed'  => 'boolean',
    ];

    public function scopeOpen($q)
    {
        return $q->where('is_closed', false);
    }
    public function company()
{
    return $this->belongsTo(\App\Models\Company::class);
}

}
