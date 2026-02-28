@extends('layouts.app')

@section('content')

<div class="container">

    <h3 class="mb-4">تعديل الترميز</h3>

    <form action="{{ route('length-encodings.update', $lengthEncoding) }}" method="POST">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>نوع التفصيل</label>
            <select name="detail_type_id" class="form-control" required>
                @foreach($types as $t)
                    <option value="{{ $t->id }}" {{ $lengthEncoding->detail_type_id == $t->id ? 'selected' : '' }}>
                        {{ $t->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>من طول</label>
            <input type="number" step="0.01" name="from_length" class="form-control"
                   value="{{ $lengthEncoding->from_length }}" required>
        </div>

        <div class="mb-3">
            <label>إلى طول</label>
            <input type="number" step="0.01" name="to_length" class="form-control"
                   value="{{ $lengthEncoding->to_length }}" required>
        </div>

        <div class="mb-3">
            <label>قماش عرض مفرد</label>
            <input type="number" step="0.01" name="single_width_fabric_consumption" class="form-control"
                   value="{{ $lengthEncoding->single_width_fabric_consumption }}" required>
        </div>

        <div class="mb-3">
            <label>قماش عرض مزدوج</label>
            <input type="number" step="0.01" name="double_width_fabric_consumption" class="form-control"
                   value="{{ $lengthEncoding->double_width_fabric_consumption }}" required>
        </div>

        <button class="btn btn-success">تحديث</button>

    </form>

</div>

@endsection
