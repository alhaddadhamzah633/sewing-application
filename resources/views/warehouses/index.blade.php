@extends('layouts.app')

@section('title', 'المستودعات')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="bi bi-building me-2"></i> إدارة المستودعات
                    </h4>
                    @if(auth()->user()->hasPermission('warehouses.create'))
                        <a href="{{ route('warehouses.create') }}" class="btn btn-light">
                            <i class="bi bi-plus-circle me-1"></i> إضافة مستودع جديد
                        </a>
                    @endif
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <!-- فلاتر البحث -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="text" class="form-control" id="searchInput" placeholder="بحث عن مستودع...">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="statusFilter">
                                <option value="">الكل - جميع الحالات</option>
                                <option value="active">نشط فقط</option>
                                <option value="inactive">غير نشط فقط</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="defaultFilter">
                                <option value="">الكل - جميع الأنواع</option>
                                <option value="default">المستودع الافتراضي فقط</option>
                                <option value="non-default">المستودعات الأخرى</option>
                            </select>
                        </div>
                    </div>

                    <!-- جدول المستودعات -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-striped align-middle" id="warehousesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th style="width: 100px;">الكود</th>
                                    <th>اسم المستودع</th>
                                    <th>الشركة</th>
                                    <th style="width: 120px;">الحالة</th>
                                    <th style="width: 120px;">افتراضي</th>
                                    <th style="width: 150px;">تاريخ الإنشاء</th>
                                    <th style="width: 120px;">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($warehouses as $index => $warehouse)
                                    <tr data-status="{{ $warehouse->active ? 'active' : 'inactive' }}" 
                                        data-default="{{ $warehouse->is_default ? 'default' : 'non-default' }}">
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $warehouse->code }}</span>
                                        </td>
                                        <td>
                                            <strong>{{ $warehouse->name }}</strong>
                                            @if($warehouse->is_default)
                                                <span class="badge bg-primary ms-2">
                                                    <i class="bi bi-star-fill"></i> افتراضي
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($warehouse->company)
                                                <span class="badge bg-info text-dark">{{ $warehouse->company->name }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($warehouse->active)
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i> نشط
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    <i class="bi bi-x-circle me-1"></i> غير نشط
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($warehouse->is_default)
                                                <span class="badge bg-primary">
                                                    <i class="bi bi-check-lg me-1"></i> نعم
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-x-lg me-1"></i> لا
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $warehouse->created_at->format('d/m/Y') }}<br>
                                                {{ $warehouse->created_at->format('h:i A') }}
                                            </small>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm" role="group">
                                                @if(auth()->user()->hasPermission('warehouses.read'))
                                                    <a href="{{ route('warehouses.show', $warehouse->id) }}" 
                                                       class="btn btn-info" title="عرض">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                @endif
                                                
                                                @if(auth()->user()->hasPermission('warehouses.update'))
                                                    <a href="{{ route('warehouses.edit', $warehouse->id) }}" 
                                                       class="btn btn-warning" title="تعديل">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                @endif
                                                
                                                @if(auth()->user()->hasPermission('warehouses.delete'))
                                                    <button type="button" 
                                                            class="btn btn-danger delete-btn" 
                                                            data-id="{{ $warehouse->id }}"
                                                            data-name="{{ $warehouse->name }}"
                                                            title="حذف"
                                                            {{ $warehouse->is_default ? 'disabled' : '' }}
                                                            {{ $warehouse->balances()->count() > 0 ? 'disabled' : '' }}>
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @endif
                                            </div>
                                            
                                            @if($warehouse->is_default)
                                                <div class="text-danger small mt-1">
                                                    <i class="bi bi-info-circle me-1"></i> لا يمكن الحذف (افتراضي)
                                                </div>
                                            @elseif($warehouse->balances()->count() > 0)
                                                <div class="text-warning small mt-1">
                                                    <i class="bi bi-info-circle me-1"></i> لا يمكن الحذف (يوجد رصيد)
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                            <p class="text-muted mb-0">لا يوجد مستودعات مسجلة</p>
                                            @if(auth()->user()->hasPermission('warehouses.create'))
                                                <a href="{{ route('warehouses.create') }}" class="btn btn-primary mt-2">
                                                    <i class="bi bi-plus-circle me-1"></i> إضافة مستودع أول
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($warehouses->hasPages())
                        <div class="mt-4">
                            {{ $warehouses->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal تأكيد الحذف -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle me-2"></i> تأكيد الحذف
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">هل أنت متأكد من حذف المستودع التالي؟</p>
                <div class="alert alert-danger">
                    <strong id="warehouseNameToDelete"></strong>
                </div>
                <p class="text-muted small">
                    <i class="bi bi-info-circle me-1"></i> 
                    سيتم حذف المستودع نهائيًا ولا يمكن استرجاعه.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> إلغاء
                </button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> حذف نهائيًا
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // فلتر البحث
    $('#searchInput').on('keyup', function() {
        let value = $(this).val().toLowerCase();
        $('#warehousesTable tbody tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });

    // فلتر الحالة
    $('#statusFilter').on('change', function() {
        let value = $(this).val();
        if(value === '') {
            $('#warehousesTable tbody tr').show();
        } else if(value === 'active') {
            $('#warehousesTable tbody tr').hide();
            $('#warehousesTable tbody tr[data-status="active"]').show();
        } else if(value === 'inactive') {
            $('#warehousesTable tbody tr').hide();
            $('#warehousesTable tbody tr[data-status="inactive"]').show();
        }
    });

    // فلتر المستودع الافتراضي
    $('#defaultFilter').on('change', function() {
        let value = $(this).val();
        if(value === '') {
            $('#warehousesTable tbody tr').show();
        } else if(value === 'default') {
            $('#warehousesTable tbody tr').hide();
            $('#warehousesTable tbody tr[data-default="default"]').show();
        } else if(value === 'non-default') {
            $('#warehousesTable tbody tr').hide();
            $('#warehousesTable tbody tr[data-default="non-default"]').show();
        }
    });

    // زر الحذف
    $('.delete-btn').on('click', function() {
        let warehouseId = $(this).data('id');
        let warehouseName = $(this).data('name');
        
        $('#warehouseNameToDelete').text(warehouseName);
        $('#deleteForm').attr('action', '{{ url("warehouses") }}/' + warehouseId);
        $('#deleteModal').modal('show');
    });

    // تأكيد الحذف
    $('#deleteForm').on('submit', function() {
        $('#deleteModal').modal('hide');
    });
});
</script>
@endpush
@endsection