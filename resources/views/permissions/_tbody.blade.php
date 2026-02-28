@props(['permissions'])

@forelse($permissions as $row)
@include('permissions._row', ['row' => $row])
@empty
<tr>
    <td colspan="10" class="py-6 px-4 text-center text-gray-500">لا توجد صلاحيات</td>
</tr>
@endforelse