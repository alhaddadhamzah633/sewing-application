@props([
'id' => null,
'hover' => true,
'striped' => true,
'colgroup' => null,
'totalCols' => null,
'bordered' => false, {{-- ✅ لتفعيل حدود الخلايا لهذا الجدول فقط --}}
])

@php
// كلاسات الجدول
$tableClass = 'min-w-full text-sm text-slate-800 border-collapse w-full';
if ($bordered) $tableClass .= ' tbl-bordered'; // يفعّل الحدود فقط عند الطلب

// كلاسات tbody: نعطّل divide-y إذا الجدول مفعّل bordered لتفادي ازدواج الحدود
$tbodyClass = $striped && !$bordered ? 'divide-y divide-slate-100' : '';
@endphp

<div class="overflow-x-auto border rounded-lg bg-white shadow-sm">
    <table @if($id) id="{{ $id }}" @endif class="{{ $tableClass }} tbl-bordered">
        {{-- مجموعة الأعمدة --}}
        @if($colgroup)
        <colgroup>{!! $colgroup !!}</colgroup>
        @endif

        {{-- الرأس --}}
        @isset($head)
        <thead class="bg-slate-50 border-b text-slate-700">
            {{ $head }}
        </thead>
        @endisset

        {{-- الجسم --}}
        @if (trim($slot))
        <tbody class="{{ $tbodyClass }}">
            {{ $slot }}
        </tbody>
        @endif

        {{-- التذييل --}}
        @isset($foot)
        <tfoot class="bg-slate-50 font-semibold border-t">
            {{ $foot }}
        </tfoot>
        @endisset
    </table>
</div>