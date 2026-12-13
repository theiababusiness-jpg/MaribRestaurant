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
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('customer.account');
        }

        return view('front.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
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

    public function showRegister()
    {
        if (!($this->settings()->customer_registration_enabled ?? true)) {
            return redirect()->route('customer.login');
        }

        if (Auth::check()) {
            return redirect()->route('customer.account');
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
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => [$phoneRequired ? 'required' : 'nullable', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.account')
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
