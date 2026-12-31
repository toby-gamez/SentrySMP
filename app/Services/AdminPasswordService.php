<?php

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Hash;

/**
 * The admin password: a hash stored in site_settings, or ADMIN_PASSWORD from .env
 * while none is stored. Database errors are deliberately not caught (unlike
 * SiteSetting::get), so an outage never re-enables the .env password.
 */
class AdminPasswordService
{
    private const KEY = 'admin_password_hash';

    /**
     * bcrypt hash of the root password, required to change or reset the admin
     * password. While it is empty, every change is refused.
     */
    private const ROOT_PASSWORD_HASH = '$2y$12$silIAZ28Srdrac74hhiOVOIVTWrnaaLoUPsRf685WaZEKYYcDJxPy';

    public function isCustom(): bool
    {
        return $this->storedHash() !== null;
    }

    public function check(string $password): bool
    {
        $hash = $this->storedHash();

        return $hash !== null
            ? Hash::check($password, $hash)
            : hash_equals((string) config('services.admin.password'), $password);
    }

    public function checkRoot(string $password): bool
    {
        return password_verify($password, self::ROOT_PASSWORD_HASH);
    }

    public function set(string $password): void
    {
        SiteSetting::put(self::KEY, Hash::make($password));
    }

    public function reset(): void
    {
        SiteSetting::destroy(self::KEY);
    }

    /** Changes whenever the password does; sessions holding an older value are signed out. */
    public function fingerprint(): string
    {
        return hash_hmac('sha256', $this->storedHash() ?? (string) config('services.admin.password'), (string) config('app.key'));
    }

    private function storedHash(): ?string
    {
        return SiteSetting::find(self::KEY)?->value;
    }
}
