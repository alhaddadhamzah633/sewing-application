@extends('layouts.app')

@section('title', 'الرصيد الافتتاحي للمخزون')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-balance-scale"></i> تسجيل الرصيد الافتتاحي للمخزون
                    </h4>
                </div>
                
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle"></i> {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if($hasOpeningBalance)
                        <div class="alert alert-info">
                            <h5><i class="fas fa-info-circle"></i> ملاحظة:</h5>
                            <p>تم تسجيل الرصيد الافتتاحي مسبقًا. يمكنك عرض <a href="{{ route('inventory.opening-balance.report') }}" class="alert-link">تقرير الرصيد الافتتاحي</a>.</p>
                            <p class="mb-0"><strong>تحذير:</strong> إذا كنت بحاجة للتعديل، يمكنك حذف الرصيد الافتتاحي الحالي وإعادة تسجيله. سيتم حذف جميع الأرصدة المرتبطة به.</p>
                        </div>
                        
                        <div class="mb-3">
                            <a href="{{ route('inventory.opening-balance.report') }}" class="btn btn-primary">
                                <i class="fas fa-file-alt"></i> عرض تقرير الرصيد الافتتاحي
                            </a>
                            
                            <form action="{{ route('inventory.opening-balance.destroy') }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف الرصيد الافتتاحي؟ سيتم حذف جميع الأرصدة المرتبطة به.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> حذف الرصيد الافتتاحي
                                </button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('inventory.opening-balance.store') }}" method="POST" id="openingBalanceForm">
                            @csrf
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">المستودع <span class="text-danger">*</span></label>
                                    <select name="warehouse_id" class="form-select @error('warehouse_id') is-invalid @enderror" required>
                                        <option value="">اختر المستودع</option>
                                        @foreach($warehouses as $warehouse)
                                            <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                                {{ $warehouse->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('warehouse_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">تاريخ الرصيد الافتتاحي <span class="text-danger">*</span></label>
                                    <input type="date" name="transaction_date" class="form-control @error('transaction_date') is-invalid @enderror" 
                                           value="{{ old('transaction_date', date('Y-m-d')) }}" required>
                                    @error('transaction_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="card mb-4">
                                <div class="card-header bg-secondary text-white">
                                    <h5 class="mb-0">تفاصيل الأصناف</h5>
                                </div>
                                <div class="card-body">
                                    <div id="itemsContainer">
                                        <!-- سيتم إضافة الأصناف هنا ديناميكيًا -->
                                    </div>
                                    
                                    <button type="button" class="btn btn-success mt-3" onclick="addItemRow()">
                                        <i class="fas fa-plus"></i> إضافة صنف
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-bold">ملاحظات</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="ملاحظات إضافية عن الرصيد الافتتاحي">{{ old('notes') }}</textarea>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> رجوع
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> تسجيل الرصيد الافتتاحي
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if(!$hasOpeningBalance)
<script>
// قائمة الأصناف
const itemsList = @json($items);
let itemIndex = 0;

// إضافة سطر صنف جديد
function addItemRow() {
    const container = document.getElementById('itemsContainer');
    
    const row = document.createElement('div');
    row.className = 'item-row mb-3 p-3 border rounded bg-light';
    row.id = 'itemRow_' + itemIndex;
    row.innerHTML = `
        <div class="row">
            <div class="col-md-5">
                <label class="form-label fw-bold">الصنف <span class="text-danger">*</span></label>
                <select name="items[${itemIndex}][item_id]" class="form-select item-select" required onchange="updateItemDetails(this)">
                    <option value="">اختر الصنف</option>
                    ${itemsList.map(item => `
                        <option value="${item.id}" data-group="${item.group?.name || 'غير محدد'}">
                            ${item.name} (${item.group?.name || ''})
                        </option>
                    `).join('')}
                </select>
                <div class="invalid-feedback">يرجى اختيار الصنف</div>
            </div>
            
            <div class="col-md-2">
                <label class="form-label fw-bold">الكمية <span class="text-danger">*</span></label>
                <input type="number" name="items[${itemIndex}][quantity]" class="form-control quantity-input" 
                       step="0.001" min="0.001" placeholder="0.000" required oninput="calculateTotal(this)">
                <div class="invalid-feedback">الكمية مطلوبة</div>
            </div>
            
            <div class="col-md-2">
                <label class="form-label fw-bold">سعر الشراء <span class="text-danger">*</span></label>
                <input type="number" name="items[${itemIndex}][unit_cost]" class="form-control unit-cost-input" 
                       step="0.01" min="0.01" placeholder="0.00" required oninput="calculateTotal(this)">
                <div class="invalid-feedback">سعر الشراء مطلوب</div>
            </div>
            
            <div class="col-md-2">
                <label class="form-label fw-bold">الإجمالي</label>
                <input type="text" class="form-control total-display" readonly value="0.00">
            </div>
            
            <div class="col-md-1 d-flex align-items-end mb-2">
                <button type="button" class="btn btn-danger btn-sm" onclick="removeItemRow(${itemIndex})">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    container.appendChild(row);
    itemIndex++;
}

// تحديث تفاصيل الصنف عند الاختيار
function updateItemDetails(selectElement) {
    const row = selectElement.closest('.item-row');
    const itemId = selectElement.value;
    
    if (itemId) {
        const selectedItem = itemsList.find(item => item.id == itemId);
        if (selectedItem) {
            console.log('تم اختيار:', selectedItem.name);
        }
    }
}

// حساب الإجمالي
function calculateTotal(inputElement) {
    const row = inputElement.closest('.item-row');
    const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
    const unitCost = parseFloat(row.querySelector('.unit-cost-input').value) || 0;
    const total = (quantity * unitCost).toFixed(2);
    
    row.querySelector('.total-display').value = total;
}

// حذف سطر الصنف
function removeItemRow(index) {
    const row = document.getElementById('itemRow_' + index);
    if (row) {
        row.remove();
    }
}

// منع إرسال النموذج بدون أصناف
document.getElementById('openingBalanceForm')?.addEventListener('submit', function(e) {
    const itemRows = document.querySelectorAll('.item-row');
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
</script>
@endif
@endsection