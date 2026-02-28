@extends('layouts.app')

@section('title', 'تحويل مخزون جديد')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-arrow-left-right me-2"></i> تحويل مخزون جديد
                    </h4>
                    <a href="{{ route('stock-transfers.index') }}" class="btn btn-light btn-sm">
                        <i class="bi bi-arrow-left me-1"></i> رجوع للقائمة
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

                    <form action="{{ route('stock-transfers.store') }}" method="POST" id="transferForm">
                        @csrf

                        <!-- معلومات التحويل الأساسية -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0"><i class="bi bi-info-circle me-1"></i> معلومات التحويل</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-box-arrow-left me-1"></i> المستودع المصدر <span class="text-danger">*</span>
                                        </label>
                                        <select name="from_warehouse_id" class="form-select @error('from_warehouse_id') is-invalid @enderror" 
                                                id="fromWarehouse" required>
                                            <option value="">اختر المستودع المصدر</option>
                                            @foreach($warehouses as $warehouse)
                                                <option value="{{ $warehouse->id }}" {{ old('from_warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                                    {{ $warehouse->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('from_warehouse_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-box-arrow-right me-1"></i> المستودع الهدف <span class="text-danger">*</span>
                                        </label>
                                        <select name="to_warehouse_id" class="form-select @error('to_warehouse_id') is-invalid @enderror" 
                                                id="toWarehouse" required>
                                            <option value="">اختر المستودع الهدف</option>
                                            @foreach($warehouses as $warehouse)
                                                <option value="{{ $warehouse->id }}" {{ old('to_warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                                    {{ $warehouse->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('to_warehouse_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-calendar-date me-1"></i> تاريخ التحويل <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" 
                                               name="transfer_date" 
                                               class="form-control @error('transfer_date') is-invalid @enderror" 
                                               value="{{ old('transfer_date', date('Y-m-d')) }}" 
                                               required>
                                        @error('transfer_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- تفاصيل الأصناف -->
                        <div class="card mb-4">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0"><i class="bi bi-list-ul me-1"></i> تفاصيل الأصناف</h5>
                                <button type="button" class="btn btn-success btn-sm" onclick="addItemRow()">
                                    <i class="bi bi-plus me-1"></i> إضافة صنف
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="itemsTable">
                                        <thead class="table-dark">
                                            <tr>
                                                <th style="width: 45%;">الصنف</th>
                                                <th style="width: 15%;">الكمية</th>
                                                <th style="width: 15%;">الرصيد المتاح</th>
                                                <th style="width: 15%;">متوسط التكلفة</th>
                                                <th style="width: 10%;">الإجمالي</th>
                                                <th style="width: 5%;"></th>
                                            </tr>
                                        </thead>
                                        <tbody id="itemsContainer">
                                            <!-- سيتم إضافة الأصناف هنا ديناميكيًا -->
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <th colspan="4" class="text-end">المجموع:</th>
                                                <th>
                                                    <span id="totalDisplay">0.00</span> ريال
                                                </th>
                                                <th></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-1"></i>
                            <strong>ملاحظات:</strong>
                            <ul class="mb-0 mt-2">
                                <li>سيتم خصم الكمية من المستودع المصدر وإضافتها للمستودع الهدف</li>
                                <li>سيتم استخدام متوسط التكلفة الحالي لكل صنف</li>
                                <li>لا يمكن تحويل كمية أكبر من الرصيد المتاح</li>
                            </ul>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('stock-transfers.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> رجوع للقائمة
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i> تنفيذ التحويل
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
const itemsList = @json($items);
const warehouses = @json($warehouses);
let itemIndex = 0;

// إضافة سطر صنف جديد
function addItemRow() {
    const fromWarehouseId = $('#fromWarehouse').val();
    if (!fromWarehouseId) {
        alert('يرجى اختيار المستودع المصدر أولاً');
        return;
    }

    const container = document.getElementById('itemsContainer');
    
    const row = document.createElement('tr');
    row.id = 'itemRow_' + itemIndex;
    row.innerHTML = `
        <td>
            <select name="items[${itemIndex}][item_id]" class="form-select item-select" required onchange="updateItemBalance(this)">
                <option value="">اختر الصنف</option>
                ${itemsList.map(item => `
                    <option value="${item.id}" data-group="${item.group?.name || ''}">
                        ${item.name} ${item.group ? '(' + item.group.name + ')' : ''}
                    </option>
                `).join('')}
            </select>
            <input type="hidden" name="from_warehouse_name" id="fromWarehouseName" value="">
            <input type="hidden" name="to_warehouse_name" id="toWarehouseName" value="">
        </td>
        <td>
            <input type="number" name="items[${itemIndex}][quantity]" class="form-control quantity-input text-center" 
                   step="0.001" min="0.001" placeholder="0.000" required oninput="calculateRowTotal(this)">
        </td>
        <td>
            <span class="available-balance badge bg-info text-dark">0.00</span>
        </td>
        <td>
            <span class="avg-cost badge bg-secondary">0.00</span>
        </td>
        <td>
            <input type="text" class="form-control total-display text-center bg-light" readonly value="0.00">
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItemRow(${itemIndex})">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;
    
    container.appendChild(row);
    itemIndex++;
}

// تحديث الرصيد المتاح ومتوسط التكلفة
function updateItemBalance(selectElement) {
    const row = selectElement.closest('tr');
    const itemId = selectElement.value;
    const fromWarehouseId = $('#fromWarehouse').val();
    
    if (itemId && fromWarehouseId) {
        // هنا يمكنك عمل AJAX call للحصول على الرصيد المتاح ومتوسط التكلفة
        // لتبسيط المثال، سنستخدم قيم افتراضية
        const availableBalance = row.querySelector('.available-balance');
        const avgCost = row.querySelector('.avg-cost');
        
        availableBalance.textContent = '100.00'; // سيتم استبدالها بقيمة حقيقية من قاعدة البيانات
        avgCost.textContent = '50.00'; // سيتم استبدالها بقيمة حقيقية من قاعدة البيانات
    }
}

// حساب إجمالي الصف
function calculateRowTotal(inputElement) {
    const row = inputElement.closest('tr');
    const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
    const avgCostText = row.querySelector('.avg-cost').textContent;
    const avgCost = parseFloat(avgCostText) || 0;
    const total = (quantity * avgCost).toFixed(2);
    
    row.querySelector('.total-display').value = total;
    calculateTotal();
}

// حساب الإجمالي
function calculateTotal() {
    let total = 0;
    
    document.querySelectorAll('.total-display').forEach(element => {
        total += parseFloat(element.value) || 0;
    });
    
    document.getElementById('totalDisplay').textContent = total.toFixed(2);
}

// حذف سطر الصنف
function removeItemRow(index) {
    const row = document.getElementById('itemRow_' + index);
    if (row) {
        row.remove();
        calculateTotal();
    }
}

// تحديث أسماء المستودعات المخفية
$('#fromWarehouse, #toWarehouse').on('change', function() {
    const fromWarehouseId = $('#fromWarehouse').val();
    const toWarehouseId = $('#toWarehouse').val();
    
    const fromWarehouse = warehouses.find(w => w.id == fromWarehouseId);
    const toWarehouse = warehouses.find(w => w.id == toWarehouseId);
    
    $('#fromWarehouseName').val(fromWarehouse ? fromWarehouse.name : '');
    $('#toWarehouseName').val(toWarehouse ? toWarehouse.name : '');
});

// منع إرسال النموذج بدون أصناف
document.getElementById('transferForm').addEventListener('submit', function(e) {
    const itemRows = document.querySelectorAll('#itemsContainer tr');
    if (itemRows.length === 0) {
        e.preventDefault();
        alert('يرجى إضافة الأقل صنف واحد.');
        return;
    }
});

// إضافة صنف افتراضي عند التحميل
window.addEventListener('load', function() {
    // لن نضيف صنف افتراضي تلقائيًا، المستخدم سيختار المستودع أولاً
});
</script>
@endpush
@endsection