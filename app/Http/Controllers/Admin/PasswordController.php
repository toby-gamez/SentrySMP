<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminPasswordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordController extends Controller
{
    public function __construct(private AdminPasswordService $passwords)
    {
    }

    public function index(): View
    {
        return view('admin.settings.password', ['isCustom' => $this->passwords->isCustom()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'root_password' => 'required|string',
            // max 72: bcrypt ignores anything longer
            'password' => 'required|string|min:8|max:72|confirmed',
        ]);
        $this->confirmRoot($data['root_password']);

        $this->passwords->set($data['password']);
        $this->keepSignedIn($request);

        return back()->with('success', 'Password changed.');
    }

    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate(['root_password' => 'required|string']);
        $this->confirmRoot($data['root_password']);

        $this->passwords->reset();
        $this->keepSignedIn($request);

        return back()->with('success', 'Password reset. ADMIN_PASSWORD from .env applies again.');
    }

    private function confirmRoot(string $password): void
    {
        if (!$this->passwords->checkRoot($password)) {
            throw ValidationException::withMessages(['root_password' => 'The root password is incorrect.']);
        }
    }

    private function keepSignedIn(Request $request): void
    {
        $request->session()->regenerate();
        $request->session()->put('admin_password_fingerprint', $this->passwords->fingerprint());
    }
}
