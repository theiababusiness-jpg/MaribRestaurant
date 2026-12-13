<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\FrontLang;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->query('intended') === 'checkout') {
            $request->session()->put('url.intended', route('checkout.index'));
        }

        if (Auth::check()) {
            return redirect()->intended(route('customer.account'));
        }

        return view('front.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email:rfc'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'password.required' => 'كلمة المرور مطلوبة.',
        ]);

        if (Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {
            if (!(Auth::user()->is_active ?? true)) {
                Auth::logout();

                return back()
                    ->withErrors(['email' => FrontLang::t('هذا الحساب موقوف. تواصل معنا للمساعدة.', 'This account is disabled. Please contact us for help.')])
                    ->withInput();
            }

            $request->session()->regenerate();

            return redirect()->intended(route('customer.account'));
        }

        return back()
            ->withErrors(['email' => FrontLang::t('بيانات الدخول غير صحيحة.', 'Invalid login credentials.')])
            ->withInput();
    }

    public function showRegister(Request $request)
    {
        if ($request->query('intended') === 'checkout') {
            $request->session()->put('url.intended', route('checkout.index'));
        }

        if (!($this->settings()->customer_registration_enabled ?? true)) {
            return redirect()->route('customer.login');
        }

        if (Auth::check()) {
            return redirect()->intended(route('customer.account'));
        }

        return view('front.auth.register');
    }

    public function register(Request $request)
    {
        $settings = $this->settings();

        if (!($settings?->customer_registration_enabled ?? true)) {
            return redirect()->route('customer.login')
                ->withErrors(['email' => FrontLang::t('التسجيل مغلق حاليًا.', 'Registration is currently closed.')]);
        }

        $phoneRequired = (bool) ($settings?->customer_phone_required ?? false);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'phone' => [$phoneRequired ? 'required' : 'nullable', 'string', 'regex:/^\+?[0-9\s\-]{9,18}$/', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/', 'confirmed'],
        ], [
            'name.required' => 'الاسم الكامل مطلوب.',
            'name.min' => 'الاسم قصير جدًّا.',
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'صيغة البريد الإلكتروني غير صحيحة.',
            'email.unique' => 'هذا البريد الإلكتروني مسجل مسبقًا. جرّب تسجيل الدخول بدلًا من إنشاء حساب جديد.',
            'phone.required' => 'رقم الجوال مطلوب.',
            'phone.regex' => 'صيغة رقم الجوال غير صحيحة.',
            'password.required' => 'كلمة المرور مطلوبة.',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
            'password.regex' => 'كلمة المرور يجب أن تحتوي أحرفًا وأرقامًا.',
            'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
        ]);

        $user = User::create([
            'name' => trim($data['name']),
            'email' => strtolower(trim($data['email'])),
            'phone' => filled($data['phone'] ?? null) ? preg_replace('/\s+/', '', trim($data['phone'])) : null,
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('customer.account'))
            ->with('success', FrontLang::t('تم إنشاء حسابك بنجاح.', 'Your account was created successfully.'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function settings()
    {
        return SiteSettings::current();
    }
}
