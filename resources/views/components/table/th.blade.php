@props([
'align' => 'right',
'width' => null,
'nowrap' => false,
'colspan' => null, {{-- ✅ لدعم دمج الأعمدة --}}
'rowspan' => null, {{-- ✅ لدعم دمج الصفوف --}}
'class' => '',
])

<th
    @if($width) style="width: {{ $width }}" @endif
    @if($colspan) colspan="{{ $colspan }}" @endif
    @if($rowspan) rowspan="{{ $rowspan }}" @endif
    class="
        py-1.5 px-3
        text-{{ $align }}
        font-semibold
        bg-slate-100
        border-b border-slate-200
        text-slate-700
        {{ $nowrap ? 'whitespace-nowrap' : '' }}
        {{ $class }}
    ">
    {{ $slot }}
</th>