<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Student Information System</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue-950: #102c57;
            --blue-900: #0f2f5e;
            --blue-700: #1d4f96;
            --blue-500: #2563eb;
            --blue-400: #3b82f6;
            --blue-100: #dbeafe;
            --slate-900: #172033;
            --slate-700: #475569;
            --slate-500: #7c8ba1;
            --slate-300: #cdd7e5;
            --slate-200: #dfe7f1;
            --slate-100: #eef3f9;
            --white: #ffffff;
            --danger: #ef4444;
            --danger-100: #fee2e2;
            --warning-100: #fef3c7;
            --warning-800: #92400e;
            --emerald-100: #dcfce7;
            --emerald-800: #166534;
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

        .auth-shell {
            width: min(1020px, 100%);
            display: grid;
            grid-template-columns: minmax(340px, 0.72fr) minmax(320px, 0.98fr);
            background: rgba(255,255,255,.88);
            border: 1px solid rgba(255,255,255,.78);
            border-radius: 32px;
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 0 24px 70px rgba(15,47,94,.12), 0 8px 20px rgba(15,47,94,.06);
            overflow: hidden;
            animation: authEnter .45s ease;
        }

        .auth-shell.signup-shell .auth-panel {
            order: 1;
        }

        .auth-shell.signup-shell .auth-showcase {
            order: 2;
        }

        @keyframes authEnter {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-showcase {
            position: relative;
            padding: 34px 30px;
            background:
                linear-gradient(180deg, rgba(255,255,255,.16), rgba(255,255,255,.02)),
                linear-gradient(145deg, #0f2f5e 0%, #1d4f96 54%, #2563eb 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 620px;
        }

        .auth-showcase::after {
            content: '';
            position: absolute;
            inset: auto -90px -120px auto;
            width: 240px;
            height: 240px;
            border-radius: 999px;
            background: rgba(255,255,255,.08);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
        }

        .brand-icon {
            width: 50px;
            height: 50px;
            border-radius: 16px;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.14);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 24px rgba(9,25,56,.18);
        }

        .brand-icon svg {
            width: 26px;
            height: 26px;
            fill: white;
        }

        .brand-text {
            font-family: 'Sora', sans-serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -.04em;
        }

        .brand-text span { color: #8bb8ff; }

        .showcase-copy {
            max-width: 470px;
            position: relative;
            z-index: 1;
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

        .showcase-steps {
            display: grid;
            gap: 12px;
            margin-top: 30px;
            max-width: 460px;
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
            box-shadow: 0 14px 28px rgba(0,0,0,.18);
            transition: transform .15s ease, box-shadow .18s ease, filter .18s ease;
        }

        .showcase-cta:hover {
            transform: translateY(-1px);
            box-shadow: 0 18px 34px rgba(0,0,0,.22);
            filter: brightness(1.02);
        }

        .showcase-note {
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.10);
            font-size: 12px;
            line-height: 1.55;
            color: rgba(255,255,255,.84);
            max-width: 460px;
            position: relative;
            z-index: 1;
        }

        .showcase-note strong {
            color: white;
            font-weight: 700;
        }

        .auth-panel {
            padding: 34px 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(180deg, rgba(255,255,255,.78), rgba(255,255,255,.92));
        }

        .auth-panel-inner {
            width: min(360px, 100%);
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
            margin-bottom: 22px;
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
            margin-bottom: 18px;
            background: var(--danger-100);
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
            flex-shrink: 0;
            margin-top: 1px;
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

        .field-help {
            font-size: 12px;
            color: var(--slate-500);
            line-height: 1.5;
        }

        .invalid-feedback {
            font-size: 12px;
            color: var(--danger);
            font-weight: 600;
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
            margin: 24px 0 18px;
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

        @media (max-width: 940px) {
            body {
                padding: 18px;
            }

            .auth-shell {
                grid-template-columns: 1fr;
            }

            .auth-shell.signup-shell .auth-panel,
            .auth-shell.signup-shell .auth-showcase {
                order: initial;
            }

            .auth-showcase {
                min-height: auto;
                gap: 28px;
            }
        }

        @media (max-width: 560px) {
            .auth-showcase,
            .auth-panel {
                padding: 28px 22px;
            }

            .panel-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell signup-shell">
        <section class="auth-panel">
            <div class="auth-panel-inner">
                <h2 class="panel-title">Student signup</h2>
                <p class="panel-copy">Create your account to continue.</p>

                @if($errors->any())
                    <div class="alert">
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="/signup" class="auth-form">
                    @csrf

                    <div class="form-group">
                        <label for="student_id" class="form-label">Student ID</label>
                        <input
                            type="text"
                            id="student_id"
                            name="student_id"
                            class="form-input {{ $errors->has('student_id') ? 'is-invalid' : '' }}"
                            placeholder="Enter your 8-digit Student ID"
                            value="{{ old('student_id') }}"
                            maxlength="8"
                            required
                            autofocus>
                        <div class="field-help">Example: <code>20260001</code></div>
                        @error('student_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Create a password with at least 6 characters"
                            required>
                        @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            class="form-input"
                            placeholder="Re-enter your password"
                            required>
                    </div>

                    <button type="submit" class="btn-primary">Create Account</button>
                </form>

                <div class="auth-divider">or</div>

                <div class="auth-footer">
                    Already registered? <a href="/login">Sign in</a>
                </div>
            </div>
        </section>

        <section class="auth-showcase">
            <a href="/login" class="brand">
                <div class="brand-icon">
                    <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
                </div>
                <span class="brand-text">Student<span>IS</span></span>
            </a>

            <div class="showcase-copy">
                <h1 class="showcase-title">Create your account after the admin has added your record.</h1>
                <p class="showcase-subtitle">Use your Student ID to complete registration.</p>

                <a href="/login" class="showcase-cta">Sign In</a>
            </div>

            <div class="showcase-note">
                <strong>Important:</strong> Your Student ID must already exist in the system.
            </div>
        </section>
    </div>
</body>
</html>
