@php
    $mode = $mode ?? 'create';
    $journalEntry = $journalEntry ?? null;

    $accounts = $accounts ?? collect();
    $partners = $partners ?? collect();
    $costCenters = $costCenters ?? collect();
    $operationTypes = $operationTypes ?? collect();
    $defaultOperationTypeId = $defaultOperationTypeId ?? null;

    $entryTypes = $entryTypes ?? [
        'NORMAL' => 'عادي',
        'ADJUSTING' => 'تسوية',
        'REVERSING' => 'عكسي',
        'CLOSING' => 'إقفال',
    ];

    $defaultCurrencyCode = $defaultCurrencyCode ?? null;

    // ✅ تاريخ القيد الافتراضي (نستخدمه أيضًا كتاريخ استحقاق مخفي للسطور)
    $entryDateDefault = old('entry_date', optional($journalEntry?->entry_date)->format('Y-m-d') ?? now()->toDateString());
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

<form method="POST" action="{{ $formAction }}" id="journalEntryForm">
    @csrf
    @if($formMethod !== 'POST')
        @method($formMethod)
    @endif

    <div class="alert alert-info">
        <strong>عملة الشركة الافتراضية:</strong>
        <span class="badge bg-light text-dark border">{{ $defaultCurrencyCode }}</span>
        (تطبّق تلقائيًا على كل السطور)
    </div>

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

                <div class="col-md-3">
                    <label class="form-label">نوع القيد</label>
                    <select name="entry_type" class="form-select" required>
                        @foreach($entryTypes as $k => $label)
                            <option value="{{ $k }}" @selected(old('entry_type', $journalEntry->entry_type ?? 'NORMAL') == $k)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">نوع العملية</label>
                    <select name="operation_type_id" class="form-select">
                        <option value="">—</option>
                        @foreach($operationTypes as $op)
                            @php
                                $selected = old('operation_type_id', $journalEntry->operation_type_id ?? $defaultOperationTypeId);
                            @endphp
                            <option value="{{ $op->id }}" @selected((string)$selected === (string)$op->id)>
                                {{ $op->name }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">اختياري، لكن يُفضل اختيار "قيد يومية".</div>
                </div>

                <div class="col-md-12">
                    <label class="form-label">البيان</label>
                    <input type="text"
                           name="description"
                           class="form-control"
                           value="{{ old('description', $journalEntry->description ?? '') }}"
                           placeholder="اختياري">
                </div>
            </div>
        </div>
    </div>

    {{-- جدول السطور --}}
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="fw-bold">سطور القيد</div>
            <button type="button" class="btn btn-sm btn-success" id="addRowBtn">+ إضافة سطر</button>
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
                            <th style="min-width: 170px;">مركز تكلفة</th>

                            {{-- ✅ تم إخفاء الاستحقاق (يأخذ تاريخ القيد تلقائياً) --}}

                            <th style="width: 170px;" class="text-end">مدين</th>
                            <th style="width: 170px;" class="text-end">دائن</th>

                            <th style="width: 170px;" class="text-end">مدين أساسي</th>
                            <th style="width: 170px;" class="text-end">دائن أساسي</th>

                            <th style="width: 110px;">العملة</th>
                            <th style="width: 90px;">الصرف</th>

                            <th style="width: 80px;">حذف</th>
                        </tr>
                    </thead>

                    <tbody id="linesTbody">
                        @php
                            $oldLines = old('lines');
                            $existingLines = $journalEntry?->lines ?? collect();
                            $rowsCount = 1;

                            if (is_array($oldLines)) $rowsCount = max(count($oldLines), 1);
                            else $rowsCount = max($existingLines->count(), 1);
                        @endphp

                        @for($i=0; $i<$rowsCount; $i++)
                            @php
                                $lineModel = $existingLines[$i] ?? null;
                            @endphp

                            <tr class="line-row" data-index="{{ $i }}">
                                <td class="row-no">{{ $i+1 }}</td>

                                <td>
                                    <select name="lines[{{ $i }}][account_id]" class="form-select account" required>
                                        <option value=""></option>
                                        @foreach($accounts as $acc)
                                            <option value="{{ $acc->id }}"
                                                @selected(old("lines.$i.account_id", $lineModel?->account_id) == $acc->id)>
                                                {{ $acc->code }} - {{ $acc->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <select name="lines[{{ $i }}][partner_id]" class="form-select partner">
                                        <option value=""></option>
                                        @foreach($partners as $p)
                                            <option value="{{ $p->id }}"
                                                @selected(old("lines.$i.partner_id", $lineModel?->partner_id) == $p->id)>
                                                {{ $p->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input type="text"
                                           name="lines[{{ $i }}][description]"
                                           class="form-control line-desc"
                                           value="{{ old("lines.$i.description", $lineModel?->description) }}"
                                           placeholder="اختياري">
                                </td>

                                <td>
                                    <select name="lines[{{ $i }}][cost_center_id]" class="form-select cost-center">
                                        <option value="">-- بدون --</option>
                                        @foreach($costCenters as $cc)
                                            <option value="{{ $cc->id }}"
                                                @selected(old("lines.$i.cost_center_id", $lineModel?->cost_center_id) == $cc->id)>
                                                {{ $cc->code }} - {{ $cc->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    {{-- ✅ due_date مخفي ويأخذ تاريخ القيد --}}
                                    <input type="hidden"
                                           name="lines[{{ $i }}][due_date]"
                                           class="due-date-hidden"
                                           value="{{ $entryDateDefault }}">
                                </td>

                                <td>
                                    <input type="number" step="0.01" min="0"
                                           name="lines[{{ $i }}][debit]"
                                           class="form-control text-end debit amount-input"
                                           value="{{ old("lines.$i.debit", $lineModel?->debit ?? 0) }}">
                                </td>

                                <td>
                                    <input type="number" step="0.01" min="0"
                                           name="lines[{{ $i }}][credit]"
                                           class="form-control text-end credit amount-input"
                                           value="{{ old("lines.$i.credit", $lineModel?->credit ?? 0) }}">
                                </td>

                                <td class="text-end"><span class="base-debit">0.00</span></td>
                                <td class="text-end"><span class="base-credit">0.00</span></td>

                                <td>
                                    <span class="badge bg-light text-dark border">{{ $defaultCurrencyCode }}</span>
                                    <input type="hidden" name="lines[{{ $i }}][currency_code]" value="{{ $defaultCurrencyCode }}">
                                </td>

                                <td>
                                    <input type="number" class="form-control exchange-rate" value="1" readonly>
                                    <input type="hidden" name="lines[{{ $i }}][exchange_rate]" value="1">
                                </td>

                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger remove-row">حذف</button>
                                </td>
                            </tr>
                        @endfor
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-end">الإجمالي</th>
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
                ملاحظة: يجب أن يتساوى مجموع المدين مع مجموع الدائن (بالعملة الأساسية).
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

        <td>
            <select name="lines[__INDEX__][cost_center_id]" class="form-select cost-center">
                <option value="">-- بدون --</option>
                @foreach($costCenters as $cc)
                    <option value="{{ $cc->id }}">{{ $cc->code }} - {{ $cc->name }}</option>
                @endforeach
            </select>

            {{-- ✅ due_date مخفي --}}
            <input type="hidden" name="lines[__INDEX__][due_date]" class="due-date-hidden" value="">
        </td>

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

        // ✅ الصرف ثابت 1 => base = نفس القيم
        row.querySelector('.base-debit').textContent  = format2(debit);
        row.querySelector('.base-credit').textContent = format2(credit);
    }

    function recalcTotals() {
        let tDebit = 0, tCredit = 0;

        document.querySelectorAll('#linesTbody .line-row').forEach(row => {
            const debit  = toFloat(row.querySelector('.debit')?.value);
            const credit = toFloat(row.querySelector('.credit')?.value);

            tDebit  += debit;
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
        // ✅ تفعيل Autocomplete للحساب والشريك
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

            // ✅ مهم: فك tomselect قبل إزالة الصف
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

    // ✅ index فريد حتى بعد الحذف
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

        // ✅ اجعل due_date = entry_date للصف الجديد
        syncDueDates();

        recalcTotals();
    }

    // Bind existing rows
    document.querySelectorAll('#linesTbody .line-row').forEach(bindRowEvents);

    // add row
    addRowBtn?.addEventListener('click', addRow);

    // ✅ عند تغيير تاريخ القيد: يحدث due_date لكل السطور
    entryDateInput?.addEventListener('change', () => {
        syncDueDates();
    });

    // Initial
    syncDueDates();
    recalcTotals();
})();
</script>
