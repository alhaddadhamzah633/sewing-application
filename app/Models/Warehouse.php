<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    protected $table = 'warehouses';

    protected $fillable = [
        'company_id',
        'code',
        'name',
        'is_default',
        'active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'active'     => 'boolean',
    ];

    // ---------------- Relations ----------------

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function transactionLines()
    {
        return $this->hasMany(InventoryTransactionLine::class, 'warehouse_id');
    }

    public function balances()
    {
        return $this->hasMany(InventoryBalance::class, 'warehouse_id');
    }

    public function purchaseInvoices()
    {
        return $this->hasMany(PurchaseInvoice::class, 'warehouse_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
