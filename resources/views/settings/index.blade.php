@extends('layouts.app')

@section('content')
<div class="container">

    <h3 class="mb-4">إعدادات الحسابات المحاسبية</h3>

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

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('settings.accounts.update') }}" method="POST">
        @csrf

        {{-- ======================
            إعدادات عامة
        ======================= --}}
        <div class="card mb-4">
            <div class="card-header fw-bold">إعدادات عامة</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">العملة الافتراضية (اختياري)</label>
                        <input type="text"
                               name="default_currency"
                               class="form-control"
                               value="{{ old('default_currency', $setting->default_currency) }}"
                               placeholder="مثال: SAR">
                        <div class="form-text">تُستخدم كقيمة احتياطية إذا لم تتوفر عملة الشركة.</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">نسبة الضريبة VAT % (اختياري)</label>
                        <input type="number"
                               step="0.01"
                               min="0"
                               max="100"
                               name="vat_percent"
                               class="form-control"
                               value="{{ old('vat_percent', $setting->vat_percent) }}"
                               placeholder="مثال: 15">
                        <div class="form-text">يمكن تركها فارغة إن لم تكن تستخدم ضريبة كنسبة.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ======================
            حسابات عامة (كما عندك)
        ======================= --}}
        <div class="card mb-4">
            <div class="card-header fw-bold">حسابات عامة</div>
            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">حساب العملاء (ذمم العملاء)</label>
                        <select name="customer_account_id" class="form-control">
                            <option value="">اختر حساب</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}"
                                    @selected((string)old('customer_account_id', $setting->customer_account_id) === (string)$acc->id)>
                                    {{ $acc->full_name ?? ($acc->code.' - '.$acc->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">حساب الموردين</label>
                        <select name="supplier_account_id" class="form-control">
                            <option value="">اختر حساب</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}"
                                    @selected((string)old('supplier_account_id', $setting->supplier_account_id) === (string)$acc->id)>
                                    {{ $acc->full_name ?? ($acc->code.' - '.$acc->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">حساب الموظفين</label>
                        <select name="employee_account_id" class="form-control">
                            <option value="">اختر حساب</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}"
                                    @selected((string)old('employee_account_id', $setting->employee_account_id) === (string)$acc->id)>
                                    {{ $acc->full_name ?? ($acc->code.' - '.$acc->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">حساب الخياطين</label>
                        <select name="tailor_account_id" class="form-control">
                            <option value="">اختر حساب</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}"
                                    @selected((string)old('tailor_account_id', $setting->tailor_account_id) === (string)$acc->id)>
                                    {{ $acc->full_name ?? ($acc->code.' - '.$acc->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">حساب القصّاصين</label>
                        <select name="cutter_account_id" class="form-control">
                            <option value="">اختر حساب</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}"
                                    @selected((string)old('cutter_account_id', $setting->cutter_account_id) === (string)$acc->id)>
                                    {{ $acc->full_name ?? ($acc->code.' - '.$acc->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>
        </div>

        {{-- ======================
            ✅ إعدادات قيد فاتورة البيع
        ======================= --}}
        <div class="card mb-4">
            <div class="card-header fw-bold">إعدادات قيود فاتورة البيع</div>
            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">حساب المبيعات (Sales Revenue)</label>
                        <select name="sales_revenue_account_id" class="form-control">
                            <option value="">اختر حساب</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}"
                                    @selected((string)old('sales_revenue_account_id', $setting->sales_revenue_account_id) === (string)$acc->id)>
                                    {{ $acc->full_name ?? ($acc->code.' - '.$acc->name) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">يُستخدم في قيد المبيعات (Cr).</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">حساب ضريبة المخرجات (VAT Output) (اختياري)</label>
                        <select name="vat_output_account_id" class="form-control">
                            <option value="">اختر حساب</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}"
                                    @selected((string)old('vat_output_account_id', $setting->vat_output_account_id) === (string)$acc->id)>
                                    {{ $acc->full_name ?? ($acc->code.' - '.$acc->name) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">لن يُستخدم إلا إذا كانت الضريبة > 0.</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">حساب المخزون (Inventory)</label>
                        <select name="inventory_account_id" class="form-control">
                            <option value="">اختر حساب</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}"
                                    @selected((string)old('inventory_account_id', $setting->inventory_account_id) === (string)$acc->id)>
                                    {{ $acc->full_name ?? ($acc->code.' - '.$acc->name) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">يُستخدم في قيد COGS (Cr).</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">حساب تكلفة المبيعات (COGS)</label>
                        <select name="cogs_account_id" class="form-control">
                            <option value="">اختر حساب</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}"
                                    @selected((string)old('cogs_account_id', $setting->cogs_account_id) === (string)$acc->id)>
                                    {{ $acc->full_name ?? ($acc->code.' - '.$acc->name) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">يُستخدم في قيد COGS (Dr).</div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">حساب خصم المبيعات (اختياري)</label>
                        <select name="sales_discount_account_id" class="form-control">
                            <option value="">بدون</option>
                            @foreach($accounts as $acc)
                                <option value="{{ $acc->id }}"
                                    @selected((string)old('sales_discount_account_id', $setting->sales_discount_account_id) === (string)$acc->id)>
                                    {{ $acc->full_name ?? ($acc->code.' - '.$acc->name) }}
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">
                            إذا تركته فارغًا: سيتم خصم الخصم مباشرة من المبيعات (net sales).
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">ربط القيود بالفاتورة</label>
                        <select name="sales_invoice_link_mode" class="form-control" required>
                            @php
                                $mode = old('sales_invoice_link_mode', $setting->sales_invoice_link_mode ?? 'poly');
                            @endphp
                            <option value="poly"   @selected($mode === 'poly')>POLY (source_type/source_id فقط)</option>
                            <option value="hybrid" @selected($mode === 'hybrid')>HYBRID (poly + حفظ IDs داخل SalesInvoice إذا كانت موجودة)</option>
                        </select>
                        <div class="form-text">
                            وضع HYBRID مفيد للعرض السريع (sales_journal_entry_id / cogs_journal_entry_id).
                        </div>
                    </div>

                    <div class="col-12 mb-2">
                        {{-- نضمن إرسال قيمة حتى إذا unchecked --}}
                        <input type="hidden" name="allow_zero_cogs" value="0">

                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="allow_zero_cogs"
                                   id="allow_zero_cogs"
                                   value="1"
                                   @checked(old('allow_zero_cogs', (int)($setting->allow_zero_cogs ?? 0)) == 1)>
                            <label class="form-check-label" for="allow_zero_cogs">
                                السماح بإنشاء قيد COGS حتى لو التكلفة = 0 (مؤقتًا)
                            </label>
                            <div class="form-text">
                                يُفضل إيقافه بعد إضافة تكلفة الأصناف في جدول items.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <button class="btn btn-primary">حفظ الإعدادات</button>
    </form>
</div>
@endsection
