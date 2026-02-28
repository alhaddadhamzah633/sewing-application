@props([
'align' => 'right', {{-- left | right | center --}}
'width' => null,
'nowrap' => false,
'bold' => false,
'colspan' => null, {{-- ✅ دمج أعمدة --}}
'rowspan' => null, {{-- ✅ دمج صفوف (أضفناه للتوحيد) --}}
'class' => '',
])

<td
    @if($width) style="width: {{ $width }}" @endif
    @if($colspan) colspan="{{ $colspan }}" @endif
    @if($rowspan) rowspan="{{ $rowspan }}" @endif
    class="
    py-1 px-3
    text-{{ $align }}
    {{ $nowrap ? 'whitespace-nowrap' : '' }}
    {{ $bold ? 'font-semibold' : '' }}
    border-b border-slate-100
    text-slate-800
    {{ $class }}
  ">
    {{ $slot }}
</td>