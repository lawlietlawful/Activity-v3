<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard — Student Information System</title>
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
            --success:  #22c55e;
            --warning:  #f59e0b;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(160deg, #c7d8f0 0%, #d6e3f5 25%, #e4edf8 50%, #edf2f9 100%);
            color: var(--gray-800);
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 40px 24px;
        }

        .student-dash {
            width: 100%;
            max-width: 780px;
            animation: fadeSlideUp .5s ease;
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Top bar */
        .dash-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 32px;
        }

        .dash-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .dash-brand-icon {
            width: 44px;
            height: 44px;
            background: var(--blue-500);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 14px rgba(37,99,235,.30);
        }

        .dash-brand-icon svg {
            width: 24px;
            height: 24px;
            fill: white;
        }

        .dash-brand-text {
            font-family: 'Sora', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--blue-900);
        }

        .dash-brand-text span {
            color: var(--blue-500);
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: var(--white);
            color: var(--gray-600);
            border: 1.5px solid var(--gray-200);
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            text-decoration: none;
            transition: all .2s;
        }

        .btn-logout:hover {
            background: var(--danger);
            color: white;
            border-color: var(--danger);
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(239,68,68,.30);
        }

        .btn-logout svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
        }

        /* Welcome card */
        .welcome-card {
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,.85);
            box-shadow:
                0 20px 60px rgba(15,47,94,.10),
                0 4px 12px rgba(15,47,94,.05);
            padding: 36px 40px;
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--blue-500), var(--blue-400), #7c3aed);
        }

        .welcome-row {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .welcome-avatar {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--blue-500), #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-family: 'Sora', sans-serif;
            font-size: 24px;
            font-weight: 700;
            box-shadow: 0 6px 20px rgba(37,99,235,.30);
            flex-shrink: 0;
        }

        .welcome-info h1 {
            font-family: 'Sora', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--blue-900);
            letter-spacing: -.3px;
        }

        .welcome-info p {
            font-size: 14px;
            color: var(--gray-400);
            margin-top: 4px;
        }

        .welcome-role {
            display: inline-block;
            padding: 4px 12px;
            background: var(--blue-50);
            color: var(--blue-500);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-top: 8px;
        }

        /* Info grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }

        .info-card {
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(24px);
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,.85);
            box-shadow:
                0 10px 40px rgba(15,47,94,.08),
                0 2px 8px rgba(15,47,94,.04);
            padding: 24px 28px;
            position: relative;
            overflow: hidden;
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--blue-500);
        }

        .info-card.green::before { background: var(--success); }
        .info-card.orange::before { background: var(--warning); }
        .info-card.purple::before { background: #7c3aed; }

        .info-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--gray-400);
            margin-bottom: 8px;
        }

        .info-value {
            font-family: 'Sora', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--blue-900);
        }

        .info-value.green { color: #166534; }
        .info-value.orange { color: #92400e; }
        .info-value.purple { color: #7c3aed; }

        /* Detail card */
        .detail-card {
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(24px);
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,.85);
            box-shadow:
                0 20px 60px rgba(15,47,94,.10),
                0 4px 12px rgba(15,47,94,.05);
            overflow: hidden;
        }

        .detail-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 32px;
            border-bottom: 1px solid var(--gray-100);
        }

        .detail-title {
            font-family: 'Sora', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--blue-900);
        }

        .detail-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 14px;
            background: #dcfce7;
            color: #166534;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .detail-badge svg {
            width: 14px;
            height: 14px;
            fill: currentColor;
        }

        .detail-body {
            padding: 28px 32px 32px;
        }

        .detail-row {
            display: flex;
            align-items: center;
            padding: 16px 0;
            border-bottom: 1px solid var(--gray-100);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row-label {
            width: 140px;
            font-size: 13px;
            font-weight: 600;
            color: var(--gray-400);
            flex-shrink: 0;
        }

        .detail-row-value {
            flex: 1;
            font-size: 15px;
            font-weight: 600;
            color: var(--gray-800);
        }

        .detail-row-value .badge {
            display: inline-block;
            padding: 4px 12px;
            background: var(--blue-100);
            color: var(--blue-700);
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        /* Time display */
        .time-card {
            margin-top: 24px;
            background: rgba(255,255,255,.92);
            backdrop-filter: blur(24px);
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,.85);
            box-shadow: 0 10px 40px rgba(15,47,94,.08);
            padding: 20px 28px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .time-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: var(--blue-50);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .time-icon svg {
            width: 20px;
            height: 20px;
            fill: var(--blue-500);
        }

        .time-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--blue-500);
        }

        .time-value {
            font-family: 'Sora', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--blue-900);
        }

        .time-date {
            font-size: 12px;
            color: var(--gray-400);
        }

        /* Responsive */
        @media (max-width: 600px) {
            body { padding: 20px 14px; }
            .info-grid { grid-template-columns: 1fr; }
            .welcome-card { padding: 24px 22px; }
            .detail-body { padding: 20px 22px; }
            .detail-header { padding: 18px 22px; }
            .welcome-row { flex-direction: column; text-align: center; }
            .detail-row { flex-direction: column; align-items: flex-start; gap: 4px; }
            .detail-row-label { width: auto; }
            .dash-topbar { flex-direction: column; gap: 12px; align-items: flex-start; }
        }
    </style>
</head>
<body>

<div class="student-dash">

    <!-- Top bar -->
    <div class="dash-topbar">
        <div class="dash-brand">
            <div class="dash-brand-icon">
                <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
            </div>
            <span class="dash-brand-text">Student<span>IS</span></span>
        </div>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="btn-logout">
                <svg viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                Logout
            </button>
        </form>
    </div>

    <!-- Welcome card -->
    <div class="welcome-card">
        <div class="welcome-row">
            <div class="welcome-avatar">
                {{ strtoupper(substr($student->first_name ?? 'S', 0, 1)) }}{{ strtoupper(substr($student->last_name ?? '', 0, 1)) }}
            </div>
            <div class="welcome-info">
                <h1>Welcome, {{ $student->first_name ?? 'Student' }}!</h1>
                <p>Here's your student information at a glance</p>
                <div class="welcome-role">Student</div>
                <p style="font-size:13px;color:var(--gray-600);margin-top:10px;">This dashboard is view-only. Students cannot add, edit, or delete records.</p>
            </div>
        </div>
    </div>

    <!-- Quick stats -->
    <div class="info-grid">
        <div class="info-card">
            <div class="info-label">Student ID</div>
            <div class="info-value">{{ $student->student_id ?? '—' }}</div>
        </div>
        <div class="info-card green">
            <div class="info-label">Course</div>
            <div class="info-value green">{{ $student->course ?? '—' }}</div>
        </div>
        <div class="info-card orange">
            <div class="info-label">Age</div>
            <div class="info-value orange">{{ $student->age ?? '—' }}</div>
        </div>
        <div class="info-card purple">
            <div class="info-label">Member Since</div>
            <div class="info-value purple" style="font-size:16px;">{{ $student->created_at ? $student->created_at->format('M d, Y') : '—' }}</div>
        </div>
    </div>

    <!-- Detailed info card -->
    <div class="detail-card">
        <div class="detail-header">
            <span class="detail-title">Personal Information</span>
            <div class="detail-badge">
                <svg viewBox="0 0 24 24"><path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm-2 16l-4-4 1.41-1.41L10 14.17l6.59-6.59L18 9l-8 8z"/></svg>
                Verified
            </div>
        </div>
        <div class="detail-body">
            <div class="detail-row">
                <div class="detail-row-label">Student ID</div>
                <div class="detail-row-value">{{ $student->student_id ?? '—' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-row-label">First Name</div>
                <div class="detail-row-value">{{ $student->first_name ?? '—' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-row-label">Last Name</div>
                <div class="detail-row-value">{{ $student->last_name ?? '—' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-row-label">Age</div>
                <div class="detail-row-value">{{ $student->age ?? '—' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-row-label">Course</div>
                <div class="detail-row-value"><span class="badge">{{ $student->course ?? '—' }}</span></div>
            </div>
            <div class="detail-row">
                <div class="detail-row-label">Date Enrolled</div>
                <div class="detail-row-value">{{ $student->created_at ? $student->created_at->format('F d, Y') : '—' }}</div>
            </div>
        </div>
    </div>

    <!-- Time card -->
    <div class="time-card">
        <div class="time-icon">
            <svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
        </div>
        <div>
            <div class="time-label">Philippine Time</div>
            <div class="time-value" id="timeValue">--:--:--</div>
            <div class="time-date" id="timeDate">Loading...</div>
        </div>
    </div>

</div>

<script>
(() => {
    const timeValue = document.getElementById('timeValue');
    const timeDate = document.getElementById('timeDate');

    const timeFmt = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true,
    });

    const dateFmt = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        weekday: 'long', month: 'long', day: 'numeric', year: 'numeric',
    });

    const update = () => {
        const now = new Date();
        timeValue.textContent = timeFmt.format(now);
        timeDate.textContent = dateFmt.format(now) + ' (GMT+8)';
    };

    update();
    setInterval(update, 1000);
})();
</script>

</body>
</html>
