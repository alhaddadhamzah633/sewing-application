@extends('layouts.app')

@section('title', 'تعديل حساب في الدليل')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">تعديل الحساب: {{ $account->code }} - {{ $account->name }}</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            تأكد من إدخال الحقول المطلوبة بشكل صحيح.
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('accounts.update', $account->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-3 mb-3">
                        <label class="form-label">كود الحساب</label>
                        <input type="text" name="code" class="form-control"
                               value="{{ old('code', $account->code) }}" required>
                    </div>

                    <div class="col-md-5 mb-3">
                        <label class="form-label">اسم الحساب</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $account->name) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">نوع الحساب</label>
                        <select name="account_type_id" class="form-control" required>
                            <option value="">اختر نوع الحساب...</option>
                            @foreach($accountTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('account_type_id', $account->account_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">الحساب الأب</label>
                        <select name="parent_id" class="form-control">
                            <option value="">— بدون أب (حساب رئيسي) —</option>
                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}"
                                    {{ old('parent_id', $account->parent_id) == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->code }} - {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">العملة</label>
                        <select name="currency_id" class="form-control">
                            <option value="">العملة الافتراضية</option>
                            @foreach($currencies as $cur)
                                <option value="{{ $cur->id }}"
                                    {{ old('currency_id', $account->currency_id) == $cur->id ? 'selected' : '' }}>
                                    {{ $cur->name }} ({{ $cur->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">الشركة</label>
                        <select name="company_id" class="form-control">
                            <option value="">بدون تحديد شركة</option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}"
                                    {{ old('company_id', $account->company_id) == $comp->id ? 'selected' : '' }}>
                                    {{ $comp->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">نوع الحساب (تفصيلي / تجميعي)</label>
                        <select name="is_leaf" class="form-control">
                            <option value="1" {{ old('is_leaf', $account->is_leaf) ? 'selected' : '' }}>
                                تفصيلي (يقبل قيود)
                            </option>
                            <option value="0" {{ !old('is_leaf', $account->is_leaf) ? 'selected' : '' }}>
                                تجميعي (للتجميع فقط)
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">الحالة</label>
                        <select name="is_active" class="form-control">
                            <option value="1" {{ old('is_active', $account->is_active) ? 'selected' : '' }}>مفعّل</option>
                            <option value="0" {{ !old('is_active', $account->is_active) ? 'selected' : '' }}>معطّل</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">الوصف / ملاحظات</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $account->description) }}</textarea>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary mt-3">
                    <i class="bi bi-save"></i> تحديث
                </button>

                <a href="{{ route('accounts.index') }}" class="btn btn-secondary mt-3">
                    رجوع
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
