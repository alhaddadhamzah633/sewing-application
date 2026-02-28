{{-- resources/views/roles/_row.blade.php --}}
@props(['row'])

@php
/** @var \App\Models\Role $row */
$row->loadMissing(['permissions', 'users']);
$row->loadCount('users');

$perms = $row->permissions->pluck('PermissionName')->join('، ');

// صلاحيات المستخدم الحالي
$u = auth()->user();
$canRead = $canRead ?? ($u?->hasPermission('roles.read') ?? false);
$canUpdate = $canUpdate ?? ($u?->hasPermission('roles.update') ?? false);
$canDelete = $canDelete ?? ($u?->hasPermission('roles.delete') ?? false);
$canActivate = $canActivate ?? ($u?->hasPermission('roles.update') ?? false);
$canDeactivate = $canDeactivate ?? ($u?->hasPermission('roles.update') ?? false);

// الروابط
$showUrl = route('roles.show', $row);
$editUrl = route('roles.edit', $row);
$activateUrl = route('roles.activate', $row);
$deactivateUrl = route('roles.deactivate', $row);
$delUrl = route('roles.destroy', $row);
@endphp

<x-table.tr id="row-{{ $row->id }}">
    {{-- 1) المعرف (مخفي) --}}
    <x-table.td class="hidden">{{ $row->id }}</x-table.td>

    {{-- 2) اسم الدور --}}
    <x-table.td class="font-semibold">{{ $row->RoleName }}</x-table.td>

    {{-- 3) الوصف --}}
    <x-table.td class="truncate max-w-xs" title="{{ $row->Description }}">
        {{ \Illuminate\Support\Str::limit($row->Description, 60) ?: '—' }}
    </x-table.td>

    {{-- 4) عدد المستخدمين --}}
    <x-table.td class="text-center">{{ $row->users_count }}</x-table.td>

    {{-- 5) الصلاحيات المختصرة --}}
    <x-table.td class="truncate max-w-sm" title="{{ $perms }}">
        {{ \Illuminate\Support\Str::limit($perms, 60) ?: '—' }}
    </x-table.td>

    {{-- 6) الحالة --}}
    <x-table.td>
        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold
            {{ $row->isActive ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
            <i class="fas {{ $row->isActive ? 'fa-check' : 'fa-ban' }} ml-1"></i>
            {{ $row->isActive ? 'مفعّل' : 'معطّل' }}
        </span>
    </x-table.td>

    {{-- 7) الإجراءات --}}
    <x-table.td>
        <div class="flex flex-wrap gap-2">

            {{-- عرض --}}
            <x-ui.icon-link
                :href="$showUrl"
                :url="$showUrl"
                :action="$canRead ? 'show' : 'no-perm'"
                :title="$canRead ? 'عرض' : 'لا تملك صلاحية العرض'"
                :class="$canRead ? '' : 'opacity-60 pointer-events-none'"
                data-required-perm="roles.read">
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
                data-required-perm="roles.update">
                <i class="fas fa-edit"></i>
            </x-ui.icon-link>

            {{-- تفعيل / تعطيل --}}
            @if($row->isActive)
            <x-ui.icon-link
                :href="$deactivateUrl"
                :url="$deactivateUrl"
                :action="$canDeactivate ? 'deactivate' : 'no-perm'"
                :title="$canDeactivate ? 'تعطيل الدور' : 'لا تملك صلاحية التعطيل'"
                tone="amber"
                :class="$canDeactivate ? '' : 'opacity-60 pointer-events-none'"
                data-required-perm="roles.update">
                <i class="fas fa-toggle-off"></i>
            </x-ui.icon-link>
            @else
            <x-ui.icon-link
                :href="$activateUrl"
                :url="$activateUrl"
                :action="$canActivate ? 'activate' : 'no-perm'"
                :title="$canActivate ? 'تفعيل الدور' : 'لا تملك صلاحية التفعيل'"
                tone="green"
                :class="$canActivate ? '' : 'opacity-60 pointer-events-none'"
                data-required-perm="roles.update">
                <i class="fas fa-toggle-on"></i>
            </x-ui.icon-link>
            @endif

            {{-- حذف --}}
            <x-ui.icon-link
                :href="$delUrl"
                :url="$delUrl"
                :action="$canDelete ? 'delete' : 'no-perm'"
                :title="$canDelete ? 'حذف الدور' : 'لا تملك صلاحية الحذف'"
                tone="red"
                :class="$canDelete ? '' : 'opacity-60 pointer-events-none'"
                data-required-perm="roles.delete">
                <i class="fas fa-trash"></i>
            </x-ui.icon-link>
        </div>
    </x-table.td>
</x-table.tr>