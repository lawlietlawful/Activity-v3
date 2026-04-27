@extends('layouts.app')

@section('content')

<div class="profile-page-shell">
<div class="page-header" style="margin-bottom: 0;">
    <div class="page-heading">
        <h1 class="page-title">My Profile</h1>
        <p class="page-subtitle">Update your admin details, email address, password, and profile photo.</p>
    </div>
</div>

<div class="card profile-overview-card">
    <div class="card-header">
        <span class="card-title">Profile Overview</span>
    </div>
    <div class="card-body">
        <div class="profile-summary">
            <div class="profile-panel-avatar" style="width:88px;height:88px;border-radius:22px;font-size:24px;">
                @if(!empty($user->profile_photo_path))
                    <img src="{{ asset($user->profile_photo_path) }}" alt="{{ $user->name }}">
                @else
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                @endif
            </div>
            <div style="min-width:0;">
                <div class="profile-summary-name">{{ $user->name }}</div>
                <div class="profile-summary-role">{{ $user->role }}</div>
                <div class="profile-summary-meta">
                    <div class="profile-summary-meta-item">
                        <div class="profile-summary-meta-label">Email</div>
                        <div class="profile-summary-meta-value">{{ $user->email ?: 'No email added yet.' }}</div>
                    </div>
                    <div class="profile-summary-meta-item">
                        <div class="profile-summary-meta-label">Username</div>
                        <div class="profile-summary-meta-value">{{ $user->username }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card profile-form-card">
    <div class="card-header">
        <span class="card-title">Edit Profile</span>
    </div>
    <div class="card-body">
        @if(session('profile_updated'))
            <div style="margin-bottom:16px;padding:12px 14px;border-radius:14px;background:#effcf4;border:1px solid #bbf7d0;color:#166534;font-size:13px;font-weight:600;">
                Profile updated successfully.
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error" style="align-items:flex-start;margin-bottom:16px;">
                <svg viewBox="0 0 24 24" style="margin-top:2px;"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin:6px 0 0 16px;">
                        @foreach($errors->all() as $error)
                            <li style="font-size:13px;">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf

            <p class="profile-form-section-title">Account Details</p>
            <div class="form-grid">
                <div class="form-group">
                    <label for="profile_name">Full Name</label>
                    <input type="text" id="profile_name" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="form-group">
                    <label for="profile_email">Email Address</label>
                    <input type="email" id="profile_email" name="email" value="{{ old('email', $user->email) }}" placeholder="you@example.com">
                </div>
                <div class="form-group">
                    <label for="profile_username">Username</label>
                    <input type="text" id="profile_username" value="{{ $user->username }}" disabled>
                </div>
                <div class="form-group">
                    <label for="profile_photo">Profile Photo</label>
                    <input type="file" id="profile_photo" name="photo" accept=".jpg,.jpeg,.png,.webp">
                </div>
            </div>

            <div class="section-divider"></div>

            <p class="profile-form-section-title">Change Password</p>
            <div class="form-grid">
                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" placeholder="Enter current password">
                </div>
                <div class="form-group">
                    <label for="new_password">New Password</label>
                    <input type="password" id="new_password" name="new_password" placeholder="Enter new password">
                </div>
                <div class="form-group full">
                    <label for="new_password_confirmation">Confirm New Password</label>
                    <input type="password" id="new_password_confirmation" name="new_password_confirmation" placeholder="Confirm new password">
                </div>
            </div>

            <div class="section-divider"></div>
            <div class="profile-form-actions">
                <button type="submit" class="btn-primary">Save Profile</button>
                <a href="/dashboard" class="btn-secondary">Back to Dashboard</a>
            </div>
        </form>
    </div>
</div>
</div>

@endsection
