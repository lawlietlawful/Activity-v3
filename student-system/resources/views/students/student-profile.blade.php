@extends('layouts.student')

@section('title', 'My Profile')
@section('eyebrow', 'My Profile')
@section('page-title', 'Your official student profile')
@section('page-subtitle', 'Review your student record and manage your account password.')

@section('page-actions')
    <a href="{{ route('student.dashboard') }}" class="cta-chip">
        <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
        Back to Dashboard
    </a>
@endsection

@section('content')
    {{-- ── Success / Error alerts ── --}}
    @if(session('password_changed'))
        <div class="profile-alert profile-alert-success">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            Your password has been changed successfully.
        </div>
    @endif
    @if(session('photo_updated'))
        <div class="profile-alert profile-alert-success">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            Your profile photo has been updated successfully.
        </div>
    @endif
    @if($errors->any())
        <div class="profile-alert profile-alert-error">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
            {{ $errors->first() }}
        </div>
    @endif

    {{-- ── Row 0: (Profile Photo + Announcements) | Change Password ── --}}
    <div class="profile-grid-row">
        <div class="profile-col-stack">
            <section class="profile-section">
                <div class="profile-section-head">
                    <div>
                        <h2 class="profile-section-title">Profile Photo</h2>
                        <p class="profile-section-copy">Max 2MB (jpg, png, webp).</p>
                    </div>
                    <span class="profile-pill violet">Self-service</span>
                </div>
                <form method="POST" action="{{ route('student.upload-photo') }}" enctype="multipart/form-data" class="profile-photo-form">
                    @csrf
                    <div class="profile-photo-row">
                        <div class="profile-photo-preview">
                            @if(!empty($user?->profile_photo_path))
                                <img src="{{ asset($user->profile_photo_path) }}" alt="{{ $student->first_name ?? 'Student' }}">
                            @else
                                @php
                                    $initials = strtoupper(substr($student->first_name ?? 'S', 0, 1) . substr($student->last_name ?? 'T', 0, 1));
                                @endphp
                                {{ $initials }}
                            @endif
                        </div>
                        <div class="profile-photo-controls">
                            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" required>
                            <button type="submit" class="profile-save-btn">
                                <svg viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4M17 8l-5-5-5 5M12 3v12"/></svg>
                                Upload
                            </button>
                        </div>
                    </div>
                </form>
            </section>

            <section class="profile-section profile-announcements">
                <div class="profile-section-head">
                    <div>
                        <h2 class="profile-section-title">Announcements</h2>
                        <p class="profile-section-copy">Latest updates from admin.</p>
                    </div>
                    <span class="profile-pill gold">Updates</span>
                </div>
                <div class="announcement-list">
                    <div class="announcement-item">
                        <div class="announcement-dot"></div>
                        <div>
                            <div class="announcement-text">Welcome to the Student Portal! Your account is active and verified.</div>
                            <div class="announcement-time">System • {{ now()->format('M d, Y') }}</div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <section class="profile-section">
            <div class="profile-section-head">
                <div>
                    <h2 class="profile-section-title">Change Password</h2>
                    <p class="profile-section-copy">The only field you can change yourself.</p>
                </div>
                <span class="profile-pill violet">Self-service</span>
            </div>
            <form method="POST" action="{{ route('student.change-password') }}" class="profile-password-form">
                @csrf
                <div class="profile-form-stack">
                    <div class="profile-form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" placeholder="Enter current password" required>
                    </div>
                    <div class="profile-form-group">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" placeholder="Minimum 6 characters" required>
                    </div>
                    <div class="profile-form-group">
                        <label for="new_password_confirmation">Confirm New Password</label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" placeholder="Repeat new password" required>
                    </div>
                </div>
                <div class="profile-form-actions">
                    <button type="submit" class="profile-save-btn">
                        <svg viewBox="0 0 24 24"><path d="M12 1l7 3v6c0 5.05-3.41 9.78-7 11-3.59-1.22-7-5.95-7-11V4l7-3zm-1 13.17l5.59-5.58L18 11l-7 7-3-3 1.41-1.41L11 14.17z"/></svg>
                        Update Password
                    </button>
                </div>
            </form>
        </section>
    </div>

    {{-- ── Row 1: Profile Summary + Personal Information ── --}}
    <div class="profile-grid-row">
        <section class="profile-section">
            <div class="profile-section-head">
                <div>
                    <h2 class="profile-section-title">Profile Summary</h2>
                    <p class="profile-section-copy">Key details that define your student account.</p>
                </div>
                <span class="profile-pill blue">Read only</span>
            </div>
            <div class="profile-compact-grid">
                <div class="profile-field">
                    <div class="profile-field-label">Student ID</div>
                    <div class="profile-field-value">{{ $student->student_id ?? '-' }}</div>
                </div>
                <div class="profile-field">
                    <div class="profile-field-label">Course</div>
                    <div class="profile-field-value">{{ $student->course ?? '-' }}</div>
                </div>
                <div class="profile-field">
                    <div class="profile-field-label">Date Enrolled</div>
                    <div class="profile-field-value">{{ $student?->created_at ? $student->created_at->format('F d, Y') : '-' }}</div>
                </div>
                <div class="profile-field">
                    <div class="profile-field-label">Account Status</div>
                    <div class="profile-field-value profile-field-value--success">
                        <svg viewBox="0 0 24 24" width="14" height="14"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" fill="#0b7a69"/></svg>
                        Verified
                    </div>
                </div>
            </div>
        </section>

        <section class="profile-section">
            <div class="profile-section-head">
                <div>
                    <h2 class="profile-section-title">Personal Information</h2>
                    <p class="profile-section-copy">Official details managed by admin.</p>
                </div>
                <span class="profile-pill green">Verified</span>
            </div>
            <div class="profile-compact-grid">
                <div class="profile-field">
                    <div class="profile-field-label">First Name</div>
                    <div class="profile-field-value">{{ $student->first_name ?? '-' }}</div>
                </div>
                <div class="profile-field">
                    <div class="profile-field-label">Last Name</div>
                    <div class="profile-field-value">{{ $student->last_name ?? '-' }}</div>
                </div>
                <div class="profile-field">
                    <div class="profile-field-label">Age</div>
                    <div class="profile-field-value">{{ $student->age ?? '-' }}</div>
                </div>
                <div class="profile-field">
                    <div class="profile-field-label">Username</div>
                    <div class="profile-field-value">{{ $user->username ?? '-' }}</div>
                </div>
            </div>
        </section>
    </div>

    {{-- ── Row 2: Record Timeline + Need A Correction ── --}}
    <div class="profile-grid-row">
        <section class="profile-section">
            <div class="profile-section-head">
                <div>
                    <h2 class="profile-section-title">Record Timeline</h2>
                    <p class="profile-section-copy">Key milestones, managed by admin.</p>
                </div>
            </div>
            <div class="profile-timeline">
                <div class="profile-timeline-item">
                    <div class="profile-timeline-dot"></div>
                    <div class="profile-timeline-content">
                        <div class="profile-timeline-title">Record created by admin</div>
                        <div class="profile-timeline-meta">{{ $student?->created_at ? $student->created_at->format('M d, Y \a\t g:i A') : 'Unknown' }}</div>
                    </div>
                </div>
                <div class="profile-timeline-item">
                    <div class="profile-timeline-dot dot-teal"></div>
                    <div class="profile-timeline-content">
                        <div class="profile-timeline-title">Portal account linked</div>
                        <div class="profile-timeline-meta">{{ $user?->created_at ? $user->created_at->format('M d, Y \a\t g:i A') : 'Unknown' }}</div>
                    </div>
                </div>
                <div class="profile-timeline-item">
                    <div class="profile-timeline-dot dot-gold"></div>
                    <div class="profile-timeline-content">
                        <div class="profile-timeline-title">Last profile update</div>
                        <div class="profile-timeline-meta">{{ $student?->updated_at ? $student->updated_at->format('M d, Y \a\t g:i A') : 'No updates yet' }}</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="profile-section">
            <div class="profile-section-head">
                <div>
                    <h2 class="profile-section-title">Need A Correction?</h2>
                    <p class="profile-section-copy">Profile edits stay under admin control.</p>
                </div>
            </div>
            <div class="profile-notice">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                <p>If any information is incorrect, contact the admin and mention the exact field. Changes to names, age, course, and enrollment details must be made from the admin panel.</p>
            </div>
        </section>
    </div>
@endsection

@push('page-scripts')
<style>
    /* ── Profile page compact styles ── */
    .profile-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 14px;
        font-size: 0.88rem;
        font-weight: 700;
        margin-bottom: 14px;
        animation: profileSlideIn .3s ease;
    }
    .profile-alert svg { width: 18px; height: 18px; fill: currentColor; flex-shrink: 0; }
    .profile-alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
    .profile-alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
    @keyframes profileSlideIn { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }

    .profile-section {
        background: rgba(255, 255, 255, 0.94);
        border: 1px solid var(--line);
        border-radius: 20px;
        box-shadow: var(--shadow-soft);
        padding: 18px 20px;
        margin-bottom: 14px;
    }

    .profile-section-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .profile-section-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.1rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--ink-900);
    }

    .profile-section-copy {
        margin-top: 3px;
        font-size: 0.82rem;
        color: var(--ink-500);
        line-height: 1.5;
    }

    .profile-pill {
        display: inline-flex;
        align-items: center;
        padding: 6px 11px;
        border-radius: 999px;
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        flex-shrink: 0;
    }
    .profile-pill.blue { background: var(--accent-soft); color: var(--accent-deep); }
    .profile-pill.green { background: var(--teal-soft); color: #0b7a69; }
    .profile-pill.violet { background: var(--violet-soft); color: var(--violet); }

    .profile-compact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .profile-field {
        padding: 12px 14px;
        border-radius: 14px;
        background: var(--surface-soft);
        border: 1px solid var(--line);
    }

    .profile-field-label {
        font-size: 0.68rem;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--ink-500);
        margin-bottom: 4px;
    }

    .profile-field-value {
        font-family: 'Outfit', sans-serif;
        font-size: 1.02rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: var(--ink-900);
    }

    .profile-field-value--success {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #0b7a69;
    }

    /* Password form */
    .profile-password-form {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .profile-form-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
    }

    .profile-form-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .profile-form-group label {
        font-size: 0.74rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--ink-500);
    }

    .profile-form-group input {
        width: 100%;
        padding: 10px 12px;
        border: 1.5px solid var(--line);
        border-radius: 12px;
        font-size: 0.88rem;
        font-family: inherit;
        color: var(--ink-900);
        background: var(--surface-soft);
        outline: none;
        transition: border-color .18s, box-shadow .18s;
    }

    .profile-form-group input:focus {
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(47, 109, 246, 0.1);
        background: #fff;
    }

    .profile-form-group input::placeholder {
        color: var(--ink-500);
        font-size: 0.8rem;
    }

    .profile-form-stack {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .profile-form-actions {
        display: flex;
        justify-content: flex-end;
    }

    .profile-save-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 18px;
        border: none;
        border-radius: 14px;
        background: linear-gradient(135deg, #2f6df6, #5e7bff);
        color: #fff;
        font-family: inherit;
        font-size: 0.86rem;
        font-weight: 800;
        cursor: pointer;
        transition: transform .15s, box-shadow .15s;
        box-shadow: 0 8px 20px rgba(47, 109, 246, 0.22);
    }

    .profile-save-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 28px rgba(47, 109, 246, 0.30);
    }

    .profile-save-btn svg { width: 16px; height: 16px; fill: currentColor; }

    /* Timeline */
    .profile-timeline {
        display: flex;
        flex-direction: column;
        gap: 0;
        position: relative;
        padding-left: 24px;
    }

    .profile-timeline::before {
        content: "";
        position: absolute;
        left: 7px;
        top: 8px;
        bottom: 8px;
        width: 2px;
        background: var(--line);
        border-radius: 2px;
    }

    .profile-timeline-item {
        display: flex;
        align-items: flex-start;
        gap: 0;
        padding: 10px 0;
        position: relative;
    }

    .profile-timeline-dot {
        position: absolute;
        left: -24px;
        top: 14px;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2f6df6, #6d4dff);
        box-shadow: 0 0 0 4px rgba(47, 109, 246, 0.1);
        flex-shrink: 0;
    }

    .profile-timeline-dot.dot-teal { background: linear-gradient(135deg, #0f9d8a, #10b981); box-shadow: 0 0 0 4px rgba(15, 157, 138, 0.1); }
    .profile-timeline-dot.dot-gold { background: linear-gradient(135deg, #f59e0b, #f97316); box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1); }

    .profile-timeline-title {
        font-size: 0.9rem;
        font-weight: 800;
        color: var(--ink-900);
    }

    .profile-timeline-meta {
        margin-top: 2px;
        font-size: 0.8rem;
        color: var(--ink-500);
    }

    /* Notice box */
    .profile-notice {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 12px 14px;
        border: 1px solid var(--line);
        border-radius: 14px;
        background: linear-gradient(180deg, #ffffff, #f9fbff);
        font-size: 0.84rem;
        line-height: 1.6;
        color: var(--ink-700);
    }

    .profile-notice svg {
        width: 18px;
        height: 18px;
        fill: var(--accent);
        flex-shrink: 0;
        margin-top: 1px;
    }

    .profile-notice p { margin: 0; }

    /* Photo upload */
    .profile-photo-row {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .profile-photo-preview {
        width: 68px;
        height: 68px;
        border-radius: 20px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #5c7cff, #7d4eff);
        color: #fff;
        font-family: 'Outfit', sans-serif;
        font-size: 1.3rem;
        font-weight: 800;
        flex-shrink: 0;
        overflow: hidden;
        box-shadow: 0 10px 24px rgba(109, 77, 255, 0.18);
    }

    .profile-photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .profile-photo-controls {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .profile-photo-controls input[type="file"] {
        font-size: 0.82rem;
        color: var(--ink-700);
        font-family: inherit;
    }

    .profile-photo-controls input[type="file"]::file-selector-button {
        padding: 8px 12px;
        border: 1px solid var(--line);
        border-radius: 10px;
        background: var(--surface-soft);
        color: var(--ink-900);
        font-size: 0.78rem;
        font-weight: 800;
        font-family: inherit;
        cursor: pointer;
        margin-right: 10px;
    }

    /* Column stack (multiple cards in one grid cell) */
    .profile-col-stack {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .profile-col-stack .profile-section {
        margin-bottom: 0;
    }

    .profile-col-stack .profile-announcements {
        flex: 1;
    }

    /* Gold pill */
    .profile-pill.gold {
        background: #fff6df;
        color: #92400e;
        border-color: #fde68a;
    }

    /* Announcements */
    .announcement-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .announcement-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 10px 12px;
        border-radius: 12px;
        background: var(--surface-soft);
        border: 1px solid var(--line);
    }

    .announcement-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: var(--gold);
        flex-shrink: 0;
        margin-top: 5px;
    }

    .announcement-text {
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--ink-900);
        line-height: 1.4;
    }

    .announcement-time {
        margin-top: 3px;
        font-size: 0.72rem;
        color: var(--ink-500);
    }

    /* 2-column grid rows */
    .profile-grid-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 14px;
    }

    .profile-grid-row .profile-section {
        margin-bottom: 0;
    }

    @media (max-width: 760px) {
        .profile-compact-grid,
        .profile-form-row {
            grid-template-columns: 1fr;
        }
        .profile-section {
            padding: 16px;
        }
        .profile-photo-row {
            flex-direction: column;
            align-items: flex-start;
        }
        .profile-grid-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

