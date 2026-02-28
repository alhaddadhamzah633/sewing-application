@extends('layouts.app')

@section('title', 'صرف المواد لإنتاج ثوب - ' . $orderItem->order_number)

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">
                            <i class="bi bi-scissors me-2"></i> صرف المواد لإنتاج ثوب
                        </h4>
                        <small class="text-light">
                            الطلب: <strong>{{ $orderItem->order_number }}</strong> | 
                            النوع: <strong>{{ $orderItem->detailType->name }}</strong> |
                            الكمية: <strong>{{ $orderItem->quantity }} ثوب</strong>
                        </small>
                    </div>
                    <a href="{{ route('detail-invoices.show', $orderItem->detail_invoice_id) }}" class="btn btn-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> رجوع
                    </a>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <strong>خطأ في البيانات:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- ملخص استهلاك القماش -->
                    <div class="card mb-4 border-info">
                        <div class="card-header bg-info text-dark">
                            <h5 class="mb-0"><i class="bi bi-rulers me-1"></i> استهلاك القماش المقدر</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="display-6 text-primary">{{ number_format($orderItem->length_cm ?? 0, 0) }} سم</div>
                                        <small class="text-muted">طول الثوب</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="display-6 text-success">{{ number_format($fabricConsumption, 2) }} متر</div>
                                        <small class="text-muted">الاستهلاك المقدر</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center p-3 bg-light rounded">
                                        <div class="display-6 text-warning">{{ number_format($fabricConsumption * 1.05, 2) }} متر</div>
                                        <small class="text-muted">مع هالك 5%</small>
                                    </div>
                                </div>
                            </div>
                            @if($lengthEncoding)
                                <div class="alert alert-info mt-3 mb-0">
                                    <i class="bi bi-info-circle me-1"></i>
                                    <strong>ملاحظة:</strong> تم حساب الاستهلاك من ترميز الأطوال: 
                                    {{ $lengthEncoding->from_length }} - {{ $lengthEncoding->to_length }} سم = 
                                    {{ $lengthEncoding->single_width_fabric_consumption }} متر
                                </div>
                            @endif
                        </div>
                    </div>

                    <form action="{{ route('production.material-issue.store', $orderItem->id) }}" method="POST" id="issueForm">
                        @csrf

                        <!-- اختيار القماش -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="bi bi-box-seam me-1"></i> اختيار القماش</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>الصنف</th>
                                                <th>المستودع</th>
                                                <th>اللون</th>
                                                <th class="text-center">الرصيد المتوفر</th>
                                                <th class="text-center">الاختيار</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($fabricBalances as $balance)
                                                <tr>
                                                    <td>
                                                        <strong>{{ $balance->item->name }}</strong>
                                                        @if($balance->item->group)
                                                            <br><small class="text-muted">{{ $balance->item->group->name }}</small>
                                                        @endif
                                                    </td>
                                                    <td>{{ $balance->warehouse->name }}</td>
                                                    <td>
                                                        @if($balance->item->color)
                                                            <span class="badge bg-{{ $balance->item->color === 'أبيض' ? 'light text-dark' : 'dark' }}">
                                                                {{ $balance->item->color }}
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center fw-bold">
                                                        <span class="badge bg-success">{{ number_format($balance->qty_on_hand, 2) }} متر</span>
                                                    </td>
                                                    <td class="text-center">
                                                        <div class="form-check">
                                                            <input class="form-check-input fabric-radio" type="radio" 
                                                                   name="fabric_balance_id" 
                                                                   id="fabric_{{ $balance->id }}" 
                                                                   value="{{ $balance->id }}"
                                                                   data-warehouse-id="{{ $balance->warehouse_id }}"
                                                                   data-roll-id="{{ $balance->roll_id ?? '' }}"
                                                                   {{ old('fabric_balance_id') == $balance->id ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="fabric_{{ $balance->id }}">
                                                                اختيار
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center text-danger py-3">
                                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                                        لا توجد أقمشة متاحة في المخزون
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">الكمية المراد صرفها (متر) <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="number" 
                                                   name="fabric_quantity" 
                                                   class="form-control" 
                                                   step="0.01" 
                                                   min="0.01" 
                                                   value="{{ old('fabric_quantity', number_format($fabricConsumption * 1.05, 2)) }}"
                                                   required>
                                            <span class="input-group-text">متر</span>
                                        </div>
                                        <small class="text-muted">تم احتساب هالك 5% تلقائيًا</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">رقم الرول (اختياري)</label>
                                        <input type="text" 
                                               name="fabric_roll_id" 
                                               class="form-control" 
                                               id="fabricRollId"
                                               placeholder="سيتم ملؤه تلقائيًا عند الاختيار">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- اختيار الإكسسوارات -->
                        <div class="card mb-4">
                            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="bi bi-stars me-1"></i> الإكسسوارات (اختياري)</h5>
                                <button type="button" class="btn btn-light btn-sm" onclick="addAccessoryRow()">
                                    <i class="bi bi-plus me-1"></i> إضافة إكسسوار
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="accessoriesTable">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>الإكسسوار</th>
                                                <th>الرصيد المتوفر</th>
                                                <th class="text-center">الكمية</th>
                                                <th class="text-center">الوحدة</th>
                                                <th class="text-center"></th>
                                            </tr>
                                        </thead>
                                        <tbody id="accessoriesContainer">
                                            <!-- سيتم إضافة الإكسسوارات هنا ديناميكيًا -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-1"></i>
                            <strong>تنبيه هام:</strong>
                            <ul class="mb-0 mt-2">
                                <li>سيتم خصم المواد من المخزون فور التأكيد</li>
                                <li>لا يمكن تعديل الكمية بعد الصرف (يمكن الإلغاء فقط)</li>
                                <li>تأكد من مطابقة لون ونوع القماش مع طلب العميل</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('detail-invoices.show', $orderItem->detail_invoice_id) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> رجوع
                            </a>
                            <button type="submit" class="btn btn-success btn-lg px-5" id="confirmBtn">
                                <i class="bi bi-check-circle me-1"></i> تأكيد صرف المواد
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let accessoryIndex = 0;
const accessoriesList = @json($accessoryBalances);

// إضافة سطر إكسسوار جديد
function addAccessoryRow(balanceId = null, quantity = 1) {
    const container = document.getElementById('accessoriesContainer');
    
    const row = document.createElement('tr');
    row.id = 'accessoryRow_' + accessoryIndex;
    row.innerHTML = `
        <td>
            <select name="accessories[${accessoryIndex}][balance_id]" class="form-select accessory-select" required>
                <option value="">اختر الإكسسوار</option>
                ${accessoriesList.map(acc => `
                    <option value="${acc.id}" 
                            ${balanceId == acc.id ? 'selected' : ''}
                            data-unit="${acc.item.unit_of_measure ?? 'قطعة'}"
                            data-warehouse-id="${acc.warehouse_id}">
                        ${acc.item.name} (${acc.item.group?.name ?? '-'}) - ${acc.warehouse.name}
                    </option>
                `).join('')}
            </select>
        </td>
        <td>
            <span class="available-badge badge bg-info text-dark">0.00</span>
        </td>
        <td>
            <input type="number" name="accessories[${accessoryIndex}][quantity]" 
                   class="form-control quantity-input text-center" 
                   step="1" min="1" value="${quantity}" required>
        </td>
        <td class="text-center">
            <span class="unit-badge badge bg-secondary">قطعة</span>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeAccessoryRow(${accessoryIndex})">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;
    
    container.appendChild(row);
    
    // تحديث الرصيد المتاح عند اختيار الإكسسوار
    const select = row.querySelector('.accessory-select');
    select.addEventListener('change', function() {
        updateAccessoryBalance(this, row);
    });
    
    accessoryIndex++;
}

// تحديث الرصيد المتاح للإكسسوار
function updateAccessoryBalance(selectElement, row) {
    const balanceId = selectElement.value;
    if (!balanceId) return;
    
    const accessory = accessoriesList.find(acc => acc.id == balanceId);
    if (accessory) {
        row.querySelector('.available-badge').textContent = accessory.qty_on_hand;
        row.querySelector('.unit-badge').textContent = accessory.item.unit_of_measure ?? 'قطعة';
        row.querySelector('[name="accessories[' + row.id.split('_')[1] + '][quantity]"]').max = accessory.qty_on_hand;
    }
}

// تحديث حقل رقم الرول عند اختيار القماش
document.querySelectorAll('.fabric-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        if (this.checked) {
            document.getElementById('fabricRollId').value = this.getAttribute('data-roll-id');
            document.querySelector('[name="fabric_warehouse_id"]').value = this.getAttribute('data-warehouse-id');
        }
    });
});

// تأكيد قبل الإرسال
document.getElementById('issueForm').addEventListener('submit', function(e) {
    const fabricSelected = document.querySelector('input[name="fabric_balance_id"]:checked');
    if (!fabricSelected) {
        e.preventDefault();
        alert('يرجى اختيار القماش أولاً');
        return;
    }
    
    if (!confirm('هل أنت متأكد من صرف المواد؟ سيتم الخصم الفوري من المخزون.')) {
        e.preventDefault();
    }
});

// إضافة إكسسوار افتراضي عند التحميل (زرار للثوب)
// addAccessoryRow(null, 4); // 4 أزرار لكل ثوب
</script>
@endpush
@endsection