@extends('layouts.student')

@section('title', 'Account Status')
@section('eyebrow', 'Account Status')
@section('page-title', 'Your access, role, and account standing')
@section('page-subtitle', 'This page focuses on how your student account behaves inside the portal, including your current status, role limitations, and what each access level means in practice.')

@section('page-actions')
    <a href="{{ route('student.dashboard') }}" class="cta-chip">
        <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
        Back to Dashboard
    </a>
    <a href="{{ route('student.profile') }}" class="cta-chip primary">
        <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.88-2.18 4.88-4.88S14.7 2.25 12 2.25 7.12 4.43 7.12 7.12 9.3 12 12 12zm0 2.25c-3.26 0-9.75 1.64-9.75 4.88V21h19.5v-1.88c0-3.24-6.49-4.87-9.75-4.87z"/></svg>
        Open My Profile
    </a>
@endsection

@section('content')
    <section class="status-grid">
        <article class="status-card success">
            <div class="status-title">Login Status</div>
            <div class="status-value success">Active</div>
            <div class="status-copy">You are currently authenticated and using the portal as a student account.</div>
        </article>
        <article class="status-card blue">
            <div class="status-title">Account Role</div>
            <div class="status-value blue">{{ ucfirst($user->role ?? 'student') }}</div>
            <div class="status-copy">Your role determines what pages you can access and what actions remain restricted.</div>
        </article>
        <article class="status-card violet">
            <div class="status-title">Record Link</div>
            <div class="status-value violet">{{ $student->student_id ?? '-' }}</div>
            <div class="status-copy">Your login is tied directly to your student profile for secure identification.</div>
        </article>
    </section>

    <div class="split-grid">
        <section class="card">
            <div class="card-head">
                <div>
                    <h2 class="card-title">Access details</h2>
                    <p class="card-copy">The core account information that explains how your student login is set up.</p>
                </div>
                <span class="soft-pill violet">Protected</span>
            </div>
            <div class="card-body">
                <div class="detail-list">
                    <div class="detail-item">
                        <div class="detail-label">Username</div>
                        <div class="detail-value">{{ $user->username ?? '-' }}</div>
                        <div class="detail-text">Your student ID also serves as your portal username, keeping your account easy to recognize.</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Role</div>
                        <div class="detail-value">{{ ucfirst($user->role ?? 'student') }}</div>
                        <div class="detail-text">Student accounts are designed for monitoring and viewing information, not system administration.</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Profile Status</div>
                        <div class="detail-value">Verified</div>
                        <div class="detail-text">Your account is linked to an existing student record, which is why portal access is available.</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Enrollment Record</div>
                        <div class="detail-value">{{ $student->course ?? '-' }}</div>
                        <div class="detail-text">Your course and student details remain connected to the same underlying school profile.</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-head">
                <div>
                    <h2 class="card-title">What you can do here</h2>
                    <p class="card-copy">A practical summary of student access boundaries inside the portal.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="permission-list">
                    <div class="permission-item">
                        <div class="permission-icon">
                            <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14a2 2 0 002 2h14a2 2 0 002-2V5c0-1.1-.9-2-2-2zm-7 15H7v-2h5v2zm5-4H7v-2h10v2zm0-4H7V8h10v2z"/></svg>
                        </div>
                        <div>
                            <div class="permission-title">Review your information</div>
                            <div class="permission-copy">You can inspect your personal data, student ID, course, and status whenever you sign in.</div>
                        </div>
                    </div>
                    <div class="permission-item">
                        <div class="permission-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 17.27L18.18 21 16.54 14 22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24 7.46 14 5.82 21z"/></svg>
                        </div>
                        <div>
                            <div class="permission-title">Use the portal as a reference space</div>
                            <div class="permission-copy">This area is meant to help you confirm what is already on file, especially before contacting admin.</div>
                        </div>
                    </div>
                    <div class="permission-item">
                        <div class="permission-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9v4H4a2 2 0 00-2 2v5a2 2 0 002 2h16a2 2 0 002-2v-5a2 2 0 00-2-2h-1V9c0-3.87-3.13-7-7-7zm5 11H7V9a5 5 0 0110 0v4z"/></svg>
                        </div>
                        <div>
                            <div class="permission-title">Stay protected from accidental edits</div>
                            <div class="permission-copy">Student accounts cannot create, edit, or delete records, which keeps official data changes centralized and controlled.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="split-grid">
        <section class="card">
            <div class="card-head">
                <div>
                    <h2 class="card-title">Status walkthrough</h2>
                    <p class="card-copy">How your account moves from registration to active use.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-card">
                            <div class="timeline-title">Student record exists</div>
                            <div class="timeline-copy">Your school record was created first, which allowed your student account to be matched to a real student profile.</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-card">
                            <div class="timeline-title">Portal account is connected</div>
                            <div class="timeline-copy">Your username follows <strong>{{ $user->username ?? 'your student ID' }}</strong>, creating a direct link between your login and your official record.</div>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-card">
                            <div class="timeline-title">Current status is active</div>
                            <div class="timeline-copy">Because you are authenticated right now, the portal confirms your account is ready for viewing your student information.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-head">
                <div>
                    <h2 class="card-title">If something looks wrong</h2>
                    <p class="card-copy">Use this checklist before reaching out for help.</p>
                </div>
            </div>
            <div class="card-body">
                <div class="feature-list">
                    <div class="feature-item">
                        <div class="feature-title">Check whether the issue is profile-related</div>
                        <div class="feature-copy">If the problem is your name, age, course, or student ID, compare it with the My Profile page first.</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-title">Use the exact label when reporting</div>
                        <div class="feature-copy">Mention the specific field that looks incorrect so the admin can update the right part of your record more quickly.</div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-title">Remember that status is tied to the official record</div>
                        <div class="feature-copy">Student account access depends on the linked student profile, so most fixes need to happen in the admin panel rather than here.</div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
