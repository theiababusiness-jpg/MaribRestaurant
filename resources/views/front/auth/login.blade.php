@extends('layouts.app')

@php
    use App\Support\FrontLang;
@endphp

@section('content')
<div class="card dark-card" style="max-width:480px; margin:0 auto;">
    <h2 class="page-title dark-text">{{ FrontLang::t('دخول العملاء', 'Customer Login') }}</h2>

    @if($errors->any())
        <div class="alert alert--danger" style="margin-top:12px;">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('customer.login.post') }}" style="display:grid; gap:12px; margin-top:14px;">
        @csrf
        <div>
            <label class="label dark-text">{{ FrontLang::t('البريد الإلكتروني', 'Email') }}</label>
            <input class="input dark-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
        </div>
        <div>
            <label class="label dark-text">{{ FrontLang::t('كلمة المرور', 'Password') }}</label>
            <input class="input dark-input" type="password" name="password" required autocomplete="current-password">
        </div>
        <button class="btn dark-btn" type="submit">{{ FrontLang::t('دخول', 'Login') }}</button>
    </form>

    @if($siteSettings?->customer_registration_enabled ?? true)
        <p class="dark-text" style="margin-top:14px; opacity:.85;">
            {{ FrontLang::t('ليس لديك حساب؟', "Don't have an account?") }}
            <a href="{{ route('customer.register', request('intended') === 'checkout' ? ['intended' => 'checkout'] : []) }}">{{ FrontLang::t('إنشاء حساب جديد', 'Create an account') }}</a>
        </p>
    @endif
</div>
@endsection
