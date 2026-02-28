{{-- صف 1: الاسم + رقم الهاتف --}}
<div class="row">
    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label class="form-label">الاسم</label>
            <input type="text" name="name" class="form-control"
                   value="{{ old('name', $user->name) }}" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label class="form-label">رقم الهاتف</label>
            <input type="text" name="phone" class="form-control"
                   value="{{ old('phone', $user->phone) }}" required>
            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>
</div>

{{-- صف 2: البريد + حالة المستخدم --}}
<div class="row">
    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $user->email) }}">
            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label class="form-label">حالة المستخدم</label>

            @php
                // القيمة الحالية: من old() أو من الموديل، الافتراضي = 1 (نشط)
                $currentActive = (string) old('active', (int) ($user->active ?? 1));
            @endphp

            <select name="active" class="form-select">
                <option value="1" {{ $currentActive === '1' ? 'selected' : '' }}>
                    نشط
                </option>
                <option value="0" {{ $currentActive === '0' ? 'selected' : '' }}>
                    موقوف
                </option>
            </select>

            @error('active') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>
</div>

{{-- صف 3: كلمة المرور + تأكيدها --}}
<div class="row">
    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label class="form-label">
                كلمة المرور
                @if($user->exists)
                    <small class="text-muted">(اتركها فارغة إذا لا تريد تغييرها)</small>
                @endif
            </label>
            <input type="password" name="password" class="form-control">
            @error('password') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
    </div>

    <div class="col-12 col-md-6">
        <div class="mb-3">
            <label class="form-label">تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation"
                   class="form-control">
        </div>
    </div>
</div>

{{-- الأدوار: قائمة متعددة الاختيار --}}
<div  class="col-12 col-md-6">
    <label class="form-label">الأدوار</label>

    <select name="roles[]" 
            class="form-select"  {{-- أو form-control لو تستخدم Bootstrap 4 --}}
            multiple
            size="5"> {{-- عدد الأسطر الظاهرة في القائمة --}}
        @foreach($roles as $role)
            <option value="{{ $role->id }}"
                {{ in_array($role->id, old('roles', $selectedRoles)) ? 'selected' : '' }}>
                {{ $role->RoleName }}
            </option>
        @endforeach
    </select>

    <small class="text-muted d-block mt-1">
        يمكنك اختيار أكثر من دور بالضغط على Ctrl مع النقر (أو Cmd في ماك).
    </small>

    @error('roles') <small class="text-danger d-block">{{ $message }}</small> @enderror
</div>

