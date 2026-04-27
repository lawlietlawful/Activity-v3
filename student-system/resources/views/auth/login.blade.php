<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Student Information System</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue-900: #0f2f5e;
            --blue-700: #1a4a8f;
            --blue-500: #2563eb;
            --blue-400: #3b82f6;
            --blue-100: #dbeafe;
            --blue-50:  #eff6ff;
            --white:    #ffffff;
            --gray-50:  #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-400: #94a3b8;
            --gray-600: #475569;
            --gray-800: #1e293b;
            --danger:   #ef4444;
            --danger-light: #fee2e2;
            --success:  #22c55e;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(160deg, #c7d8f0 0%, #d6e3f5 25%, #e4edf8 50%, #edf2f9 100%);
            color: var(--gray-800);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .auth-container {
            width: 100%;
            max-width: 460px;
            animation: fadeSlideUp .5s ease;
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Brand */
        .auth-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 32px;
            text-decoration: none;
        }

        .auth-brand-icon {
            width: 48px;
            height: 48px;
            background: var(--blue-500);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 20px rgba(37,99,235,.35);
        }

        .auth-brand-icon svg {
            width: 26px;
            height: 26px;
            fill: white;
        }

        .auth-brand-text {
            font-family: 'Sora', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--blue-900);
            letter-spacing: -.4px;
        }

        .auth-brand-text span {
            color: var(--blue-500);
        }

        /* Card */
        .auth-card {
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,.85);
            box-shadow:
                0 20px 60px rgba(15,47,94,.12),
                0 4px 12px rgba(15,47,94,.06);
            padding: 40px 36px;
        }

        .auth-card h1 {
            font-family: 'Sora', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--blue-900);
            letter-spacing: -.3px;
            margin-bottom: 6px;
        }

        .auth-card .auth-subtitle {
            font-size: 14px;
            color: var(--gray-400);
            margin-bottom: 28px;
        }

        /* Alert */
        .alert {
            padding: 13px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn .3s ease;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .alert svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
            flex-shrink: 0;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Form */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--gray-600);
            margin-bottom: 7px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--gray-200);
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            color: var(--gray-800);
            background: var(--white);
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-group input:focus {
            border-color: var(--blue-400);
            box-shadow: 0 0 0 4px rgba(59,130,246,.12);
        }

        .form-group input.is-invalid {
            border-color: var(--danger);
        }

        .form-group input::placeholder {
            color: var(--gray-400);
        }

        .invalid-feedback {
            font-size: 12px;
            color: var(--danger);
            font-weight: 500;
            margin-top: 6px;
            display: block;
        }

        /* Remember me */
        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--gray-600);
            cursor: pointer;
        }

        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--blue-500);
            cursor: pointer;
        }

        /* Button */
        .btn-login {
            width: 100%;
            padding: 14px 24px;
            background: var(--blue-500);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 4px 16px rgba(37,99,235,.30);
        }

        .btn-login:hover {
            background: var(--blue-700);
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(37,99,235,.35);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Divider */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 14px;
            margin: 28px 0;
            color: var(--gray-400);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .1em;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--gray-200);
        }

        /* Footer link */
        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: var(--gray-600);
        }

        .auth-footer a {
            color: var(--blue-500);
            text-decoration: none;
            font-weight: 600;
            transition: color .15s;
        }

        .auth-footer a:hover {
            color: var(--blue-700);
        }

        /* Info box */
        .auth-info {
            margin-top: 20px;
            padding: 16px 18px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            border-radius: 12px;
        }

        .auth-info p {
            font-size: 12px;
            color: var(--blue-700);
            line-height: 1.6;
        }

        .auth-info p strong {
            font-weight: 700;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .auth-card {
                padding: 28px 22px;
                border-radius: 20px;
            }
        }
    </style>
</head>
<body>

<div class="auth-container">
    <div class="auth-brand">
        <div class="auth-brand-icon">
            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
        </div>
        <span class="auth-brand-text">Student<span>IS</span></span>
    </div>

    <div class="auth-card">
        <h1>Welcome Back</h1>
        <p class="auth-subtitle">Sign in to your account to continue</p>

        @if(session('success'))
            <div class="alert alert-success">
                <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/login">
            @csrf

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                    placeholder="Enter admin or Student ID"
                    value="{{ old('username') }}"
                    class="{{ $errors->has('username') ? 'is-invalid' : '' }}"
                    required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Enter your password"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    required>
            </div>

            <div class="form-options">
                <label class="remember-me">
                    <input type="checkbox" name="remember">
                    Remember me
                </label>
            </div>

            <button type="submit" class="btn-login">Sign In</button>
        </form>

        <div class="auth-divider">or</div>

        <div class="auth-footer" style="margin-top:0;">
            Are you a student? <a href="/signup">Create your account</a>
        </div>

        <div class="auth-info">
            <p><strong>Admin:</strong> Use username <code>admin</code><br>
            <strong>Password:</strong> <code>@admin143</code><br>
            <strong>Students:</strong> Use your 8-digit Student ID (e.g. 20260001)</p>
        </div>
    </div>
</div>

</body>
</html>
