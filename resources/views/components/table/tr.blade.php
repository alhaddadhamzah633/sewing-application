@props([
'id' => null,
'dataId' => null,
'hover' => true,
'clickable' => false,
'highlight' => false,
'border' => true,
'class' => '',
])

<tr
  {{ $attributes }} {{-- ✅ هذا السطر هو المفتاح --}}
  @if($id) id="{{ $id }}" @endif
  @if($dataId) data-id="{{ $dataId }}" @endif
  class="
        {{ $hover ? 'hover:bg-slate-50' : '' }}
        {{ $clickable ? 'cursor-pointer' : '' }}
        {{ $highlight ? 'bg-amber-50' : '' }}
        {{ $border ? 'border-t' : '' }}
        {{ $class }}
    ">
  {{ $slot }}
</tr>