@extends('layouts.app')

@section('title', 'تعديل فاتورة الشراء')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-pencil-square me-2"></i> تعديل فاتورة الشراء: {{ $purchaseInvoice->invoice_number }}
                    </h4>
                    <a href="{{ route('purchase-invoices.show', $purchaseInvoice->id) }}" class="btn btn-info btn-sm">
                        <i class="bi bi-eye me-1"></i> عرض التفاصيل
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

                    <form action="{{ route('purchase-invoices.update', $purchaseInvoice->id) }}" method="POST" id="purchaseInvoiceForm">
                        @csrf
                        @method('PUT')

                        <!-- معلومات الفاتورة الأساسية -->
                        <div class="card mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0"><i class="bi bi-file-earmark-text me-1"></i> معلومات الفاتورة</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-shop me-1"></i> المورد <span class="text-danger">*</span>
                                        </label>
                                        <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                                            <option value="">اختر المورد</option>
                                            @foreach($suppliers as $supplier)
                                                <option value="{{ $supplier->id }}" 
                                                        {{ old('supplier_id', $purchaseInvoice->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                                    {{ $supplier->name }} - {{ $supplier->phone ?? '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('supplier_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-hash me-1"></i> رقم الفاتورة <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               name="invoice_number" 
                                               class="form-control @error('invoice_number') is-invalid @enderror" 
                                               value="{{ old('invoice_number', $purchaseInvoice->invoice_number) }}" 
                                               placeholder="INV-2026-001" 
                                               required>
                                        @error('invoice_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-calendar-date me-1"></i> تاريخ الفاتورة <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" 
                                               name="invoice_date" 
                                               class="form-control @error('invoice_date') is-invalid @enderror" 
                                               value="{{ old('invoice_date', $purchaseInvoice->invoice_date->format('Y-m-d')) }}" 
                                               required>
                                        @error('invoice_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-building me-1"></i> المستودع <span class="text-danger">*</span>
                                        </label>
                                        <select name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required>
                                            <option value="">اختر المستودع</option>
                                            @foreach($warehouses as $warehouse)
                                                <option value="{{ $warehouse->id }}" 
                                                        {{ old('warehouse_id', $purchaseInvoice->warehouse_id) == $warehouse->id ? 'selected' : '' }}>
                                                    {{ $warehouse->name }} {{ $warehouse->is_default ? '(افتراضي)' : '' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('warehouse_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-chat-left-text me-1"></i> ملاحظات
                                        </label>
                                        <textarea name="notes" class="form-control" rows="2" placeholder="ملاحظات إضافية">{{ old('notes', $purchaseInvoice->notes) }}</textarea>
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
                                                <th style="width: 40%;">الصنف</th>
                                                <th style="width: 15%;">الكمية</th>
                                                <th style="width: 15%;">سعر الوحدة</th>
                                                <th style="width: 15%;">الإجمالي</th>
                                                <th style="width: 10%;">الوحدة</th>
                                                <th style="width: 5%;"></th>
                                            </tr>
                                        </thead>
                                        <tbody id="itemsContainer">
                                            <!-- سيتم ملء الأصناف الموجودة هنا -->
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <th colspan="3" class="text-end">المجموع:</th>
                                                <th>
                                                    <span id="subtotalDisplay">0.00</span> ريال
                                                    <input type="hidden" name="subtotal" id="subtotalInput" value="0">
                                                </th>
                                                <th colspan="2"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- الإجماليات -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="alert alert-warning">
                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                            <strong>تنبيه:</strong>
                                            <ul class="mb-0 mt-2">
                                                <li>يمكنك تعديل الفاتورة لأنها في حالة "مسودة"</li>
                                                <li>بعد الاعتماد والاستلام، لن يمكن التعديل</li>
                                                <li>سيتم حذف الأصناف القديمة واستبدالها بالجديدة</li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="card border-warning">
                                            <div class="card-header bg-warning text-dark">
                                                <h6 class="mb-0"><i class="bi bi-calculator me-1"></i> الإجماليات</h6>
                                            </div>
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>المجموع الفرعي:</span>
                                                    <strong id="subtotalFinal">0.00 ريال</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>الخصم:</span>
                                                    <strong>0.00 ريال</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>الضريبة:</span>
                                                    <strong>0.00 ريال</strong>
                                                </div>
                                                <hr>
                                                <div class="d-flex justify-content-between">
                                                    <span><strong>الإجمالي النهائي:</strong></span>
                                                    <strong class="text-danger fs-4" id="totalFinal">0.00 ريال</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('purchase-invoices.show', $purchaseInvoice->id) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> رجوع للتفاصيل
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-check-circle me-1"></i> تحديث الفاتورة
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
let itemIndex = 0;

// إضافة سطر صنف جديد
function addItemRow(itemId = null, quantity = 1, unitPrice = 0) {
    const container = document.getElementById('itemsContainer');
    
    const row = document.createElement('tr');
    row.id = 'itemRow_' + itemIndex;
    row.innerHTML = `
        <td>
            <select name="items[${itemIndex}][item_id]" class="form-select item-select" required onchange="updateItemDetails(this)">
                <option value="">اختر الصنف</option>
                ${itemsList.map(item => `
                    <option value="${item.id}" 
                            ${itemId == item.id ? 'selected' : ''}
                            data-unit="${item.unit_of_measure || 'قطعة'}"
                            data-group="${item.group?.name || ''}">
                        ${item.name} ${item.group ? '(' + item.group.name + ')' : ''}
                    </option>
                `).join('')}
            </select>
        </td>
        <td>
            <input type="number" name="items[${itemIndex}][quantity]" class="form-control quantity-input text-center" 
                   step="0.001" min="0.001" value="${quantity}" placeholder="0.000" required oninput="calculateRowTotal(this)">
        </td>
        <td>
            <input type="number" name="items[${itemIndex}][unit_price]" class="form-control unit-price-input text-center" 
                   step="0.01" min="0.01" value="${unitPrice}" placeholder="0.00" required oninput="calculateRowTotal(this)">
        </td>
        <td>
            <input type="text" class="form-control total-display text-center bg-light" readonly value="${(quantity * unitPrice).toFixed(2)}">
        </td>
        <td>
            <span class="unit-display badge bg-secondary">قطعة</span>
        </td>
        <td>
            <button type="button" class="btn btn-danger btn-sm" onclick="removeItemRow(${itemIndex})">
                <i class="bi bi-trash"></i>
            </button>
        </td>
    `;
    
    container.appendChild(row);
    
    // تحديث وحدة القياس للصنف المحدد
    if (itemId) {
        const select = row.querySelector('.item-select');
        const selectedItem = itemsList.find(item => item.id == itemId);
        if (selectedItem) {
            const unitDisplay = row.querySelector('.unit-display');
            const selectedOption = select.options[select.selectedIndex];
            const unit = selectedOption.getAttribute('data-unit') || 'قطعة';
            unitDisplay.textContent = unit;
        }
    }
    
    itemIndex++;
    calculateSubtotal();
}

// تحديث تفاصيل الصنف
function updateItemDetails(selectElement) {
    const row = selectElement.closest('tr');
    const itemId = selectElement.value;
    
    if (itemId) {
        const selectedItem = itemsList.find(item => item.id == itemId);
        if (selectedItem) {
            const unitDisplay = row.querySelector('.unit-display');
            const selectedOption = selectElement.options[selectElement.selectedIndex];
            const unit = selectedOption.getAttribute('data-unit') || 'قطعة';
            
            unitDisplay.textContent = unit;
        }
    }
}

// حساب إجمالي الصف
function calculateRowTotal(inputElement) {
    const row = inputElement.closest('tr');
    const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
    const unitPrice = parseFloat(row.querySelector('.unit-price-input').value) || 0;
    const total = (quantity * unitPrice).toFixed(2);
    
    row.querySelector('.total-display').value = total;
    calculateSubtotal();
}

// حساب المجموع الفرعي
function calculateSubtotal() {
    let subtotal = 0;
    
    document.querySelectorAll('.total-display').forEach(element => {
        subtotal += parseFloat(element.value) || 0;
    });
    
    document.getElementById('subtotalDisplay').textContent = subtotal.toFixed(2);
    document.getElementById('subtotalInput').value = subtotal.toFixed(2);
    document.getElementById('subtotalFinal').textContent = subtotal.toFixed(2) + ' ريال';
    document.getElementById('totalFinal').textContent = subtotal.toFixed(2) + ' ريال';
}

// حذف سطر الصنف
function removeItemRow(index) {
    const row = document.getElementById('itemRow_' + index);
    if (row) {
        row.remove();
        calculateSubtotal();
    }
}

// منع إرسال النموذج بدون أصناف
document.getElementById('purchaseInvoiceForm').addEventListener('submit', function(e) {
    const itemRows = document.querySelectorAll('#itemsContainer tr');
    if (itemRows.length === 0) {
        e.preventDefault();
        alert('يرجى إضافة الأقل صنف واحد.');
        return;
    }
    
    // التحقق من عدم وجود أصناف مكررة
    const selectedItems = [];
    let hasDuplicates = false;
    
    itemRows.forEach(row => {
        const select = row.querySelector('.item-select');
        const itemId = select.value;
        
        if (selectedItems.includes(itemId)) {
            hasDuplicates = true;
            select.classList.add('is-invalid');
        } else {
            selectedItems.push(itemId);
            select.classList.remove('is-invalid');
        }
    });
    
    if (hasDuplicates) {
        e.preventDefault();
        alert('تم اختيار نفس الصنف أكثر من مرة. يرجى اختيار أصناف مختلفة.');
    }
});

// تحميل الأصناف الموجودة عند التحميل
window.addEventListener('load', function() {
    @foreach($purchaseInvoice->lines as $line)
        addItemRow({{ $line->item_id }}, {{ $line->quantity }}, {{ $line->unit_price }});
    @endforeach
});
</script>
@endpush
@endsection