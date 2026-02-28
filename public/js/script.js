// public/js/script.js

// إدارة الثيم مع حفظ التفضيلات
const body = document.body;
const toggleBtn = document.getElementById("toggleMode");

// دالة لتطبيق الثيم المحفوظ
function applySavedTheme() {
    const savedTheme = localStorage.getItem('theme');
    
    if (savedTheme === 'light') {
        body.classList.add('light-mode');
        body.classList.remove('dark-mode');
        if (toggleBtn) {
            toggleBtn.innerHTML = '<i class="bi bi-sun"></i>';
        }
    } else {
        body.classList.add('dark-mode');
        body.classList.remove('light-mode');
        if (toggleBtn) {
            toggleBtn.innerHTML = '<i class="bi bi-moon-stars"></i>';
        }
    }
}

// دالة لتبديل الثيم
function toggleTheme() {
    body.classList.toggle("dark-mode");
    body.classList.toggle("light-mode");
    
    if (body.classList.contains("light-mode")) {
        localStorage.setItem('theme', 'light');
        if (toggleBtn) {
            toggleBtn.innerHTML = '<i class="bi bi-sun"></i>';
        }
    } else {
        localStorage.setItem('theme', 'dark');
        if (toggleBtn) {
            toggleBtn.innerHTML = '<i class="bi bi-moon-stars"></i>';
        }
    }
}

// تطبيق الثيم المحفوظ عند تحميل الصفحة
document.addEventListener('DOMContentLoaded', function() {
    applySavedTheme();
    
    // إضافة event listener لزر التبديل إذا كان موجوداً
    if (toggleBtn) {
        toggleBtn.addEventListener("click", toggleTheme);
    }
});