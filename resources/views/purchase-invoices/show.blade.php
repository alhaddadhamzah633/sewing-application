@extends('layouts.app')

@section('title', 'تفاصيل فاتورة الشراء')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-info text-dark d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-receipt me-2"></i> تفاصيل فاتورة الشراء: {{ $purchaseInvoice->invoice_number }}
                    </h4>
                    <div class="btn-group">
                        @if($purchaseInvoice->status === 'DRAFT' && auth()->user()->hasPermission('purchase_invoices.update'))
                            <a href="{{ route('purchase-invoices.edit', $purchaseInvoice->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil me-1"></i> تعديل
                            </a>
                        @endif
                        
                        @if($purchaseInvoice->status === 'DRAFT' && auth()->user()->hasPermission('purchase_invoices.update'))
                            <form action="{{ route('purchase-invoices.approve', $purchaseInvoice->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm" 
                                        onclick="return confirm('هل أنت متأكد من اعتماد هذه الفاتورة؟')">
                                    <i class="bi bi-check-circle me-1"></i> اعتماد الفاتورة
                                </button>
                            </form>
                        @endif
                        
                        @if(($purchaseInvoice->status === 'APPROVED' || $purchaseInvoice->status === 'RECEIVED') && auth()->user()->hasPermission('purchase_invoices.update'))
                            <form action="{{ route('purchase-invoices.receive', $purchaseInvoice->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" 
                                        {{ $purchaseInvoice->received ? 'disabled' : '' }}
                                        onclick="return confirm('هل أنت متأكد من استلام هذه الفاتورة؟ سيتم تحديث المخزون.')">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> 
                                    {{ $purchaseInvoice->received ? 'مستلمة مسبقًا' : 'استلام الفاتورة' }}
                                </button>
                            </form>
                        @endif
                        
                        @if($purchaseInvoice->status !== 'CANCELLED' && $purchaseInvoice->status !== 'RECEIVED' && auth()->user()->hasPermission('purchase_invoices.update'))
                            <form action="{{ route('purchase-invoices.cancel', $purchaseInvoice->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('هل أنت متأكد من إلغاء هذه الفاتورة؟')">
                                    <i class="bi bi-x-circle me-1"></i> إلغاء الفاتورة
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('purchase-invoices.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> رجوع
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- معلومات الفاتورة -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-header bg-primary text-white">
                                    <h6 class="mb-0"><i class="bi bi-file-earmark-text me-1"></i> معلومات الفاتورة</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th style="width: 120px;">رقم الفاتورة:</th>
                                            <td><strong>{{ $purchaseInvoice->invoice_number }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>التاريخ:</th>
                                            <td>{{ $purchaseInvoice->invoice_date->format('d/m/Y') }}</td>
                                        </tr>
                                        <tr>
                                            <th>الحالة:</th>
                                            <td>
                                                @if($purchaseInvoice->status === 'DRAFT')
                                                    <span class="badge bg-secondary">
                                                        <i class="bi bi-pencil me-1"></i> مسودة
                                                    </span>
                                                @elseif($purchaseInvoice->status === 'APPROVED')
                                                    <span class="badge bg-info text-dark">
                                                        <i class="bi bi-check-circle me-1"></i> معتمدة
                                                    </span>
                                                @elseif($purchaseInvoice->status === 'RECEIVED')
                                                    <span class="badge bg-success">
                                                        <i class="bi bi-box-arrow-in-right me-1"></i> مستلمة
                                                    </span>
                                                @elseif($purchaseInvoice->status === 'CANCELLED')
                                                    <span class="badge bg-danger">
                                                        <i class="bi bi-x-circle me-1"></i> ملغاة
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>المستودع:</th>
                                            <td>{{ $purchaseInvoice->warehouse->name ?? '-' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card border-success">
                                <div class="card-header bg-success text-white">
                                    <h6 class="mb-0"><i class="bi bi-shop me-1"></i> معلومات المورد</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <th style="width: 120px;">اسم المورد:</th>
                                            <td><strong>{{ $purchaseInvoice->supplier->name ?? '-' }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th>الهاتف:</th>
                                            <td>{{ $purchaseInvoice->supplier->phone ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>البريد:</th>
                                            <td>{{ $purchaseInvoice->supplier->email ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>العنوان:</th>
                                            <td>{{ $purchaseInvoice->supplier->address ?? '-' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- تفاصيل الأصناف -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h5 class="mb-0"><i class="bi bi-list-ul me-1"></i> تفاصيل الأصناف</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>الصنف</th>
                                            <th>المجموعة</th>
                                            <th>الكمية</th>
                                            <th>سعر الوحدة</th>
                                            <th>الإجمالي</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($purchaseInvoice->lines as $index => $line)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td><strong>{{ $line->item->name }}</strong></td>
                                                <td>
                                                    @if($line->item->group)
                                                        <span class="badge bg-secondary">{{ $line->item->group->name }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge bg-info text-dark">{{ number_format($line->quantity, 2) }}</span>
                                                </td>
                                                <td class="text-center">{{ number_format($line->unit_price, 2) }} ريال</td>
                                                <td class="text-center">
                                                    <strong class="text-success">{{ number_format($line->total, 2) }} ريال</strong>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <th colspan="4" class="text-end">المجموع الفرعي:</th>
                                            <th colspan="2" class="text-center">
                                                <strong>{{ number_format($purchaseInvoice->subtotal, 2) }} ريال</strong>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="4" class="text-end">الخصم:</th>
                                            <th colspan="2" class="text-center">
                                                {{ number_format($purchaseInvoice->discount, 2) }} ريال
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="4" class="text-end">الضريبة:</th>
                                            <th colspan="2" class="text-center">
                                                {{ number_format($purchaseInvoice->tax, 2) }} ريال
                                            </th>
                                        </tr>
                                        <tr class="table-success">
                                            <th colspan="4" class="text-end">الإجمالي النهائي:</th>
                                            <th colspan="2" class="text-center">
                                                <strong class="fs-5 text-danger">{{ number_format($purchaseInvoice->total, 2) }} ريال</strong>
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- معلومات إضافية -->
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="bi bi-info-circle me-1"></i> معلومات إضافية</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>تاريخ الإنشاء:</strong> {{ $purchaseInvoice->created_at->format('d/m/Y h:i A') }}</p>
                                    <p><strong>تم الإنشاء بواسطة:</strong> {{ $purchaseInvoice->creator->name ?? 'غير معروف' }}</p>
                                </div>
                                <div class="col-md-6">
                                    @if($purchaseInvoice->received_at)
                                        <p><strong>تاريخ الاستلام:</strong> {{ $purchaseInvoice->received_at->format('d/m/Y h:i A') }}</p>
                                    @endif
                                    @if($purchaseInvoice->notes)
                                        <p><strong>ملاحظات:</strong> {{ $purchaseInvoice->notes }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- معلومات حركة المخزون (إذا كانت مستلمة) -->
                    @if($purchaseInvoice->received && $purchaseInvoice->inventoryTransaction)
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="bi bi-arrow-left-right me-1"></i> حركة المخزون المرتبطة</h6>
                            </div>
                            <div class="card-body">
                                <p><strong>رقم الحركة:</strong> {{ $purchaseInvoice->inventoryTransaction->tx_number }}</p>
                                <p><strong>تاريخ الحركة:</strong> {{ $purchaseInvoice->inventoryTransaction->tx_date->format('d/m/Y') }}</p>
                                <p><strong>الحالة:</strong> 
                                    @if($purchaseInvoice->inventoryTransaction->posted)
                                        <span class="badge bg-success">تم الترحيل</span>
                                    @else
                                        <span class="badge bg-warning text-dark">قيد الانتظار</span>
                                    @endif
                                </p>
                                <a href="{{ route('inventory-transactions.show', $purchaseInvoice->inventoryTransaction->id) }}" 
                                   class="btn btn-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i> عرض تفاصيل الحركة
                                </a>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>
@endsection