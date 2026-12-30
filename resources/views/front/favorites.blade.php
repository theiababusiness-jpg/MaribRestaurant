@extends('layouts.app')
@section('title', FrontLang::t('المفضلة', 'Favorites'))
@section('content')
<section class="section favorites-page">
<div class="container">
<div class="section-head"><h1 class="section-title dark-text">{{ FrontLang::t('المفضلة', 'Favorites') }}</h1></div>
<div class="favorites-empty" data-favorites-empty hidden>
<p>{{ FrontLang::t('لا توجد أصناف في مفضلتك بعد. تصفح المنيو واضغط القلب على أي صنف يعجبك.', 'No favorites yet. Browse the menu and tap the heart on any dish you like.') }}</p>
<a class="btn btn-primary" href="{{ route('menu.index') }}">{{ FrontLang::t('تصفح المنيو', 'Browse the menu') }}</a>
</div>
<div class="products-grid favorites-grid" data-favorites-grid>
@foreach($products as $p)
@include('front.partials.product-row', ['p' => $p])
@endforeach
</div>
</div>
</section>
@endsection
