<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryTransactionLine extends Model
{
    protected $table = 'inventory_transaction_lines';

    protected $fillable = [
        'inventory_transaction_id',
        'warehouse_id',
        'item_id',
        'description',
        'qty_in',
        'qty_out',
        'unit_cost',
        'total_cost',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'qty_in'     => 'decimal:3',
        'qty_out'    => 'decimal:3',
        'unit_cost'  => 'decimal:6',
        'total_cost' => 'decimal:6',
    ];

    // ---------------- Relations ----------------

    public function transaction()
    {
        return $this->belongsTo(InventoryTransaction::class, 'inventory_transaction_id');
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ---------------- Events (اختياري مفيد) ----------------
    protected static function booted()
    {
        static::saving(function (InventoryTransactionLine $line) {
            $qtyIn  = (float)($line->qty_in ?? 0);
            $qtyOut = (float)($line->qty_out ?? 0);

            // كمية الحركة (واحدة من in/out غالباً)
            $qty = $qtyIn > 0 ? $qtyIn : $qtyOut;

            $unitCost = (float)($line->unit_cost ?? 0);
            $line->total_cost = round($qty * $unitCost, 6);
        });
    }
}
