@props(['label' => '', 'for' => '', 'required' => false, 'class' => ''])

<div id="currency_compoentent" class="flex items-center  {{ $class }}" dir="rtl">
    <label for="{{ $for }}" class="shrink-0 text-sm whitespace-nowrap">
        {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
    </label>
    <div class="flex-1 min-w-0">
        {{ $slot }}
    </div>
</div>