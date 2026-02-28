@extends('layouts.app')

@section('title', 'إدارة أنواع الإكسسوارات')

@section('content')
<div class="container-fluid" dir="rtl">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">إدارة أنواع الإكسسوارات</h4>
        <button class="btn btn-primary" onclick="openCreateModal()">
            <i class="bi bi-plus-circle me-1"></i> إضافة نوع جديد
        </button>
    </div>

    {{-- تنبيهات --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle me-1"></i> حدثت أخطاء في الإدخال.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- فلاتر وبحث --}}
    <form method="get" class="row g-2 align-items-end mb-3">
        <div class="col-md-4">
            <label class="form-label">بحث بالاسم</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="مثال: أزرار، سوستة ...">
        </div>
        <div class="col-md-3">
            <label class="form-label">الحالة</label>
            <select name="status" class="form-select">
                <option value="">الكل (غير المحذوف)</option>
                <option value="active" {{ request('status')==='active' ? 'selected' : '' }}>مفعل</option>
                <option value="inactive" {{ request('status')==='inactive' ? 'selected' : '' }}>غير مفعل</option>
                <option value="trashed" {{ request('status')==='trashed' ? 'selected' : '' }}>سلة المحذوفات</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-outline-secondary w-100">
                <i class="bi bi-search me-1"></i> تطبيق
            </button>
        </div>
        @if(request()->hasAny(['q','status']))
            <div class="col-md-2">
                <a href="{{ route('accessory-types.index') }}" class="btn btn-outline-dark w-100">
                    <i class="bi bi-x-circle me-1"></i> مسح
                </a>
            </div>
        @endif
    </form>

    {{-- الجدول --}}
    <div class="card table-card">
        <div class="card-body table-responsive">
            <table class="table table-striped align-middle">
                <thead class="table-header-custom">
                    <tr>
                        <th width="6%">#</th>
                        <th>النوع</th>
                        <th width="12%">الحالة</th>
                        <th width="18%">تاريخ الإنشاء</th>
                        <th width="24%">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($types as $type)
                        <tr @if($type->deleted_at) class="table-danger" @endif>
                            <td>{{ $loop->iteration + ($types->currentPage()-1)*$types->perPage() }}</td>
                            <td class="fw-semibold">{{ $type->type }}</td>
                            <td>
                                @if(!$type->deleted_at)
                                    <span class="badge {{ $type->active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $type->active ? 'مفعل' : 'غير مفعل' }}
                                    </span>
                                @else
                                    <span class="badge bg-danger">محذوف</span>
                                @endif
                            </td>
                            <td>{{ $type->created_at?->format('Y-m-d H:i') }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    @if(!$type->deleted_at)
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            onclick="openEditModal({{ $type->id }}, '{{ e($type->type) }}', {{ $type->active ? 'true' : 'false' }})">
                                            <i class="bi bi-pencil me-1"></i> تعديل
                                        </button>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-{{ $type->active ? 'warning' : 'success' }}"
                                            data-toggle-url="{{ route('accessory-types.toggle', $type) }}"
                                            onclick="toggleActive(this)">
                                            <i class="bi {{ $type->active ? 'bi-slash-circle' : 'bi-check-circle' }} me-1"></i>
                                            {{ $type->active ? 'إلغاء التفعيل' : 'تفعيل' }}
                                        </button>

                                        <form class="d-inline" method="POST" action="{{ route('accessory-types.destroy', $type) }}" onsubmit="return confirm('تأكيد حذف هذا النوع؟');">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i> حذف
                                            </button>
                                        </form>
                                    @else
                                        <form class="d-inline" method="POST" action="{{ route('accessory-types.restore', $type->id) }}">
                                            @csrf
                                            <button class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-arrow-counterclockwise me-1"></i> استرجاع
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-tag display-5 d-block mb-2"></i>
                                لا توجد بيانات
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3">
                {{ $types->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

{{-- مودال (إضافة/تعديل) --}}
<div class="modal fade" id="typeModal" tabindex="-1" aria-labelledby="typeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="typeForm" class="modal-content" method="POST" action="{{ route('accessory-types.store') }}">
            @csrf
            <input type="hidden" name="_method" id="methodField" value="POST">

            <div class="modal-header">
                <h5 class="modal-title" id="typeModalLabel">إضافة نوع جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body" dir="rtl">
                <div class="mb-3">
                    <label class="form-label fw-bold">اسم النوع <span class="text-danger">*</span></label>
                    <input type="text" name="type" id="typeInput" class="form-control" required maxlength="100" placeholder="مثال: أزرار، سوستة، أكتاف...">
                </div>

                <div class="form-check">
                    {{-- لإرسال false عند إلغاء التعليم --}}
                    <input type="hidden" name="active" value="0">
                    <input class="form-check-input" type="checkbox" name="active" id="activeInput" value="1" checked>
                    <label class="form-check-label" for="activeInput">
                        مفعل
                    </label>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i> إلغاء
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i> حفظ
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.table-header-custom th{background:#f8fafc;color:#334155}
.table-card{border:1px solid #e2e8f0;border-radius:12px}
</style>

<script>
let typeModal;
document.addEventListener('DOMContentLoaded', () => {
    typeModal = new bootstrap.Modal(document.getElementById('typeModal'));
});

function openCreateModal(){
    const form = document.getElementById('typeForm');
    form.action = "{{ route('accessory-types.store') }}";
    document.getElementById('methodField').value = 'POST';
    document.getElementById('typeModalLabel').textContent = 'إضافة نوع جديد';
    document.getElementById('typeInput').value = '';
    document.getElementById('activeInput').checked = true;
    typeModal.show();
}

function openEditModal(id, name, active){
    const form = document.getElementById('typeForm');
    form.action = "{{ route('accessory-types.index') }}/" + id;
    document.getElementById('methodField').value = 'PUT';
    document.getElementById('typeModalLabel').textContent = 'تعديل النوع';
    document.getElementById('typeInput').value = name;
    document.getElementById('activeInput').checked = !!active;
    typeModal.show();
}

function toggleActive(btn){
    const url = btn.getAttribute('data-toggle-url');
    btn.disabled = true;
    fetch(url, {
        method: 'PATCH',
        headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json'}
    }).then(r => r.json())
      .then(d => {
          if(d.success){ location.reload(); }
          else { alert('تعذر تحديث الحالة'); btn.disabled = false; }
      })
      .catch(() => { alert('خطأ في الاتصال'); btn.disabled = false; });
}
</script>
@endsection
