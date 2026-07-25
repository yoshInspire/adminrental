<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginForm()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $expectedLogin = (string) config('app.admin_login');
        $expectedPassword = (string) config('app.admin_password');

        if ($expectedPassword === '') {
            return back()->withErrors(['password' => 'Админ-пароль не настроен на сервере'])->withInput();
        }

        $loginOk = hash_equals($expectedLogin, (string) $request->login);
        $passwordOk = hash_equals($expectedPassword, (string) $request->password);

        if ($loginOk && $passwordOk) {
            session(['admin_logged_in' => true]);

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['password' => 'Неверный логин или пароль'])->withInput();
    }

    public function logout()
    {
        session()->forget('admin_logged_in');

        return redirect()->route('admin.login');
    }
}
