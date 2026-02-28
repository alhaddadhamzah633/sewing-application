@php
$u = auth()->user();
$canRead = $u && $u->hasPermission('audit_trails.read');
$canDelete = $u && $u->hasPermission('audit_trails.delete');
@endphp

@forelse($auditTrails as $row)
@include('audit-trails._row', ['row'=>$row])
@empty
<tr>
    <td colspan="8" class="py-6 px-4 text-center text-gray-500">لا توجد سجلات</td>
</tr>
@endforelse