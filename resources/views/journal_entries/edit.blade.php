@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">تعديل قيد (مسودة)</h4>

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
        'mode' => 'edit',
        'formAction' => route('journal-entries.update', $journalEntry->id),
        'formMethod' => 'PUT',
        'journalEntry' => $journalEntry,
    ])
</div>
@endsection
