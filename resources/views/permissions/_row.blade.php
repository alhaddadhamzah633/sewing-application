{{-- resources/views/permissions/_row.blade.php --}}
@props(['row'])

@php
/** @var \App\Models\Permission $row */
$row->loadCount('roles');

// صلاحيات المستخدم الحالي
$u = auth()->user();
$canRead = $canRead ?? ($u?->hasPermission('permissions.read') ?? false);
$canUpdate = $canUpdate ?? ($u?->hasPermission('permissions.update') ?? false);
$canDelete = $canDelete ?? ($u?->hasPermission('permissions.delete') ?? false);
$canActivate = $canActivate ?? ($u?->hasPermission('permissions.update') ?? false);
$canDeactivate = $canDeactivate ?? ($u?->hasPermission('permissions.update') ?? false);

// الروابط
$showUrl = route('permissions.show', $row);
$editUrl = route('permissions.edit', $row);
$activateUrl = route('permissions.activate', $row);
$deactivateUrl = route('permissions.deactivate', $row);
$delUrl = route('permissions.destroy', $row);
@endphp

<x-table.tr id="row-{{ $row->id }}">
    {{-- 1) المعرف (مخفي) --}}
    <x-table.td class="hidden">{{ $row->id }}</x-table.td>

    {{-- 2) اسم الصلاحية --}}
    <x-table.td class="font-semibold">{{ $row->PermissionName }}</x-table.td>

    {{-- 3) الوصف --}}
    <x-table.td class="truncate max-w-xs" title="{{ $row->Description }}">
        {{ \Illuminate\Support\Str::limit($row->Description, 80) ?: '—' }}
    </x-table.td>

    {{-- 4) عدد الأدوار المرتبطة --}}
    <x-table.td class="text-center">{{ $row->roles_count }}</x-table.td>

    {{-- 5) الحالة --}}
    <x-table.td>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
            {{ $row->isActive ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
            <i class="fas {{ $row->isActive ? 'fa-check' : 'fa-ban' }} ml-1"></i>
            {{ $row->isActive ? 'مفعّلة' : 'معطّلة' }}
        </span>
    </x-table.td>

    {{-- 6) الإجراءات --}}
    <x-table.td>
        <div class="flex flex-wrap gap-2">

            {{-- عرض --}}
            <x-ui.icon-link
                :href="$showUrl"
                :url="$showUrl"
                :action="$canRead ? 'show' : 'no-perm'"
                :title="$canRead ? 'عرض' : 'لا تملك صلاحية العرض'"
                :class="$canRead ? '' : 'opacity-60 pointer-events-none'"
                data-required-perm="permissions.read">
                <i class="fas fa-eye"></i>
            </x-ui.icon-link>

            {{-- تعديل --}}
            <x-ui.icon-link
                :href="$editUrl"
                :url="$editUrl"
                :action="$canUpdate ? 'edit' : 'no-perm'"
                :title="$canUpdate ? 'تعديل' : 'لا تملك صلاحية التعديل'"
                tone="primary"
                :class="$canUpdate ? '' : 'opacity-60 pointer-events-none'"
                data-required-perm="permissions.update">
                <i class="fas fa-edit"></i>
            </x-ui.icon-link>

            {{-- تفعيل / تعطيل --}}
            @if(!$row->isActive)
            <x-ui.icon-link
                :href="$activateUrl"
                :url="$activateUrl"
                :action="$canActivate ? 'activate' : 'no-perm'"
                :title="$canActivate ? 'تفعيل' : 'لا تملك صلاحية التفعيل'"
                tone="green"
                :class="$canActivate ? '' : 'opacity-60 pointer-events-none'"
                data-required-perm="permissions.activate">
                <i class="fas fa-toggle-on"></i>
            </x-ui.icon-link>
            @else
            <x-ui.icon-link
                :href="$deactivateUrl"
                :url="$deactivateUrl"
                :action="$canDeactivate ? 'deactivate' : 'no-perm'"
                :title="$canDeactivate ? 'تعطيل' : 'لا تملك صلاحية التعطيل'"
                tone="amber"
                :class="$canDeactivate ? '' : 'opacity-60 pointer-events-none'"
                data-required-perm="permissions.deactivate">
                <i class="fas fa-toggle-off"></i>
            </x-ui.icon-link>
            @endif

            {{-- حذف --}}
            <x-ui.icon-link
                :href="$delUrl"
                :url="$delUrl"
                :action="$canDelete ? 'delete' : 'no-perm'"
                :title="$canDelete ? 'حذف' : 'لا تملك صلاحية الحذف'"
                tone="red"
                :class="$canDelete ? '' : 'opacity-60 pointer-events-none'"
                data-required-perm="permissions.delete">
                <i class="fas fa-trash"></i>
            </x-ui.icon-link>
        </div>
    </x-table.td>
</x-table.tr>