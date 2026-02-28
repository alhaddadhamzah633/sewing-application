{{-- @props(['href'=>null,'type'=>'button','variant'=>'primary','icon'=>null,'size'=>'md','disabled'=>false])

@php
$base='inline-flex items-center justify-center gap-1 font-semibold rounded-lg transition focus:outline-none';
$sizes=['sm'=>'text-xs px-2 py-1','md'=>'text-sm px-3 py-1.5','lg'=>'text-base px-4 py-2'];
$variants=[
'primary'=>'bg-blue-600 hover:bg-blue-700 text-white',
'secondary'=>'bg-slate-200 hover:bg-slate-300 text-slate-800',
'outline'=>'border border-slate-300 hover:bg-slate-100 text-slate-700',
];
@endphp

@if($href)
<a href="{{ $href }}" {{ $attributes->merge(['class'=>"$base {$sizes[$size]} {$variants[$variant]}".($disabled?' opacity-50 cursor-not-allowed':'')]) }}>
@if($icon)<i class="{{ $icon }}"></i>@endif {{ $slot }}
</a>
@else
<button type="{{ $type }}" {{ $attributes->merge(['class'=>"$base {$sizes[$size]} {$variants[$variant]}".($disabled?' opacity-50 cursor-not-allowed':'')]) }} @if($disabled) disabled @endif>
    @if($icon)<i class="{{ $icon }}"></i>@endif {{ $slot }}
</button>
@endif --}}
@props([
'variant' => 'primary', // primary|secondary|outline|danger|ghost
'size' => 'md', // sm|md|lg
'type' => 'button',
'icon' => null, // "fas fa-plus"
'loading' => false,
'block' => false,
])

@php
$base = 'inline-flex items-center justify-center rounded-lg font-medium transition
focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-60 disabled:cursor-not-allowed';
$variants = [
'primary' => 'bg-indigo-600 text-white hover:bg-indigo-700 focus:ring-indigo-600',
'secondary' => 'bg-slate-700 text-white hover:bg-slate-800 focus:ring-slate-700',
'outline' => 'border border-slate-300 text-slate-700 hover:bg-slate-50 focus:ring-slate-400',
'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-600',
'ghost' => 'text-slate-700 hover:bg-slate-100',
];
$sizes = [
'sm' => 'text-xs px-2 py-1',
'md' => 'text-sm px-2 py-1',
'lg' => 'text-base px-2 py-1',
];
$cls2='outline-b';
$cls = $base.' '.$variants[$variant].' '.$sizes[$size].' '.($block?'w-full':'') .$cls2;
@endphp

<button {{ $attributes->merge(['class'=>$cls, 'type'=>$type]) }}>
    @if($loading)
    <x-ui.spinner size="sm" />
    @elseif($icon)
    <i class="{{ $icon }}"></i>
    @endif
    <span>{{ $slot }}</span>
</button>