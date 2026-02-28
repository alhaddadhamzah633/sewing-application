@props(['p' => 'p-1'])
<div {{ $attributes->merge(['class' => "card border border-slate-200 rounded-lg shadow-sm max-w-2xl mx-auto sticky top-0 z-30 $p "]) }}>
    {{ $slot }}
</div>