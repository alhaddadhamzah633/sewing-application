@extends('layouts.app')

@section('content')
<div class="container mt-4">

<h3>إضافة مركز تكلفة</h3>
<hr>

<form method="POST" action="{{ route('cost-centers.store') }}">
    @csrf

    <div class="mb-3">
        <label>الكود</label>
        <input type="text" name="code" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>الاسم</label>
        <input type="text" name="name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>المركز الأب (اختياري)</label>
        <select name="parent_id" class="form-control">
            <option value="">-- بدون أب --</option>
            @foreach($parents as $p)
                <option value="{{ $p->id }}">{{ $p->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>الوصف</label>
        <textarea name="description" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <input type="checkbox" name="active" checked>
        <label>نشط</label>
    </div>

    <button class="btn btn-success">حفظ</button>
    <a href="{{ route('cost-centers.index') }}" class="btn btn-secondary">رجوع</a>

</form>

</div>
@endsection
