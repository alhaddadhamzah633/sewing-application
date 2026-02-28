@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">إضافة صنف</h3>

    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>اسم الصنف</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الباركود</label>
            <input type="text" name="barcode" class="form-control">
        </div>

        <div class="mb-3">
            <label>المجموعة</label>
            <select name="item_group_id" class="form-control">
                <option value="">-- بدون --</option>
                @foreach($groups as $g)
                    <option value="{{ $g->id }}">{{ $g->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>الصورة</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-success">حفظ</button>

    </form>

</div>

@endsection
