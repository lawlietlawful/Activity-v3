<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Signup — Student Information System</title>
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

        .form-hint {
            font-size: 12px;
            color: var(--gray-400);
            margin-top: 5px;
        }

        .btn-signup {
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
            margin-top: 4px;
        }

        .btn-signup:hover {
            background: var(--blue-700);
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(37,99,235,.35);
        }

        .btn-signup:active {
            transform: translateY(0);
        }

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

        .auth-footer {
            text-align: center;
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

        .auth-info {
            margin-top: 20px;
            padding: 16px 18px;
            background: #fefce8;
            border: 1px solid #fef08a;
            border-radius: 12px;
        }

        .auth-info p {
            font-size: 12px;
            color: #854d0e;
            line-height: 1.6;
        }

        .steps {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 28px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 600;
            color: var(--gray-400);
        }

        .step.active {
            color: var(--blue-500);
        }

        .step-number {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            border: 2px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
        }

        .step.active .step-number {
            background: var(--blue-500);
            border-color: var(--blue-500);
            color: white;
        }

        .step-line {
            width: 40px;
            height: 2px;
            background: var(--gray-200);
            margin: 0 8px;
        }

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
        <h1>Student Signup</h1>
        <p class="auth-subtitle">Create your account using your Student ID</p>

        <!-- Progress steps -->
        <div class="steps">
            <div class="step active">
                <div class="step-number">1</div>
                Admin adds you
            </div>
            <div class="step-line"></div>
            <div class="step active">
                <div class="step-number">2</div>
                You sign up here
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-number">3</div>
                Login
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="/signup">
            @csrf

            <div class="form-group">
                <label for="student_id">Student ID</label>
                <input type="text" id="student_id" name="student_id"
                    placeholder="e.g. 20260001"
                    value="{{ old('student_id') }}"
                    maxlength="8"
                    class="{{ $errors->has('student_id') ? 'is-invalid' : '' }}"
                    required autofocus>
                @error('student_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
                <p class="form-hint">Your 8-digit Student ID assigned by the admin</p>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Create a password (min. 6 characters)"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    required>
                @error('password') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    placeholder="Re-enter your password"
                    required>
            </div>

            <button type="submit" class="btn-signup">Create Account</button>
        </form>

        <div class="auth-divider">or</div>

        <div class="auth-footer">
            Already have an account? <a href="/login">Sign in</a>
        </div>

        <div class="auth-info">
            <p><strong>Important:</strong> You can only sign up if your admin has already added you as a student. If you don't have a Student ID yet, please contact your admin first.</p>
        </div>
    </div>
</div>

</body>
</html>
