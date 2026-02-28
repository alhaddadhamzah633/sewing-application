@extends('layouts.app')

@section('content')
<div class="container-fluid">
    {{-- خطوات العمل والعمليات السريعة --}}
    <div class="card border-primary mb-4">
        <div class="card-header bg-light">
            <h6 class="mb-0"><i class="bi bi-diagram-3 me-1"></i> خطوات العمل</h6>
        </div>
        <div class="card-body">
            <div class="row align-items-center text-center">
                <div class="col">
                    <span class="badge bg-{{ $totalOrders > 0 ? 'secondary' : 'light text-dark' }}">1</span>
                    <small class="d-block">الطلبات</small>
                    <small class="text-muted">{{ $completedOrders }}/{{ $totalOrders }} منتهي</small>
                </div>
                <div class="col-auto"><i class="bi bi-arrow-left text-muted"></i></div>
                <div class="col">
                    @if($canIssueStock)
                        <a href="{{ route('sales.stock-issue.create', $invoice->id) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-box-seam me-1"></i> صرف المنتجات
                        </a>
                    @elseif($isIssued)
                        <span class="badge bg-success">تم الصرف</span>
                    @else
                        <span class="badge bg-{{ $allOrdersCompleted ? 'warning' : 'light text-dark' }}">2</span>
                        <small class="d-block">صرف المنتجات</small>
                        @if(!$allOrdersCompleted)
                            <small class="text-muted">أكمل الطلبات أولاً</small>
                        @endif
                    @endif
                </div>
                <div class="col-auto"><i class="bi bi-arrow-left text-muted"></i></div>
                <div class="col">
                    @if($canTransferAccounting)
                        <form method="POST" action="{{ route('detail-invoices.transfer-accounting', $invoice->id) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('تحويل الفاتورة محاسبياً (قيد إيراد + قيد تكلفة)؟');">
                                <i class="bi bi-journal-check me-1"></i> تحويل محاسبي
                            </button>
                        </form>
                    @elseif($isTransferred)
                        <span class="badge bg-success">تم التحويل</span>
                    @else
                        <span class="badge bg-light text-dark">3</span>
                        <small class="d-block">تحويل محاسبي</small>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card table-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">تفاصيل الفاتورة #{{ $invoice->invoice_number }}</h5>
                    <div class="btn-group">
                        @if(!$isTransferred)
                        <a href="{{ route('detail-invoices.edit', $invoice->id) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-pencil me-1"></i> تعديل
                        </a>
                        @endif
                        <a href="{{ route('detail-invoices.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-right me-1"></i> رجوع
                        </a>
                        
                        <a href="{{ route('prints.measurements.pdf', $invoice->id) }}" target="_blank"
                           class="btn btn-outline-dark">
                            <i class="bi bi-file-earmark-text"></i> عرض فاتورة المقاسات
                        </a>
                        <a href="{{ route('prints.detail-invoice.pdf', $invoice->id) }}" target="_blank"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-printer"></i> طباعة الفاتورة (PDF)
                        </a>
                        @php
                            $sales = \App\Models\SalesInvoice::where('detail_invoice_id', $invoice->id)->first();
                        @endphp

                        @if(!$sales)
                            <form method="POST" action="{{ route('detail-invoices.generate-sales-invoice', $invoice->id) }}" class="d-inline">
                                @csrf
                                <button class="btn btn-primary" onclick="return confirm('توليد فاتورة بيع (مسودة) من فاتورة المقاسات؟');">
                                    توليد فاتورة بيع
                                </button>
                            </form>
                        @else
                            <a class="btn btn-success" href="{{ route('sales-invoices.show', $sales->id) }}">
                                فتح فاتورة البيع
                            </a>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">رقم الفاتورة:</th>
                                    <td><strong>#{{ $invoice->invoice_number }}</strong></td>
                                </tr>
                                <tr>
                                    <th>تاريخ الفاتورة:</th>
                                    <td>{{ $invoice->date->format('Y-m-d') }}</td>
                                </tr>
                                <tr>
                                    <th>نوع الخياطة:</th>
                                    <td>{{ $invoice->sewing_type }}</td>
                                </tr>
                                <tr>
                                    <th>عدد القطع:</th>
                                    <td>{{ $invoice->clothes_count }}</td>
                                </tr>
                                <tr>
                                    <th>منقول:</th>
                                    <td>
                                        <span class="badge {{ $invoice->transferred ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $invoice->transferred ? 'نعم' : 'لا' }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="40%">العميل:</th>
                                    <td>{{ $invoice->customer->name ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>تاريخ التسليم:</th>
                                    <td>{{ $invoice->delivery_date->format('Y-m-d') }}</td>
                                </tr>
                                <tr>
                                    <th>تاريخ الخياطة:</th>
                                    <td>{{ $invoice->sewing_date ? $invoice->sewing_date->format('Y-m-d') : 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>الحالة:</th>
                                    <td>
                                        <span class="badge 
                                            @if($invoice->status == 'مكتمل') bg-success
                                            @elseif($invoice->status == 'قيد التنفيذ') bg-warning
                                            @elseif($invoice->status == 'ملغى') bg-danger
                                            @else bg-secondary @endif">
                                            {{ $invoice->status }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>حالة الدفع:</th>
                                    <td>
                                        <span class="badge 
                                            @if($invoice->payment_status == 'مدفوع بالكامل') bg-success
                                            @elseif($invoice->payment_status == 'مدفوع جزئياً') bg-warning
                                            @else bg-danger @endif">
                                            {{ $invoice->payment_status }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($invoice->payments->count() > 0)
                    <div class="mt-4">
                        <h6>المدفوعات</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>تاريخ الدفع</th>
                                        <th>المبلغ</th>
                                        <th>طريقة الدفع</th>
                                        <th>الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($invoice->payments as $payment)
                                    <tr>
                                        <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                                        <td>{{ number_format($payment->paid_amount, 2) }} ر.س</td>
                                        <td>{{ $payment->payment_method }}</td>
                                        <td>
                                            <span class="badge 
                                                @if($payment->status == 'مكتمل') bg-success
                                                @elseif($payment->status == 'ملغى') bg-danger
                                                @else bg-warning @endif">
                                                {{ $payment->status }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card table-card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">ملخص المالية</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>إجمالي الفاتورة:</span>
                        <strong>{{ number_format($invoice->total_amount, 2) }} ر.س</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>المبلغ المدفوع:</span>
                        <strong class="text-success">{{ number_format($invoice->paid_amount, 2) }} ر.س</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>المبلغ المتبقي:</span>
                        <strong class="text-danger">{{ number_format($invoice->remaining_amount, 2) }} ر.س</strong>
                    </div>
                    <div class="progress mb-3" style="height: 10px;">
                        @php
                            $percentage = $invoice->total_amount > 0 ? ($invoice->paid_amount / $invoice->total_amount) * 100 : 0;
                        @endphp
                        <div class="progress-bar bg-success" role="progressbar" 
                             style="width: {{ $percentage }}%" 
                             aria-valuenow="{{ $percentage }}" 
                             aria-valuemin="0" 
                             aria-valuemax="100">
                        </div>
                    </div>
                    <div class="text-center">
                        <span class="badge {{ $invoice->is_fully_paid ? 'bg-success' : 'bg-warning' }}">
                            {{ $invoice->is_fully_paid ? 'مدفوع بالكامل' : 'مدفوع جزئياً' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-12">
            <div class="card table-card mb-4">
                <div class="card-header">
                    <h6 class="mb-0">الملاحظات</h6>
                </div>
                <div class="card-body">
                    @if(!empty($invoice->note))
                        <div style="white-space: pre-wrap">{{ $invoice->note }}</div>
                    @else
                        <span class="text-muted">لا توجد ملاحظات</span>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-12">
            <h4 class="mb-3">إدارة الطلبات</h4>

            <div class="d-flex justify-content-end mb-3">
                <a href="{{ route('order-items.create', ['invoice_id' => $invoice->id]) }}" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> إضافة طلب
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-header-custom">
                        <tr>
                            <th>#</th>
                            <th>الصنف</th>
                            <th>الكمية</th>
                            <th>السعر</th>
                            <th>الإجمالي</th>
                            <th>الخدمة</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoice->orderItems as $index => $order)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $order->item?->name ?? 'غير محدد' }}</td>
                                <td>{{ $order->quantity }}</td>
                                <td>{{ number_format($order->price, 2) }}</td>
                                <td>{{ number_format($order->total, 2) }}</td>
                                <td>{{ $order->service_type ? $order->service_type . ' (' . number_format($order->service_price, 2) . ')' : '-' }}</td>
                                <td>
                                    @php
                                        $st = $order->order_status;
                                        $badge = $st === \App\Models\OrderItem::STATUS_COMPLETED ? 'success' : ($st === 'مرحلة القص' ? 'warning' : ($st === 'مرحلة الخياطة' ? 'info' : 'secondary'));
                                    @endphp
                                    <span class="badge bg-{{ $badge }}">{{ $order->order_status }}</span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <!-- زر صرف المواد (يظهر فقط في حالة "مرحلة القص" وبدون صرف) -->
                                        @if($order->order_status === 'مرحلة القص' && !$order->materials_issued)
                                            <a href="{{ route('production.material-issue.create', $order->id) }}" 
                                               class="btn btn-primary btn-sm w-100" title="صرف المواد">
                                                <i class="bi bi-box-arrow-left me-1"></i> صرف المواد
                                            </a>
                                        @endif
                                        @if($order->order_status === \App\Models\OrderItem::STATUS_COMPLETED && $order->item_id && auth()->user()->hasPermission('inventory_transactions.create'))
                                            <a href="{{ route('production.receipt.create', $order->id) }}" class="btn btn-success btn-sm w-100" title="استلام منتج نهائي للمخزون">
                                                <i class="bi bi-box-arrow-in-down me-1"></i> استلام منتج
                                            </a>
                                        @endif
                                        @if($order->materials_issued)
                                            <!-- حالة تم الصرف -->
                                            <span class="badge bg-success w-100 py-2">
                                                <i class="bi bi-check-circle me-1"></i> تم صرف المواد
                                            </span>
                                            <form action="{{ route('production.material-issue.cancel', $order->id) }}" 
                                                  method="POST" class="w-100">
                                                @csrf
                                                <button type="submit" 
                                                        class="btn btn-warning btn-sm w-100 mt-1"
                                                        onclick="return confirm('هل أنت متأكد من إلغاء صرف المواد؟ سيتم إعادة الكمية للمخزون.')">
                                                    <i class="bi bi-arrow-counterclockwise me-1"></i> إلغاء الصرف
                                                </button>
                                            </form>
                                        @endif

                                        <!-- الأزرار الأساسية (تظهر دائمًا) -->
                                        <div class="btn-group btn-group-sm mt-1" role="group">
                                            <a href="{{ route('order-items.show', $order->id) }}" 
                                               class="btn btn-outline-info" title="عرض">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('order-items.edit', $order->id) }}" 
                                               class="btn btn-outline-primary" title="تعديل">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form action="{{ route('order-items.destroy', $order->id) }}" 
                                                  method="POST" 
                                                  class="d-inline"
                                                  onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" title="حذف">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">لا توجد طلبات مرتبطة بهذه الفاتورة</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- ==== قسم المدفوعات (بدون مودال) ==== --}}
        @php
            $paymentMethods = \App\Models\PaymentMethod::all();
        @endphp

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <div class="col-12">
            <div class="card table-card mb-4" id="invoice-payments-card" data-invoice-id="{{ $invoice->id }}">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">مدفوعات الفاتورة</h6>
                    <span class="badge {{ $invoice->payment_status === 'مدفوع كلياً' ? 'bg-success' : ($invoice->payment_status === 'مدفوع جزئياً' ? 'bg-warning' : 'bg-danger') }}">
                        {{ $invoice->payment_status }}
                    </span>
                </div>

                <div class="card-body">
                    {{-- نموذج إضافة دفعة (داخل الصفحة) --}}
                    <form id="paymentCreateForm" class="row g-3 align-items-end">
                        <input type="hidden" name="detail_invoice_id" value="{{ $invoice->id }}">

                        <div class="col-md-3">
                            <label class="form-label fw-bold">طريقة الدفع <span class="text-danger">*</span></label>
                            <select name="payment_method_id" class="form-select" required>
                                <option value="">-- اختر --</option>
                                @foreach($paymentMethods as $m)
                                    <option value="{{ $m->id }}">{{ $m->name_ar }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">المبلغ المدفوع (ر.س) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" name="paid_amount" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">تاريخ الدفع <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label fw-bold">ملاحظات</label>
                            <input type="text" name="notes" class="form-control" placeholder="اختياري">
                        </div>

                        <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-1"></i> إضافة دفعة
                            </button>

                            <a href="{{ route('detail-invoices.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-list-ul me-1"></i> كل الفواتير
                            </a>
                        </div>
                    </form>

                    <hr class="my-4">

                    {{-- ملخص سريعة تتحدّث بدون ريفرش --}}
                    <div class="row text-center mb-3" id="payments-summary-row">
                        <div class="col-md-3">
                            <small>إجمالي الفاتورة</small>
                            <div class="fw-bold" id="sum-final-total">{{ number_format($invoice->total_amount, 2) }} ر.س</div>
                        </div>
                        <div class="col-md-3">
                            <small>المدفوع</small>
                            <div class="fw-bold text-success" id="sum-paid">{{ number_format($invoice->paid_amount, 2) }} ر.س</div>
                        </div>
                        <div class="col-md-3">
                            <small>المتبقي</small>
                            <div class="fw-bold text-danger" id="sum-remaining">{{ number_format($invoice->remaining_amount, 2) }} ر.س</div>
                        </div>
                        <div class="col-md-3">
                            <small>نسبة السداد</small>
                            @php
                                $percent = $invoice->total_amount > 0 ? ($invoice->paid_amount / $invoice->total_amount) * 100 : 0;
                            @endphp
                            <div class="progress" style="height:10px">
                                <div class="progress-bar" id="pay-progress" role="progressbar" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    </div>

                    {{-- جدول المدفوعات (يتعبّى AJAX) --}}
                    <div class="table-responsive">
                        <table class="table table-sm table-striped align-middle" id="payments-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>رقم الدفعة</th>
                                    <th>التاريخ</th>
                                    <th>المبلغ</th>
                                    <th>الطريقة</th>
                                    <th>الحالة</th>
                                    <th>ملاحظات</th>
                                    <th class="text-center">إجراءات</th>
                                </tr>
                            </thead>
                            <tbody><!-- سيتم الحقن هنا --></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
  const token   = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
  const card    = document.getElementById('invoice-payments-card');
  const invoiceId = card?.dataset.invoiceId;

  const routes = {
    list:   @json(route('detail-invoices.payments.index',   ['invoice' => $invoice->id])),
    store:  @json(route('detail-invoices.payments.store',   ['invoice' => $invoice->id])),
    update: (paymentId) => @json(route('detail-invoices.payments.update',  ['invoice' => $invoice->id, 'payment' => 0])).replace('/0', `/${paymentId}`),
    cancel: (paymentId) => @json(route('detail-invoices.payments.cancel',  ['invoice' => $invoice->id, 'payment' => 0])).replace('/0', `/${paymentId}`),
    destroy:(paymentId) => @json(route('detail-invoices.payments.destroy', ['invoice' => $invoice->id, 'payment' => 0])).replace('/0', `/${paymentId}`)
  };

  const tbody   = document.querySelector('#payments-table tbody');
  const form    = document.getElementById('paymentCreateForm');

  // عناصر الملخص
  const elFinal = document.getElementById('sum-final-total');
  const elPaid  = document.getElementById('sum-paid');
  const elRem   = document.getElementById('sum-remaining');
  const elProg  = document.getElementById('pay-progress');

  function fmt(n) {
    const v = parseFloat(n || 0);
    return v.toLocaleString('ar-EG', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ر.س';
  }

  function statusBadge(s) {
    if (s === 'مكتمل') return '<span class="badge bg-success">مكتمل</span>';
    if (s === 'ملغى')  return '<span class="badge bg-danger">ملغى</span>';
    return '<span class="badge bg-warning">معلق</span>';
  }

  function btn(text, cls, onclick, title='') {
    return `<button class="btn btn-sm ${cls}" onclick="${onclick}" title="${title}">${text}</button>`;
  }

  function rowHTML(p, idx) {
    return `
      <tr data-id="${p.id}">
        <td>${idx}</td>
        <td>${p.payment_number || '-'}</td>
        <td>${p.payment_date || '-'}</td>
        <td class="fw-bold">${fmt(p.paid_amount)}</td>
        <td>${p.payment_method?.name || '-'}</td>
        <td>${statusBadge(p.status)}</td>
        <td>${p.notes ? p.notes : '-'}</td>
        <td class="text-center d-flex gap-1 justify-content-center">
          ${p.status !== 'ملغى'
              ? btn('<i class="bi bi-slash-circle"></i>', 'btn-outline-warning', `cancelPay(${p.id})`, 'إلغاء')
              : ''
          }
          ${btn('<i class="bi bi-trash"></i>', 'btn-outline-danger', `deletePay(${p.id})`, 'حذف')}
        </td>
      </tr>`;
  }

  function refreshSummary(totals) {
    if (!totals) return;
    elFinal.textContent = fmt(totals.final_total ?? 0);
    elPaid.textContent  = fmt(totals.total_paid ?? 0);
    elRem.textContent   = fmt(totals.remaining_amount ?? 0);

    const pct = (totals.final_total > 0)
      ? (totals.total_paid / totals.final_total) * 100
      : 0;
    elProg.style.width = `${pct}%`;
  }

  async function loadPayments() {
    tbody.innerHTML = `<tr><td colspan="8" class="text-center text-muted">تحميل...</td></tr>`;
    try {
      const res = await fetch(routes.list, { headers: { 'Accept': 'application/json' } });
      const j = await res.json();
      if (!j.success) throw new Error('fail');
      const payments = j.data.payments || [];
      tbody.innerHTML = payments.length
        ? payments.map((p, i) => rowHTML(p, i + 1)).join('')
        : `<tr><td colspan="8" class="text-center text-muted">لا توجد مدفوعات</td></tr>`;
      refreshSummary(j.data.invoice_totals);
    } catch(e) {
      tbody.innerHTML = `<tr><td colspan="8" class="text-center text-danger">فشل تحميل المدفوعات</td></tr>`;
    }
  }

  // إضافة دفعة (بدون مودال)
  form?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const fd = new FormData(form);
    const btn = form.querySelector('button[type="submit"]');
    const old = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> جاري الحفظ...';

    try {
      const res = await fetch(routes.store, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
        body: fd
      });
      const j = await res.json();
      if (!j.success) throw j;

      // إعادة ضبط النموذج (ما عدا التاريخ)
      form.querySelector('[name="paid_amount"]').value = '';
      form.querySelector('[name="notes"]').value = '';

      // إعادة التحميل بدون ريفرش
      await loadPayments();
      toast('تم تسجيل الدفعة بنجاح', true);
    } catch (err) {
      const msg = err?.message || err?.errors ? 'تحقق من البيانات' : 'خطأ غير متوقع';
      toast('فشل إضافة الدفعة: ' + (err?.message || msg), false);
    } finally {
      btn.disabled = false;
      btn.innerHTML = old;
    }
  });

  // إلغاء دفعة (AJAX)
  window.cancelPay = async function(id) {
    if (!confirm('تأكيد إلغاء هذه الدفعة؟')) return;
    try {
      const res = await fetch(routes.cancel(id), {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
      });
      const j = await res.json();
      if (!j.success) throw j;
      await loadPayments();
      toast('تم إلغاء الدفعة', true);
    } catch (e) {
      toast('تعذر إلغاء الدفعة', false);
    }
  };

  // حذف دفعة (AJAX)
  window.deletePay = async function(id) {
    if (!confirm('تأكيد حذف هذه الدفعة؟')) return;
    try {
      const res = await fetch(routes.destroy(id), {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
      });
      const j = await res.json();
      if (!j.success) throw j;
      await loadPayments();
      toast('تم حذف الدفعة', true);
    } catch (e) {
      toast('تعذر حذف الدفعة', false);
    }
  };

  // إشعار بسيط أعلى الكرت
  function toast(text, ok) {
    const host = card;
    const el = document.createElement('div');
    el.className = `alert ${ok ? 'alert-success' : 'alert-danger'} alert-dismissible fade show mt-3`;
    el.innerHTML = `${text}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`;
    host.insertBefore(el, host.firstChild);
    setTimeout(() => el.remove(), 4000);
  }

  // تحميل أولي
  document.addEventListener('DOMContentLoaded', loadPayments);
})();
// يطبع تلقائياً إذا وُجد ?print=1
if (new URLSearchParams(location.search).has('print')) {
  window.addEventListener('load', () => window.print());
}
</script>

<style>
.table-header-custom {
    background-color: #f8f9fa;
    font-weight: bold;
}
</style>
@endsection