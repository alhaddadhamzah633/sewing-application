@extends('layouts.app')

@section('content')
@php
    $accounts = $accounts ?? collect();
    $partners = $partners ?? collect();

    $defaultCurrencyCode = $defaultCurrencyCode ?? null;
    $openFiscalYear = $openFiscalYear ?? null;

    $entryDateDefault = old('entry_date', now()->toDateString());
@endphp

{{-- ✅ Tom Select (Autocomplete) --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

<style>
    #linesTable input.amount-input{
        min-width: 170px;
        font-size: 1.05rem;
        padding: .50rem .75rem;
    }

    /* ✅ TomSelect داخل الجدول */
    .ts-wrapper.form-select,
    .ts-wrapper.single {
        width: 100%;
    }
    .ts-control {
        padding: .375rem .75rem;
        min-height: calc(1.5em + .75rem + 2px);
    }
</style>

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">إدخال الرصيد الافتتاحي</h4>

        <div class="d-flex gap-2">
            <a href="{{ route('opening_balance.export') }}" class="btn btn-outline-primary">
                تصدير CSV
            </a>
        </div>
    </div>

    @if($defaultCurrencyCode)
        <div class="alert alert-info">
            <div class="mb-1">
                <strong>عملة الشركة الافتراضية:</strong>
                <span class="badge bg-light text-dark border">{{ $defaultCurrencyCode }}</span>
                (تطبق تلقائيًا على كل السطور)
            </div>

            @if($openFiscalYear)
                <div>
                    <strong>السنة المالية الحالية (حسب اليوم):</strong>
                    {{ $openFiscalYear->name }}
                    ({{ optional($openFiscalYear->start_date)->format('Y-m-d') }} → {{ optional($openFiscalYear->end_date)->format('Y-m-d') }})
                </div>
            @else
                <div class="text-danger">
                    لا توجد سنة مالية مفتوحة تغطي تاريخ اليوم — تأكد من إنشاء/تفعيل سنة مالية.
                </div>
            @endif
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-bold mb-2">يوجد أخطاء في الإدخال:</div>
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('opening_balance.store') }}" id="openingBalanceForm">
        @csrf

        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">تاريخ القيد</label>
                        <input type="date"
                               id="entryDateInput"
                               name="entry_date"
                               class="form-control"
                               value="{{ $entryDateDefault }}"
                               required>
                    </div>

                    <div class="col-md-9">
                        <label class="form-label">البيان</label>
                        <input type="text"
                               name="description"
                               class="form-control"
                               value="{{ old('description') }}"
                               placeholder="اختياري">
                    </div>
                </div>
            </div>
        </div>

        {{-- جدول السطور --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="fw-bold">سطور الرصيد الافتتاحي</div>

                <button type="button" class="btn btn-sm btn-success" id="addRowBtn">
                    + إضافة سطر
                </button>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0" id="linesTable">
                        <thead>
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th style="min-width: 260px;">الحساب</th>
                                <th style="min-width: 220px;">الشريك</th>
                                <th style="min-width: 220px;">وصف السطر</th>

                                <th style="width: 170px;" class="text-end">مدين</th>
                                <th style="width: 170px;" class="text-end">دائن</th>

                                <th style="width: 170px;" class="text-end">مدين أساسي</th>
                                <th style="width: 170px;" class="text-end">دائن أساسي</th>

                                <th style="width: 120px;">العملة</th>
                                <th style="width: 110px;">سعر الصرف</th>

                                <th style="width: 80px;">حذف</th>
                            </tr>
                        </thead>

                        <tbody id="linesTbody">
                            @php
                                $oldLines = old('lines');
                                $rowsCount = is_array($oldLines) ? max(count($oldLines), 1) : 1;
                            @endphp

                            @for ($i = 0; $i < $rowsCount; $i++)
                                <tr class="line-row" data-index="{{ $i }}">
                                    <td class="row-no">{{ $i + 1 }}</td>

                                    {{-- account --}}
                                    <td>
                                        <select name="lines[{{ $i }}][account_id]" class="form-select account" required>
                                            <option value=""></option>
                                            @foreach($accounts as $acc)
                                                <option value="{{ $acc->id }}" @selected(old("lines.$i.account_id") == $acc->id)>
                                                    {{ $acc->code }} - {{ $acc->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    {{-- partner --}}
                                    <td>
                                        <select name="lines[{{ $i }}][partner_id]" class="form-select partner">
                                            <option value=""></option>
                                            @foreach($partners as $p)
                                                <option value="{{ $p->id }}" @selected(old("lines.$i.partner_id") == $p->id)>
                                                    {{ $p->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>

                                    {{-- line desc --}}
                                    <td>
                                        <input type="text"
                                               name="lines[{{ $i }}][description]"
                                               class="form-control line-desc"
                                               value="{{ old("lines.$i.description") }}"
                                               placeholder="اختياري">
                                    </td>

                                    {{-- ✅ due_date مخفي ويأخذ تاريخ القيد --}}
                                    <input type="hidden"
                                           name="lines[{{ $i }}][due_date]"
                                           class="due-date-hidden"
                                           value="{{ $entryDateDefault }}">

                                    {{-- debit --}}
                                    <td>
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               name="lines[{{ $i }}][debit]"
                                               class="form-control text-end debit amount-input"
                                               value="{{ old("lines.$i.debit", 0) }}">
                                    </td>

                                    {{-- credit --}}
                                    <td>
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               name="lines[{{ $i }}][credit]"
                                               class="form-control text-end credit amount-input"
                                               value="{{ old("lines.$i.credit", 0) }}">
                                    </td>

                                    {{-- base debit --}}
                                    <td class="text-end">
                                        <span class="base-debit">0.00</span>
                                    </td>

                                    {{-- base credit --}}
                                    <td class="text-end">
                                        <span class="base-credit">0.00</span>
                                    </td>

                                    {{-- currency (ثابت) --}}
                                    <td>
                                        <span class="badge bg-light text-dark border">{{ $defaultCurrencyCode }}</span>
                                        <input type="hidden"
                                               name="lines[{{ $i }}][currency_code]"
                                               value="{{ $defaultCurrencyCode }}">
                                    </td>

                                    {{-- exchange_rate (ثابت) --}}
                                    <td>
                                        <input type="number"
                                               class="form-control exchange-rate"
                                               value="1"
                                               readonly>
                                        <input type="hidden"
                                               name="lines[{{ $i }}][exchange_rate]"
                                               value="1">
                                    </td>

                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-row">حذف</button>
                                    </td>
                                </tr>
                            @endfor
                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">الإجمالي</th>
                                <th class="text-end" id="totalDebit">0.00</th>
                                <th class="text-end" id="totalCredit">0.00</th>
                                <th class="text-end" id="totalBaseDebit">0.00</th>
                                <th class="text-end" id="totalBaseCredit">0.00</th>
                                <th colspan="3"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    ملاحظة: يجب أن يتساوى مجموع المدين مع مجموع الدائن.
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="action" value="draft" class="btn btn-secondary">
                        حفظ مسودة
                    </button>
                    <button type="submit" name="action" value="post" class="btn btn-primary"
                            onclick="return confirm('هل تريد ترحيل القيد الآن؟');">
                        ترحيل
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>

<template id="rowTemplate">
    <tr class="line-row" data-index="__INDEX__">
        <td class="row-no">__ROWNO__</td>

        <td>
            <select name="lines[__INDEX__][account_id]" class="form-select account" required>
                <option value=""></option>
                @foreach($accounts as $acc)
                    <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }}</option>
                @endforeach
            </select>
        </td>

        <td>
            <select name="lines[__INDEX__][partner_id]" class="form-select partner">
                <option value="">-- بدون --</option>
                @foreach($partners as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
        </td>

        <td>
            <input type="text" name="lines[__INDEX__][description]" class="form-control line-desc" placeholder="اختياري">
        </td>

        {{-- ✅ due_date مخفي --}}
        <input type="hidden" name="lines[__INDEX__][due_date]" class="due-date-hidden" value="">

        <td>
            <input type="number" step="0.01" min="0" name="lines[__INDEX__][debit]"
                   class="form-control text-end debit amount-input" value="0">
        </td>

        <td>
            <input type="number" step="0.01" min="0" name="lines[__INDEX__][credit]"
                   class="form-control text-end credit amount-input" value="0">
        </td>

        <td class="text-end"><span class="base-debit">0.00</span></td>
        <td class="text-end"><span class="base-credit">0.00</span></td>

        <td>
            <span class="badge bg-light text-dark border">{{ $defaultCurrencyCode }}</span>
            <input type="hidden" name="lines[__INDEX__][currency_code]" value="{{ $defaultCurrencyCode }}">
        </td>

        <td>
            <input type="number" class="form-control exchange-rate" value="1" readonly>
            <input type="hidden" name="lines[__INDEX__][exchange_rate]" value="1">
        </td>

        <td class="text-center">
            <button type="button" class="btn btn-sm btn-outline-danger remove-row">حذف</button>
        </td>
    </tr>
</template>

<script>
(function () {
    const tbody = document.getElementById('linesTbody');
    const addRowBtn = document.getElementById('addRowBtn');
    const rowTemplate = document.getElementById('rowTemplate');

    const entryDateInput = document.getElementById('entryDateInput');

    const totalDebitEl      = document.getElementById('totalDebit');
    const totalCreditEl     = document.getElementById('totalCredit');
    const totalBaseDebitEl  = document.getElementById('totalBaseDebit');
    const totalBaseCreditEl = document.getElementById('totalBaseCredit');

    function toFloat(val) {
        const n = parseFloat(val);
        return isNaN(n) ? 0 : n;
    }
    function format2(n) {
        return (Math.round(n * 100) / 100).toFixed(2);
    }

    /* ===========================
       ✅ Autocomplete (TomSelect)
    =========================== */
    function initTomSelect(selectEl) {
        if (!selectEl) return;
        if (selectEl.tomselect) return;

        new TomSelect(selectEl, {
            maxItems: 1,
            create: false,
            allowEmptyOption: true,
            hidePlaceholder: true,
            closeAfterSelect: true,
            dropdownParent: 'body',
            searchField: ['text'],
            render: {
                option: function (data, escape) {
                    return '<div dir="rtl">' + escape(data.text) + '</div>';
                },
                item: function (data, escape) {
                    return '<div dir="rtl">' + escape(data.text) + '</div>';
                }
            }
        });
    }

    function initRowAutocomplete(row) {
        initTomSelect(row.querySelector('select.account'));
        initTomSelect(row.querySelector('select.partner'));
    }

    function destroyRowAutocomplete(row) {
        row.querySelectorAll('select.account, select.partner').forEach(sel => {
            if (sel.tomselect) sel.tomselect.destroy();
        });
    }

    /* ===========================
       ✅ due_date = entry_date
    =========================== */
    function syncDueDates() {
        const dateVal = entryDateInput?.value || '';
        document.querySelectorAll('#linesTbody .due-date-hidden').forEach(inp => {
            inp.value = dateVal;
        });
    }

    function recalcRow(row) {
        const debit  = toFloat(row.querySelector('.debit')?.value);
        const credit = toFloat(row.querySelector('.credit')?.value);

        // ✅ ثابت rate = 1 => base = نفس القيم
        row.querySelector('.base-debit').textContent  = format2(debit);
        row.querySelector('.base-credit').textContent = format2(credit);
    }

    function recalcTotals() {
        let tDebit = 0, tCredit = 0;

        document.querySelectorAll('#linesTbody .line-row').forEach(row => {
            const debit  = toFloat(row.querySelector('.debit')?.value);
            const credit = toFloat(row.querySelector('.credit')?.value);

            tDebit += debit;
            tCredit += credit;

            recalcRow(row);
        });

        totalDebitEl.textContent = format2(tDebit);
        totalCreditEl.textContent = format2(tCredit);
        totalBaseDebitEl.textContent = format2(tDebit);
        totalBaseCreditEl.textContent = format2(tCredit);
    }

    function renumberRows() {
        document.querySelectorAll('#linesTbody .line-row').forEach((row, idx) => {
            row.querySelector('.row-no').textContent = idx + 1;
        });
    }

    function bindRowEvents(row) {
        // ✅ تفعيل Autocomplete
        initRowAutocomplete(row);

        const debitEl = row.querySelector('.debit');
        const creditEl = row.querySelector('.credit');
        const removeBtn = row.querySelector('.remove-row');

        debitEl?.addEventListener('input', () => {
            if (toFloat(debitEl.value) > 0) creditEl.value = 0;
            recalcTotals();
        });

        creditEl?.addEventListener('input', () => {
            if (toFloat(creditEl.value) > 0) debitEl.value = 0;
            recalcTotals();
        });

        removeBtn?.addEventListener('click', () => {
            if (document.querySelectorAll('#linesTbody .line-row').length <= 1) {
                alert('لا يمكن حذف آخر سطر.');
                return;
            }

            // ✅ فك tomselect قبل حذف الصف
            destroyRowAutocomplete(row);

            row.remove();
            renumberRows();
            syncDueDates();
            recalcTotals();
        });

        row.querySelectorAll('select, input').forEach(el => {
            el.addEventListener('change', recalcTotals);
        });
    }

    // index فريد
    let nextIndex = (() => {
        let max = -1;
        document.querySelectorAll('#linesTbody .line-row').forEach(r => {
            const idx = parseInt(r.getAttribute('data-index') || '0', 10);
            if (!isNaN(idx) && idx > max) max = idx;
        });
        return max + 1;
    })();

    function addRow() {
        const newIndex = nextIndex++;
        const rowNo = document.querySelectorAll('#linesTbody .line-row').length + 1;

        const html = rowTemplate.innerHTML
            .replaceAll('__INDEX__', newIndex)
            .replaceAll('__ROWNO__', rowNo);

        const temp = document.createElement('tbody');
        temp.innerHTML = html.trim();
        const newRow = temp.firstElementChild;

        tbody.appendChild(newRow);
        bindRowEvents(newRow);

        // ✅ due_date للصف الجديد = تاريخ القيد
        syncDueDates();

        recalcTotals();
    }

    // bind existing rows
    document.querySelectorAll('#linesTbody .line-row').forEach(bindRowEvents);

    // add row button
    addRowBtn?.addEventListener('click', addRow);

    // ✅ تغيير تاريخ القيد => يحدث due_date لكل السطور
    entryDateInput?.addEventListener('change', () => {
        syncDueDates();
    });

    // initial
    syncDueDates();
    recalcTotals();
})();
</script>
@endsection
