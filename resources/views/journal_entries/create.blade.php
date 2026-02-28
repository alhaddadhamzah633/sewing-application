@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">إنشاء قيد يومية</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @include('journal_entries._form', [
        'mode' => 'create',
        'formAction' => route('journal-entries.store'),
        'formMethod' => 'POST',
        'journalEntry' => null,
    ])
</div>
@endsection
