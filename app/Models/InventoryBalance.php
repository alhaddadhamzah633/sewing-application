<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryBalance extends Model
{
    protected $table = 'inventory_balances';

    protected $fillable = [
        'warehouse_id',
        'item_id',
        'qty_on_hand',
        'avg_cost',
        'total_cost',
    ];

    protected $casts = [
        'qty_on_hand' => 'decimal:3',
        'avg_cost'    => 'decimal:6',
        'total_cost'  => 'decimal:6',
    ];

    // ---------------- Relations ----------------

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
