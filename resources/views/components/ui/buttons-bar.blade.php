@props([
'isEdit' => false, 'canCreate' => false, 'canPrint' => false, 'isLocked' => false,
'createRoute' => null, 'exitUrl' => url('/'), 'searchHref' => '#listCard',
'createPerm' => 'simple_journal_entries.create', 'printPerm' => 'simple_journal_entries.print',
'showSaveOrAdd' => true, 'showEdit' => true, 'showRefresh' => true,
'showSearch' => true, 'showPrint' => true, 'showExit' => true,

// جديد: لفرض نفس الستايل على كل الأزرار
'uniformVariant' => 'outline', // null لتعطيله، أو 'outline' لتطبيقه
'uniformClass' => 'outline-b', // اتركه فارغ لو ما تبغاه
'class' => 'flex flex-wrap justify-center gap-2 mt-1 buttons-content',
])

@php
// دوال صغيرة لاختيار الستايل الموحّد إن وُجد
$V = fn ($fallback) => $uniformVariant ? $uniformVariant : $fallback;
$C = fn ($extra='') => trim(($uniformClass ? $uniformClass.' ' : '').$extra);
@endphp

<div {{ $attributes->merge(['class' => $class]) }}>

    {{-- حفظ / إضافة --}}
    @if($showSaveOrAdd)
    @if(!$isEdit)
    @if($canCreate)
    <x-ui.button type="submit" icon="fas fa-save" :variant="$V('secondary')" class="{{ $C() }}">حفظ</x-ui.button>
    @else
    <x-ui.button type="button" icon="fas fa-save" :variant="$V('secondary')"
        class="{{ $C('opacity-60 cursor-not-allowed') }}"
        data-action="no-perm" data-required-perm="{{ $createPerm }}">حفظ</x-ui.button>
    @endif
    @else
    @if($canCreate && $createRoute)
    <x-ui.button href="{{ $createRoute }}" icon="fas fa-plus" :variant="$V('secondary')" class="{{ $C() }}">إضافة</x-ui.button>
    @else
    <x-ui.button type="button" icon="fas fa-plus" :variant="$V('secondary')"
        class="{{ $C('opacity-60 cursor-not-allowed') }}"
        data-action="no-perm" data-required-perm="{{ $createPerm }}">إضافة</x-ui.button>
    @endif
    @endif
    @endif

    {{-- تعديل --}}
    @if($showEdit)
    <x-ui.button id="btnEditCurrent" type="button" icon="fas fa-edit" :variant="$V('outline')"
        class="{{ $C('font-semibold') }} {{ $isLocked ? 'hidden' : '' }}">تعديل</x-ui.button>
    @endif

    {{-- تحديث --}}
    @if($showRefresh)
    <x-ui.button id="btnResetForm" type="button" icon="fas fa-sync" :variant="$V('outline')" class="{{ $C('font-semibold') }}">تحديث</x-ui.button>
    @endif

    {{-- بحث --}}
    @if($showSearch)
    <x-ui.button id="btnGotoSearch" href="{{ $searchHref }}" icon="fas fa-search" :variant="$V('outline')" class="{{ $C('font-semibold') }}">بحث</x-ui.button>
    @endif

    {{-- طباعة --}}
    @if($showPrint)
    @if($canPrint)
    <x-ui.button id="btnPrint" type="button" icon="fas fa-print" :variant="$V('primary')" class="{{ $C('font-semibold') }}">طباعة</x-ui.button>
    @else
    <x-ui.button id="btnPrint" type="button" icon="fas fa-print" :variant="$V('primary')"
        class="{{ $C('font-semibold opacity-60 cursor-not-allowed') }}"
        data-action="no-perm" data-required-perm="{{ $printPerm }}">طباعة</x-ui.button>
    @endif
    @endif

    {{-- خروج --}}
    @if($showExit)
    <x-ui.button id="btnExit" type="button" icon="fas fa-sign-out-alt" :variant="$V('outline')" class="{{ $C('font-semibold') }}"
        data-url="{{ $exitUrl }}">خروج</x-ui.button>
    @endif

    {{ $slot }}
</div>