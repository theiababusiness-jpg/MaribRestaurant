@extends('layouts.engineer')

@section('content')
    <div class="card admin-page-head">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
            <div>
                <h2 class="page-title" style="margin:0;">بيانات الصفحة الرئيسية</h2>
                <p class="page-subtitle" style="margin:6px 0 0;">نصوص واجهة الموقع وصورتها — تُعبَّأ تلقائيًّا بالقيم الحالية.</p>
            </div>
            <a class="btn btn--ghost" href="{{ route('engineer.dashboard') }}">نظرة عامة</a>
        </div>

        @if(session('success'))
            <div class="alert alert--success" style="margin-top:12px;">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert--danger" style="margin-top:12px;">{{ $errors->first() }}</div>
        @endif
    </div>

    <div class="card" style="margin-top:14px;">
        <form method="POST" action="{{ route('engineer.home.update') }}" enctype="multipart/form-data" style="display:grid; gap:14px;">
            @csrf

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">شارة الواجهة بالعربي</label>
                    <input class="input" name="hero_badge" value="{{ old('hero_badge', $siteConfig?->hero_badge) }}">
                </div>
                <div>
                    <label class="label">شارة الواجهة بالإنجليزي</label>
                    <input class="input" name="hero_badge_en" value="{{ old('hero_badge_en', $siteConfig?->hero_badge_en) }}">
                </div>
            </div>

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">عنوان الواجهة بالعربي</label>
                    <input class="input" name="hero_title" value="{{ old('hero_title', $siteConfig?->hero_title) }}">
                </div>
                <div>
                    <label class="label">عنوان الواجهة بالإنجليزي</label>
                    <input class="input" name="hero_title_en" value="{{ old('hero_title_en', $siteConfig?->hero_title_en) }}">
                </div>
            </div>

            <div class="admin-grid" style="display:grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap:12px;">
                <div>
                    <label class="label">وصف الواجهة بالعربي</label>
                    <textarea class="input" name="hero_subtitle" rows="3">{{ old('hero_subtitle', $siteConfig?->hero_subtitle) }}</textarea>
                </div>
                <div>
                    <label class="label">وصف الواجهة بالإنجليزي</label>
                    <textarea class="input" name="hero_subtitle_en" rows="3">{{ old('hero_subtitle_en', $siteConfig?->hero_subtitle_en) }}</textarea>
                </div>
            </div>

            <div>
                <label class="label">صورة خلفية الواجهة (اختياري)</label>
                <input class="input" type="file" name="hero_image" accept="image/*" onchange="previewHeroImage(this)">
                <small style="opacity:.7;">تُستبدل الصورة الحالية عند الرفع. اتركها فارغة للإبقاء على الحالية.</small>
                <div>
                    <img id="heroPreview" src="{{ $siteConfig?->hero_image_path ? asset($siteConfig->hero_image_path) : asset('images/restaurant-hero.jpeg') }}" alt="" style="width:100%; max-width:560px; height:auto; border-radius:12px; margin-top:8px;">
                </div>
            </div>

            <hr style="margin:6px 0; border:0; border-top:1px solid rgba(127,127,127,.25);">

            <div>
                <label class="label">أقسام الصفحة الرئيسية (الترتيب والظهور)</label>
                @foreach(['hero' => 'الواجهة الرئيسية', 'intro' => 'النص الترحيبي', 'offers' => 'العروض (السلايدر)', 'categories' => 'الأقسام والتصنيفات', 'products' => 'المنتجات'] as $sectionKey => $sectionLabel)
                    <div style="display:flex; gap:10px; align-items:center; margin-top:8px; flex-wrap:wrap;">
                        <label style="display:flex; align-items:center; gap:8px; min-width:190px;">
                            <input type="checkbox" name="sections[{{ $sectionKey }}][enabled]" value="1" {{ ($sectionStates[$sectionKey]['enabled'] ?? true) ? 'checked' : '' }}> {{ $sectionLabel }}
                        </label>
                        <input class="input" type="number" name="sections[{{ $sectionKey }}][order]" min="0" max="50" value="{{ $sectionStates[$sectionKey]['order'] ?? 1 }}" style="max-width:90px;">
                        <small style="opacity:.7;">رقم الترتيب الأصغر يظهر أولًا</small>
                    </div>
                @endforeach
            </div>

            <div class="form-actions">
                <button class="btn" type="submit">حفظ بيانات الصفحة الرئيسية</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
function previewHeroImage(input) {
    const img = document.getElementById('heroPreview');
    if (!img || !input.files || !input.files[0]) return;
    const reader = new FileReader();
    reader.onload = function (e) { img.src = e.target.result; };
    reader.readAsDataURL(input.files[0]);
}
</script>
@endpush
