<?php

namespace App\Http\Middleware;

use App\Services\AdminPasswordService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuthentication
{
    public function __construct(private AdminPasswordService $passwords)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        // Signed in before the password was changed or reset
        if (!hash_equals($this->passwords->fingerprint(), (string) session('admin_password_fingerprint'))) {
            $request->session()->forget(['admin_logged_in', 'admin_username', 'admin_password_fingerprint']);
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
