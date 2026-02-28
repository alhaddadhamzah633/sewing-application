@extends('layouts.app')

@section('content')
@php
    $accounts    = $accounts    ?? collect();
    $costCenters = $costCenters ?? collect();
    $currencies  = $currencies  ?? collect();
    $partners    = $partners    ?? collect();
@endphp

<div class="container">

    <h3 class="mb-4">الرصيد الافتتاحي</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <div class="fw-bold mb-2">يوجد أخطاء:</div>
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('opening_balance.store') }}" method="POST" id="obForm">
        @csrf

        {{-- بيانات القيد --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">تاريخ القيد</label>
                        <input type="date"
                               name="entry_date"
                               class="form-control"
                               value="{{ old('entry_date', now()->toDateString()) }}"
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
        <div class="table-responsive">
            <table class="table table-bordered align-middle" id="obTable">
                <thead>
                    <tr>
                        <th>رقم الحساب</th>
                        <th>اسم الحساب</th>
                        <th>وصف السطر</th>
                        <th>الشريك</th>
                        <th class="text-end">مدين</th>
                        <th class="text-end">دائن</th>
                        <th class="text-end">مدين أساسي</th>
                        <th class="text-end">دائن أساسي</th>
                        <th>مركز التكلفة</th>
                        <th>العملة</th>
                        <th>سعر الصرف</th>
                        
                        <th>تاريخ الاستحقاق</th>
                        
                    </tr>
                </thead>

                <tbody>
                    @foreach($accounts as $i => $acc)
                        <tr class="ob-row">
                            <td>
                                {{ $acc->code }}
                                {{-- مهم: account_id داخل lines --}}
                                <input type="hidden" name="lines[{{ $i }}][account_id]" value="{{ $acc->id }}">
                            </td>

                            <td>{{ $acc->name }}</td>

                            <td>
                                <input type="text"
                                       name="lines[{{ $i }}][description]"
                                       class="form-control"
                                       value="{{ old("lines.$i.description") }}"
                                       placeholder="اختياري">
                            </td>

                            
                            <td>
                                @if($partners->isNotEmpty())
                                    <select name="lines[{{ $i }}][partner_id]" class="form-select">
                                        <option value="">-- بدون --</option>
                                        @foreach($partners as $p)
                                            <option value="{{ $p->id }}"
                                                @selected(old("lines.$i.partner_id") == $p->id)>
                                                {{ $p->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="number"
                                           name="lines[{{ $i }}][partner_id]"
                                           class="form-control"
                                           value="{{ old("lines.$i.partner_id") }}"
                                           placeholder="اختياري">
                                @endif
                            </td>

                            
                            <td>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="lines[{{ $i }}][debit]"
                                       class="form-control text-end debit"
                                       value="{{ old("lines.$i.debit") }}">
                            </td>

                            <td>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="lines[{{ $i }}][credit]"
                                       class="form-control text-end credit"
                                       value="{{ old("lines.$i.credit") }}">
                            </td>

                            <td class="text-end">
                                <span class="base-debit">0.00</span>
                            </td>

                            <td class="text-end">
                                <span class="base-credit">0.00</span>
                            </td>
                            <td>
                                @if($costCenters->isNotEmpty())
                                    <select name="lines[{{ $i }}][cost_center_id]" class="form-select">
                                        <option value="">-- بدون --</option>
                                        @foreach($costCenters as $cc)
                                            <option value="{{ $cc->id }}"
                                                @selected(old("lines.$i.cost_center_id") == $cc->id)>
                                                {{ $cc->code }} - {{ $cc->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="number"
                                           name="lines[{{ $i }}][cost_center_id]"
                                           class="form-control"
                                           value="{{ old("lines.$i.cost_center_id") }}"
                                           placeholder="اختياري">
                                @endif
                            </td>

                            <td>
                                @if($currencies->isNotEmpty())
                                    <select name="lines[{{ $i }}][currency_code]" class="form-select currency">
                                        <option value="">-- --</option>
                                        @foreach($currencies as $cur)
                                            <option value="{{ $cur->code }}"
                                                @selected(old("lines.$i.currency_code") == $cur->code)>
                                                {{ $cur->code }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text"
                                           name="lines[{{ $i }}][currency_code]"
                                           class="form-control currency"
                                           value="{{ old("lines.$i.currency_code") }}"
                                           placeholder="مثال: SAR">
                                @endif
                            </td>

                            <td>
                                <input type="number"
                                       step="0.000001"
                                       min="0"
                                       name="lines[{{ $i }}][exchange_rate]"
                                       class="form-control exchange-rate"
                                       value="{{ old("lines.$i.exchange_rate", 1) }}">
                            </td>

                            <td>
                                <input type="date"
                                       name="lines[{{ $i }}][due_date]"
                                       class="form-control due-date"
                                       value="{{ old("lines.$i.due_date") }}">
                            </td>

                        </tr>
                    @endforeach
                </tbody>

                <tfoot>
                    <tr>
                        <th colspan="8" class="text-end">الإجمالي</th>
                        <th class="text-end" id="totDebit">0.00</th>
                        <th class="text-end" id="totCredit">0.00</th>
                        <th class="text-end" id="totBaseDebit">0.00</th>
                        <th class="text-end" id="totBaseCredit">0.00</th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex gap-2 mt-3">
            <button type="submit" name="action" value="draft" class="btn btn-secondary">
                حفظ مسودة
            </button>

            <button type="submit" name="action" value="post" class="btn btn-primary"
                    onclick="return confirm('هل تريد ترحيل القيد الآن؟');">
                ترحيل
            </button>
        </div>

        <div class="text-muted mt-2">
            ملاحظة: سيتم تجاهل الصفوف التي لا تحتوي مدين أو دائن.
        </div>

    </form>

</div>

<script>
(function () {
    const table = document.getElementById('obTable');
    if (!table) return;

    const totDebitEl      = document.getElementById('totDebit');
    const totCreditEl     = document.getElementById('totCredit');
    const totBaseDebitEl  = document.getElementById('totBaseDebit');
    const totBaseCreditEl = document.getElementById('totBaseCredit');

    function toFloat(v) {
        const n = parseFloat(v);
        return isNaN(n) ? 0 : n;
    }
    function fmt2(n) {
        return (Math.round(n * 100) / 100).toFixed(2);
    }

    function recalc() {
        let tD = 0, tC = 0, tBD = 0, tBC = 0;

        table.querySelectorAll('tbody tr.ob-row').forEach(row => {
            const debitEl = row.querySelector('.debit');
            const creditEl = row.querySelector('.credit');
            const rateEl = row.querySelector('.exchange-rate');

            const debit  = toFloat(debitEl?.value);
            const credit = toFloat(creditEl?.value);
            let rate     = toFloat(rateEl?.value);

            if (rate <= 0) rate = 1;

            const baseDebit  = debit  * rate;
            const baseCredit = credit * rate;

            row.querySelector('.base-debit').textContent  = fmt2(baseDebit);
            row.querySelector('.base-credit').textContent = fmt2(baseCredit);

            tD  += debit;
            tC  += credit;
            tBD += baseDebit;
            tBC += baseCredit;
        });

        totDebitEl.textContent      = fmt2(tD);
        totCreditEl.textContent     = fmt2(tC);
        totBaseDebitEl.textContent  = fmt2(tBD);
        totBaseCreditEl.textContent = fmt2(tBC);
    }

    // Events
    table.querySelectorAll('tbody tr.ob-row').forEach(row => {
        const debitEl = row.querySelector('.debit');
        const creditEl = row.querySelector('.credit');
        const rateEl = row.querySelector('.exchange-rate');

        debitEl?.addEventListener('input', () => {
            // مساعد: لو مدين > 0 خلّي الدائن صفر
            if (toFloat(debitEl.value) > 0 && creditEl) creditEl.value = '';
            recalc();
        });

        creditEl?.addEventListener('input', () => {
            // مساعد: لو دائن > 0 خلّي المدين صفر
            if (toFloat(creditEl.value) > 0 && debitEl) debitEl.value = '';
            recalc();
        });

        rateEl?.addEventListener('input', recalc);
    });

    // initial
    recalc();
})();
</script>
@endsection
