@extends('layouts.app')

@php
    use App\Support\FrontLang;
@endphp

@section('content')
<div class="card dark-card" style="max-width:520px; margin:0 auto;">
    <h2 class="page-title dark-text">{{ FrontLang::t('إنشاء حساب عميل', 'Create Customer Account') }}</h2>

    @if($errors->any())
        <div class="alert alert--danger" style="margin-top:12px;">
            <ul style="margin:0; padding:0 18px;">
                @foreach($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('customer.register.post') }}" style="display:grid; gap:12px; margin-top:14px;">
        @csrf
        <div>
            <label class="label dark-text">{{ FrontLang::t('الاسم الكامل', 'Full name') }} *</label>
            <input class="input dark-input" type="text" name="name" value="{{ old('name') }}" required minlength="2" autocomplete="name">
        </div>
        <div>
            <label class="label dark-text">{{ FrontLang::t('البريد الإلكتروني', 'Email') }} *</label>
            <input class="input dark-input" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
        </div>
        <div>
            <label class="label dark-text">{{ FrontLang::t('رقم الجوال', 'Phone') }}{{ ($siteSettings?->customer_phone_required ?? false) ? ' *' : '' }}</label>
            <input class="input dark-input" type="tel" name="phone" value="{{ old('phone') }}" {{ ($siteSettings?->customer_phone_required ?? false) ? 'required' : '' }}>
        </div>
        <div>
            <label class="label dark-text">{{ FrontLang::t('كلمة المرور', 'Password') }} *</label>
            <input class="input dark-input" type="password" name="password" required minlength="8" autocomplete="new-password">
            <small class="dark-text" style="opacity:.7; display:block; margin-top:4px;">{{ FrontLang::t('8 أحرف على الأقل وتحتوي أحرفًا وأرقامًا.', 'At least 8 characters with letters and numbers.') }}</small>
        </div>
        <div>
            <label class="label dark-text">{{ FrontLang::t('تأكيد كلمة المرور', 'Confirm password') }} *</label>
            <input class="input dark-input" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>
        <button class="btn dark-btn" type="submit">{{ FrontLang::t('إنشاء الحساب', 'Create account') }}</button>
    </form>

    <p class="dark-text" style="margin-top:14px; opacity:.85;">
        {{ FrontLang::t('لديك حساب بالفعل؟', 'Already have an account?') }}
        <a href="{{ route('customer.login', request('intended') === 'checkout' ? ['intended' => 'checkout'] : []) }}">{{ FrontLang::t('تسجيل الدخول', 'Login') }}</a>
    </p>
</div>
@endsection
