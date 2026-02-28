<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseInvoiceLine extends Model
{
    protected $table = 'purchase_invoice_lines';

    protected $fillable = [
        'purchase_invoice_id',
        'warehouse_id',
        'item_id',
        'description',
        'quantity',
        'unit_price',
        'total',
        'base_unit_cost',
        'base_total_cost',
        'line_no',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'quantity'        => 'decimal:3',
        'unit_price'      => 'decimal:2',
        'total'           => 'decimal:2',
        'base_unit_cost'  => 'decimal:6',
        'base_total_cost' => 'decimal:6',
    ];

    // ---------------- Relations ----------------

    public function purchaseInvoice()
    {
        return $this->belongsTo(PurchaseInvoice::class, 'purchase_invoice_id');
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
        static::saving(function (PurchaseInvoiceLine $line) {
            $qty   = (float)($line->quantity ?? 0);
            $price = (float)($line->unit_price ?? 0);

            $line->total = round($qty * $price, 2);

            // لو base_unit_cost فارغ وحمّلت parent -> احسبه من exchange_rate
            if ((float)($line->base_unit_cost ?? 0) <= 0 && $line->relationLoaded('purchaseInvoice') && $line->purchaseInvoice) {
                $rate = (float)($line->purchaseInvoice->exchange_rate ?? 1);
                if ($rate <= 0) $rate = 1;
                $line->base_unit_cost = round($price * $rate, 6);
            }

            $baseUnit = (float)($line->base_unit_cost ?? 0);
            $line->base_total_cost = round($qty * $baseUnit, 6);
        });
    }
}
