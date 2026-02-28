@props(['href'=>'#','action'=>null,'url'=>null,'title'=>null,'tone'=>'default','size'=>'9','rounded'=>'rounded'])
@php
$finalUrl = $url ?: $href;
$map = [
'default'=>'border-slate-200 hover:bg-slate-100',
'primary'=>'border-blue-200 hover:bg-blue-50',
'green'=>'border-green-200 hover:bg-green-50',
'amber'=>'border-amber-200 hover:bg-amber-50',
'red'=>'border-red-200 hover:bg-red-50',
];
@endphp
<a href="{{ $href }}"
    data-action="{{ $action }}"
    data-url="{{ $finalUrl }}"
    title="{{ $title }}"
    {{ $attributes->merge(['class'=>"inline-flex items-center justify-center h-{$size} w-{$size} {$rounded} border ".($map[$tone]??$map['default'])." transition-colors"]) }}>
    {{ $slot }}
</a>