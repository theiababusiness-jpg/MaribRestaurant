@php
$mode = $mode ?? 'grid';
$gridClass = $gridClass ?? 'menu-products home-products-list';
$items = collect($products);
$isMarquee = in_array($mode, ['marquee_right','marquee_left'], true);
$isCircular = $mode === 'circular' && $items->count() > 1;
$reps = $items->count() >= 6 ? 1 : 2;
@endphp
@if($isMarquee)
<div class="cat-display" data-cat-display>
<button type="button" class="cat-display-toggle" data-cat-toggle aria-label="Pause">❚❚</button>
<div class="cat-marquee" data-cat-marquee data-dir="{{ $mode === 'marquee_left' ? 'left' : 'right' }}">
<div class="cat-marquee-track" data-cat-track>
@foreach($items as $p)
<div class="cat-marquee-slide">@include('front.partials.product-row', ['p' => $p])</div>
@endforeach
</div>
</div>
</div>
@endif
@if($isCircular)
<div class="cat-display cat-circular" data-cat-display data-circular2 data-count="{{ $items->count() }}">
<div class="cat-circ-stage" data-circ-stage>
@for($r = 0; $r < $reps; $r++)
@foreach($items as $i => $p)
<div class="cat-circ-bg" data-circ-bg><span class="cat-circ-logo"><img src="/favicon.jpeg" alt="مأرب" style="width:100%;height:100%;object-fit:cover;border-radius:50%"></span></div>
<div class="cat-circ-slide" data-circ-slide data-index="{{ $i }}">@include('front.partials.product-row', ['p' => $p])</div>
@endforeach
@endfor
</div>
<div class="cat-circ-controls"><button type="button" data-circ-prev aria-label="Previous">‹</button><span data-circ-counter>1 / {{ $items->count() }}</span><span class="cat-circ-dots" data-circ-dots></span><button type="button" data-circ-toggle aria-label="Pause">❚❚</button><button type="button" data-circ-next aria-label="Next">›</button></div><p class="cat-circ-hint">اسحب يمينًا أو يسارًا للتنقل بين الأصناف</p>
</div>
@endif
@if(!$isMarquee && !$isCircular)
<div class="{{ $gridClass }} cat-grid">
@foreach($items as $p)
@include('front.partials.product-row', ['p' => $p])
@endforeach
</div>
@endif
