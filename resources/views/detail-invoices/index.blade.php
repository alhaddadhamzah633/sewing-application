@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card table-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>فواتير التفصيل</h5>
                    <a href="{{ route('detail-invoices.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i> إضافة فاتورة جديدة
                    </a>
                </div>
                
                <!-- نموذج البحث -->
                <div class="card-body border-bottom">
                    <form method="GET" action="{{ route('detail-invoices.index') }}">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="invoice_number" class="form-label">رقم الفاتورة</label>
                                <input type="text" class="form-control" id="invoice_number" name="invoice_number" 
                                       value="{{ request('invoice_number') }}" placeholder="ابحث برقم الفاتورة">
                            </div>
                             <div class="col-md-3">
        <label for="customer_query" class="form-label">العميل / الكود / الجوال</label>
        <input type="text"
               class="form-control"
               id="customer_query"
               name="customer_query"
               value="{{ request('customer_query') }}"
               placeholder="اسم العميل، كود، أو رقم الجوال">
    </div>
                            <div class="col-md-2">
                                <label for="date_from" class="form-label">من تاريخ</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="{{ request('date_from') }}">
                            </div>
                            
                            <div class="col-md-2">
                                <label for="date_to" class="form-label">إلى تاريخ</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="{{ request('date_to') }}">
                            </div>
                            
                            <div class="col-md-2">
                                <label for="sewing_type" class="form-label">نوع الخياطة</label>
                                <select class="form-select" id="sewing_type" name="sewing_type">
                                    <option value="">الكل</option>
                                    @foreach($sewingTypes as $type)
                                        <option value="{{ $type }}" {{ request('sewing_type') == $type ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-2">
                                <label for="status" class="form-label">الحالة</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">الكل</option>
                                    @foreach($statuses as $status)
                                        <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-1">
                                <label for="per_page" class="form-label">عرض</label>
                                <select class="form-select" id="per_page" name="per_page">
                                    @foreach($perPageOptions as $option)
                                        <option value="{{ $option }}" {{ request('per_page', 10) == $option ? 'selected' : '' }}>
                                            {{ $option }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="col-md-12 d-flex gap-2 mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search me-1"></i> بحث
                                </button>
                                <a href="{{ route('detail-invoices.index') }}" class="btn btn-secondary">
                                    <i class="bi bi-arrow-clockwise me-1"></i> إعادة تعيين
                                </a>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-body">
                    <!-- معلومات Pagination -->
                    @if($invoices->count() > 0)
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-muted">
                            عرض 
                            <strong>{{ $invoices->firstItem() }}</strong> 
                            إلى 
                            <strong>{{ $invoices->lastItem() }}</strong> 
                            من 
                            <strong>{{ $invoices->total() }}</strong> 
                            نتيجة
                        </div>
                        
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted">عناصر لكل صفحة:</span>
                            <select class="form-select form-select-sm" style="width: auto;" 
                                    onchange="window.location.href = this.value">
                                @foreach($perPageOptions as $option)
                                    <option value="{{ request()->fullUrlWithQuery(['per_page' => $option, 'page' => 1]) }}" 
                                            {{ request('per_page', 10) == $option ? 'selected' : '' }}>
                                        {{ $option }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif

                    

                    @if($invoices->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>رقم الفاتورة</th>
                                        <th>التاريخ</th>
                                        <th>نوع الخياطة</th>
                                        <th>عدد القطع</th>
                                        <th>العميل</th>
                                        <th>تاريخ التسليم</th>
                                        <th>الحالة</th>
                                        <th>حالة الدفع</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoices as $invoice)
                                    <tr>
                                        <td>{{ ($invoices->currentPage() - 1) * $invoices->perPage() + $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $invoice->invoice_number }}</strong>
                                            @if($invoice->transferred)
                                                <span class="badge bg-warning ms-1">منقول</span>
                                            @endif
                                        </td>
                                        <td>{{ $invoice->date->format('Y-m-d') }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $invoice->sewing_type }}</span>
                                        </td>
                                        <td>
                                            <span class="fw-bold">{{ number_format($invoice->clothes_count) }}</span>
                                        </td>
                                        <td>{{ $invoice->customer->name ?? 'غير محدد' }}</td>
                                        <td>
                                            <span class="{{ $invoice->delivery_date < now() ? 'text-danger' : 'text-success' }}">
                                                {{ $invoice->delivery_date->format('Y-m-d') }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $statusColors = [
                                                    'مسودة' => 'secondary',
                                                    'جاري' => 'warning',
                                                    'جاهز' => 'info',
                                                    'منتهي' => 'success'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $statusColors[$invoice->status] ?? 'secondary' }}">
                                                {{ $invoice->status }}
                                            </span>
                                        </td>
                                        <td>
                                            @php
                                                $paymentColors = [
                                                    'غير مدفوع' => 'danger',
                                                    'مدفوع جزئياً' => 'warning',
                                                    'مدفوع كلياً' => 'success'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $paymentColors[$invoice->payment_status] ?? 'secondary' }}">
                                                {{ $invoice->payment_status }}
                                            </span>
                                        </td>
                                        <td>
    <div class="d-flex gap-2 justify-content-center">
        <a href="{{ route('detail-invoices.show', $invoice->id) }}" 
           class="btn btn-sm btn-outline-info px-2 py-1">
            <i class="bi bi-eye"></i>
        </a>
        
        <a href="{{ route('detail-invoices.edit', $invoice->id) }}" 
           class="btn btn-sm btn-outline-primary px-2 py-1">
            <i class="bi bi-pencil"></i>
        </a>
        
        <form action="{{ route('detail-invoices.destroy', $invoice->id) }}" 
              method="POST" 
              class="d-inline"
              onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </div>
</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <!-- تذييل الجدول مع الإجمالي -->
                                <tfoot>
                                    <tr class="table-active">
                                        <td colspan="4" class="text-end fw-bold">اجمالي القطع:</td>
                                        <td class="fw-bold text-primary">
                                               {{ number_format($totalClothesCount) }} قطعة
                                        </td>
                                        <td colspan="5"></td>
                                    </tr>
                                    
                                </tfoot>
                            </table>
                        </div>
                        
                        <!-- الترقيم المحسن -->
<div class="d-flex justify-content-between align-items-center mt-4 pagination-container flex-column flex-md-row gap-3">
    <div class="pagination-info">
        الصفحة <strong>{{ $invoices->currentPage() }}</strong> من <strong>{{ $invoices->lastPage() }}</strong> | 
        عرض <strong>{{ $invoices->firstItem() }}</strong> إلى <strong>{{ $invoices->lastItem() }}</strong> من <strong>{{ $invoices->total() }}</strong> نتيجة
    </div>
    
    <nav aria-label="Page navigation" class="d-flex justify-content-center">
        <ul class="pagination mb-0 flex-wrap justify-content-center">
            <!-- رابط الصفحة الأولى -->
            <li class="page-item {{ $invoices->onFirstPage() ? 'disabled' : '' }} d-none d-sm-block">
                <a class="page-link" href="{{ $invoices->url(1) }}" aria-label="First">
                    <span aria-hidden="true">&laquo;&laquo;</span>
                </a>
            </li>
            
            <!-- رابط الصفحة السابقة -->
            <li class="page-item {{ $invoices->onFirstPage() ? 'disabled' : '' }}">
                <a class="page-link" href="{{ $invoices->previousPageUrl() }}" aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
            
            <!-- أرقام الصفحات -->
            @php
                $start = max(1, $invoices->currentPage() - 1);
                $end = min($invoices->lastPage(), $invoices->currentPage() + 1);
            @endphp
            
            @if($start > 1)
                <li class="page-item">
                    <a class="page-link" href="{{ $invoices->url(1) }}">1</a>
                </li>
                @if($start > 2)
                    <li class="page-item disabled d-none d-sm-block">
                        <span class="page-link">...</span>
                    </li>
                @endif
            @endif
            
            @foreach ($invoices->getUrlRange($start, $end) as $page => $url)
                <li class="page-item {{ $page == $invoices->currentPage() ? 'active' : '' }}">
                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                </li>
            @endforeach
            
            @if($end < $invoices->lastPage())
                @if($end < $invoices->lastPage() - 1)
                    <li class="page-item disabled d-none d-sm-block">
                        <span class="page-link">...</span>
                    </li>
                @endif
                <li class="page-item">
                    <a class="page-link" href="{{ $invoices->url($invoices->lastPage()) }}">{{ $invoices->lastPage() }}</a>
                </li>
            @endif
            
            <!-- رابط الصفحة التالية -->
            <li class="page-item {{ $invoices->hasMorePages() ? '' : 'disabled' }}">
                <a class="page-link" href="{{ $invoices->nextPageUrl() }}" aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
            
            <!-- رابط الصفحة الأخيرة -->
            <li class="page-item {{ $invoices->currentPage() == $invoices->lastPage() ? 'disabled' : '' }} d-none d-sm-block">
                <a class="page-link" href="{{ $invoices->url($invoices->lastPage()) }}" aria-label="Last">
                    <span aria-hidden="true">&raquo;&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <div class="go-to-page d-flex flex-column align-items-center">
        <span class="text-muted mb-1">انتقل إلى:</span>
        <div class="go-to-page-controls">
            <input type="number" class="form-control form-control-sm" 
                   min="1" max="{{ $invoices->lastPage() }}" 
                   id="goToPage" placeholder="الصفحة">
            <button class="btn btn-sm btn-outline-primary" onclick="goToPage()">اذهب</button>
        </div>
    </div>
</div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-receipt display-1 text-muted"></i>
                            <h4 class="text-muted mt-3">لا توجد فواتير</h4>
                            <p class="text-muted">لم يتم إضافة أي فواتير حتى الآن</p>
                            <a href="{{ route('detail-invoices.create') }}" class="btn btn-primary mt-2">
                                <i class="bi bi-plus-circle me-1"></i> إضافة فاتورة جديدة
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // تعيين تاريخ اليوم كقيمة افتراضية لحقل "إلى تاريخ"
    const dateTo = document.getElementById('date_to');
    if (!dateTo.value) {
        dateTo.value = new Date().toISOString().split('T')[0];
    }
    
    // تعيين تاريخ قبل شهر كقيمة افتراضية لحقل "من تاريخ"
    const dateFrom = document.getElementById('date_from');
    if (!dateFrom.value) {
        const lastMonth = new Date();
        lastMonth.setMonth(lastMonth.getMonth() - 1);
        dateFrom.value = lastMonth.toISOString().split('T')[0];
    }
    
    // تحديث Pagination عند تغيير عدد العناصر
    document.getElementById('per_page').addEventListener('change', function() {
        this.form.submit();
    });
});

// دالة الانتقال إلى صفحة محددة
function goToPage() {
    const pageInput = document.getElementById('goToPage');
    const page = parseInt(pageInput.value);
    const lastPage = {{ $invoices->lastPage() }};
    
    if (page >= 1 && page <= lastPage) {
        const url = new URL(window.location.href);
        url.searchParams.set('page', page);
        window.location.href = url.toString();
    } else {
        alert('يرجى إدخال رقم صفحة صحيح بين 1 و ' + lastPage);
    }
}

// السماح بالضغط على Enter في حقل الانتقال للصفحة
document.getElementById('goToPage')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        goToPage();
    }
});
</script>

@endsection