@props(['p' => 'p-0'])
<div {{ $attributes->merge(['class' => "card border border-slate-200 rounded-lg shadow-sm max-w-9x  $p"]) }}>
    {{ $slot }}
</div>