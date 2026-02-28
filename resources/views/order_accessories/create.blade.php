@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-4">إضافة إكسسوار/تطريز للطلب #{{ $order->order_number }}</h4>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('order-items.accessories.store') }}" method="POST" id="createAccessoryForm">
        @csrf
        <input type="hidden" name="order_item_id" value="{{ $order->id }}">

        {{-- نوع الفئة --}}
        <div class="row mb-4">
            <div class="col-md-8">
                <label class="form-label fw-bold">نوع الفئة <span class="text-danger">*</span></label>
                <div class="d-flex gap-4">
                    <label class="form-check card p-3">
                        <input class="form-check-input" type="radio" name="category_type" value="accessory"
                               {{ old('category_type','accessory') === 'accessory' ? 'checked' : '' }}>
                        <span class="ms-2">إكسسوار</span>
                    </label>
                    <label class="form-check card p-3">
                        <input class="form-check-input" type="radio" name="category_type" value="embroidery"
                               {{ old('category_type') === 'embroidery' ? 'checked' : '' }}>
                        <span class="ms-2">تطريز</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- نوع الإكسسوار --}}
        <div class="row mb-3" id="accessory_field" style="{{ old('category_type','accessory') === 'accessory' ? '' : 'display:none' }}">
            <div class="col-md-6">
                <label class="form-label fw-bold">نوع الإكسسوار <span class="text-danger">*</span></label>
                <select class="form-select" name="accessory_type_id" id="accessory_type_id"
                        {{ old('category_type','accessory') === 'accessory' ? 'required' : '' }}>
                    <option value="">-- اختر --</option>
                    @foreach($accessoryTypes as $t)
                        <option value="{{ $t->id }}" {{ (int)old('accessory_type_id') === (int)$t->id ? 'selected' : '' }}>
                            {{ $t->type }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- نوع التطريز --}}
        <div class="row mb-3" id="embroidery_field" style="{{ old('category_type') === 'embroidery' ? '' : 'display:none' }}">
            <div class="col-md-6">
                <label class="form-label fw-bold">نوع التطريز <span class="text-danger">*</span></label>
                <select class="form-select" name="embroidery_type_id" id="embroidery_type_id"
                        {{ old('category_type') === 'embroidery' ? 'required' : '' }}>
                    <option value="">-- اختر --</option>
                    @foreach($embroideryTypes as $t)
                        <option value="{{ $t->id }}" {{ (int)old('embroidery_type_id') === (int)$t->id ? 'selected' : '' }}>
                            {{ $t->type }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- الكمية/السعر/الإجمالي --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">الكمية <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="quantity" id="quantity"
                       min="1" value="{{ old('quantity',1) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">سعر الوحدة (ر.س) <span class="text-danger">*</span></label>
                <input type="number" class="form-control" name="price" id="price"
                       min="0" step="0.01" value="{{ old('price',0) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">الإجمالي (ر.س)</label>
                <input type="number" class="form-control" name="total" id="total" readonly value="{{ old('total',0) }}">
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('order-items.show', ['id' => $order->id]) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-right me-1"></i> رجوع للطلب
            </a>
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-check-circle me-1"></i> حفظ
            </button>
        </div>
    </form>
</div>
<script>
(function () {
  function $(sel) { return document.querySelector(sel); }

  function toggleCategory(type) {
    const isAccessory = type === 'accessory';

    const accessoryField  = $('#accessory_field');
    const embroideryField = $('#embroidery_field');
    const accessorySelect  = $('#accessory_type_id');
    const embroiderySelect = $('#embroidery_type_id');

    if (accessoryField)  accessoryField.style.display  = isAccessory ? 'block' : 'none';
    if (embroideryField) embroideryField.style.display = isAccessory ? 'none'  : 'block';

    if (accessorySelect)  accessorySelect.required  = isAccessory;
    if (embroiderySelect) embroiderySelect.required = !isAccessory;

    // نظّف قيمة الحقل غير المستخدم
    if (isAccessory) {
      if (embroiderySelect) embroiderySelect.value = '';
    } else {
      if (accessorySelect) accessorySelect.value = '';
    }
  }

  // عند تغيير الراديو
  document.addEventListener('change', function (e) {
    if (e.target && e.target.matches('input[name="category_type"]')) {
      toggleCategory(e.target.value);
    }
  });

  // لو عندك الكروت قابلة للنقر
  document.querySelectorAll('.form-check.card').forEach(function(card){
    card.addEventListener('click', function(){
      const input = this.querySelector('input[name="category_type"]');
      if (input) {
        input.checked = true;
        toggleCategory(input.value);
      }
    });
  });

  // تهيئة أولية على حسب الخيار الحالي
  document.addEventListener('DOMContentLoaded', function () {
    const checked = document.querySelector('input[name="category_type"]:checked');
    toggleCategory(checked ? checked.value : 'accessory');
  });
})();
</script>

@endsection