@extends('layouts.app')

@section('title', 'تعديل نوع حساب')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">تعديل نوع الحساب: {{ $accountType->name }}</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            تأكد من إدخال الحقول المطلوبة بشكل صحيح.
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('account-types.update', $accountType->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-4 mb-3">
                        <label class="form-label">اسم النوع</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $accountType->name) }}" required>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">طبيعة الحساب</label>
                        <select name="nature" class="form-control" required>
                            <option value="debit"
                                {{ old('nature', $accountType->nature) === 'debit' ? 'selected' : '' }}>
                                مدين
                            </option>
                            <option value="credit"
                                {{ old('nature', $accountType->nature) === 'credit' ? 'selected' : '' }}>
                                دائن
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label">الحالة</label>
                        <select name="active" class="form-control">
                            <option value="1" {{ old('active', $accountType->active) ? 'selected' : '' }}>مفعّل</option>
                            <option value="0" {{ !old('active', $accountType->active) ? 'selected' : '' }}>معطّل</option>
                        </select>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description', $accountType->description) }}</textarea>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary mt-3">
                    <i class="bi bi-save"></i> تحديث
                </button>

                <a href="{{ route('account-types.index') }}" class="btn btn-secondary mt-3">
                    رجوع
                </a>

            </form>

        </div>
    </div>

</div>
@endsection
