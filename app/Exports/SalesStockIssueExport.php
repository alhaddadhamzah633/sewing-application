<?php

namespace App\Exports;

use App\Models\DetailInvoice;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class SalesStockIssueExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected string $startDate;
    protected string $endDate;
    protected ?string $customerId;

    public function __construct(string $startDate, string $endDate, ?string $customerId = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->customerId = $customerId ?: null;
    }

    public function collection(): Collection
    {
        $query = DetailInvoice::with(['customer', 'orderItems'])
            ->where('products_issued', true)
            ->whereBetween('issued_at', [$this->startDate, $this->endDate]);

        if ($this->customerId) {
            $query->where('customer_id', $this->customerId);
        }

        return $query->orderBy('issued_at', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'رقم الفاتورة',
            'تاريخ الصرف',
            'العميل',
            'الكمية المصروفة',
            'الإيراد (ريال)',
        ];
    }

    public function map($inv): array
    {
        return [
            $inv->invoice_number,
            $inv->issued_at ? $inv->issued_at->format('Y-m-d') : '',
            $inv->customer->name ?? '',
            (int) $inv->orderItems->sum('quantity'),
            round($inv->total_amount ?? 0, 2),
        ];
    }
}
