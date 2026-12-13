@extends('layouts.app')

@php
    use App\Support\FrontLang;

    $pageContent = FrontLang::get() === 'en'
        ? (filled($page->content_en) ? $page->content_en : $page->content_ar)
        : (filled($page->content_ar) ? $page->content_ar : $page->content_en);
@endphp

@section('content')
<div class="card dark-card" style="max-width:860px; margin:0 auto;">
    <h1 class="page-title dark-text">{{ FrontLang::db($page->title_ar, $page->title_en) }}</h1>

    <div class="dark-text" style="margin-top:14px; line-height:2; white-space:normal;">
        {!! nl2br(e($pageContent ?: '')) !!}
    </div>
</div>
@endsection
