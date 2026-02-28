@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">تعديل صنف</h3>

    <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>اسم الصنف</label>
            <input type="text" name="name" value="{{ $item->name }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>الباركود</label>
            <input type="text" name="barcode" value="{{ $item->barcode }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>المجموعة</label>
            <select name="item_group_id" class="form-control">
                <option value="">-- بدون --</option>
                @foreach($groups as $g)
                    <option value="{{ $g->id }}" @selected($item->item_group_id == $g->id)>
                        {{ $g->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>الصورة الحالية:</label><br>
            @if($item->image && file_exists(public_path($item->image)))
                <img src="{{ asset($item->image) }}" width="90">
            @else
                <span class="text-danger">لا يوجد صورة</span>
            @endif
        </div>

        <div class="mb-3">
            <label>رفع صورة جديدة (اختياري)</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button class="btn btn-success">تحديث</button>

    </form>

</div>

@endsection
