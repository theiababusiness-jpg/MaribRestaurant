<?php

namespace App\Http\Controllers\Engineer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (auth('admin')->check() && (auth('admin')->user()->is_engineer ?? false)) {
            return redirect()->route('engineer.dashboard');
        }

        return view('engineer.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (auth('admin')->attempt(['email' => $data['email'], 'password' => $data['password']])) {
            if (!(auth('admin')->user()->is_engineer ?? false)) {
                auth('admin')->logout();

                return back()
                    ->withErrors(['email' => 'هذا الحساب ليس حساب مهندس.'])
                    ->withInput();
            }

            $request->session()->regenerate();

            return redirect()->route('engineer.dashboard');
        }

        return back()
            ->withErrors(['email' => 'بيانات الدخول غير صحيحة'])
            ->withInput();
    }

    public function logout(Request $request)
    {
        auth('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('engineer.login');
    }
}
