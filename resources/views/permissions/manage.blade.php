{{-- resources/views/permissions/manage.blade.php --}}
@extends('layouts.app')

@section('title','الصلاحيات')

@section('content')
@php
    /** @var \App\Models\Permission|null $permission */
    /** @var \Illuminate\Pagination\LengthAwarePaginator $permissions */

    $isEdit     = isset($permission) && $permission;
    $formAction = $isEdit ? route('permissions.update', $permission) : route('permissions.store');

    // صلاحيات
    $u            = auth()->user();
    $canRead      = $u?->hasPermission('permissions.read')      ?? false;
    $canCreate    = $u?->hasPermission('permissions.create')    ?? false;
    $canUpdate    = $u?->hasPermission('permissions.update')    ?? false;
    $canDelete    = $u?->hasPermission('permissions.delete')    ?? false;
    $canActivate  = $u?->hasPermission('permissions.update')    ?? false;
    $canDeactivate= $u?->hasPermission('permissions.update')    ?? false;
    $canPrint     = $u?->hasPermission('permissions.print')     ?? false;
@endphp

<div class="container-fluid py-2" dir="rtl">

    {{-- بطاقة النموذج --}}
    <div class="card table-card mb-3">
        <div class="card-body">
            {{-- رسائل الأخطاء --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            {{-- رسالة نجاح من السيرفر --}}
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle ms-2"></i>{{ session('success') }}
                </div>
            @endif

            <form id="permForm" method="POST" action="{{ $formAction }}">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                {{-- رأس مطابق للأدوار (Bootstrap) --}}
                <div class="row align-items-center mb-4">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <h4 class="mb-0">
                            <i class="fas fa-shield-alt ms-2"></i>
                            إدارة الصلاحيات
                        </h4>
                    </div>

                    <div class="col-md-4 mb-2 mb-md-0">
                        <div class="d-flex align-items-center justify-content-md-center">
                            <label for="updated_at_display" class="form-label mb-0 ms-2">
                                آخر تحديث
                            </label>
                            <input type="date"
                                   name="updated_at_display"
                                   id="updated_at_display"
                                   class="form-control form-control-sm w-auto"
                                   readonly
                                   value="{{ $isEdit ? optional($permission->updated_at)->format('Y-m-d') : now()->toDateString() }}">
                        </div>
                    </div>

                    <div class="col-md-4 text-md-end">
                        <small class="text-muted d-block">المعرف</small>
                        <span id="permIdDisplay"
                              class="badge bg-light text-dark border">
                            {{ $isEdit ? ($permission->id ?? '—') : '—' }}
                        </span>
                    </div>
                </div>

                {{-- الحقول --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="PermissionName" class="form-label">اسم الصلاحية</label>
                            <input type="text"
                                   name="PermissionName"
                                   id="PermissionName"
                                   class="form-control"
                                   maxlength="255"
                                   value="{{ old('PermissionName', $isEdit ? $permission->PermissionName : '') }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="mb-3">
                            <label for="Description" class="form-label">الوصف</label>
                            <input type="text"
                                   name="Description"
                                   id="Description"
                                   class="form-control"
                                   maxlength="500"
                                   placeholder="اختياري"
                                   value="{{ old('Description', $isEdit ? ($permission->Description ?? '') : '') }}">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="isActive" class="form-label">الحالة</label>
                            <select name="isActive" id="isActive" class="form-select">
                                <option value="1"
                                    @selected(old('isActive', $isEdit ? (int)$permission->isActive : 1)==1)>
                                    مفعّلة
                                </option>
                                <option value="0"
                                    @selected(old('isActive', $isEdit ? (int)$permission->isActive : 1)==0)>
                                    معطّلة
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- شريط الأزرار (بديل لـ x-ui.buttons-bar) --}}
                <div class="d-flex flex-wrap gap-2 mt-3">
                    {{-- حفظ / تحديث --}}
                    <button type="submit" id="btnSave" class="btn btn-primary">
                        <i class="fas fa-save ms-1"></i>
                        {{ $isEdit ? 'حفظ' : 'حفظ' }}
                    </button>

                    {{-- جديد (تنظيف النموذج) --}}
                    @if($canCreate)
                        <button type="button" id="btnResetForm" class="btn btn-outline-primary">
                            <i class="fas fa-plus ms-1"></i>
                            تحديث 
                        </button>
                    @endif

                    {{-- طباعة --}}
                    @if($canPrint)
                        <button type="button"
                                id="btnPrint"
                                class="btn btn-outline-success"
                                onclick="window.print();">
                            <i class="fas fa-print ms-1"></i>
                            طباعة
                        </button>
                    @endif

                    {{-- انتقال إلى الجدول (بحث) --}}
                    <a href="#listCard" id="btnSearch" class="btn btn-outline-secondary">
                        <i class="fas fa-search ms-1"></i>
                        بحث
                    </a>

                    {{-- خروج --}}
                    <a href="{{ url('/') }}" id="btnExit" class="btn btn-outline-dark ms-auto">
                        <i class="fas fa-sign-out-alt ms-1"></i>
                        خروج
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- بطاقة الجدول --}}
    <div class="card table-card" id="listCard">
        <div class="card-header">
            <strong>قائمة الصلاحيات</strong>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0" id="permsTable">
                <thead>
                    <tr>
                        <th>اسم الصلاحية</th>
                        <th>الوصف</th>
                        <th>عدد الأدوار</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody id="permsTbody">
                    @include('permissions._tbody', ['permissions' => $permissions])
                </tbody>
            </table>
        </div>
        <div class="card-footer">
           <div id="pagination" class="d-flex justify-content-center mt-3">
    {{ $permissions->links('pagination::bootstrap-5') }}
</div>
        </div>
    </div>
</div>

@php
    $perms = [
        'read'       => $canRead,
        'create'     => $canCreate,
        'update'     => $canUpdate,
        'delete'     => $canDelete,
        'activate'   => $canActivate,
        'deactivate' => $canDeactivate,
        'print'      => $canPrint,
    ];
@endphp

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form  = document.getElementById('permForm');
        const tbody = document.getElementById('permsTbody');
        const csrf  = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const base  = @json(route('permissions.index'));
        const perms = @json($perms);

        function notify(type, msg) {
            document.getElementById('flash-box')?.remove();
            const box = document.createElement('div');
            box.id = 'flash-box';
            box.className = 'alert ' + (type === 'ok' ? 'alert-success' : 'alert-danger');
            box.textContent = msg;

            const container = form?.closest('.card')?.querySelector('.card-body') || document.body;
            container.prepend(box);

            setTimeout(() => box.remove(), 3000);
        }

        function ensurePerm(k) {
            if (!perms[k]) {
                alert('لا تملك صلاحية ' + k);
                return false;
            }
            return true;
        }

        function ensurePut() {
            let m = form.querySelector('input[name="_method"]');
            if (!m) {
                m = document.createElement('input');
                m.type = 'hidden';
                m.name = '_method';
                m.value = 'PUT';
                form.appendChild(m);
            } else {
                m.value = 'PUT';
            }
        }

        function resetCreate() {
            form?.reset();
            form.action = @json(route('permissions.store'));
            form.querySelector('input[name="_method"]')?.remove();
            document.getElementById('permIdDisplay').textContent = '—';

            const upd = document.getElementById('updated_at_display');
            if (upd) upd.value = new Date().toISOString().slice(0, 10);

            notify('ok', 'تم تنظيف الحقول وجاهز لإضافة صلاحية جديدة.');
        }

        function upsertRow(html, id) {
            const tmp = document.createElement('tbody');
            tmp.innerHTML = html.trim();
            const row = tmp.firstElementChild;
            if (!row) return;
            const old = document.getElementById('row-' + id);
            if (old) old.replaceWith(row);
            else tbody.prepend(row);
        }

        async function ajax(url, method = 'POST', payload = null) {
            const opts = {
                method,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                }
            };
            if (payload) opts.body = payload;
            const res  = await fetch(url, opts);
            const data = await res.json();
            if (!res.ok || data.ok === false) throw new Error(data.message || 'خطأ');
            return data;
        }

        // إرسال (حفظ/تعديل)
        form?.addEventListener('submit', async e => {
            e.preventDefault();
            const isUpdate = !!form.querySelector('input[name="_method"]');
            if (isUpdate ? !ensurePerm('update') : !ensurePerm('create')) return;

            const fd = new FormData(form);
            try {
                const data = await ajax(form.action, 'POST', fd);
                if (data.permission && data.row_html) {
                    upsertRow(data.row_html, data.permission.id);
                }
                notify('ok', data.message || 'تم الحفظ.');
                if (!isUpdate) resetCreate();
            } catch (err) {
                notify('err', err.message);
            }
        });

        // زر "جديد"
        document.getElementById('btnResetForm')?.addEventListener('click', () => resetCreate());

        // إجراءات الصفوف (show/edit/activate/deactivate/delete)
        document.addEventListener('click', async ev => {
            const btn = ev.target.closest('[data-action]');
            if (!btn || btn.dataset.action === 'no-perm') return;

            const act = btn.dataset.action;
            const url = btn.dataset.url || btn.getAttribute('href');
            if (!url) return;
            ev.preventDefault();

            if (['show', 'edit'].includes(act)) {
                if (act === 'show' && !ensurePerm('read')) return;
                if (act === 'edit' && !ensurePerm('update')) return;

                try {
                    const res = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    const p    = data.permission;
                    if (!p) return notify('err', 'لا توجد بيانات');

                    form.action = `${base}/${p.id}`;
                    ensurePut();

                    form.querySelector('input[name="PermissionName"]').value = p.PermissionName || '';
                    form.querySelector('input[name="Description"]').value    = p.Description    || '';
                    form.querySelector('select[name="isActive"]').value      = p.isActive ? '1' : '0';

                    const upd = document.getElementById('updated_at_display');
                    if (upd && p.updated_at) upd.value = p.updated_at.slice(0, 10);

                    document.getElementById('permIdDisplay').textContent = p.id ?? '—';

                    notify('ok', act === 'show'
                        ? 'تم عرض الصلاحية.'
                        : 'تم تحميل الصلاحية للتعديل.');
                } catch (err) {
                    notify('err', err.message);
                }
                return;
            }

            if (['activate', 'deactivate'].includes(act)) {
                if (act === 'activate'   && !ensurePerm('activate'))   return;
                if (act === 'deactivate' && !ensurePerm('deactivate')) return;

                try {
                    const data = await ajax(url, 'PATCH');
                    if (data.permission && data.row_html) {
                        upsertRow(data.row_html, data.permission.id);
                    }
                    notify('ok', data.message || 'تم التحديث.');
                } catch (err) {
                    notify('err', err.message);
                }
                return;
            }

            if (act === 'delete') {
                if (!ensurePerm('delete')) return;
                if (!confirm('تأكيد الحذف؟')) return;

                try {
                    const data = await ajax(url, 'DELETE');
                    btn.closest('tr')?.remove();
                    notify('ok', data.message || 'تم الحذف.');
                } catch (err) {
                    notify('err', err.message);
                }
            }
        });

        // ترقيم الصفحات AJAX
        document.getElementById('pagination')?.addEventListener('click', async e => {
            const a = e.target.closest('a[href]');
            if (!a) return;
            e.preventDefault();

            try {
                const res = await fetch(a.getAttribute('href'), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data?.tbody_html) tbody.innerHTML = data.tbody_html;
                const pag = document.getElementById('pagination');
                if (pag && data?.pagination_html) pag.innerHTML = data.pagination_html;
            } catch (err) {
                notify('err', err.message || 'تعذّر تحميل الصفحة.');
            }
        });
    });
</script>
@endsection
