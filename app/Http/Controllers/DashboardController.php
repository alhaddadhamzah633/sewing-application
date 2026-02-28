<?php

namespace App\Http\Controllers;

use App\Models\DetailInvoice;
use App\Models\InventoryBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // فواتير جاهزة لصرف المنتجات (جميع الطلبات منتهية ولم يُصرف بعد)
        $completedStatus = \App\Models\OrderItem::STATUS_COMPLETED;
        $invoicesReadyForIssue = DetailInvoice::with(['customer', 'orderItems'])
            ->where('products_issued', false)
            ->whereHas('orderItems')
            ->whereRaw("(SELECT COUNT(*) FROM order_items o WHERE o.detail_invoice_id = detail_invoices.id AND o.order_status = ?) = (SELECT COUNT(*) FROM order_items o WHERE o.detail_invoice_id = detail_invoices.id)", [$completedStatus])
            ->orderBy('date', 'desc')
            ->limit(10)
            ->get();

        // فواتير مصروف لها منتجات ولم تُحوّل محاسبياً
        $invoicesIssuedNotTransferred = DetailInvoice::with('customer')
            ->where('products_issued', true)
            ->where('transferred', false)
            ->orderBy('issued_at', 'desc')
            ->limit(10)
            ->get();

        // عدد أصناف تحت الحد الأدنى للمخزون
        $lowStockCount = InventoryBalance::join('items', 'inventory_balances.item_id', '=', 'items.id')
            ->whereColumn('inventory_balances.qty_on_hand', '<=', DB::raw('COALESCE(items.min_stock_level, 0)'))
            ->count();

        return view('dashboard.index', compact(
            'invoicesReadyForIssue',
            'invoicesIssuedNotTransferred',
            'lowStockCount'
        ));
    }
}