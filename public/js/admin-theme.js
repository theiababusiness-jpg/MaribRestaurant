/*
 * الوضع الداكن للوحة الإدارة: يقرأ نفس مفتاح التخزين (theme)
 * المستخدم في الواجهة الأمامية فيتزامن الوضع بينهما تلقائيًّا.
 */
(function () {
    try {
        if (document.documentElement.classList.contains('dark-init') || localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark');
        }
    } catch (e) { /* تجاهل */ }

    function syncToggle(button) {
        const isDark = document.body.classList.contains('dark');
        button.textContent = isDark ? '☀️ الوضع الفاتح' : '☾ الوضع الداكن';
        button.setAttribute('aria-label', isDark ? 'الوضع الفاتح' : 'الوضع الداكن');
        button.title = button.getAttribute('aria-label');
    }

    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'admin-theme-toggle';
    syncToggle(button);

    button.addEventListener('click', function () {
        const isDark = document.body.classList.toggle('dark');
        document.documentElement.classList.toggle('dark-init', isDark);
        try {
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        } catch (e) { /* تجاهل */ }
        syncToggle(button);
    });

    document.body.appendChild(button);
})();
