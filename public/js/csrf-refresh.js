/*
 * تجديد رمز CSRF تلقائيًّا في الصفحات المفتوحة طويلًا:
 * يجلب الرمز الحالي من الخادم (دون تغييره) ويحدّث كل حقول _token
 * والوسم التعريفي حتى لا تظهر أخطاء 419 عند الحفظ بعد غياب المستخدم.
 */
(function () {
    function refreshToken() {
        fetch('/csrf-token', {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
            cache: 'no-store'
        })
            .then(function (response) { return response.ok ? response.json() : null; })
            .then(function (data) {
                if (!data || !data.token) return;

                document.querySelectorAll('input[name="_token"]').forEach(function (input) {
                    input.value = data.token;
                });

                const meta = document.querySelector('meta[name="csrf-token"]');
                if (meta) meta.setAttribute('content', data.token);
            })
            .catch(function () { /* تجاهل مؤقت */ });
    }

    setInterval(refreshToken, 4 * 60 * 1000);
    window.addEventListener('focus', refreshToken);
})();
