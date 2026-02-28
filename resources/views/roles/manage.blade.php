{{-- resources/views/roles/manage.blade.php --}}
@extends('layouts.app')

@section('title','الأدوار')

@section('content')
@php
    /** @var \App\Models\Role|null $role */
    /** @var \Illuminate\Pagination\LengthAwarePaginator $roles */
    /** @var \Illuminate\Support\Collection|\App\Models\Permission[] $permissions */

    $isEdit     = isset($role) && $role;
    $formAction = $isEdit ? route('roles.update', $role) : route('roles.store');

    // صلاحيات
    $u            = auth()->user();
    $canRead       = $u?->hasPermission('roles.read')       ?? false;
    $canCreate     = $u?->hasPermission('roles.create')     ?? false;
    $canUpdate     = $u?->hasPermission('roles.update')     ?? false;
    $canDelete     = $u?->hasPermission('roles.delete')     ?? false;
    $canActivate   = $u?->hasPermission('roles.update')     ?? false;
    $canDeactivate = $u?->hasPermission('roles.update')     ?? false;
    $canPrint      = $u?->hasPermission('roles.print')      ?? false;
@endphp

<div class="container-fluid py-2" dir="rtl">

    {{-- بطاقة النموذج --}}
    <div class="card mb-3 card table-card">
        <div class="card-body">

            {{-- رسائل الأخطاء --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            {{-- رسالة نجاح عامة من السيرفر --}}
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle ms-2"></i>{{ session('success') }}
                </div>
            @endif

            <form id="roleForm" method="POST" action="{{ $formAction }}">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                {{-- رأس الصفحة (نفس فكرة الصلاحيات) --}}
                <div class="row align-items-center card-header d-flex justify-content-between align-items-center">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <h4 class="mb-0">
                            <i class="fas fa-shield-alt ms-2"></i>
                            الأدوار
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
                                   value="{{ $isEdit ? optional($role->updated_at)->format('Y-m-d') : now()->toDateString() }}">
                        </div>
                    </div>

                    <div class="col-md-4 text-md-end">
                        <small class="text-muted d-block">المعرف</small>
                        <span id="roleIdDisplay"
                              class="badge bg-light text-dark border">
                            {{ $isEdit ? ($role->id ?? '—') : '—' }}
                        </span>
                    </div>
                </div>

                {{-- الحقول الأساسية --}}
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="RoleName" class="form-label">اسم الدور</label>
                            <input type="text"
                                   name="RoleName"
                                   id="RoleName"
                                   class="form-control"
                                   maxlength="255"
                                   value="{{ old('RoleName', $isEdit ? $role->RoleName : '') }}"
                                   required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="Description" class="form-label">الوصف</label>
                            <input type="text"
                                   name="Description"
                                   id="Description"
                                   class="form-control"
                                   maxlength="255"
                                   placeholder="اختياري"
                                   value="{{ old('Description', $isEdit ? $role->Description : '') }}">
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="isActive" class="form-label">الحالة</label>
                            <select name="isActive" id="isActive" class="form-select">
                                <option value="1"
                                    @selected(old('isActive', $isEdit ? $role->isActive : 1)==1)>
                                    مفعّل
                                </option>
                                <option value="0"
                                    @selected(old('isActive', $isEdit ? $role->isActive : 1)==0)>
                                    معطّل
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- جدول الصلاحيات المرتبطة بالدور --}}
                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label class="fw-semibold text-secondary mb-0">الصلاحيات</label>

                        <div class="d-flex align-items-center gap-3">
                            <div class="form-check mb-0">
                                <input type="checkbox"
                                       id="permToggleAll"
                                       class="form-check-input">
                                <label for="permToggleAll"
                                       class="form-check-label">
                                    تحديد الكل
                                </label>
                            </div>

                            <input type="text"
                                   id="permSearch"
                                   name="permSearch"
                                   class="form-control form-control-sm"
                                   style="min-width: 200px;"
                                   placeholder="بحث...">
                        </div>
                    </div>

                    @php
                        use Illuminate\Support\Str;
                        $modules = collect($permissions ?? [])->groupBy(
                            fn($p) => Str::before($p->Description,' - ')
                        );
                        $types = ['قراءة','إضافة','تعديل','حذف','طباعة'];
                        $selectedPerms = old(
                            'permissions',
                            $isEdit ? $role->permissions->pluck('id')->all() : []
                        );
                    @endphp

                    <div id="permList"
                         class="border rounded p-2"
                         style="max-height: 24rem; overflow: auto;">
                        <table class="table table-bordered table-sm align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="text-end" style="width: 30%;">الموديول</th>
                                    @foreach($types as $t)
                                        <th class="text-center" style="width: 14%;">{{ $t }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($modules as $mod => $permsGroup)
                                <tr>
                                    <td class="fw-semibold text-end">{{ $mod }}</td>
                                    @foreach($types as $t)
                                        @php
                                            $p = $permsGroup->first(
                                                fn($x) => Str::after($x->Description,' - ') === $t
                                            );
                                            $checked = $p && in_array($p->id, $selectedPerms);
                                        @endphp
                                        <td class="text-center">
                                            @if($p)
                                                <input type="checkbox"
                                                       class="form-check-input perm-box"
                                                       name="permissions[]"
                                                       value="{{ $p->id }}"
                                                       @checked($checked)>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- الأزرار (نفس أسلوب صفحة الصلاحيات) --}}
                <div class="d-flex flex-wrap gap-2 mt-3">

                    {{-- حفظ / تحديث --}}
                    <button type="submit" id="btnSave" class="btn btn-primary">
                        <i class="fas fa-save ms-1"></i>
                        {{ $isEdit ? 'حفظ' : 'حفظ' }}
                    </button>

                    {{-- جديد (تنظيف النموذج في نفس الصفحة) --}}
                    @if($canCreate)
                        <button type="button" id="btnResetForm" class="btn btn-outline-primary">
                            <i class="fas fa-plus ms-1"></i>
                            تحديث
                        </button>
                    @endif

                    {{-- طباعة --}}
                    @if($canPrint)
                        <button type="button" id="btnPrint" class="btn btn-outline-success" onclick="window.print();">
                            <i class="fas fa-print ms-1"></i>
                            طباعة
                        </button>
                    @endif

                    {{-- بحث (ينزل لجدول الأدوار) --}}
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

    {{-- جدول الأدوار --}}
    <div class="card table-card" id="listCard">
        <div class="card-header">
            <strong>قائمة الأدوار</strong>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0" id="rolesTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم الدور</th>
                        <th>الوصف</th>
                        <th>عدد المستخدمين</th>
                        <th>الحالة</th>
                        <th>الوصف</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody id="rolesTbody">
                    @include('roles._tbody',['roles'=>$roles])
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <div id="pagination" class="d-flex justify-content-center mt-3">
                {{ $roles->links('pagination::bootstrap-5') }}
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
        const form  = document.getElementById('roleForm');
        const tbody = document.getElementById('rolesTbody');
        const csrf  = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const base  = @json(route('roles.index'));
        const perms = @json($perms);

        function notify(type, msg) {
            document.getElementById('flash-box')?.remove();
            const box = document.createElement('div');
            box.id = 'flash-box';
            box.className = 'alert ' + (type === 'ok' ? 'alert-success' : 'alert-danger');
            box.textContent = msg;

            const cardBody = form?.closest('.card')?.querySelector('.card-body') || document.body;
            cardBody.prepend(box);

            setTimeout(() => box.remove(), 3000);
        }

        function ensurePerm(k) {
            if (!perms[k]) {
                alert('لا تملك صلاحية ' + k);
                return false;
            }
            return true;
        }

        document.getElementById('btnResetForm')?.addEventListener('click', () => resetCreate());

        function resetCreate() {
            form?.reset();
            form.action = @json(route('roles.store'));
            form.querySelector('input[name="_method"]')?.remove();
            document.getElementById('roleIdDisplay').textContent = '—';

            document.querySelectorAll('.perm-box').forEach(cb => cb.checked = false);
            const permSearch    = document.getElementById('permSearch');
            const permToggleAll = document.getElementById('permToggleAll');
            if (permSearch)    permSearch.value = '';
            if (permToggleAll) permToggleAll.checked = false;

            document.querySelectorAll('#permList tbody tr').forEach(r => r.style.display = '');

            const upd = document.getElementById('updated_at_display');
            if (upd) upd.value = new Date().toISOString().slice(0, 10);

            notify('ok', 'تم تنظيف الحقول وجاهز لإضافة دور جديد.');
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
                if (data.role && data.row_html) upsertRow(data.row_html, data.role.id);
                notify('ok', data.message || 'تم الحفظ.');
                if (!isUpdate) resetCreate();
            } catch (err) {
                notify('err', err.message);
            }
        });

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

        document.addEventListener('click', async ev => {
            const btn = ev.target.closest('[data-action]');
            if (!btn || btn.dataset.action === 'no-perm') return;
            const act = btn.dataset.action;
            const url = btn.dataset.url || btn.getAttribute('href');
            if (!url) return;
            ev.preventDefault();

            if (['show', 'edit'].includes(act)) {
                if (act === 'show' && !ensurePerm('read'))   return;
                if (act === 'edit' && !ensurePerm('update')) return;

                try {
                    const res = await fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    const data = await res.json();
                    if (!data.role) return notify('err', 'لا توجد بيانات');
                    const r = data.role;

                    form.action = `${base}/${r.id}`;
                    ensurePut();

                    form.querySelector('input[name="RoleName"]').value      = r.RoleName ?? '';
                    form.querySelector('input[name="Description"]').value   = r.Description ?? '';
                    form.querySelector('select[name="isActive"]').value     = r.isActive ? '1' : '0';

                    if (r.permissions && Array.isArray(r.permissions)) {
                        const permIds = new Set(r.permissions.map(p => Number(p.id)));
                        document.querySelectorAll('.perm-box').forEach(cb => {
                            cb.checked = permIds.has(Number(cb.value));
                        });
                    }

                    const upd = document.getElementById('updated_at_display');
                    if (upd && r.updated_at) upd.value = r.updated_at.slice(0, 10);
                    document.getElementById('roleIdDisplay').textContent = r.id ?? '—';

                    notify('ok', act === 'show'
                        ? 'تم عرض الدور.'
                        : 'تم تحميل الدور للتعديل.');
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
                    if (data.role && data.row_html) upsertRow(data.row_html, data.role.id);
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

        // تحديد الكل / البحث في جدول الصلاحيات
        document.getElementById('permToggleAll')?.addEventListener('change', e => {
            document.querySelectorAll('.perm-box').forEach(cb => cb.checked = e.target.checked);
        });

        document.getElementById('permSearch')?.addEventListener('input', e => {
            const q = e.target.value.toLowerCase().trim();
            document.querySelectorAll('#permList tbody tr').forEach(r => {
                r.style.display = r.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    });
</script>
@endsection
