<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Partner extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'partner_type_id',
        'name','phone','mobile','email','address','tax_number',
        'company_id',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function type()
    {
        return $this->belongsTo(PartnerType::class, 'partner_type_id');
    }

    // الحساب يؤخذ من النوع مباشرة
    public function getAccountingAccountIdAttribute()
    {
        return $this->type?->account_id;
    }
    public function detailInvoices()
{
    return $this->hasMany(DetailInvoice::class, 'partner_id');
}

}
