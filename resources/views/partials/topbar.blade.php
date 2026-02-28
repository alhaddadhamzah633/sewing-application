<!-- Topbar -->
<header class="topbar" style="position: fixed; top: 0; right: 0; left: 0; z-index: 1030;">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-sm d-md-none" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas">
            <i class="bi bi-list"></i>
        </button>
        <div class="brand">كادر متخصص للخياطة الرجالية</div>
    </div>
    
    <div class="d-none d-md-block flex-grow-1 mx-3" style="max-width:300px;">
        <input type="text" class="form-control form-control-sm" placeholder="ابحث عن طلبية...">
    </div>
    
    <div class="d-flex align-items-center gap-2">
        <!-- زر تبديل الثيم مع ID صحيح -->
        <button id="toggleMode" class="btn btn-sm toggle-mode" title="تبديل الوضع الليلي/النهاري">
            <i class="bi bi-moon-stars"></i>
        </button>
        
        <div class="dropdown">
            <button class="btn btn-sm position-relative" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="bi bi-bell"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
            </button>
            <ul class="dropdown-menu dropdown-menu-start">
                <li><h6 class="dropdown-header">الإشعارات</h6></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-check2-circle text-success me-2"></i> تم إنهاء طلبية #124</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-exclamation-circle text-warning me-2"></i> تأخير في طلبية #87</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-person-plus text-info me-2"></i> عميل جديد أضاف طلبية</a></li>
            </ul>
        </div>
        
        <div class="dropdown">
            <button class="btn btn-sm d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <!-- صورة المستخدم -->
                @if(auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="user" class="user-img">
                @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=38bdf8&color=fff" alt="user" class="user-img">
                @endif
                
                <span class="d-none d-sm-inline ms-2">
                    {{ auth()->user()->name ?? 'أحمد علي' }}
                </span>
                <i class="bi bi-caret-down-fill me-1"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-start">
                <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="bi bi-person-circle me-2"></i> الملف الشخصي</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i> الإعدادات</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger" style="border: none; background: none; width: 100%; text-align: right;">
                            <i class="bi bi-box-arrow-right me-2"></i> تسجيل الخروج
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>

<!-- إضافة ستايل إضافي لزر التبديل -->
<style>
.toggle-mode {
    border: 1px solid;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

body.dark-mode .toggle-mode {
    border-color: #475569;
    background-color: #334155;
    color: #e2e8f0;
}

body.light-mode .toggle-mode {
    border-color: #cbd5e1;
    background-color: #f1f5f9;
    color: #0f172a;
}

.toggle-mode:hover {
    transform: scale(1.1);
    box-shadow: 0 2px 8px rgba(0,0,0,0.2);
}

/* تحسينات للهواتف */
@media (max-width: 767.98px) {
    .toggle-mode {
        width: 36px;
        height: 36px;
    }
    
    .toggle-mode i {
        font-size: 1.1rem;
    }
}
</style>