@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">إضافة ترميز جديد</h3>

    <form action="{{ route('length-encodings.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>نوع التفصيل</label>
            <select name="detail_type_id" class="form-control" required>
                <option value="">اختر النوع</option>
                @foreach($types as $t)
                    <option value="{{ $t->id }}">{{ $t->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>من طول</label>
            <input type="number" step="0.01" name="from_length" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>إلى طول</label>
            <input type="number" step="0.01" name="to_length" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>استهلاك قماش عرض مفرد</label>
            <input type="number" step="0.01" name="single_width_fabric_consumption" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>استهلاك قماش عرض مزدوج</label>
            <input type="number" step="0.01" name="double_width_fabric_consumption" class="form-control" required>
        </div>

        <button class="btn btn-success">حفظ</button>

    </form>

</div>

@endsection
