{{-- @props(['type' => 'info'])

@php
$colors = [
'success' => 'bg-green-100 text-green-800 border-green-300',
'error' => 'bg-red-100 text-red-800 border-red-300',
'warning' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
'info' => 'bg-blue-100 text-blue-800 border-blue-300',
];
@endphp

<div {{ $attributes->merge(['class' => "border rounded-lg p-3 text-sm {$colors[$type]}"]) }}>
{{ $slot }}
</div> --}}

@props(['type'=>'info']) {{-- success|error|warning|info --}}
@php
$styles = [
'success'=>'bg-emerald-50 text-emerald-800 border-emerald-200',
'error' =>'bg-red-50 text-red-800 border-red-200',
'warning'=>'bg-amber-50 text-amber-800 border-amber-200',
'info' =>'bg-sky-50 text-sky-800 border-sky-200',
];
@endphp
<div {{ $attributes->merge(['class'=>'border rounded-lg px-3 py-2 text-sm '.$styles[$type]]) }}>
    {{ $slot }}
</div>