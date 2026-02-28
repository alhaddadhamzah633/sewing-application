{{-- resources/views/audit-trails/_row.blade.php --}}
@props(['row'])

@php
/** @var \App\Models\AuditTrail $row */
$row->loadMissing('changedByUser');

// لون نوع العملية
$typeTone = match($row->ChangeType) {
'I' => 'green', // Insert
'U' => 'amber', // Update
'D' => 'red', // Delete
default => 'slate'
};

// الصلاحيات
$u = auth()->user();
$canRead = $canRead ?? ($u?->hasPermission('audit_trails.read') ?? false);
$canDelete = $canDelete ?? ($u?->hasPermission('audit_trails.delete') ?? false);

// الروابط
$showUrl = route('audit-trails.show', $row);
$delUrl = route('audit-trails.destroy', $row);
@endphp

<x-table.tr id="row-{{ $row->id }}">
    {{-- 1) المعرف (مخفي) --}}
    <x-table.td class="hidden">{{ $row->id }}</x-table.td>

    {{-- 2) تاريخ التغيير --}}
    <x-table.td class="whitespace-nowrap font-mono">
        {{ optional($row->ChangeDate)?->format('Y-m-d H:i:s') ?? '—' }}
    </x-table.td>

    {{-- 3) اسم الجدول --}}
    <x-table.td>{{ $row->TableName }}</x-table.td>

    {{-- 4) رقم السجل --}}
    <x-table.td>{{ $row->RecordID }}</x-table.td>

    {{-- 5) نوع التغيير --}}
    <x-table.td>
        <x-ui.badge :tone="$typeTone">
            <i class="fas 
                @if($row->ChangeType === 'I') fa-plus 
                @elseif($row->ChangeType === 'U') fa-pen 
                @elseif($row->ChangeType === 'D') fa-trash 
                @else fa-circle-question 
                @endif
            "></i>
            {{ $row->ChangeType }}
        </x-ui.badge>
    </x-table.td>

    {{-- 6) المستخدم الذي قام بالتغيير --}}
    <x-table.td>
        {{ $row->changedByUser?->name ?? $row->ChangedBy ?? '—' }}
    </x-table.td>

    {{-- 7) التفاصيل --}}
    <x-table.td class="truncate max-w-xs" title="{{ $row->Details }}">
        {{ \Illuminate\Support\Str::limit($row->Details, 80) ?: '—' }}
    </x-table.td>

    {{-- 8) الإجراءات --}}
    <x-table.td>
        <div class="flex gap-2">

            {{-- عرض --}}
            <x-ui.icon-link
                :href="$showUrl"
                :url="$showUrl"
                action="{{ $canRead ? 'show' : 'no-perm' }}"
                :title="$canRead ? 'عرض تفاصيل السجل' : 'ليست لديك صلاحية العرض'"
                :class="$canRead ? '' : 'opacity-60 pointer-events-none'"
                data-required-perm="audit_trails.read">
                <i class="fas fa-eye"></i>
            </x-ui.icon-link>

            {{-- حذف --}}
            <x-ui.icon-link
                :href="$delUrl"
                :url="$delUrl"
                action="{{ $canDelete ? 'delete' : 'no-perm' }}"
                :title="$canDelete ? 'حذف السجل' : 'ليست لديك صلاحية الحذف'"
                tone="red"
                :class="$canDelete ? '' : 'opacity-60 pointer-events-none'"
                data-required-perm="audit_trails.delete">
                <i class="fas fa-trash"></i>
            </x-ui.icon-link>

        </div>
    </x-table.td>
</x-table.tr>