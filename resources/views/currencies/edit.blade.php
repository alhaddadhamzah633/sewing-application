@extends('layouts.app')

@section('title', 'تعديل العملة')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">تعديل العملة: {{ $currency->name }}</h4>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('currencies.update', $currency->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">اسم العملة</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $currency->name) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">كود العملة (مثال: YER)</label>
                        <input type="text" name="code" class="form-control"
                               value="{{ old('code', $currency->code) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">رمز العملة (مثال: ر.ي ، $)</label>
                        <input type="text" name="symbol" class="form-control"
                               value="{{ old('symbol', $currency->symbol) }}">
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">عملة محلية؟</label>
                        <select name="is_local" class="form-control">
                            <option value="1" {{ old('is_local', $currency->is_local) ? 'selected' : '' }}>نعم</option>
                            <option value="0" {{ !old('is_local', $currency->is_local) ? 'selected' : '' }}>لا</option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label d-block">عملة افتراضية للنظام؟</label>
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_default"
                                   value="1"
                                   id="is_default"
                                   {{ old('is_default', $currency->is_default) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_default">
                                اجعل هذه العملة الافتراضية للنظام
                            </label>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">الحالة</label>
                        <select name="active" class="form-control">
                            <option value="1" {{ old('active', $currency->active) ? 'selected' : '' }}>مفعّل</option>
                            <option value="0" {{ !old('active', $currency->active) ? 'selected' : '' }}>معطّل</option>
                        </select>
                    </div>

                </div>

                {{-- ============================================================
                     حقول أسعار الصرف إذا كانت العملة هي الافتراضية
                ============================================================ --}}
                @if(isset($exchangeRates) && $currency->is_default)

                    <hr class="my-4">

                    <h4 class="mb-3">أسعار صرف العملات مقابل ({{ $currency->code }})</h4>

                    <div class="row">

                        @foreach($exchangeRates as $cur)
                            <div class="col-md-4 mb-3">
                                <label class="form-label">
                                    {{ $cur->name }} ({{ $cur->code }})
                                </label>

                                <input type="number"
                                       step="0.000001"
                                       min="0"
                                       name="rates[{{ $cur->id }}]"
                                       value="{{ old('rates.' . $cur->id, $cur->exchangeRate->rate ?? '') }}"
                                       class="form-control"
                                       placeholder="ادخل سعر الصرف">
                            </div>
                        @endforeach

                    </div>

                @endif

                <button type="submit" class="btn btn-primary mt-3">
                    <i class="bi bi-save"></i> تحديث
                </button>

                <a href="{{ route('currencies.index') }}" class="btn btn-secondary mt-3">رجوع</a>

            </form>

        </div>
    </div>

</div>
@endsection
