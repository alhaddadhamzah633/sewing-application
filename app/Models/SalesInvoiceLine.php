<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalesInvoiceLine extends Model
{
    use HasFactory;

    protected $table = 'sales_invoice_lines';

    protected $fillable = [
        'sales_invoice_id',
        'line_type',
        'order_item_id',
        'order_accessory_id',
        'item_id',
        'description',
        'quantity',
        'unit_price',
        'total',
        'cost_total',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'quantity'   => 'decimal:3',
        'unit_price' => 'decimal:2',
        'total'      => 'decimal:2',
        'cost_total' => 'decimal:2',
    ];

    public function salesInvoice()
    {
        return $this->belongsTo(SalesInvoice::class, 'sales_invoice_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class, 'order_item_id');
    }
}
