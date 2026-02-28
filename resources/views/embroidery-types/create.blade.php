@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h3>إضافة نوع تطريز</h3>
    <hr>

    <form method="POST" action="{{ route('embroidery-types.store') }}">
        @csrf

        <div class="mb-3">
            <label>النوع</label>
            <input type="text" name="type" class="form-control" required>
        </div>

        <button class="btn btn-success">حفظ</button>
        <a href="{{ route('embroidery-types.index') }}" class="btn btn-secondary">رجوع</a>

    </form>

</div>
@endsection
