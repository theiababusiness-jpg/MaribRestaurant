<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <script>try{if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark-init');}}catch(e){}</script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - مأرب</title>
    <link rel="stylesheet" href="/css/variables.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/variables.css')) }}">
    <link rel="stylesheet" href="/css/admin.css?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('css/admin.css')) }}">
</head>
<body>
<div class="dashboard-wrap">
    <div class="card admin-card admin-page-head" style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; align-items:flex-start;">
        <h2 class="page-title" style="margin:0;">لوحة التحكم</h2>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn" type="submit" style="background:#b00020;">تسجيل الخروج</button>
        </form>
    </div>

    <div class="dashboard-grid">
        <a class="card dashboard-card admin-card" href="{{ route('admin.settings.index') }}">
            <div class="stat-title">إعدادات المدير</div>
            <div class="stat-value">⚙️</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.products.index') }}">
            <div class="stat-title">المنتجات</div>
            <div class="stat-value">{{ $productsCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.orders.index') }}">
            <div class="stat-title">الطلبات</div>
            <div class="stat-value">{{ $ordersCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.categories.index') }}">
            <div class="stat-title">التصنيفات</div>
            <div class="stat-value">{{ $categoriesCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.option_groups.index') }}">
            <div class="stat-title">التخصيصات</div>
            <div class="stat-value">{{ $groupsCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.banners.index') }}">
            <div class="stat-title">العروض</div>
            <div class="stat-value">{{ $bannersCount ?? 0 }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.contact.index') }}">
            <div class="stat-title">رسائل التواصل</div>
            <div class="stat-value">{{ $unreadMessagesCount }}</div>
        </a>

        <a class="card dashboard-card admin-card" href="{{ route('admin.branches.index') }}">
            <div class="stat-title">الفروع</div>
            <div class="stat-value">{{ $branchesCount ?? 0 }}</div>
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert--success" style="margin-top:14px;">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert--danger" style="margin-top:14px;">{{ $errors->first() }}</div>
    @endif

    <div class="admin-grid" style="display:grid; margin-top:14px; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:14px; align-items:start;">
        <!-- بيانات الصفحة الرئيسية + الفوتر -->
        <div class="card admin-card">
            <h3 class="card__title" style="margin:0 0 12px;">بيانات الصفحة الرئيسية والفوتر</h3>

            <h4 style="margin:0 0 10px;">بيانات الصفحة الرئيسية</h4>
            <form method="POST" action="{{ route('admin.settings.site') }}" style="display:grid; gap:12px;">
                @csrf
                <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                    <div>
                        <label class="label">عنوان الصفحة الرئيسية بالعربي</label>
                        <input class="input" name="home_meta_title" value="{{ old('home_meta_title', $siteConfig?->home_meta_title) }}">
                    </div>
                    <div>
                        <label class="label">عنوان الصفحة الرئيسية بالإنجليزي</label>
                        <input class="input" name="home_meta_title_en" value="{{ old('home_meta_title_en', $siteConfig?->home_meta_title_en) }}">
                    </div>
                </div>
                <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                    <div>
                        <label class="label">وصف الصفحة الرئيسية بالعربي</label>
                        <textarea class="input" name="home_meta_description" rows="3">{{ old('home_meta_description', $siteConfig?->home_meta_description) }}</textarea>
                    </div>
                    <div>
                        <label class="label">وصف الصفحة الرئيسية بالإنجليزي</label>
                        <textarea class="input" name="home_meta_description_en" rows="3">{{ old('home_meta_description_en', $siteConfig?->home_meta_description_en) }}</textarea>
                    </div>
                </div>
                <div>
                    <button class="btn" type="submit">حفظ بيانات الصفحة الرئيسية</button>
                </div>
            </form>

            <hr style="margin:20px 0; border:0; border-top:1px solid rgba(127,127,127,.25);">

            <h4 style="margin:0 0 10px;">نصوص التذييل (Footer)</h4>
            <p class="page-subtitle" style="margin:0 0 12px;">كل نصوص أسفل الموقع. الحقول المرتبطة (أرقام التواصل، العنوان، ساعات العمل، رابط الخريطة، اسم الموقع، الفروع) تُدار من إعدادات الموقع وصفحة الفروع.</p>
            <form method="POST" action="{{ route('admin.settings.footer') }}" style="display:grid; gap:12px;">
                @csrf
                <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                    <div>
                        <label class="label">عنوان قسم «عن المطعم» بالعربي</label>
                        <input class="input" name="footer_about_title" value="{{ old('footer_about_title', $siteConfig?->footer_about_title) }}">
                    </div>
                    <div>
                        <label class="label">عنوان قسم «عن المطعم» بالإنجليزي</label>
                        <input class="input" name="footer_about_title_en" value="{{ old('footer_about_title_en', $siteConfig?->footer_about_title_en) }}">
                    </div>
                </div>
                <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                    <div>
                        <label class="label">نص «عن المطعم» بالعربي</label>
                        <textarea class="input" name="footer_about_text" rows="3">{{ old('footer_about_text', $siteConfig?->footer_about_text) }}</textarea>
                    </div>
                    <div>
                        <label class="label">نص «عن المطعم» بالإنجليزي</label>
                        <textarea class="input" name="footer_about_text_en" rows="3">{{ old('footer_about_text_en', $siteConfig?->footer_about_text_en) }}</textarea>
                    </div>
                </div>
                <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                    <div>
                        <label class="label">عنوان «فروعنا» بالعربي</label>
                        <input class="input" name="footer_branches_title" value="{{ old('footer_branches_title', $siteConfig?->footer_branches_title) }}">
                    </div>
                    <div>
                        <label class="label">عنوان «فروعنا» بالإنجليزي</label>
                        <input class="input" name="footer_branches_title_en" value="{{ old('footer_branches_title_en', $siteConfig?->footer_branches_title_en) }}">
                    </div>
                </div>
                <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                    <div>
                        <label class="label">عنوان «معلومات التواصل» بالعربي</label>
                        <input class="input" name="footer_contact_title" value="{{ old('footer_contact_title', $siteConfig?->footer_contact_title) }}">
                    </div>
                    <div>
                        <label class="label">عنوان «معلومات التواصل» بالإنجليزي</label>
                        <input class="input" name="footer_contact_title_en" value="{{ old('footer_contact_title_en', $siteConfig?->footer_contact_title_en) }}">
                    </div>
                </div>
                <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                    <div>
                        <label class="label">عنوان «روابط سريعة» بالعربي</label>
                        <input class="input" name="footer_quick_links_title" value="{{ old('footer_quick_links_title', $siteConfig?->footer_quick_links_title) }}">
                    </div>
                    <div>
                        <label class="label">عنوان «روابط سريعة» بالإنجليزي</label>
                        <input class="input" name="footer_quick_links_title_en" value="{{ old('footer_quick_links_title_en', $siteConfig?->footer_quick_links_title_en) }}">
                    </div>
                </div>
                <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                    <div>
                        <label class="label">نص حقوق النشر بالعربي</label>
                        <input class="input" name="footer_copyright_text" value="{{ old('footer_copyright_text', $siteConfig?->footer_copyright_text) }}">
                    </div>
                    <div>
                        <label class="label">نص حقوق النشر بالإنجليزي</label>
                        <input class="input" name="footer_copyright_text_en" value="{{ old('footer_copyright_text_en', $siteConfig?->footer_copyright_text_en) }}">
                    </div>
                </div>
                <div>
                    <button class="btn" type="submit">حفظ نصوص التذييل</button>
                </div>
            </form>
        </div>

        <!-- وسائل التواصل الاجتماعي -->
        <div class="card admin-card">
            <h3 class="card__title" style="margin:0 0 10px;">وسائل التواصل الاجتماعي</h3>
            <form method="POST" action="{{ route('admin.settings.socials') }}" style="display:grid; gap:14px;">
                @csrf
                <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                    <div>
                        <label class="label">Facebook</label>
                        <input class="input" name="facebook_url" value="{{ old('facebook_url', $siteConfig?->facebook_url) }}">
                    </div>
                    <div>
                        <label class="label">Instagram</label>
                        <input class="input" name="instagram_url" value="{{ old('instagram_url', $siteConfig?->instagram_url) }}">
                    </div>
                    <div>
                        <label class="label">X</label>
                        <input class="input" name="x_url" value="{{ old('x_url', $siteConfig?->x_url) }}">
                    </div>
                    <div>
                        <label class="label">TikTok</label>
                        <input class="input" name="tiktok_url" value="{{ old('tiktok_url', $siteConfig?->tiktok_url) }}">
                    </div>
                    <div>
                        <label class="label">Snapchat</label>
                        <input class="input" name="snapchat_url" value="{{ old('snapchat_url', $siteConfig?->snapchat_url) }}">
                    </div>
                </div>
                <div>
                    <label class="label">إظهار أيقونات التواصل في تذييل الموقع</label>
                    <div style="display:flex; gap:18px; flex-wrap:wrap; align-items:center;">
                        <label style="display:flex; align-items:center; gap:8px;">
                            <span class="toggle-switch"><input type="checkbox" name="show_facebook" value="1" {{ old('show_facebook', $siteConfig?->show_facebook ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                            <span>فيسبوك</span>
                        </label>
                        <label style="display:flex; align-items:center; gap:8px;">
                            <span class="toggle-switch"><input type="checkbox" name="show_instagram" value="1" {{ old('show_instagram', $siteConfig?->show_instagram ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                            <span>إنستغرام</span>
                        </label>
                        <label style="display:flex; align-items:center; gap:8px;">
                            <span class="toggle-switch"><input type="checkbox" name="show_x" value="1" {{ old('show_x', $siteConfig?->show_x ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                            <span>X</span>
                        </label>
                        <label style="display:flex; align-items:center; gap:8px;">
                            <span class="toggle-switch"><input type="checkbox" name="show_tiktok" value="1" {{ old('show_tiktok', $siteConfig?->show_tiktok ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                            <span>تيك توك</span>
                        </label>
                        <label style="display:flex; align-items:center; gap:8px;">
                            <span class="toggle-switch"><input type="checkbox" name="show_snapchat" value="1" {{ old('show_snapchat', $siteConfig?->show_snapchat ?? 1) ? 'checked' : '' }}><span class="toggle-slider"></span></span>
                            <span>سناب شات</span>
                        </label>
                    </div>
                </div>
                <div>
                    <button class="btn" type="submit">حفظ وسائل التواصل</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card admin-card" style="margin-top:14px;">
        <h3 class="card__title" style="margin:0 0 10px;">آخر الطلبات</h3>

        @if($latestOrders->isEmpty())
            <p style="margin:0;">لا توجد طلبات بعد.</p>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>العميل</th>
                            <th>الفرع</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th>عرض</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestOrders as $order)
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ $order->branch?->name ?? '—' }}</td>
                                <td>{{ number_format((float) $order->total, 2) }} ريال</td>
                                <td>{{ $order->status }}</td>
                                <td>
                                    <a class="btn btn--small" href="{{ route('admin.orders.show', $order) }}">عرض</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
<script src="{{ asset('js/admin-theme.js') }}?v={{ \Illuminate\Support\Facades\File::lastModified(public_path('js/admin-theme.js')) }}"></script>
</body>
</html>
