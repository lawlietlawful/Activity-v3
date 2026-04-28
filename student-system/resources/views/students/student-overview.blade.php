@extends('layouts.student')

@section('title', 'Student Overview')
@section('eyebrow', 'Student Overview')
@section('page-title', 'Welcome, ' . ($student->first_name ?? 'Student'))
@section('page-subtitle', 'A concise view of your student details and account information.')

@section('topbar-actions')
    <span class="tag blue">
        <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.88-2.18 4.88-4.88S14.7 2.25 12 2.25 7.12 4.43 7.12 7.12 9.3 12 12 12zm0 2.25c-3.26 0-9.75 1.64-9.75 4.88V21h19.5v-1.88c0-3.24-6.49-4.87-9.75-4.87z"/></svg>
        Student Access
    </span>
    <span class="tag green">
        <svg viewBox="0 0 24 24"><path d="M12 2l7 3v6c0 5.05-3.41 9.78-7 11-3.59-1.22-7-5.95-7-11V5l7-3zm-1 13.17l5.59-5.58L18 11l-7 7-3-3 1.41-1.41L11 15.17z"/></svg>
        Verified Profile
    </span>
    <span class="tag gold">
        <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5c0-1.1-.9-2-2-2zm-7 15H7v-2h5v2zm5-4H7v-2h10v2zm0-4H7V8h10v2z"/></svg>
        Read-Only Mode
    </span>
@endsection

@section('content')
    <section class="metric-grid">
        <article class="metric-card">
            <div class="metric-label">Student ID</div>
            <div class="metric-value">{{ $student->student_id ?? '-' }}</div>
            <div class="metric-note">Official portal username.</div>
        </article>
        <article class="metric-card teal">
            <div class="metric-label">Course</div>
            <div class="metric-value">{{ $student->course ?? '-' }}</div>
            <div class="metric-note">Assigned academic program.</div>
        </article>
        <article class="metric-card gold">
            <div class="metric-label">Age</div>
            <div class="metric-value">{{ $student->age ?? '-' }}</div>
            <div class="metric-note">Age on your current record.</div>
        </article>
        <article class="metric-card violet">
            <div class="metric-label">Member Since</div>
            <div class="metric-value">{{ $student?->created_at ? $student->created_at->format('M d, Y') : '-' }}</div>
            <div class="metric-note">Date your record was created.</div>
        </article>
    </section>

    <div class="student-dashboard-shell">
        <div class="student-dashboard-main">
            <section class="card student-dashboard-panel">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">Your Access</h2>
                        <p class="card-copy">A clear summary of what your student account can do inside the system.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="student-list">
                        <div class="student-list-item">
                            <div class="student-list-copy">
                                <div class="student-list-title">View-only dashboard access</div>
                                <div class="student-list-text">You can review your student record, account details, and status information, but you cannot change anything from this page.</div>
                            </div>
                            <span class="student-list-badge">View only</span>
                        </div>
                        <div class="student-list-item">
                            <div class="student-list-copy">
                                <div class="student-list-title">Profile corrections go through admin</div>
                                <div class="student-list-text">If your name, course, age, or registration details are incorrect, an admin must update the official record for you.</div>
                            </div>
                            <span class="student-list-badge gold">Admin managed</span>
                        </div>
                        <div class="student-list-item">
                            <div class="student-list-copy">
                                <div class="student-list-title">Your account is linked to your student ID</div>
                                <div class="student-list-text">Use <strong>{{ $user->username ?? ($student->student_id ?? 'your student ID') }}</strong> when signing in, since it is tied directly to your student record.</div>
                            </div>
                            <span class="student-list-badge green">Linked</span>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card student-dashboard-panel">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">Need Help?</h2>
                        <p class="card-copy">Quick reminders that keep the student dashboard simple and easy to use.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="student-help-card">
                        Review your information carefully before requesting changes. If anything on your profile looks wrong, contact the admin and mention the exact field that needs updating so they can correct the official record faster.
                    </div>
                </div>
            </section>
        </div>

        <aside class="student-dashboard-side">
            <section class="card student-dashboard-panel">
                <div class="card-head">
                    <div>
                        <h2 class="card-title">Account Snapshot</h2>
                        <p class="card-copy">Important account details connected to your admin-managed student record.</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="student-snapshot-stack">
                        <div class="student-snapshot-item">
                            <div>
                                <div class="student-snapshot-label">Login Status</div>
                            </div>
                            <div>
                                <div class="student-snapshot-value" style="color:#0b7a69;">Active</div>
                                <div class="student-snapshot-note">Authenticated student session</div>
                            </div>
                        </div>

                        <div class="student-snapshot-item">
                            <div>
                                <div class="student-snapshot-label">Username</div>
                            </div>
                            <div>
                                <div class="student-snapshot-value">{{ $user->username ?? '-' }}</div>
                                <div class="student-snapshot-note">Use this when logging in</div>
                            </div>
                        </div>

                        <div class="student-snapshot-item">
                            <div>
                                <div class="student-snapshot-label">Role</div>
                            </div>
                            <div>
                                <div class="student-snapshot-value">Student</div>
                                <div class="student-snapshot-note">Limited access to personal data only</div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </aside>
    </div>
@endsection
