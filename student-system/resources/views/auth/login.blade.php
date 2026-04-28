<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Information System</title>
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
            --blue-50: #eff6ff;
            --slate-900: #172033;
            --slate-700: #475569;
            --slate-500: #7c8ba1;
            --slate-300: #cdd7e5;
            --slate-200: #dfe7f1;
            --slate-100: #eef3f9;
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

        .auth-shell {
            width: min(1020px, 100%);
            display: grid;
            grid-template-columns: minmax(320px, 0.98fr) minmax(340px, 0.72fr);
            background: rgba(255,255,255,.88);
            border: 1px solid rgba(255,255,255,.78);
            border-radius: 32px;
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            box-shadow: 0 24px 70px rgba(15,47,94,.12), 0 8px 20px rgba(15,47,94,.06);
            overflow: hidden;
            animation: authEnter .55s cubic-bezier(.25, .46, .45, .94);
        }

        @keyframes authEnter {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .auth-showcase {
            position: relative;
            padding: 40px 36px 40px 80px;
            background:
                linear-gradient(180deg, rgba(255,255,255,.16), rgba(255,255,255,.02)),
                linear-gradient(145deg, #0f2f5e 0%, #1d4f96 54%, #2563eb 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: flex-start;
            text-align: left;
            min-height: 620px;
            animation: showcaseSlide .65s cubic-bezier(.25, .46, .45, .94) .08s backwards;
        }

        @keyframes showcaseSlide {
            from { opacity: 0; transform: translateX(-16px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .auth-showcase::after {
            content: '';
            position: absolute;
            inset: auto -90px -120px auto;
            width: 240px;
            height: 240px;
            border-radius: 999px;
            background: rgba(255,255,255,.08);
            filter: blur(4px);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
            animation: fadeInDown .55s cubic-bezier(.25, .46, .45, .94);
            margin-bottom: 32px;
            align-self: flex-start;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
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
            max-width: 420px;
            position: relative;
            z-index: 1;
            animation: fadeInUp .55s cubic-bezier(.25, .46, .45, .94) .16s backwards;
            margin-bottom: 30px;
            width: 100%;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .showcase-title {
            font-family: 'Sora', sans-serif;
            font-size: clamp(32px, 4vw, 44px);
            line-height: 1.15;
            letter-spacing: -.03em;
            max-width: 420px;
            margin: 0;
            font-weight: 800;
            text-align: left;
        }

        .showcase-subtitle {
            margin-top: 18px;
            font-size: 15px;
            line-height: 1.67;
            color: rgba(255,255,255,.85);
            max-width: 420px;
            letter-spacing: .2px;
            font-weight: 500;
            text-align: left;
        }

        .showcase-cta {
            margin-top: 26px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 160px;
            min-height: 48px;
            padding: 12px 24px;
            border-radius: 12px;
            background: linear-gradient(135deg, #5ed7ff 0%, #2ea7df 100%);
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: .3px;
            box-shadow: 0 14px 28px rgba(0,0,0,.18);
            transition: transform .18s cubic-bezier(.25, .46, .45, .94), box-shadow .2s cubic-bezier(.25, .46, .45, .94), filter .2s ease;
            animation: fadeInUp .55s cubic-bezier(.25, .46, .45, .94) .2s backwards;
        }

        .showcase-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 34px rgba(0,0,0,.22);
            filter: brightness(1.03);
        }

        .showcase-notes {
            display: grid;
            gap: 11px;
            max-width: 380px;
            position: relative;
            z-index: 1;
            animation: fadeInUp .55s cubic-bezier(.25, .46, .45, .94) .24s backwards;
            width: 100%;
        }

        .showcase-note {
            padding: 13px 16px;
            border-radius: 12px;
            background: rgba(255,255,255,.08);
            border: 1px solid rgba(255,255,255,.12);
            font-size: 13px;
            line-height: 1.6;
            color: rgba(255,255,255,.87);
            transition: all .2s cubic-bezier(.25, .46, .45, .94);
        }

        .showcase-note:hover {
            background: rgba(255,255,255,.11);
            border-color: rgba(255,255,255,.16);
            transform: translateX(3px);
        }

        .showcase-note strong {
            color: white;
            font-weight: 700;
            display: inline;
            margin-right: 6px;
        }

        .showcase-note code {
            background: rgba(0,0,0,.15);
            padding: 3px 8px;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            color: #a8d8ff;
            letter-spacing: .5px;
        }

        .auth-panel {
            padding: 34px 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(180deg, rgba(255,255,255,.78), rgba(255,255,255,.92));
            animation: panelSlide .65s cubic-bezier(.25, .46, .45, .94) .12s backwards;
        }

        @keyframes panelSlide {
            from { opacity: 0; transform: translateX(16px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .auth-panel-inner {
            width: min(360px, 100%);
        }

        .panel-title {
            font-family: 'Sora', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--blue-900);
            line-height: 1.14;
            letter-spacing: -.03em;
            margin: 0;
        }

        .panel-copy {
            margin-top: 8px;
            margin-bottom: 24px;
            font-size: 14px;
            line-height: 1.64;
            color: var(--slate-500);
            letter-spacing: .2px;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 16px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 20px;
            border: 1px solid transparent;
            animation: slideDown .35s cubic-bezier(.25, .46, .45, .94);
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-8px); }
            to { opacity: 1; transform: translateY(0); }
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
            gap: 16px;
            animation: fadeInUp .55s cubic-bezier(.25, .46, .45, .94) .2s backwards;
        }

        .form-group {
            display: grid;
            gap: 8px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .09em;
            color: var(--slate-500);
            margin: 0;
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
            transition: border-color .2s cubic-bezier(.25, .46, .45, .94), box-shadow .2s cubic-bezier(.25, .46, .45, .94), background .2s ease;
        }

        .form-input:focus {
            border-color: var(--blue-400);
            box-shadow: 0 0 0 4px rgba(59,130,246,.12);
            background: var(--white);
        }

        .form-input.is-invalid {
            border-color: var(--danger);
            animation: shake .3s cubic-bezier(.36, 0, .66, -.56);
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-3px); }
            75% { transform: translateX(3px); }
        }

        .form-input::placeholder {
            color: #9ba9bb;
        }

        .field-help {
            font-size: 12px;
            color: var(--slate-500);
            line-height: 1.6;
            margin-top: 6px;
        }

        .form-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 4px;
            margin-bottom: 6px;
        }

        .remember {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--slate-700);
            cursor: pointer;
            line-height: 1.5;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: var(--blue-500);
            cursor: pointer;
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
            transition: transform .18s cubic-bezier(.25, .46, .45, .94), box-shadow .2s cubic-bezier(.25, .46, .45, .94), filter .2s ease;
            animation: fadeInUp .55s cubic-bezier(.25, .46, .45, .94) .28s backwards;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 36px rgba(37,99,235,.28);
            filter: brightness(1.03);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 26px 0 20px;
            color: var(--slate-500);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .14em;
            animation: fadeInUp .55s cubic-bezier(.25, .46, .45, .94) .24s backwards;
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
            line-height: 1.6;
            animation: fadeInUp .55s cubic-bezier(.25, .46, .45, .94) .28s backwards;
        }

        .auth-footer a {
            color: var(--blue-500);
            text-decoration: none;
            font-weight: 700;
            transition: color .2s cubic-bezier(.25, .46, .45, .94);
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

            .auth-showcase {
                min-height: auto;
                gap: 28px;
                padding: 40px 36px 40px 60px;
            }
        }

        @media (max-width: 560px) {
            .auth-showcase,
            .auth-panel {
                padding: 28px 22px 28px 40px;
            }

            .panel-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-shell">
        <section class="auth-showcase">
            <a href="/login" class="brand">
                <div class="brand-icon">
                    <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
                </div>
                <span class="brand-text">Student<span>IS</span></span>
            </a>

            <div class="showcase-copy">
                <h1 class="showcase-title">Secure access to your student information workflow.</h1>
                <p class="showcase-subtitle">Sign in as admin or student.</p>

                <a href="/signup" class="showcase-cta">Sign Up</a>
            </div>

            <div class="showcase-notes">
                <div class="showcase-note"><strong>Admin:</strong> <code>admin</code></div>
                <div class="showcase-note"><strong>Student:</strong> use your Student ID</div>
            </div>
        </section>

        <section class="auth-panel">
            <div class="auth-panel-inner">
                <h2 class="panel-title">Welcome back</h2>
                <p class="panel-copy">Sign in to continue.</p>

                @if(session('success'))
                    <div class="alert alert-success">
                        <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error">
                        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                        <div>{{ $errors->first() }}</div>
                    </div>
                @endif

                <form method="POST" action="/login" class="auth-form">
                    @csrf

                    <div class="form-group">
                        <label for="username" class="form-label">Username or Student ID</label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            class="form-input {{ $errors->has('username') ? 'is-invalid' : '' }}"
                            placeholder="Enter admin username or 8-digit Student ID"
                            value="{{ old('username') }}"
                            required
                            autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                            placeholder="Enter your password"
                            required>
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

                <div class="auth-footer">
                    Need a student account? <a href="/signup">Create one here</a>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
