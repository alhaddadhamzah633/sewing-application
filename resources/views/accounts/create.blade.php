@extends('layouts.app')

@section('title', 'إضافة حساب جديد')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">إضافة حساب في الدليل المحاسبي</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            تأكد من إدخال الحقول المطلوبة بشكل صحيح.
        </div>
    @endif

    <div class="card">
        <div class="card-body">

            <form action="{{ route('accounts.store') }}" method="POST">
                @csrf

                <div class="row">

                 <div class="col-md-3 mb-3">
    <label class="form-label">كود الحساب</label>
    <input type="text" name="code" class="form-control"
           id="account_code"
           value="{{ old('code', $initialCode ?? '') }}" readonly>
    <small class="text-muted" id="code_hint">
        سيتم توليد الكود تلقائيًا حسب نوع الحساب (رئيسي أو فرعي).
    </small>
</div>


                    {{-- اسم الحساب --}}
                    <div class="col-md-5 mb-3">
                        <label class="form-label">اسم الحساب</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name') }}" required>
                    </div>

                    {{-- نوع الحساب --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">نوع الحساب</label>
                        <select name="account_type_id" class="form-control" required>
                            <option value="">اختر نوع الحساب...</option>
                            @foreach($accountTypes as $type)
                                <option value="{{ $type->id }}"
                                    {{ old('account_type_id') == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- الحساب الأب --}}
                   <div class="col-md-4 mb-3">
    <label class="form-label">الحساب الأب</label>
    <select name="parent_id" class="form-control" id="parent_id">
        <option value="">— بدون أب (حساب رئيسي) —</option>
        @foreach($parents as $parent)
            <option value="{{ $parent->id }}"
                {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                {{ $parent->code }} - {{ $parent->name }}
            </option>
        @endforeach
    </select>
</div>

                    {{-- العملة --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">العملة</label>
                        <select name="currency_id" class="form-control">
                            <option value="">العملة الافتراضية</option>
                            @foreach($currencies as $cur)
                                <option value="{{ $cur->id }}"
                                    {{ old('currency_id') == $cur->id ? 'selected' : '' }}>
                                    {{ $cur->name }} ({{ $cur->code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- الشركة --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">الشركة</label>
                        <select name="company_id" class="form-control">
                            <option value="">بدون تحديد شركة</option>
                            @foreach($companies as $comp)
                                <option value="{{ $comp->id }}"
                                    {{ old('company_id') == $comp->id ? 'selected' : '' }}>
                                    {{ $comp->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- تفصيلي / تجميعي --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">نوع الحساب (تفصيلي / تجميعي)</label>
                        <select name="is_leaf" class="form-control">
                            <option value="1" {{ old('is_leaf', 1) == 1 ? 'selected' : '' }}>
                                تفصيلي (يقبل قيود)
                            </option>
                            <option value="0" {{ old('is_leaf', 1) == 0 ? 'selected' : '' }}>
                                تجميعي (للتجميع فقط)
                            </option>
                        </select>
                    </div>

                    {{-- الحالة --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label">الحالة</label>
                        <select name="is_active" class="form-control">
                            <option value="1" {{ old('is_active', 1) == 1 ? 'selected' : '' }}>مفعّل</option>
                            <option value="0" {{ old('is_active', 1) == 0 ? 'selected' : '' }}>معطّل</option>
                        </select>
                    </div>

                    {{-- الوصف --}}
                    <div class="col-12 mb-3">
                        <label class="form-label">الوصف / ملاحظات</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary mt-3">
                    <i class="bi bi-save"></i> حفظ
                </button>

                <a href="{{ route('accounts.index') }}" class="btn btn-secondary mt-3">
                    رجوع
                </a>

            </form>

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const parentSelect = document.getElementById('parent_id');
    const codeInput    = document.getElementById('account_code');
    const codeHint     = document.getElementById('code_hint');

    function buildNextCodeUrl(parentId) {
        // مثال للمسار الحالي: /sewing_app/public/accounts/create
        const path  = window.location.pathname;
        const parts = path.split('/').filter(Boolean); // يزيل الفراغات

        // نبحث عن كلمة accounts في المسار
        const idx = parts.lastIndexOf('accounts');

        let basePath = '';
        if (idx !== -1) {
            // نجمع كل شيء لحد "accounts"
            // لو المسار: /sewing_app/public/accounts/create
            // النتيجة: /sewing_app/public/accounts
            basePath = '/' + parts.slice(0, idx + 1).join('/');
        } else {
            // احتياط: نعتبر أن التطبيق في الجذر
            basePath = '/accounts';
        }

        return basePath + '/next-code?parent_id=' + encodeURIComponent(parentId);
    }

    function updateCode() {
        const parentId = parentSelect.value || '';

        const url = buildNextCodeUrl(parentId);

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP error ' + response.status);
                }
                return response.json();
            })
            .then(function (data) {
                if (data && data.code) {
                    codeInput.value   = data.code;
                    codeInput.readOnly = true;

                    if (parentId) {
                        codeHint.textContent = 'حساب فرعي: الكود تم توليده تلقائيًا بناءً على الحساب الأب وترتيبه.';
                    } else {
                        codeHint.textContent = 'حساب رئيسي: الكود تم توليده تلقائيًا (1، 2، 3 حسب التسلسل).';
                    }
                    return;
                }

                throw new Error('no code in response');
            })
            .catch(function (err) {
                console.error('next-code error:', err);

                // في أي خطأ نضمن أن الحقل لا يبقى فاضي
                if (!codeInput.value) {
                    codeInput.value = '1';
                }
                codeInput.readOnly = false;
                if (codeHint) {
                    codeHint.textContent =
                        'تعذر جلب الكود من الخادم، تم تعيين الكود 1 افتراضيًا ويمكنك تعديله يدويًا.';
                }
            });
    }

    parentSelect.addEventListener('change', updateCode);

    // استدعاء أولي عند فتح الصفحة:
    // - سيستخدم القيمة التي جائت من السيرفر ($initialCode)
    // - ثم يحاول تحديثها من AJAX؛ لو فشل تبقى قيمة السيرفر.
    updateCode();
});
</script>
@endsection

