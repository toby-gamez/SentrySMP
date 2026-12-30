{{--
    Admin Password Settings
    Variables: $isCustom (true when a password was set here, false when .env applies)
    POSTs to admin.settings.password.update and admin.settings.password.reset.
--}}
@extends('layouts.admin')
@section('title', 'Admin Password')
@section('content')
<div class="admin-form-card" style="max-width:500px;">
    <p style="color:#888;font-size:12px;margin:0 0 16px;">
        {{ $isCustom ? 'A password set in this panel is in use.' : 'The password from ADMIN_PASSWORD in .env is in use.' }}
        Changing it signs out all other admin sessions.
    </p>

    <form method="POST" action="{{ route('admin.settings.password.update') }}">
        @csrf
        <div class="form-group">
            <label>Current password</label>
            <input type="password" name="current_password" class="form-control" required autocomplete="current-password">
        </div>
        <div class="form-group">
            <label>New password</label>
            <input type="password" name="password" class="form-control" required minlength="8" maxlength="72" autocomplete="new-password">
        </div>
        <div class="form-group">
            <label>Repeat new password</label>
            <input type="password" name="password_confirmation" class="form-control" required minlength="8" maxlength="72" autocomplete="new-password">
        </div>
        <div style="margin-top:20px;">
            <button type="submit" class="btn-admin btn-admin-primary"><i class="bi bi-save"></i> Set password</button>
        </div>
    </form>
</div>

@if($isCustom)
<div class="admin-form-card" style="max-width:500px;margin-top:20px;">
    <form method="POST" action="{{ route('admin.settings.password.reset') }}" onsubmit="return confirm('Reset to the password from .env?');">
        @csrf
        <div class="form-group">
            <label>Current password</label>
            <input type="password" name="current_password" class="form-control" required autocomplete="current-password">
            <p style="color:#888;font-size:12px;margin:8px 0 0;">Removes the password set here, so ADMIN_PASSWORD from .env applies again.</p>
        </div>
        <button type="submit" class="btn-admin btn-admin-danger"><i class="bi bi-arrow-counterclockwise"></i> Reset password</button>
    </form>
</div>
@endif
@endsection
