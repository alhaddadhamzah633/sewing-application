@props([
'type' => 'text',
'name',
'id' => null,
'value' => null,
'required' => false,
'step' => null,
'min' => null,
'max' => null,
'placeholder' => null,
'class' => '',
'disabled' => false,'readonly' => false,
])
<input
    type="{{ $type }}"
    name="{{ $name }}"
    @if($id) id="{{ $id }}" @endif
    @if(!is_null($value)) value="{{ $value }}" @endif
    @if($required) required @endif
    @if(!is_null($step)) step="{{ $step }}" @endif
    @if(!is_null($min)) min="{{ $min }}" @endif
    @if(!is_null($max)) max="{{ $max }}" @endif
    @if($disabled) disabled @endif
    @if($readonly) readonly @endif
    @if(!is_null($placeholder)) placeholder="{{ $placeholder }}" @endif
    {{ $attributes->merge(['class' => "w-full border rounded-lg px-2 py-1 {$class}"]) }} />