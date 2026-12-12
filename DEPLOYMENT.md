1. تعديل الكود.
2. git add .
3. git commit -m "..."
4. git push
5. النشر تلقائي: أي push إلى main يشغّل GitHub Actions الذي يزامن السيرفر وينفذ migrations وينصب public_html. لا تستخدم نشر Git من لوحة Hostinger (hPanel) على public_html لأنه يتعارض مع النشر التلقائي.
6. عند إضافة متغير جديد إلى .env، أضفه يدويًا في Hostinger.
7. الصور الموجودة في public/images تُدار مباشرة على السيرفر ولا تُرفع إلى Git.