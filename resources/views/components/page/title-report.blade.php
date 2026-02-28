{{-- @props(['title' => '', 'icon' => null, 'titleSize' => '2xl', 'titleAlign' => 'center'])

<div class="text-{{ $titleAlign }} text-h">
<h1 class="text-{{ $titleSize }} font-bold flex items-center justify-{{ $titleAlign }} text-slate-700">
    @if($icon)<i class="{{ $icon }}"></i>@endif
    {{ $title }}
</h1>
</div>
--}}
@props([
'title' => '',
'icon' => null,
'titleSize' => '2xl',
'titleAlign' => 'center'
])

<div class="flex items-center text-h justify-between">
    {{-- الفرع أو أي محتوى إضافي في اليمين --}}
    <div class="min-w-[220px]">
        {{ $left ?? '' }}
    </div>

    {{-- العنوان في المنتصف --}}
    <div class="flex-1 text-{{ $titleAlign }}">
        <h1 class="text-{{ $titleSize }} font-bold flex items-center justify-{{ $titleAlign }} text-slate-700">
            @if($icon)
            <i class="{{ $icon }}"></i>
            @endif
            {{ $title }}
        </h1>
    </div>

    {{-- جهة اليسار (اختياري مستقبلًا) --}}
    <div class="min-w-[220px] text-left">
        {{ $right ?? '' }}
    </div>
</div>