<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminPasswordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function loginForm(): View|RedirectResponse
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.auth.login');
    }

    public function login(Request $request, AdminPasswordService $passwords): RedirectResponse
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $expectedUsername = config('services.admin.username', 'admin');

        if ($request->username === $expectedUsername && $passwords->check($request->password)) {
            $request->session()->regenerate();
            session(['admin_logged_in' => true, 'admin_username' => $request->username, 'admin_password_fingerprint' => $passwords->fingerprint()]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['credentials' => 'Invalid username or password.'])->withInput(['username' => $request->username]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_logged_in', 'admin_username', 'admin_password_fingerprint']);
        return redirect()->route('admin.login');
    }
}
