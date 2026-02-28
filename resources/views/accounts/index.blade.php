@extends('layouts.app')

@section('title', 'دليل الحسابات')

@section('content')
<div class="container-fluid">

    {{-- العنوان + أزرار الإضافة/الاستيراد/التصدير --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>دليل الحسابات</h4>

        <div class="btn-group">
            <a href="{{ route('accounts.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> إضافة حساب
            </a>

            {{-- استيراد (يفتح مودال اختيار ملف) --}}
            <button type="button" class="btn btn-outline-secondary"
                    data-bs-toggle="modal" data-bs-target="#importAccountsModal">
                <i class="bi bi-file-earmark-arrow-up"></i> استيراد
            </button>

            {{-- تصدير (يفترض وجود راوت accounts.export) --}}
            <a href="{{ route('accounts.export') }}"
               class="btn btn-outline-success">
                <i class="bi bi-file-earmark-spreadsheet"></i> تصدير
            </a>
        </div>
    </div>

    {{-- رسائل النجاح/الأخطاء --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">تحقق من الحقول المدخلة.</div>
    @endif
 {{-- فلتر مشترك للجدول والشجرة --}}
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label">بحث في الحسابات (الكود أو الاسم)</label>
            <input type="text" id="accountsFilterInput"
                   class="form-control"
                   placeholder="اكتب جزء من كود الحساب أو اسمه...">
        </div>
    </div>
    {{-- الشجرة المحاسبية (فوق الفلتر والجدول) --}}
    <div class="row mb-3">
        <div class="col-12">
            {{-- هنا التحكم في ارتفاع الشجرة + السكول --}}
            <div style="max-height: 420px; overflow-y: auto; overflow-x: hidden;">
                @include('accounts._tree', ['treeRoots' => $treeRoots])
            </div>
        </div>
    </div>

   

    {{-- الجدول المسطّح --}}
    <div class="row">
        <div class="col-12 mb-3">

            <div class="card">
                <div class="card-header">
                    <strong>قائمة الحسابات</strong>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered text-center align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>كود الحساب</th>
                                <th>اسم الحساب</th>
                                <th>نوع الحساب</th>
                                <th>الحساب الأب</th>
                                <th>المستوى</th>
                                <th>الحالة</th>
                                <th width="200">إجراءات</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse($accounts as $account)
                            <tr data-account-row
                                data-code="{{ $account->code }}"
                                data-name="{{ $account->name }}">
                                {{-- رقم الصف مع مراعاة الباجينيشن --}}
                                <td>
                                    {{ $loop->iteration + ($accounts->currentPage() - 1) * $accounts->perPage() }}
                                </td>

                                <td>{{ $account->code }}</td>
                                <td class="text-start">{{ $account->name }}</td>
                                <td>{{ $account->type?->name }}</td>
                                <td>
                                    @if($account->parent)
                                        {{ $account->parent->code }} - {{ $account->parent->name }}
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $account->level }}</td>
                                <td>
                                    @if($account->is_active)
                                        <span class="badge bg-success">مفعّل</span>
                                    @else
                                        <span class="badge bg-danger">معطّل</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('accounts.edit', $account->id) }}"
                                       class="btn btn-sm btn-warning">
                                        تعديل
                                    </a>

                                    <form action="{{ route('accounts.destroy', $account->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                onclick="return confirm('هل تريد حذف هذا الحساب؟')">
                                            حذف
                                        </button>
                                    </form>

                                    @if($account->deleted_at)
                                        <form action="{{ route('accounts.restore', $account->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-sm btn-success">
                                                استعادة
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">لا توجد حسابات مسجلة.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    {{-- الباجينيشن + ملخص السجلات --}}
                    <div class="mt-3 d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <div class="small text-muted">
                            عرض
                            {{ $accounts->firstItem() ?? 0 }}
                            إلى
                            {{ $accounts->lastItem() ?? 0 }}
                            من
                            {{ $accounts->total() }}
                            حساب
                        </div>

                        <div>
                            {{ $accounts->onEachSide(1)->links('vendor.pagination.bootstrap-5-rtl') }}
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

{{-- مودال استيراد الحسابات من ملف إكسل --}}
<div class="modal fade" id="importAccountsModal" tabindex="-1" aria-labelledby="importAccountsLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('accounts.import') }}" method="POST" enctype="multipart/form-data" class="modal-content">
        @csrf
        <div class="modal-header">
            <h5 class="modal-title" id="importAccountsLabel">استيراد دليل الحسابات من إكسل</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">اختر ملف إكسل</label>
                <input type="file" name="file" class="form-control"
                       accept=".xlsx,.xls,.csv" required>
                <small class="text-muted">
                    الصيغ المدعومة: xlsx, xls, csv
                </small>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-upload"></i> استيراد
            </button>
        </div>
    </form>
  </div>
</div>

{{-- سكربت الفلترة + التحكم في الشجرة --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ========= فلترة الجدول والشجرة =========
    const filterInput = document.getElementById('accountsFilterInput');

    function applyFilter() {
        const term = (filterInput.value || '').trim().toLowerCase();

        // فلترة الجدول
        document.querySelectorAll('tr[data-account-row]').forEach(function (row) {
            const code = (row.dataset.code || '').toLowerCase();
            const name = (row.dataset.name || '').toLowerCase();

            if (!term || code.includes(term) || name.includes(term)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });

        // فلترة الشجرة (بشكل بسيط على كل عقدة)
        document.querySelectorAll('.account-tree-item').forEach(function (li) {
            const code = (li.dataset.code || '').toLowerCase();
            const name = (li.dataset.name || '').toLowerCase();

            if (!term || code.includes(term) || name.includes(term)) {
                li.style.display = '';
            } else {
                li.style.display = 'none';
            }
        });
    }

    if (filterInput) {
        filterInput.addEventListener('input', applyFilter);
    }

    // ========= توسيع/طي الشجرة =========
    function initTreeToggle() {
        document.querySelectorAll('.tree-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const nodeId   = this.dataset.nodeId;
                const children = document.querySelector('.tree-children[data-parent-id="' + nodeId + '"]');
                if (!children) return;

                const icon     = this.querySelector('i');
                const isHidden = (children.style.display === '' || children.style.display === 'none');

                if (isHidden) {
                    children.style.display = 'block';
                    if (icon) {
                        icon.classList.remove('bi-plus-square');
                        icon.classList.add('bi-dash-square');
                    }
                } else {
                    children.style.display = 'none';
                    if (icon) {
                        icon.classList.remove('bi-dash-square');
                        icon.classList.add('bi-plus-square');
                    }
                }
            });
        });

        // توسيع الكل
        const expandAllBtn = document.getElementById('expandAllTree');
        const collapseAllBtn = document.getElementById('collapseAllTree');

        if (expandAllBtn) {
            expandAllBtn.addEventListener('click', function () {
                document.querySelectorAll('.tree-children').forEach(function (ul) {
                    ul.style.display = 'block';
                });
                document.querySelectorAll('.tree-toggle i').forEach(function (icon) {
                    icon.classList.remove('bi-plus-square');
                    icon.classList.add('bi-dash-square');
                });
            });
        }

        // طي الكل
        if (collapseAllBtn) {
            collapseAllBtn.addEventListener('click', function () {
                document.querySelectorAll('.tree-children').forEach(function (ul) {
                    ul.style.display = 'none';
                });
                document.querySelectorAll('.tree-toggle i').forEach(function (icon) {
                    icon.classList.remove('bi-dash-square');
                    icon.classList.add('bi-plus-square');
                });
            });
        }
    }

    initTreeToggle();
});
</script>
@endsection
