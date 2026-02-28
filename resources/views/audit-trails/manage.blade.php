{{-- resources/views/audit-trails/manage.blade.php --}}
@extends('layouts.app')

@section('title','سجلات التدقيق')

@section('content')
<main class="flex-1 p-1 overflow-y-auto" dir="rtl">

    {{-- بطاقة الرأس + الفلاتر + الأزرار (نفس الفورم) --}}
    <x-ui.card>
        <form id="auditForm" action="{{ route('audit-trails.index') }}">
            {{-- رأس موحّد --}}
            <x-page.title-report title="سجلات التدقيق" icon="fas fa-clipboard-list" titleAlign="center">
                <x-slot:left>

                    <x-form.inline :label="'من'" :for="'date_from_hdr'">
                        <x-form.input type="date" id="date_from_hdr" name="date_from_hdr" :value="request('date_from')" />
                    </x-form.inline>


                </x-slot:left>
                <x-slot:right>
                    <x-form.inline :label="'إلى'" :for="'date_to_hdr'">
                        <x-form.input type="date" id="date_to_hdr" name="date_to_hdr" :value="request('date_to')" />
                    </x-form.inline>

                </x-slot:right>
            </x-page.title-report>
            <div class="form-content pt-0 pb-2">
                {{-- فلاتر داخل نفس الفورم --}}
                <div class="grid md:grid-cols-6">
                    <div class="grid grid-cols-4 gap-2 col-span-6 text-center  pb-2">
                        <div class="px-3 py-2 rounded-lg border bg-white/60">
                            <div class="text-[11px] text-slate-500">إجمالي</div>
                            <div class="text-xl font-extrabold" id="statTotal">{{ number_format($statistics['total'] ?? 0) }}</div>
                        </div>
                        <div class="px-3 py-2 rounded-lg border bg-white/60">
                            <div class="text-[11px] text-slate-500">I</div>
                            <div class="text-lg font-bold text-green-700" id="statInserts">{{ number_format($statistics['inserts'] ?? 0) }}</div>
                        </div>
                        <div class="px-3 py-2 rounded-lg border bg-white/60">
                            <div class="text-[11px] text-slate-500">U</div>
                            <div class="text-lg font-bold text-amber-700" id="statUpdates">{{ number_format($statistics['updates'] ?? 0) }}</div>
                        </div>
                        <div class="px-3 py-2 rounded-lg border bg-white/60">
                            <div class="text-[11px] text-slate-500">D</div>
                            <div class="text-lg font-bold text-red-700" id="statDeletes">{{ number_format($statistics['deletes'] ?? 0) }}</div>
                        </div>
                        <hr />
                    </div>

                    <x-form.inline label="بحث" for="searchBox" class="md:col-span-2">
                        <x-form.input name="q" id="searchBox" :value="request('q')" placeholder="جدول / تفاصيل / رقم سجل / مستخدم" />
                    </x-form.inline>

                    <x-form.inline label="الجدول" for="table" class="md:col-span-2">
                        <x-form.select name="table" id="table">
                            <option value="">الكل</option>
                            @foreach(($tables ?? []) as $t)
                            <option value="{{ $t }}" @selected(request('table')===$t)>{{ $t }}</option>
                            @endforeach
                        </x-form.select>
                    </x-form.inline>

                    <x-form.inline label="النوع" for="change_type" class="md:col-span-2">
                        <x-form.select name="change_type" id="change_type">
                            <option value="">الكل</option>
                            <option value="I" @selected(request('change_type')==='I' )>I — إضافة</option>
                            <option value="U" @selected(request('change_type')==='U' )>U — تعديل</option>
                            <option value="D" @selected(request('change_type')==='D' )>D — حذف</option>
                        </x-form.select>
                    </x-form.inline>

                    <x-form.inline label="المستخدم" for="user_id" class="md:col-span-2">
                        <x-form.select name="user_id" id="user_id">
                            <option value="">الكل</option>
                            @foreach(($users ?? []) as $u)
                            <option value="{{ $u->id }}" @selected(request('user_id')==$u->id)>{{ $u->name }} — {{ $u->email }}</option>
                            @endforeach
                        </x-form.select>
                    </x-form.inline>

                    <x-form.inline label="من" for="date_from" class="md:col-span-2">
                        <x-form.input type="date" name="date_from" id="date_from" :value="request('date_from')" />
                    </x-form.inline>
                    <x-form.inline label="إلى" for="date_to" class="md:col-span-2">
                        <x-form.input type="date" name="date_to" id="date_to" :value="request('date_to')" />
                    </x-form.inline>
                </div>
            </div>
            {{-- نفس شريط الأزرار القياسي المستخدم في باقي الصفحات --}}
            @php
            $canAuditRead = auth()->user()?->hasPermission('audit_trails.read') ?? false;
            $canAuditPrint = auth()->user()?->hasPermission('audit_trails.print') ?? false;
            @endphp

            <div class="md:col-span-6 flex gap-2 justify-center buttons-content">
                <x-ui.button type="submit" icon="fas fa-search" variant="outline" class="font-semibold outline-b">تطبيق</x-ui.button>
                <x-ui.button type="button" id="btnResetFilters" icon="fas fa-sync" variant="outline" class="font-semibold outline-b">تحديث</x-ui.button>
                <x-ui.button type="button" id="btnPrint" icon="fas fa-print" variant="outline" class="font-semibold outline-b">طباعة</x-ui.button>
                <x-ui.button type="button" id="btnExport" icon="fas fa-file-export" variant="outline" class="font-semibold outline-b">تصدير CSV</x-ui.button>
                <x-ui.button type="button" id="btnCleanup" icon="fas fa-broom" variant="outline" class="font-semibold outline-b">تنظيف</x-ui.button>
            </div>
        </form>
    </x-ui.card>

    {{-- بطاقة النتائج + الجدول --}}
    <x-ui.resultcard>
        {{-- معاينة السجل --}}
        <div id="trailPreviewBox" class="hidden mb-3 p-3 rounded-lg bg-slate-50 border">
            <div class="text-sm text-slate-600 mb-2">معاينة السجل:</div>
            <pre id="trailPreview" class="text-xs whitespace-pre-wrap break-words"></pre>
        </div>

        <x-table id="auditTable" hover="true" striped="true">
            <x-slot:head>
                <x-table.tr class="bg-slate-50 font-semibold">
                    <x-table.th class="hidden">#</x-table.th>
                    <x-table.th>التاريخ/الوقت</x-table.th>
                    <x-table.th>الجدول</x-table.th>
                    <x-table.th>رقم السجل</x-table.th>
                    <x-table.th>النوع</x-table.th>
                    <x-table.th>المستخدم</x-table.th>
                    <x-table.th>التفاصيل</x-table.th>
                    <x-table.th>إجراءات</x-table.th>
                </x-table.tr>
            </x-slot:head>

            <tbody id="auditTbody">
                @include('audit-trails._tbody', ['auditTrails'=>$auditTrails])
            </tbody>
        </x-table>

        <div id="pagination" class="form-content">
            {{ $auditTrails->links() }}
        </div>
    </x-ui.resultcard>
</main>

{{-- صلاحيات --}}
@php
$canAuditRead = auth()->user()?->hasPermission('audit_trails.read') ?? false;
$canAuditDelete = auth()->user()?->hasPermission('audit_trails.delete') ?? false;
$canAuditPrint = auth()->user()?->hasPermission('audit_trails.print') ?? false;
@endphp

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('auditForm');
        const tbody = document.getElementById('auditTbody');
        const paginationEl = document.getElementById('pagination');
        const previewBox = document.getElementById('trailPreviewBox');
        const previewEl = document.getElementById('trailPreview');

        const csrfToken = (document.querySelector('meta[name="csrf-token"]')?.content || document.querySelector('input[name="_token"]')?.value || '');
        const baseIndexUrl = @json(route('audit-trails.index'));
        const exportUrl = @json(route('audit-trails.export'));
        const cleanupUrl = @json(route('audit-trails.cleanup'));

        const perms = {
            read: @json($canAuditRead),
            delete: @json($canAuditDelete),
            print: @json($canAuditPrint),
        };

        function showNoPermDialog(required = '') {
            if (typeof Swal !== 'undefined') Swal.fire({
                icon: 'warning',
                title: 'لا يوجد صلاحيات كافية',
                text: required ? `المطلوب: ${required}` : '',
                confirmButtonText: 'موافق'
            });
            else alert('⚠️ لا يوجد صلاحيات كافية' + (required ? `\nالمطلوب: ${required}` : ''));
        }

        function ensurePerm(kind, key) {
            if (!perms[kind]) {
                showNoPermDialog(key);
                return false;
            }
            return true;
        }

        function notify(type, msg) {
            const host = form?.parentElement || document.body;
            document.getElementById('flash-box')?.remove();
            const box = document.createElement('div');
            box.id = 'flash-box';
            box.className = `mb-3 px-4 py-3 rounded text-sm ${type==='ok'?'bg-green-100 text-green-800':'bg-red-100 text-red-800'}`;
            box.textContent = msg;
            host.insertBefore(box, host.firstChild);
            setTimeout(() => box.remove(), 3500);
        }

        async function ajax(url, method = 'GET', payload = null) {
            const opts = {
                method,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            };
            if (payload) {
                if (payload instanceof FormData || payload instanceof URLSearchParams) opts.body = payload;
                else {
                    opts.headers['Content-Type'] = 'application/json';
                    opts.body = JSON.stringify(payload);
                }
            }
            const res = await fetch(url, opts);
            if (res.status === 403) {
                showNoPermDialog('audit_trails.read');
                throw new Error('Forbidden');
            }
            const ct = res.headers.get('content-type') || '';
            if (!ct.includes('application/json')) {
                const t = await res.text();
                throw new Error('Unexpected response: ' + t.slice(0, 400));
            }
            const data = await res.json();
            if (!res.ok || data.ok === false) {
                const errs = data.errors ? Object.values(data.errors).flat().join(' — ') : (data.message || 'خطأ غير متوقع');
                throw new Error(errs);
            }
            return data;
        }

        function replaceTbody(html) {
            if (tbody) tbody.innerHTML = html;
        }

        function replacePagination(html) {
            if (paginationEl) paginationEl.innerHTML = html;
        }

        function updateStats(stats) {
            if (!stats) return;
            const elT = document.getElementById('statTotal'),
                elI = document.getElementById('statInserts'),
                elU = document.getElementById('statUpdates'),
                elD = document.getElementById('statDeletes');
            if (elT) elT.textContent = (stats.total ?? 0);
            if (elI) elI.textContent = (stats.inserts ?? 0);
            if (elU) elU.textContent = (stats.updates ?? 0);
            if (elD) elD.textContent = (stats.deletes ?? 0);
        }

        // إرسال نفس الفورم (فلاتر) — يحدّث الجدول والترقيم والإحصاءات
        form?.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!ensurePerm('read', 'audit_trails.read')) return;
            const btn = form.querySelector('button[type="submit"]');
            btn && (btn.disabled = true, btn.classList.add('opacity-70', 'pointer-events-none'));
            const params = new URLSearchParams(new FormData(form));
            // خذ تواريخ الهيدر لو موجودة
            const fHdr = document.getElementById('date_from_hdr')?.value,
                tHdr = document.getElementById('date_to_hdr')?.value;
            if (fHdr) params.set('date_from', fHdr);
            if (tHdr) params.set('date_to', tHdr);
            try {
                const data = await ajax(`${form.action}?${params.toString()}`, 'GET');
                if (data?.tbody_html) replaceTbody(data.tbody_html);
                if (data?.pagination_html) replacePagination(data.pagination_html);
                if (data?.statistics) updateStats(data.statistics);
            } catch (err) {
                notify('err', err.message || 'تعذّر تطبيق الفلاتر.');
            } finally {
                btn && (btn.disabled = false, btn.classList.remove('opacity-70', 'pointer-events-none'));
            }
        });

        // زر إعادة التهيئة من نفس شريط الأزرار القياسي
        document.getElementById('btnResetForm')?.addEventListener('click', () => {
            form?.reset();
            document.getElementById('date_from_hdr') && (document.getElementById('date_from_hdr').value = '');
            document.getElementById('date_to_hdr') && (document.getElementById('date_to_hdr').value = '');
            form?.dispatchEvent(new Event('submit', {
                bubbles: true
            }));
        });

        // طباعة (زر داخل buttons-bar إن كان ظاهر)
        document.getElementById('btnPrint')?.addEventListener('click', (e) => {
            if (!ensurePerm('print', 'audit_trails.print')) {
                e.preventDefault();
                return;
            }
            window.print();
        });

        // ترقيم الصفحات آجاكس (نفس آلية الصفحات السابقة)
        paginationEl?.addEventListener('click', async (e) => {
            const a = e.target.closest('a[href]');
            if (!a) return;
            e.preventDefault();
            try {
                const data = await ajax(a.getAttribute('href'), 'GET');
                if (data?.tbody_html) replaceTbody(data.tbody_html);
                if (data?.pagination_html) replacePagination(data.pagination_html);
                if (data?.statistics) updateStats(data.statistics);
            } catch (err) {
                notify('err', err.message || 'تعذّر تحميل الصفحة.');
            }
        });

        // إجراءات الصف (عرض / حذف)
        document.addEventListener('click', async (ev) => {
            const btn = ev.target.closest('[data-action]');
            if (!btn) return;
            const action = btn.dataset.action;
            const url = btn.dataset.url || btn.getAttribute('href');
            if (!url) return;
            ev.preventDefault();

            if (action === 'no-perm') {
                showNoPermDialog(btn.dataset.requiredPerm || '');
                return;
            }

            if (action === 'show') {
                if (!ensurePerm('read', 'audit_trails.read')) return;
                try {
                    const data = await ajax(url, 'GET');
                    const at = data.auditTrail || data.audit || null;
                    if (!at) return notify('err', 'لا توجد بيانات للعرض.');
                    const lines = [
                        `#${at.id ?? ''} — ${at.TableName ?? ''} — ${at.ChangeType ?? ''}`,
                        `التاريخ: ${at.ChangeDate ?? ''}`,
                        `رقم السجل: ${at.RecordID ?? ''}`,
                        `المستخدم: ${(at.changed_by_user?.name ?? at.changedByUser?.name ?? '—')}`,
                        `---`,
                        (at.Details ?? '')
                    ].join('\n');
                    if (previewEl && previewBox) {
                        previewEl.textContent = lines;
                        previewBox.classList.remove('hidden');
                    }
                    notify('ok', 'تم عرض السجل.');
                } catch (err) {
                    notify('err', err.message);
                }
                return;
            }

            if (action === 'delete') {
                if (!ensurePerm('delete', 'audit_trails.delete')) return;
                const ok = typeof Swal !== 'undefined' ?
                    (await Swal.fire({
                        icon: 'warning',
                        title: 'تأكيد الحذف؟',
                        text: 'لا يمكن التراجع عن هذه العملية.',
                        showCancelButton: true,
                        confirmButtonText: 'نعم',
                        cancelButtonText: 'لا',
                        reverseButtons: true
                    })).isConfirmed :
                    confirm('تأكيد الحذف؟');
                if (!ok) return;
                try {
                    const res = await fetch(url, {
                        method: 'DELETE',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        }
                    });
                    if (res.status === 403) {
                        showNoPermDialog('audit_trails.delete');
                        return;
                    }
                    const data = await res.json();
                    btn.closest('tr')?.remove();
                    notify('ok', data.message || 'تم الحذف.');
                } catch (err) {
                    notify('err', err.message);
                }
            }
        });

        // تصدير / تنظيف (أدوات إضافية)
        document.getElementById('btnExport')?.addEventListener('click', () => {
            if (!ensurePerm('read', 'audit_trails.read')) return;
            const params = new URLSearchParams(new FormData(form));
            const fHdr = document.getElementById('date_from_hdr')?.value,
                tHdr = document.getElementById('date_to_hdr')?.value;
            if (fHdr) params.set('date_from', fHdr);
            if (tHdr) params.set('date_to', tHdr);
            window.open(`${exportUrl}?${params.toString()}`, '_blank');
        });

        document.getElementById('btnCleanup')?.addEventListener('click', async () => {
            if (!ensurePerm('delete', 'audit_trails.delete')) return;
            const days = prompt('أدخل عدد الأيام لتنظيف السجلات الأقدم منها (1-365):');
            if (!days) return;
            const n = Number(days);
            if (!Number.isInteger(n) || n < 1 || n > 365) return notify('err', 'قيمة غير صحيحة.');
            try {
                const payload = new URLSearchParams({
                    days: String(n)
                });
                const data = await ajax(cleanupUrl, 'POST', payload);
                notify('ok', data.message || 'تم التنظيف.');
                form?.dispatchEvent(new Event('submit', {
                    bubbles: true
                }));
            } catch (err) {
                notify('err', err.message);
            }
        });
    });
</script>
@endsection