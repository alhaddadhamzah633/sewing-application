@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card table-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i>إضافة فاتورة جديدة</h5>
                    <a href="{{ route('detail-invoices.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-right me-1"></i> رجوع
                    </a>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('detail-invoices.store') }}" id="invoiceForm">
                        @csrf
                        
                        <!-- قسم معلومات الفاتورة الأساسية -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2"><i class="bi bi-receipt me-2"></i>معلومات الفاتورة</h6>
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="invoice_number" class="form-label">رقم الفاتورة</label>
                                <input type="text" class="form-control @error('invoice_number') is-invalid @enderror" 
                                       id="invoice_number" name="invoice_number" 
                                       value="{{ old('invoice_number', $nextInvoiceNumber) }}"
                                       placeholder="سيتم توليد الرقم تلقائياً">
                                @error('invoice_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="date" class="form-label">تاريخ الفاتورة *</label>
                                <input type="date" class="form-control @error('date') is-invalid @enderror" 
                                       id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="sewing_type" class="form-label">نوع الخياطة *</label>
                                <select class="form-select @error('sewing_type') is-invalid @enderror" 
                                        id="sewing_type" name="sewing_type" required>
                                    <option value="">اختر نوع الخياطة</option>
                                    @foreach($sewingTypes as $type)
                                        <option value="{{ $type }}" {{ old('sewing_type') == $type ? 'selected' : '' }}>
                                            {{ $type }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sewing_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="clothes_count" class="form-label">عدد القطع *</label>
                                <input type="number" class="form-control @error('clothes_count') is-invalid @enderror" 
                                       id="clothes_count" name="clothes_count" 
                                       value="{{ old('clothes_count', 1) }}" min="1" required>
                                @error('clothes_count')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="delivery_date" class="form-label">تاريخ التسليم *</label>
                                <input type="date" class="form-control @error('delivery_date') is-invalid @enderror" 
                                       id="delivery_date" name="delivery_date" value="{{ old('delivery_date') }}" required>
                                @error('delivery_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-3 mb-3">
                                <label for="sewing_date" class="form-label">تاريخ الخياطة</label>
                                <input type="date" class="form-control @error('sewing_date') is-invalid @enderror" 
                                       id="sewing_date" name="sewing_date" value="{{ old('sewing_date') }}">
                                @error('sewing_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
<div class="col-12 mb-3">
    <label for="note" class="form-label">ملاحظات</label>
    <textarea class="form-control @error('note') is-invalid @enderror"
              id="note" name="note" rows="3"
              placeholder="اكتب أي ملاحظات تخص الفاتورة">{{ old('note') }}</textarea>
    @error('note')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

                            <div class="col-md-6 mb-3">
                                <div class="mt-4 pt-2">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        حالة الفاتورة: <strong>مسودة</strong>
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="bi bi-credit-card me-1"></i>
                                        حالة الدفع: <strong>غير مدفوع</strong>
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- قسم اختيار العميل - الحل البديل -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2"><i class="bi bi-person me-2"></i>اختيار العميل</h6>
                                <small class="text-muted">اختر عميلاً موجوداً أو أضف عميلاً جديداً</small>
                            </div>
                            
                            <div class="col-md-8 mb-3">
                                <label class="form-label">اختيار عميل موجود</label>
                                <div class="customer-input-group">
                                    <input type="text" class="form-control" id="selected_customer_name" 
                                           placeholder="لم يتم اختيار عميل" readonly style="height: 38px;">
                                    <button class="btn btn-outline-primary customer-select-btn" type="button" id="choose_customer_btn" style="height: 38px;">
                                        <i class="bi bi-search me-1 d-none d-sm-inline"></i>
                                        <span class="d-inline d-sm-none">اختر</span>
                                        <span class="d-none d-sm-inline">اختر عميل</span>
                                    </button>
                                </div>
                                <input type="hidden" id="customer_id" name="customer_id" value="{{ old('customer_id') }}">
                                @error('customer_id')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="form-label d-none d-md-block" style="opacity: 0;">زر الإضافة</label>
                                <button type="button" class="btn btn-outline-success w-100" id="toggle_new_customer" style="height: 38px;">
                                    <i class="bi bi-person-plus me-1"></i> 
                                    <span class="d-none d-md-inline">إضافة عميل جديد</span>
                                    <span class="d-inline d-md-none">عميل جديد</span>
                                </button>
                            </div>
                            
                            <div class="col-12">
                                <div class="card bg-light mt-2">
                                    <div class="card-body p-3">
                                        <div id="customer_details" style="display: none;">
                                            <h6 class="mb-2">بيانات العميل المحدد:</h6>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <strong>الهاتف:</strong> 
                                                    <span id="selected_phone">-</span>
                                                </div>
                                                <div class="col-md-3">
                                                    <strong>البريد:</strong> 
                                                    <span id="selected_email">-</span>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>العنوان:</strong> 
                                                    <span id="selected_address">-</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="no_customer_selected" class="text-muted">
                                            لم يتم اختيار أي عميل
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- قسم إضافة عميل جديد -->
                        <div class="row mb-4" id="new_customer_section" style="display: none;">
                            <div class="col-12">
                                <h6 class="border-bottom pb-2 text-success"><i class="bi bi-person-plus me-2"></i>إضافة عميل جديد</h6>
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="customer_name" class="form-label">اسم العميل الجديد *</label>
                                <input type="text" class="form-control @error('customer_name') is-invalid @enderror" 
                                       id="customer_name" name="customer_name" value="{{ old('customer_name') }}"
                                       placeholder="ادخل اسم العميل">
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="customer_phone" class="form-label">رقم الهاتف</label>
                                <input type="text" class="form-control @error('customer_phone') is-invalid @enderror" 
                                       id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}"
                                       placeholder="ادخل رقم الهاتف">
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="customer_email" class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control @error('customer_email') is-invalid @enderror" 
                                       id="customer_email" name="customer_email" value="{{ old('customer_email') }}"
                                       placeholder="ادخل البريد الإلكتروني">
                                @error('customer_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mb-3">
                                <label for="customer_address" class="form-label">العنوان</label>
                                <input type="text" class="form-control @error('customer_address') is-invalid @enderror" 
                                       id="customer_address" name="customer_address" value="{{ old('customer_address') }}"
                                       placeholder="ادخل العنوان">
                                @error('customer_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end mt-4 gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle me-1"></i> حفظ الفاتورة
                            </button>
                            <a href="{{ route('detail-invoices.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal مربع حوار اختيار العميل -->
<div class="modal fade" id="customerModal" tabindex="-1" aria-labelledby="customerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-between align-items-center">
                <h5 class="modal-title m-0" id="customerModalLabel">
                    <i class="bi bi-people me-2"></i>اختيار العميل
                </h5>
                <button type="button" class="btn-close m-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- شريط البحث -->
                <div class="row mb-3">
                    <div class="col-md-12">
                        <div class="input-group">
                            <input type="text" class="form-control" id="modal_search" 
                                   placeholder="ابحث باسم العميل أو رقم الهاتف...">
                            <button class="btn btn-outline-secondary" type="button" id="modal_search_btn">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- قائمة العملاء -->
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover table-striped">
                        <thead class="custom-modal-header">
                            <tr>
                                <th>الاسم</th>
                                <th>الهاتف</th>
                                <th>اختيار</th>
                            </tr>
                        </thead>
                        <tbody id="customers_table">
                            @foreach($customers as $customer)
                            <tr data-customer-id="{{ $customer->id }}" 
                                data-customer-name="{{ $customer->name }}"
                                data-customer-phone="{{ $customer->phone }}"
                                data-customer-email="{{ $customer->email }}"
                                data-customer-address="{{ $customer->address }}">
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->phone ?? '-' }}</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-primary select-customer-btn">
                                        <i class="bi bi-check-lg"></i> اختيار
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- رسالة إذا لم توجد نتائج -->
                <div id="no_results" class="text-center text-muted mt-3" style="display: none;">
                    <i class="bi bi-search display-4"></i>
                    <p>لم يتم العثور على عملاء مطابقين للبحث</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-secondary" id="clear_selection">
                    <i class="bi bi-x-circle me-1"></i> إلغاء الاختيار
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.customer-input-group {
    display: flex;
    gap: 5px;
}

.customer-input-group .form-control {
    flex: 1;
}

.select-customer-btn {
    cursor: pointer;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // العناصر الأساسية
    const dateInput = document.getElementById('date');
    const deliveryDateInput = document.getElementById('delivery_date');
    const sewingDateInput = document.getElementById('sewing_date');
    const chooseCustomerBtn = document.getElementById('choose_customer_btn');
    const toggleNewCustomerBtn = document.getElementById('toggle_new_customer');
    const newCustomerSection = document.getElementById('new_customer_section');
    const customerModal = new bootstrap.Modal(document.getElementById('customerModal'));
    
    // عناصر بيانات العميل
    const selectedCustomerName = document.getElementById('selected_customer_name');
    const customerIdInput = document.getElementById('customer_id');
    const customerDetails = document.getElementById('customer_details');
    const noCustomerSelected = document.getElementById('no_customer_selected');
    const selectedPhone = document.getElementById('selected_phone');
    const selectedEmail = document.getElementById('selected_email');
    const selectedAddress = document.getElementById('selected_address');
    
    // عناصر البحث في المودال
    const modalSearch = document.getElementById('modal_search');
    const modalSearchBtn = document.getElementById('modal_search_btn');
    const customersTable = document.getElementById('customers_table');
    const noResults = document.getElementById('no_results');
    const clearSelectionBtn = document.getElementById('clear_selection');
    
    // عناصر العميل الجديد
    const customerNameInput = document.getElementById('customer_name');
    const customerPhoneInput = document.getElementById('customer_phone');
    const customerEmailInput = document.getElementById('customer_email');
    const customerAddressInput = document.getElementById('customer_address');

    // تعيين تاريخ التسليم الافتراضي
    if (!deliveryDateInput.value) {
        const nextWeek = new Date();
        nextWeek.setDate(nextWeek.getDate() + 7);
        deliveryDateInput.value = nextWeek.toISOString().split('T')[0];
    }
    
    // التحقق من تاريخ التسليم
    deliveryDateInput.addEventListener('change', function() {
        if (dateInput.value && deliveryDateInput.value < dateInput.value) {
            alert('تاريخ التسليم يجب أن يكون بعد أو يساوي تاريخ الفاتورة');
            deliveryDateInput.value = dateInput.value;
        }
    });

    // فتح Modal اختيار العميل
    chooseCustomerBtn.addEventListener('click', function() {
        customerModal.show();
    });

    // تبديل قسم إضافة عميل جديد
    toggleNewCustomerBtn.addEventListener('click', function() {
        if (newCustomerSection.style.display === 'block') {
            hideNewCustomerSection();
        } else {
            showNewCustomerSection();
        }
    });

    // إظهار قسم إضافة عميل جديد
    function showNewCustomerSection() {
        newCustomerSection.style.display = 'block';
        toggleNewCustomerBtn.innerHTML = '<i class="bi bi-person-x me-1"></i> إلغاء إضافة عميل';
        toggleNewCustomerBtn.classList.remove('btn-outline-success');
        toggleNewCustomerBtn.classList.add('btn-outline-danger');
        
        // إلغاء اختيار العميل الموجود
        clearCustomerSelection();
        customerNameInput.required = true;
        
        // إخفاء Modal إذا كان مفتوحاً
        customerModal.hide();
    }

    // إخفاء قسم إضافة عميل جديد
    function hideNewCustomerSection() {
        newCustomerSection.style.display = 'none';
        toggleNewCustomerBtn.innerHTML = '<i class="bi bi-person-plus me-1"></i> إضافة عميل جديد';
        toggleNewCustomerBtn.classList.remove('btn-outline-danger');
        toggleNewCustomerBtn.classList.add('btn-outline-success');
        customerNameInput.required = false;
        
        // مسح بيانات العميل الجديد
        customerNameInput.value = '';
        customerPhoneInput.value = '';
        customerEmailInput.value = '';
        customerAddressInput.value = '';
    }

    // البحث في Modal
    function searchCustomers() {
        const searchTerm = modalSearch.value.toLowerCase();
        const rows = customersTable.getElementsByTagName('tr');
        let foundResults = false;

        for (let row of rows) {
            const name = row.getAttribute('data-customer-name').toLowerCase();
            const phone = row.getAttribute('data-customer-phone')?.toLowerCase() || '';
            const text = name + ' ' + phone;
            
            if (text.includes(searchTerm)) {
                row.style.display = '';
                foundResults = true;
            } else {
                row.style.display = 'none';
            }
        }

        // إظهار/إخفاء رسالة عدم وجود نتائج
        if (foundResults || searchTerm === '') {
            noResults.style.display = 'none';
            customersTable.style.display = '';
        } else {
            noResults.style.display = 'block';
            customersTable.style.display = 'none';
        }
    }

    // أحداث البحث
    modalSearchBtn.addEventListener('click', searchCustomers);
    modalSearch.addEventListener('keyup', searchCustomers);

    // اختيار عميل من الجدول - التصحيح الرئيسي هنا
    document.addEventListener('click', function(e) {
        if (e.target.closest('.select-customer-btn')) {
            const button = e.target.closest('.select-customer-btn');
            const row = button.closest('tr');
            
            const customerId = row.getAttribute('data-customer-id');
            const customerName = row.getAttribute('data-customer-name');
            const customerPhone = row.getAttribute('data-customer-phone');
            const customerEmail = row.getAttribute('data-customer-email');
            const customerAddress = row.getAttribute('data-customer-address');

            // تعيين القيم
            customerIdInput.value = customerId;
            selectedCustomerName.value = customerName;
            
            // عرض بيانات العميل
            selectedPhone.textContent = customerPhone || '-';
            selectedEmail.textContent = customerEmail || '-';
            selectedAddress.textContent = customerAddress || '-';
            
            customerDetails.style.display = 'block';
            noCustomerSelected.style.display = 'none';

            // إغلاق قسم إضافة عميل جديد إذا كان مفتوحاً
            if (newCustomerSection.style.display === 'block') {
                hideNewCustomerSection();
            }

            // إغلاق Modal
            customerModal.hide();
            
            // إظهار رسالة نجاح
            //showToast('تم اختيار العميل "' + customerName + '" بنجاح', 'success');
        }
    });

    // إلغاء اختيار العميل
    function clearCustomerSelection() {
        customerIdInput.value = '';
        selectedCustomerName.value = '';
        
        customerDetails.style.display = 'none';
        noCustomerSelected.style.display = 'block';
    }

    clearSelectionBtn.addEventListener('click', function() {
        clearCustomerSelection();
        customerModal.hide();
        showToast('تم إلغاء اختيار العميل', 'warning');
    });

    // التحقق من النموذج قبل الإرسال
    document.getElementById('invoiceForm').addEventListener('submit', function(e) {
        const hasCustomer = customerIdInput.value !== '';
        const addingNewCustomer = newCustomerSection.style.display === 'block';
        const newCustomerName = customerNameInput.value.trim();
        
        if (!hasCustomer && !addingNewCustomer) {
            e.preventDefault();
            showToast('يجب اختيار عميل موجود أو إضافة عميل جديد', 'error');
            return false;
        }
        
        if (addingNewCustomer && !newCustomerName) {
            e.preventDefault();
            showToast('يجب إدخال اسم العميل الجديد', 'error');
            customerNameInput.focus();
            return false;
        }
    });

    // دالة لعرض الرسائل
    function showToast(message, type = 'info') {
        // يمكنك استخدام مكتبة Toast هنا أو استخدام alert بسيط
        alert(message);
    }

    // استعادة البيانات إذا كان هناك اختيار مسبق (في حالة error)
    @if(old('customer_id'))
        const selectedCustomer = @json($customers->firstWhere('id', old('customer_id')));
        if (selectedCustomer) {
            selectedCustomerName.value = selectedCustomer.name;
            selectedPhone.textContent = selectedCustomer.phone || '-';
            selectedEmail.textContent = selectedCustomer.email || '-';
            selectedAddress.textContent = selectedCustomer.address || '-';
            customerDetails.style.display = 'block';
            noCustomerSelected.style.display = 'none';
        }
    @endif

    @if($errors->has('customer_name'))
        showNewCustomerSection();
    @endif
});
</script>
@endsection