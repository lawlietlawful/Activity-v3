<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mode === 'signup' ? 'Create Account' : 'Login' }} - Student Information System</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue-950: #102c57;
            --blue-900: #0f2f5e;
            --blue-700: #1d4f96;
            --blue-500: #2563eb;
            --blue-400: #3b82f6;
            --slate-900: #172033;
            --slate-700: #475569;
            --slate-500: #7c8ba1;
            --slate-300: #cdd7e5;
            --slate-200: #dfe7f1;
            --white: #ffffff;
            --danger: #ef4444;
            --danger-100: #fee2e2;
            --success-100: #dcfce7;
            --success-800: #166534;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(37,99,235,.18), transparent 32%),
                radial-gradient(circle at right, rgba(15,47,94,.10), transparent 28%),
                linear-gradient(160deg, #c7d8f0 0%, #d6e3f5 24%, #e4edf8 52%, #edf2f9 100%);
            color: var(--slate-900);
            padding: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-portal {
            width: min(980px, 100%);
            min-height: 600px;
            position: relative;
            overflow: hidden;
            border-radius: 32px;
            background: rgba(255,255,255,.88);
            border: 1px solid rgba(255,255,255,.78);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 0 24px 70px rgba(15,47,94,.12), 0 8px 20px rgba(15,47,94,.06);
        }

        .auth-portal.active .sign-in-panel {
            transform: translateX(100%);
            opacity: 0;
            pointer-events: none;
        }

        .auth-portal.active .sign-up-panel {
            transform: translateX(100%);
            opacity: 1;
            z-index: 4;
            pointer-events: auto;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.14);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(9,25,56,.18);
        }

        .brand-icon svg {
            width: 25px;
            height: 25px;
            fill: white;
        }

        .brand-text {
            font-family: 'Sora', sans-serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -.04em;
        }

        .brand-text span { color: #8bb8ff; }

        .form-shell {
            position: absolute;
            top: 0;
            width: 50%;
            height: 100%;
            transition: transform .6s ease-in-out, opacity .35s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 28px;
        }

        .sign-in-panel {
            left: 0;
            z-index: 3;
        }

        .sign-up-panel {
            left: 0;
            opacity: 0;
            z-index: 1;
            pointer-events: none;
            transform: translateX(100%);
        }

        .form-card {
            width: min(340px, 100%);
        }

        .panel-title {
            font-family: 'Sora', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--blue-900);
            line-height: 1.08;
            letter-spacing: -.04em;
        }

        .panel-copy {
            margin-top: 10px;
            margin-bottom: 20px;
            font-size: 13px;
            line-height: 1.6;
            color: var(--slate-500);
        }

        .alert {
            padding: 14px 16px;
            border-radius: 16px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 13px;
            line-height: 1.55;
            margin-bottom: 16px;
            border: 1px solid transparent;
        }

        .alert svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .alert-success {
            background: var(--success-100);
            color: var(--success-800);
            border-color: #bbf7d0;
        }

        .alert-error {
            background: var(--danger-100);
            color: #991b1b;
            border-color: #fecaca;
        }

        .auth-form {
            display: grid;
            gap: 14px;
        }

        .form-group {
            display: grid;
            gap: 8px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--slate-500);
        }

        .form-input {
            width: 100%;
            min-height: 50px;
            padding: 12px 14px;
            border: 1.5px solid var(--slate-200);
            border-radius: 14px;
            font-size: 14px;
            font-family: inherit;
            color: var(--slate-900);
            background: rgba(255,255,255,.96);
            outline: none;
            transition: border-color .18s, box-shadow .18s, background .18s;
        }

        .form-input:focus {
            border-color: var(--blue-400);
            box-shadow: 0 0 0 4px rgba(59,130,246,.10);
            background: var(--white);
        }

        .form-input.is-invalid {
            border-color: var(--danger);
        }

        .form-input::placeholder {
            color: #9ba9bb;
        }

        .field-help,
        .invalid-feedback {
            font-size: 12px;
            line-height: 1.5;
        }

        .field-help {
            color: var(--slate-500);
        }

        .invalid-feedback {
            color: var(--danger);
            font-weight: 600;
        }

        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 13px;
            color: var(--slate-700);
            cursor: pointer;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: var(--blue-500);
        }

        .btn-primary {
            width: 100%;
            min-height: 50px;
            border: none;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            box-shadow: 0 16px 28px rgba(37,99,235,.24);
            transition: transform .15s ease, box-shadow .18s ease, filter .18s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 20px 36px rgba(37,99,235,.28);
            filter: brightness(1.02);
        }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 20px 0 14px;
            color: var(--slate-500);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .14em;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--slate-200);
        }

        .auth-footer {
            text-align: center;
            font-size: 14px;
            color: var(--slate-700);
        }

        .auth-footer a {
            color: var(--blue-500);
            text-decoration: none;
            font-weight: 700;
        }

        .auth-footer a:hover {
            color: var(--blue-700);
        }

        .toggle-shell {
            position: absolute;
            top: 0;
            left: 50%;
            width: 50%;
            height: 100%;
            overflow: hidden;
            transition: transform .6s ease-in-out, border-radius .6s ease-in-out;
            border-radius: 140px 0 0 100px;
            z-index: 10;
        }

        .auth-portal.active .toggle-shell {
            transform: translateX(-100%);
            border-radius: 0 140px 100px 0;
        }

        .toggle-track {
            position: relative;
            left: -100%;
            width: 200%;
            height: 100%;
            transform: translateX(0);
            transition: transform .6s ease-in-out;
            background:
                linear-gradient(180deg, rgba(255,255,255,.16), rgba(255,255,255,.02)),
                linear-gradient(145deg, #0f2f5e 0%, #1d4f96 54%, #2563eb 100%);
            color: white;
        }

        .auth-portal.active .toggle-track {
            transform: translateX(50%);
        }

        .toggle-panel {
            position: absolute;
            top: 0;
            width: 50%;
            height: 100%;
            padding: 34px 30px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform .6s ease-in-out;
        }

        .toggle-left {
            transform: translateX(-200%);
        }

        .auth-portal.active .toggle-left {
            transform: translateX(0);
        }

        .toggle-right {
            right: 0;
            transform: translateX(0);
        }

        .auth-portal.active .toggle-right {
            transform: translateX(200%);
        }

        .showcase-copy {
            max-width: 390px;
        }

        .showcase-title {
            font-family: 'Sora', sans-serif;
            font-size: clamp(28px, 3.5vw, 40px);
            line-height: 1.08;
            letter-spacing: -.05em;
            max-width: 420px;
        }

        .showcase-subtitle {
            margin-top: 14px;
            font-size: 14px;
            line-height: 1.65;
            color: rgba(255,255,255,.82);
            max-width: 360px;
        }

        .showcase-cta {
            margin-top: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 154px;
            min-height: 46px;
            padding: 10px 18px;
            border-radius: 14px;
            background: linear-gradient(135deg, #5ed7ff 0%, #2ea7df 100%);
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            box-shadow: 0 14px 28px rgba(0,0,0,.18);
            transition: transform .15s ease, box-shadow .18s ease, filter .18s ease;
        }

        .showcase-cta:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 34px rgba(0,0,0,.22);
            filter: brightness(1.02);
        }

        .showcase-notes {
            display: grid;
            gap: 10px;
            max-width: 380px;
        }

        .showcase-note {
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.10);
            font-size: 12px;
            line-height: 1.55;
            color: rgba(255,255,255,.84);
        }

        .showcase-note strong {
            color: white;
            font-weight: 700;
        }

        @media (max-width: 940px) {
            body {
                padding: 18px;
            }

            .auth-portal {
                min-height: auto;
                display: block;
            }

            .form-shell,
            .toggle-shell {
                position: static;
                width: 100%;
                height: auto;
                transform: none !important;
            }

            .sign-up-panel {
                display: none;
            }

            .auth-portal.active .sign-in-panel {
                display: none;
            }

            .auth-portal.active .sign-up-panel {
                display: flex;
                opacity: 1;
                pointer-events: auto;
            }

            .toggle-shell {
                border-radius: 0;
                overflow: visible;
            }

            .toggle-track {
                position: static;
                width: 100%;
                height: auto;
                left: 0;
                transform: none !important;
            }

            .toggle-panel {
                position: static;
                width: 100%;
                height: auto;
                transform: none !important;
                padding: 28px 22px;
                gap: 24px;
            }

            .toggle-left {
                display: none;
            }

            .auth-portal.active .toggle-left {
                display: flex;
            }

            .auth-portal.active .toggle-right {
                display: none;
            }

            .toggle-right {
                display: flex;
            }

            .form-shell {
                padding: 28px 22px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-portal {{ $mode === 'signup' ? 'active' : '' }}" id="authPortal">
        <section class="form-shell sign-in-panel">
            <div class="form-card">
                <h2 class="panel-title">Welcome back</h2>
                <p class="panel-copy">Sign in to continue.</p>

                @if($mode === 'login' && session('success'))
                    <div class="alert alert-success">
                        <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if($mode === 'login' && $errors->any())
                    <div class="alert alert-error">
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="/login" class="auth-form">
                    @csrf

                    <div class="form-group">
                        <label for="username" class="form-label">Username or Student ID</label>
                        <input type="text" id="username" name="username" class="form-input {{ $mode === 'login' && $errors->has('username') ? 'is-invalid' : '' }}" placeholder="Enter admin username or Student ID" value="{{ $mode === 'login' ? old('username') : '' }}" {{ $mode === 'login' ? 'autofocus' : '' }} required>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-input {{ $mode === 'login' && $errors->has('password') ? 'is-invalid' : '' }}" placeholder="Enter your password" required>
                    </div>

                    <div class="form-row">
                        <label class="remember">
                            <input type="checkbox" name="remember">
                            Remember me
                        </label>
                    </div>

                    <button type="submit" class="btn-primary">Sign In</button>
                </form>

                <div class="auth-divider">or</div>
                <div class="auth-footer">Need a student account? <a href="/signup" id="signupLink">Create one here</a></div>
            </div>
        </section>

        <section class="form-shell sign-up-panel">
            <div class="form-card">
                <h2 class="panel-title">Student signup</h2>
                <p class="panel-copy">Create your account to continue.</p>

                @if($mode === 'signup' && $errors->any())
                    <div class="alert alert-error">
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="/signup" class="auth-form">
                    @csrf

                    <div class="form-group">
                        <label for="student_id" class="form-label">Student ID</label>
                        <input type="text" id="student_id" name="student_id" class="form-input {{ $mode === 'signup' && $errors->has('student_id') ? 'is-invalid' : '' }}" placeholder="Enter your 8-digit Student ID" value="{{ $mode === 'signup' ? old('student_id') : '' }}" maxlength="8" {{ $mode === 'signup' ? 'autofocus' : '' }} required>
                        <div class="field-help">Example: <code>20260001</code></div>
                        @if($mode === 'signup')
                            @error('student_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="signup_password" class="form-label">Password</label>
                        <input type="password" id="signup_password" name="password" class="form-input {{ $mode === 'signup' && $errors->has('password') ? 'is-invalid' : '' }}" placeholder="Create a password" required>
                        @if($mode === 'signup')
                            @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Re-enter your password" required>
                    </div>

                    <button type="submit" class="btn-primary">Create Account</button>
                </form>

                <div class="auth-divider">or</div>
                <div class="auth-footer">Already registered? <a href="/login" id="signinLink">Sign in</a></div>
            </div>
        </section>

        <section class="toggle-shell">
            <div class="toggle-track">
                <div class="toggle-panel toggle-left">
                    <a href="/login" class="brand">
                        <div class="brand-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
                        </div>
                        <span class="brand-text">Student<span>IS</span></span>
                    </a>
                    <div class="showcase-copy">
                        <h1 class="showcase-title">Create your account after the admin has added your record.</h1>
                        <p class="showcase-subtitle">Use your Student ID to complete registration.</p>
                        <button type="button" class="showcase-cta" id="loginToggle">Sign In</button>
                    </div>
                    <div class="showcase-notes">
                        <div class="showcase-note"><strong>Important:</strong> Your Student ID must already exist in the system.</div>
                    </div>
                </div>

                <div class="toggle-panel toggle-right">
                    <a href="/login" class="brand">
                        <div class="brand-icon">
                            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
                        </div>
                        <span class="brand-text">Student<span>IS</span></span>
                    </a>
                    <div class="showcase-copy">
                        <h1 class="showcase-title">Secure access to your student information workflow.</h1>
                        <p class="showcase-subtitle">Sign in as admin or student.</p>
                        <button type="button" class="showcase-cta" id="registerToggle">Sign Up</button>
                    </div>
                    <div class="showcase-notes">
                        <div class="showcase-note"><strong>Admin:</strong> <code>admin</code></div>
                        <div class="showcase-note"><strong>Student:</strong> use your Student ID</div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        (() => {
            const portal = document.getElementById('authPortal');
            const registerToggle = document.getElementById('registerToggle');
            const loginToggle = document.getElementById('loginToggle');
            const signupLink = document.getElementById('signupLink');
            const signinLink = document.getElementById('signinLink');
            const signInInput = document.getElementById('username');
            const signUpInput = document.getElementById('student_id');

            if (!portal) {
                return;
            }

            const isSignupUrl = () => window.location.pathname === '/signup';

            const syncHistory = (path) => {
                if (window.location.pathname !== path) {
                    window.history.replaceState({ authMode: path }, '', path);
                }
            };

            const focusPanelInput = (mode) => {
                window.setTimeout(() => {
                    if (mode === 'signup') {
                        signUpInput?.focus();
                        return;
                    }

                    signInInput?.focus();
                }, 260);
            };

            const setMode = (mode) => {
                const isSignup = mode === 'signup';
                portal.classList.toggle('active', isSignup);
                document.title = `${isSignup ? 'Create Account' : 'Login'} - Student Information System`;
                syncHistory(isSignup ? '/signup' : '/login');
                focusPanelInput(mode);
            };

            const goToSignup = (event) => {
                event?.preventDefault();
                setMode('signup');
            };

            const goToLogin = (event) => {
                event?.preventDefault();
                setMode('login');
            };

            registerToggle?.addEventListener('click', goToSignup);
            signupLink?.addEventListener('click', goToSignup);
            loginToggle?.addEventListener('click', goToLogin);
            signinLink?.addEventListener('click', goToLogin);

            window.addEventListener('popstate', () => {
                setMode(isSignupUrl() ? 'signup' : 'login');
            });
        })();
    </script>
</body>
</html>
