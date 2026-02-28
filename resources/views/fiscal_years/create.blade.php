@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">إضافة سنة مالية</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('fiscal-years.store') }}">
        @csrf

        <div class="card">
            <div class="card-body">
                @include('fiscal_years._form')
            </div>

            <div class="card-footer d-flex gap-2">
                <button class="btn btn-primary" type="submit">حفظ</button>
                <a href="{{ route('fiscal-years.index') }}" class="btn btn-secondary">رجوع</a>
            </div>
        </div>
    </form>
</div>
@endsection
