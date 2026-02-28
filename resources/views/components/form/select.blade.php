@props([
'name',
'id' => null,
'required' => false,
'class' => '',
])
<select
    name="{{ $name }}"
    @if($id) id="{{ $id }}" @endif
    @if($required) required @endif
    {{ $attributes->merge(['class' => "w-full border rounded-lg px-2 py-1 {$class}"]) }}>
    {{ $slot }}
</select>