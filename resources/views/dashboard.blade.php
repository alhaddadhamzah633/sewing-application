@extends('layouts.app')

@section('title', 'لوحة التحكم - كادر الخياطة')

@section('styles')
<style>
    .main-content {
        min-height: calc(100vh - var(--topbar-height));
        padding: 2rem;
        transition: margin-right 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .welcome-banner {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 3rem 2rem;
        border-radius: var(--border-radius-lg);
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.05)"/></svg>');
        background-size: cover;
    }

    .welcome-content {
        position: relative;
        z-index: 2;
    }

    .welcome-content h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .welcome-content p {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-bottom: 1.5rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--bg-primary);
        padding: 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
        border-left: 4px solid var(--primary-color);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
    }

    .stat-trend {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .trend-up { color: var(--success); }
    .trend-down { color: var(--error); }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .stat-label {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .recent-activity, .quick-actions {
        background: var(--bg-primary);
        border-radius: var(--border-radius);
        padding: 1.5rem;
        box-shadow: var(--shadow-md);
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--bg-secondary);
    }

    .activity-list {
        list-style: none;
    }

    .activity-item {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid var(--bg-secondary);
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 1rem;
        font-size: 1.1rem;
        color: white;
    }

    .activity-content {
        flex: 1;
    }

    .activity-title {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .activity-desc {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }

    .activity-time {
        color: var(--text-muted);
        font-size: 0.8rem;
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .action-btn {
        background: var(--bg-secondary);
        border: 2px dashed var(--primary-color);
        border-radius: var(--border-radius);
        padding: 1.5rem 1rem;
        text-align: center;
        text-decoration: none;
        color: var(--text-primary);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }

    .action-btn:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-3px);
        border-style: solid;
    }

    .action-btn i {
        font-size: 1.5rem;
    }

    .action-label {
        font-weight: 600;
        font-size: 0.9rem;
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .main-content {
            margin-right: 0 !important;
            padding: 1rem;
        }
        
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .welcome-content h1 {
            font-size: 2rem;
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .quick-actions-grid {
            grid-template-columns: 1fr;
        }
        
        .welcome-banner {
            padding: 2rem 1rem;
            text-align: center;
        }
        
        .welcome-content h1 {
            font-size: 1.75rem;
        }
    }

    @media (max-width: 480px) {
        .main-content {
            padding: 0.5rem;
        }
        
        .stat-card {
            padding: 1rem;
        }
        
        .stat-value {
            font-size: 1.5rem;
        }
    }
    /* في قسم الـ Responsive Design - استبدل بما يلي */
@media (max-width: 1024px) {
    .main-content {
        margin-right: 0 !important;
        margin-top: var(--topbar-height) !important;
        padding: 1rem;
    }
    
    .content-grid {
        grid-template-columns: 1fr;
    }
    
    .welcome-content h1 {
        font-size: 2rem;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .main-content {
        padding: 0.5rem;
        margin-top: 60px !important;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    
    .quick-actions-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .welcome-banner {
        padding: 2rem 1rem;
        text-align: center;
    }
    
    .welcome-content h1 {
        font-size: 1.5rem;
    }
    
    .stat-value {
        font-size: 1.75rem;
    }
}

@media (max-width: 480px) {
    .main-content {
        padding: 0.25rem;
        margin-top: 55px !important;
    }
    
    .stat-card {
        padding: 1rem;
    }
    
    .quick-actions-grid {
        grid-template-columns: 1fr;
    }
    
    .welcome-content h1 {
        font-size: 1.25rem;
    }
    
    .activity-item {
        padding: 0.75rem 0;
    }
    
    .activity-icon {
        width: 35px;
        height: 35px;
        margin-left: 0.5rem;
    }
}
<style>
    /* أنماط خاصة بالـ dashboard فقط */
    .welcome-banner {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 3rem 2rem;
        border-radius: var(--border-radius-lg);
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.05)"/></svg>');
        background-size: cover;
    }

    .welcome-content {
        position: relative;
        z-index: 2;
    }

    .welcome-content h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--bg-primary);
        padding: 1.5rem;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-md);
        transition: all 0.3s ease;
        border-left: 4px solid var(--primary-color);
    }

    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    /* أنماط responsive للـ dashboard فقط */
    @media (max-width: 1200px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .welcome-banner {
            padding: 2rem 1rem;
        }
        
        .welcome-content h1 {
            font-size: 2rem;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .stat-card {
            padding: 1.25rem;
        }
    }

    @media (max-width: 480px) {
        .welcome-banner {
            padding: 1.5rem 1rem;
        }
        
        .welcome-content h1 {
            font-size: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="main-content" id="mainContent">
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <div class="welcome-content">
            <h1>مرحباً بعودتك، {{ Auth::user()->name }}! 👋</h1>
            <p>إليك نظرة عامة على أداء متجر الخياطة الرجالية لهذا اليوم</p>
            <div class="current-date">
                <i class="fas fa-calendar-alt"></i>
                <span>{{ \Carbon\Carbon::now()->translatedFormat('l، j F Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon" style="background: var(--primary-color);">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i>
                    <span>12%</span>
                </div>
            </div>
            <div class="stat-value">24</div>
            <div class="stat-label">طلبات جديدة هذا الأسبوع</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon" style="background: var(--success);">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i>
                    <span>8%</span>
                </div>
            </div>
            <div class="stat-value">156</div>
            <div class="stat-label">عملاء نشطين</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon" style="background: var(--warning);">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i>
                    <span>23%</span>
                </div>
            </div>
            <div class="stat-value">8,540 ر.س</div>
            <div class="stat-label">إجمالي الإيرادات الشهرية</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon" style="background: var(--info);">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-trend trend-down">
                    <i class="fas fa-arrow-down"></i>
                    <span>5%</span>
                </div>
            </div>
            <div class="stat-value">12</div>
            <div class="stat-label">مهام قيد التنفيذ</div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="content-grid">
        <!-- Recent Activity -->
        <div class="recent-activity">
            <h3 class="section-title">أحدث النشاطات</h3>
            <ul class="activity-list">
                <li class="activity-item">
                    <div class="activity-icon" style="background: var(--success);">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">عميل جديد مسجل</div>
                        <div class="activity-desc">العميل أحمد محمد سجل في النظام</div>
                        <div class="activity-time">منذ 5 دقائق</div>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon" style="background: var(--primary-color);">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">طلب مكتمل</div>
                        <div class="activity-desc">تم إكمال طلب #ORD-1254 بنجاح</div>
                        <div class="activity-time">منذ ساعة</div>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon" style="background: var(--info);">
                        <i class="fas fa-ruler"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title">تحديث مقاييس</div>
                        <div class="activity-desc">تم تحديث مقاييس العميل سعيد عبدالله</div>
                        <div class="activity-time">منذ 3 ساعات</div>
                    </div>
                </li>
            </ul>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h3 class="section-title">إجراءات سريعة</h3>
            <div class="quick-actions-grid">
                <a href="{{ url('/customers/create') }}" class="action-btn">
                    <i class="fas fa-user-plus"></i>
                    <span class="action-label">إضافة عميل</span>
                </a>
                <a href="{{ url('/orders/create') }}" class="action-btn">
                    <i class="fas fa-plus-circle"></i>
                    <span class="action-label">طلب جديد</span>
                </a>
                <a href="{{ url('/measurements') }}" class="action-btn">
                    <i class="fas fa-ruler-combined"></i>
                    <span class="action-label">المقاييس</span>
                </a>
                <a href="{{ url('/reports') }}" class="action-btn">
                    <i class="fas fa-chart-bar"></i>
                    <span class="action-label">التقارير</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection