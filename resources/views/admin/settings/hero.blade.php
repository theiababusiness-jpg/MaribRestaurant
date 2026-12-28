@php
 $heroMediaUrl = $siteConfig?->hero_media_url ?: ($siteConfig?->hero_media_path ? asset('storage/' . ltrim($siteConfig->hero_media_path,'/')) : asset('images/restaurant-hero.webp'));
 $heroIsVideo = ($siteConfig?->hero_media_type ?? '') === 'video' || preg_match('/\.(mp4|webm|mov)(\?.*)?$/i', $heroMediaUrl);
 $heroPosterUrl = $siteConfig?->hero_poster_url ?: ($siteConfig?->hero_poster_path ? asset('storage/' . ltrim($siteConfig->hero_poster_path,'/')) : asset('images/restaurant-hero.webp'));
@endphp
<fieldset style="border:1px solid #d9c7e7;border-radius:16px;padding:18px;display:grid;gap:14px">
 <legend style="font-weight:800;padding:0 8px">هيرو الصفحة الرئيسية</legend>
 <p style="margin:0;color:#666">إفراغ أي حقل يعيد القيمة الافتراضية. الصور حتى 50MB والفيديو MP4/WebM/MOV حتى 50MB.</p>
 <div id="hero-preview" style="position:relative;overflow:hidden;border-radius:14px;min-height:220px;background:#24102b;color:#fff">
  @if($heroIsVideo)<video id="hero-preview-video" src="{{ $heroMediaUrl }}" poster="{{ $heroPosterUrl }}" muted loop autoplay playsinline style="position:absolute;inset:0;width:80%;height:100%;object-fit:cover"></video>@else<img id="hero-preview-img" src="{{ $heroMediaUrl }}" alt="" style="position:absolute;inset:0;width:80%;height:100%;object-fit:cover">@endif
  <div style="position:absolute;inset:0;background:linear-gradient(to left,rgba(32,10,42,.96) 20%,rgba(32,10,42,.35) 60%,transparent)"></div>
  <div style="position:relative;z-index:1;max-width:55%;margin-inline-start:auto;padding:28px;text-align:start">
   <strong id="hero-preview-title" style="font-size:1.6rem;line-height:1.4">{{ $siteConfig?->hero_title ?: 'مطاعم مأرب للأكلات الشعبية' }}</strong>
   <p id="hero-preview-subtitle">{{ $siteConfig?->hero_subtitle ?: 'مطعم يمني في الدمام حي السلام — مندي ومظبي وفحسة وفطور يمني على مدار 24 ساعة' }}</p>
  </div>
 </div>
 <label>صورة أو فيديو الهيرو <input type="file" name="hero_media_file" id="hero_media_file" accept="image/jpeg,image/png,image/webp,image/gif,video/mp4,video/webm,video/quicktime"></label>
 <label>أو رابط وسائط <input type="url" name="hero_media_url" id="hero_media_url" value="{{ old('hero_media_url', $siteConfig?->hero_media_url) }}" placeholder="https://..." dir="ltr"></label>
 <label><input type="checkbox" name="hero_remove_media" value="1"> إزالة الوسائط والعودة للافتراضي</label>
 <label>صورة بديلة للفيديو (poster) <input type="file" name="hero_poster_file" accept="image/jpeg,image/png,image/webp,image/gif"></label>
 <label>أو رابط الصورة البديلة <input type="url" name="hero_poster_url" value="{{ old('hero_poster_url', $siteConfig?->hero_poster_url) }}" placeholder="https://..." dir="ltr"></label>
 <label><input type="checkbox" name="hero_remove_poster" value="1"> إزالة الصورة البديلة</label>
 <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:12px">
  <label>الشارة (عربي) <input name="hero_badge" value="{{ old('hero_badge', $siteConfig?->hero_badge) }}"></label>
  <label>Badge (EN) <input name="hero_badge_en" value="{{ old('hero_badge_en', $siteConfig?->hero_badge_en ?? '') }}" dir="ltr"></label>
  <label>عنوان الهيرو (عربي) <input name="hero_title" id="hero_title" value="{{ old('hero_title', $siteConfig?->hero_title) }}"></label>
  <label>Hero title (EN) <input name="hero_title_en" value="{{ old('hero_title_en', $siteConfig?->hero_title_en) }}" dir="ltr"></label>
  <label>السطر التعريفي (عربي) <textarea name="hero_subtitle" id="hero_subtitle" rows="3">{{ old('hero_subtitle', $siteConfig?->hero_subtitle) }}</textarea></label>
  <label>Hero subtitle (EN) <textarea name="hero_subtitle_en" rows="3" dir="ltr">{{ old('hero_subtitle_en', $siteConfig?->hero_subtitle_en) }}</textarea></label>
  <label>نص الزر الرئيسي (عربي) <input name="hero_primary_label_ar" value="{{ old('hero_primary_label_ar', $siteConfig?->hero_primary_label_ar ?? '') }}" placeholder="اطلب الآن"></label>
  <label>Primary button (EN) <input name="hero_primary_label_en" value="{{ old('hero_primary_label_en', $siteConfig?->hero_primary_label_en ?? '') }}" placeholder="Order now" dir="ltr"></label>
  <label>رابط الزر الرئيسي <input name="hero_primary_url" value="{{ old('hero_primary_url', $siteConfig?->hero_primary_url ?? '') }}" placeholder="/menu" dir="ltr"></label>
  <label>نص الزر الثانوي (عربي) <input name="hero_secondary_label_ar" value="{{ old('hero_secondary_label_ar', $siteConfig?->hero_secondary_label_ar ?? '') }}" placeholder="عرض الأصناف"></label>
  <label>Secondary button (EN) <input name="hero_secondary_label_en" value="{{ old('hero_secondary_label_en', $siteConfig?->hero_secondary_label_en ?? '') }}" placeholder="View categories" dir="ltr"></label>
  <label>رابط الزر الثانوي <input name="hero_secondary_url" value="{{ old('hero_secondary_url', $siteConfig?->hero_secondary_url ?? '') }}" placeholder="#home-products" dir="ltr"></label>
 </div>
 @foreach(['hero_media_file','hero_media_url','hero_poster_file','hero_poster_url','hero_title','hero_subtitle'] as $f) @error($f)<p style="color:#b00020;margin:0">{{ $message }}</p>@enderror @endforeach
</fieldset>
<script>
(function(){var t=document.getElementById('hero_title'),s=document.getElementById('hero_subtitle'),pt=document.getElementById('hero-preview-title'),ps=document.getElementById('hero-preview-subtitle'),f=document.getElementById('hero_media_file'),u=document.getElementById('hero_media_url'),box=document.getElementById('hero-preview');
function text(){if(pt)pt.textContent=(t&&t.value)||'مطاعم مأرب للأكلات الشعبية';if(ps)ps.textContent=(s&&s.value)||'';}
if(t)t.addEventListener('input',text);if(s)s.addEventListener('input',text);
function media(src,isVideo){if(!box||!src)return;var old=box.querySelector('img,video');var el=document.createElement(isVideo?'video':'img');el.src=src;el.style.cssText='position:absolute;inset:0;width:80%;height:100%;object-fit:cover';if(isVideo){el.muted=true;el.loop=true;el.autoplay=true;el.playsInline=true;}if(old)old.replaceWith(el);else box.prepend(el);}
if(f)f.addEventListener('change',function(){var file=f.files[0];if(file)media(URL.createObjectURL(file),file.type.indexOf('video/')===0);});
if(u)u.addEventListener('input',function(){media(u.value,/\.(mp4|webm|mov)(\?.*)?$/i.test(u.value));});})();
</script>
