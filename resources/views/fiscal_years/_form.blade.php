@php
    $isEdit = isset($fiscalYear);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">الشركة</label>
        <select name="company_id" class="form-select">
            <option value="">— بدون —</option>
            @foreach($companies as $c)
                <option value="{{ $c->id }}"
                    @selected(old('company_id', $fiscalYear->company_id ?? null) == $c->id)>
                    {{ $c->name }}
                </option>
            @endforeach
        </select>
        <div class="form-text">إذا عندك أكثر من شركة، اختر الشركة.</div>
    </div>

    <div class="col-md-6">
        <label class="form-label">اسم السنة المالية</label>
        <input type="text"
               name="name"
               class="form-control"
               value="{{ old('name', $fiscalYear->name ?? '') }}"
               placeholder="مثال: 2025"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">تاريخ البداية</label>
        <input type="date"
               name="start_date"
               class="form-control"
               value="{{ old('start_date', optional($fiscalYear->start_date ?? null)->format('Y-m-d')) }}"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label">تاريخ النهاية</label>
        <input type="date"
               name="end_date"
               class="form-control"
               value="{{ old('end_date', optional($fiscalYear->end_date ?? null)->format('Y-m-d')) }}"
               required>
    </div>

    <div class="col-md-3">
        <label class="form-label d-block">نشطة</label>
        <input type="hidden" name="is_active" value="0">
        <div class="form-check">
            <input class="form-check-input"
                   type="checkbox"
                   name="is_active"
                   value="1"
                   id="is_active"
                   @checked(old('is_active', $fiscalYear->is_active ?? false))>
            <label class="form-check-label" for="is_active">نعم</label>
        </div>
        <div class="form-text">إذا فعّلتها سيتم تعطيل أي سنة أخرى لنفس الشركة.</div>
    </div>

    <div class="col-md-3">
        <label class="form-label d-block">مقفلة</label>
        <input type="hidden" name="is_closed" value="0">
        <div class="form-check">
            <input class="form-check-input"
                   type="checkbox"
                   name="is_closed"
                   value="1"
                   id="is_closed"
                   @checked(old('is_closed', $fiscalYear->is_closed ?? false))>
            <label class="form-check-label" for="is_closed">نعم</label>
        </div>
        <div class="form-text">إذا كانت مقفلة لن تكون نشطة.</div>
    </div>
</div>
