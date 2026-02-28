@extends('layouts.app')

@section('content')
<div class="container mt-4">

<h3>تعديل مركز تكلفة</h3>
<hr>

<form method="POST" action="{{ route('cost-centers.update', $costCenter) }}">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>الكود</label>
        <input type="text" name="code" class="form-control"
               value="{{ $costCenter->code }}" required>
    </div>

    <div class="mb-3">
        <label>الاسم</label>
        <input type="text" name="name" class="form-control"
               value="{{ $costCenter->name }}" required>
    </div>

    <div class="mb-3">
        <label>المركز الأب (اختياري)</label>
        <select name="parent_id" class="form-control">
            <option value="">-- بدون أب --</option>
            @foreach($parents as $p)
                <option value="{{ $p->id }}"
                    {{ $costCenter->parent_id == $p->id ? 'selected' : '' }}>
                    {{ $p->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>الوصف</label>
        <textarea name="description" class="form-control">{{ $costCenter->description }}</textarea>
    </div>

    <div class="mb-3">
        <input type="checkbox" name="active"
            {{ $costCenter->active ? 'checked' : '' }}>
        <label>نشط</label>
    </div>

    <button class="btn btn-success">تحديث</button>
    <a href="{{ route('cost-centers.index') }}" class="btn btn-secondary">رجوع</a>

</form>

</div>
@endsection
