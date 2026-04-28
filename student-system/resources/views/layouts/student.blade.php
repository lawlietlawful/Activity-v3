<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Portal') - Student Information System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    @php
        $fullName = trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''));
        $displayName = $fullName !== '' ? $fullName : ($user->name ?? 'Student');
        $firstName = $student->first_name ?? 'Student';
        $initials = strtoupper(substr($student->first_name ?? 'S', 0, 1) . substr($student->last_name ?? 'T', 0, 1));
    @endphp
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink-900: #15305b;
            --ink-800: #24406f;
            --ink-700: #496389;
            --ink-500: #7289a8;
            --line: #dbe6f4;
            --line-strong: #c8d7ea;
            --surface: rgba(255, 255, 255, 0.88);
            --surface-strong: #ffffff;
            --surface-soft: #f7fbff;
            --accent: #2f6df6;
            --accent-deep: #1f4fb9;
            --accent-soft: #e8f0ff;
            --teal: #0f9d8a;
            --teal-soft: #e8fbf7;
            --gold: #f59e0b;
            --gold-soft: #fff6df;
            --violet: #6d4dff;
            --violet-soft: #f1edff;
            --rose: #d96882;
            --rose-soft: #fff1f4;
            --shadow: 0 24px 64px rgba(28, 58, 109, 0.12);
            --shadow-soft: 0 10px 30px rgba(28, 58, 109, 0.08);
            --sidebar-width: 250px;
        }

        html { scroll-behavior: smooth; }

        body {
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            color: var(--ink-900);
            background:
                radial-gradient(circle at top left, rgba(47, 109, 246, 0.16), transparent 28%),
                radial-gradient(circle at top right, rgba(15, 157, 138, 0.14), transparent 24%),
                linear-gradient(180deg, #dfe8f7 0%, #edf3fb 42%, #f5f8fc 100%);
        }

        .student-sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 200;
            display: flex;
            flex-direction: column;
            padding: 20px 14px;
        }

        .student-sidebar-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: var(--surface);
            border: 1px solid rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(18px);
            border-radius: 20px;
            box-shadow: var(--shadow);
            padding: 24px 14px 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            margin-bottom: 36px;
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #2f6df6, #6d4dff);
            display: grid;
            place-items: center;
            color: #fff;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
        }

        .brand-mark svg { width: 20px; height: 20px; fill: currentColor; }

        .brand-copy {
            font-family: 'Outfit', sans-serif;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--ink-900);
        }

        .brand-copy span { color: var(--accent); }

        .nav-group + .nav-group { margin-top: 18px; }

        .nav-label {
            display: block;
            padding: 0 12px 8px;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--ink-500);
        }

        .nav-list {
            display: grid;
            gap: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 12px;
            text-decoration: none;
            color: var(--ink-800);
            font-size: 16px;
            font-weight: 600;
            transition: 0.18s ease;
        }

        .nav-link svg {
            width: 20px;
            height: 20px;
            fill: currentColor;
            opacity: 0.72;
            flex-shrink: 0;
        }

        .nav-link:hover {
            background: rgba(232, 240, 255, 0.9);
            color: var(--accent-deep);
            transform: translateX(2px);
        }

        .nav-link.active {
            background: linear-gradient(135deg, #2f6df6, #5e7bff);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.30);
        }

        .nav-link.active svg { opacity: 1; }

        .sidebar-footer {
            margin-top: auto;
        }

        .logout-button {
            width: 100%;
            min-height: 44px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #fff;
            color: var(--ink-800);
            font-family: inherit;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.18s ease;
        }

        .logout-button:hover {
            color: #b42318;
            border-color: #f2b8b5;
            background: #fff7f6;
        }

        .student-main {
            min-height: calc(100vh - 36px);
            background: rgba(255, 255, 255, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(14px);
            border-radius: 28px;
            box-shadow: var(--shadow);
            margin-left: var(--sidebar-width);
            margin-top: 20px;
            margin-right: 14px;
            margin-bottom: 20px;
            padding: 24px 38px 48px;
        }

        .main-hero {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            margin-bottom: 12px;
        }

        .main-hero-copy {
            flex: 1;
            min-width: 0;
            padding-top: 2px;
        }

        .topbar {
            display: flex;
            align-items: flex-start;
            justify-content: flex-end;
            gap: 16px;
            flex-shrink: 0;
        }

        .student-topbar-profile {
            display: inline-flex;
            align-items: center;
            position: relative;
        }

        .student-topbar-avatar {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #5c7cff, #7d4eff);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-size: 15px;
            font-weight: 700;
            box-shadow: 0 3px 10px rgba(109, 77, 255, 0.25);
            flex-shrink: 0;
            overflow: hidden;
        }

        .student-topbar-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .student-topbar-text {
            min-width: 0;
            text-align: left;
        }

        .student-topbar-name {
            font-size: 14px;
            font-weight: 700;
            color: var(--ink-900);
            line-height: 1.25;
        }

        .student-topbar-role {
            margin-top: 2px;
            font-size: 12px;
            color: var(--ink-500);
        }

        .topbar-time {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 0;
            border-radius: 0;
            background: rgba(255, 255, 255, 0.92);
            border: 0;
            box-shadow: none;
        }

        .topbar-time svg { width: 18px; height: 18px; fill: var(--accent); }

        .topbar-time-copy {
            display: inline-flex;
            align-items: baseline;
            gap: 10px;
            flex-wrap: wrap;
        }

        .topbar-time-label {
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.16em;
            color: var(--ink-500);
        }

        .topbar-time-value {
            font-family: 'Outfit', sans-serif;
            font-size: 0.98rem;
            font-weight: 800;
            color: var(--ink-900);
        }

        .topbar-time-date {
            font-size: 0.88rem;
            color: var(--ink-700);
            margin-top: 0;
        }

        .topbar-actions {
            display: flex;
            align-items: flex-start;
            justify-content: flex-end;
        }

        .page-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 10px;
            width: 100%;
        }

        .page-toolbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            justify-content: flex-end;
            margin-left: auto;
        }

        .tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 14px;
            border-radius: 999px;
            border: 1px solid transparent;
            font-size: 0.86rem;
            font-weight: 800;
        }

        .tag svg { width: 16px; height: 16px; fill: currentColor; }
        .tag.blue { background: var(--accent-soft); color: var(--accent-deep); border-color: #cfe0ff; }
        .tag.green { background: var(--teal-soft); color: #0b7a69; border-color: #bdebe1; }
        .tag.gold { background: var(--gold-soft); color: #b26a00; border-color: #f8dc96; }

        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 14px;
        }

        .page-heading {
            padding-top: 0;
        }

        .eyebrow {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 6px;
        }

        .page-title {
            font-family: 'Outfit', sans-serif;
            font-size: 32px;
            line-height: 1.05;
            letter-spacing: -0.5px;
            color: var(--ink-900);
            margin-bottom: 4px;
        }

        .page-subtitle {
            max-width: 760px;
            font-size: 19px;
            line-height: 1.3;
            color: var(--ink-700);
        }

        .page-actions {
            display: none;
        }

        .cta-chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border-radius: 18px;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 800;
            background: #fff;
            border: 1px solid var(--line);
            color: var(--ink-800);
            box-shadow: var(--shadow-soft);
        }

        .cta-chip.primary {
            background: linear-gradient(135deg, #2f6df6, #5e7bff);
            border-color: transparent;
            color: #fff;
        }

        .cta-chip svg { width: 16px; height: 16px; fill: currentColor; }

        .content-grid {
            display: grid;
            gap: 18px;
        }

        .card {
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--line);
            border-radius: 26px;
            box-shadow: var(--shadow-soft);
            overflow: hidden;
        }

        .card-body { padding: 24px; }

        .card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            padding: 24px 24px 0;
        }

        .card-title {
            font-family: 'Outfit', sans-serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--ink-900);
        }

        .card-copy {
            margin-top: 6px;
            color: var(--ink-700);
            line-height: 1.65;
        }

        .soft-pill {
            display: inline-flex;
            align-items: center;
            padding: 9px 13px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .soft-pill.blue { background: var(--accent-soft); color: var(--accent-deep); }
        .soft-pill.green { background: var(--teal-soft); color: #0b7a69; }
        .soft-pill.violet { background: var(--violet-soft); color: var(--violet); }
        .soft-pill.rose { background: var(--rose-soft); color: var(--rose); }

        .hero-panel {
            position: relative;
            overflow: hidden;
            border-radius: 30px;
            padding: 30px;
            background:
                radial-gradient(circle at top right, rgba(255, 255, 255, 0.34), transparent 24%),
                linear-gradient(140deg, #173866 0%, #2152a3 38%, #2f6df6 72%, #5b6fff 100%);
            color: #fff;
            box-shadow: var(--shadow);
        }

        .hero-panel::after {
            content: "";
            position: absolute;
            right: -42px;
            bottom: -60px;
            width: 190px;
            height: 190px;
            border-radius: 42px;
            background: rgba(255, 255, 255, 0.10);
            transform: rotate(22deg);
        }

        .hero-layout {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 22px;
            align-items: center;
        }

        .hero-avatar {
            width: 84px;
            height: 84px;
            border-radius: 28px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(10px);
            font-family: 'Outfit', sans-serif;
            font-size: 2rem;
            font-weight: 800;
        }

        .hero-kicker {
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.72);
            margin-bottom: 10px;
        }

        .hero-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(1.8rem, 3vw, 2.8rem);
            line-height: 1.02;
            letter-spacing: -0.05em;
            margin-bottom: 12px;
        }

        .hero-copy {
            max-width: 760px;
            font-size: 1rem;
            line-height: 1.8;
            color: rgba(255, 255, 255, 0.84);
        }

        .hero-meta {
            margin-top: 16px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .hero-meta .soft-pill {
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .metric-card {
            position: relative;
            overflow: hidden;
            min-height: 104px;
            padding: 14px 16px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--line);
            box-shadow: var(--shadow-soft);
        }

        .metric-card::before {
            content: "";
            position: absolute;
            inset: 0 0 auto 0;
            height: 4px;
            border-radius: 18px 18px 0 0;
            background: var(--accent);
        }

        .metric-card.teal::before { background: var(--teal); }
        .metric-card.gold::before { background: var(--gold); }
        .metric-card.violet::before { background: var(--violet); }

        .metric-label {
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink-500);
            margin-bottom: 8px;
        }

        .metric-value {
            font-family: 'Outfit', sans-serif;
            font-size: 1.28rem;
            font-weight: 800;
            letter-spacing: -0.05em;
            color: var(--ink-900);
            margin-bottom: 5px;
        }

        .metric-note {
            font-size: 0.78rem;
            line-height: 1.45;
            color: var(--ink-700);
        }

        .split-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.2fr) minmax(320px, 0.8fr);
            gap: 18px;
        }

        .detail-list {
            display: grid;
            gap: 14px;
        }

        .detail-item {
            padding: 16px 18px;
            border-radius: 18px;
            background: var(--surface-soft);
            border: 1px solid var(--line);
        }

        .detail-label {
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink-500);
            margin-bottom: 8px;
        }

        .detail-value {
            font-family: 'Outfit', sans-serif;
            font-size: 1.28rem;
            font-weight: 800;
            letter-spacing: -0.04em;
            color: var(--ink-900);
        }

        .detail-text {
            margin-top: 6px;
            color: var(--ink-700);
            line-height: 1.65;
        }

        .feature-list {
            display: grid;
            gap: 12px;
        }

        .feature-item {
            padding: 16px 18px;
            border-radius: 18px;
            background: linear-gradient(180deg, #ffffff, #f9fbff);
            border: 1px solid var(--line);
        }

        .feature-title {
            font-size: 1rem;
            font-weight: 800;
            color: var(--ink-900);
            margin-bottom: 6px;
        }

        .feature-copy {
            color: var(--ink-700);
            line-height: 1.7;
        }

        .data-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .data-card {
            padding: 18px;
            border-radius: 20px;
            background: var(--surface-soft);
            border: 1px solid var(--line);
        }

        .data-card-label {
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink-500);
            margin-bottom: 10px;
        }

        .data-card-value {
            font-size: 1.05rem;
            font-weight: 800;
            color: var(--ink-900);
            line-height: 1.5;
        }

        .data-card-copy {
            margin-top: 6px;
            color: var(--ink-700);
            line-height: 1.65;
        }

        .status-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .status-card {
            padding: 20px;
            border-radius: 22px;
            border: 1px solid var(--line);
            background: linear-gradient(180deg, #ffffff, #f9fbff);
            box-shadow: var(--shadow-soft);
        }

        .status-card.success { background: linear-gradient(180deg, #f5fffb, #effcf7); }
        .status-card.blue { background: linear-gradient(180deg, #f8fbff, #eef4ff); }
        .status-card.violet { background: linear-gradient(180deg, #faf8ff, #f3efff); }

        .status-title {
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink-500);
            margin-bottom: 10px;
        }

        .status-value {
            font-family: 'Outfit', sans-serif;
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.05em;
            color: var(--ink-900);
            margin-bottom: 8px;
        }

        .status-copy {
            color: var(--ink-700);
            line-height: 1.7;
        }

        .status-value.success { color: #0b7a69; }
        .status-value.blue { color: var(--accent-deep); }
        .status-value.violet { color: var(--violet); }

        .timeline {
            display: grid;
            gap: 14px;
        }

        .timeline-item {
            display: grid;
            grid-template-columns: 18px 1fr;
            gap: 14px;
            align-items: start;
        }

        .timeline-dot {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            margin-top: 4px;
            background: linear-gradient(135deg, #2f6df6, #6d4dff);
            box-shadow: 0 0 0 5px rgba(47, 109, 246, 0.1);
        }

        .timeline-card {
            padding: 16px 18px;
            border-radius: 18px;
            background: var(--surface-soft);
            border: 1px solid var(--line);
        }

        .timeline-title {
            font-size: 1rem;
            font-weight: 800;
            color: var(--ink-900);
            margin-bottom: 5px;
        }

        .timeline-copy {
            color: var(--ink-700);
            line-height: 1.7;
        }

        .permission-list {
            display: grid;
            gap: 12px;
        }

        .permission-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 16px 18px;
            border-radius: 18px;
            background: var(--surface-soft);
            border: 1px solid var(--line);
        }

        .permission-icon {
            width: 32px;
            height: 32px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--accent-soft);
            color: var(--accent-deep);
            flex-shrink: 0;
        }

        .permission-icon svg { width: 16px; height: 16px; fill: currentColor; }

        .permission-title {
            font-size: 0.98rem;
            font-weight: 800;
            color: var(--ink-900);
            margin-bottom: 5px;
        }

        .permission-copy {
            color: var(--ink-700);
            line-height: 1.7;
        }

        .page-stack {
            display: grid;
            gap: 18px;
        }

        .student-dashboard-shell {
            display: grid;
            grid-template-columns: minmax(0, 1.45fr) minmax(300px, 0.55fr);
            gap: 18px;
            align-items: start;
        }

        .student-dashboard-main,
        .student-dashboard-side {
            display: grid;
            gap: 16px;
        }

        .student-dashboard-panel .card-head {
            padding: 22px 22px 14px;
        }

        .student-dashboard-panel .card-body {
            padding: 0 22px 20px;
        }

        .student-list {
            display: grid;
            gap: 0;
        }

        .student-list-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            padding: 13px 0;
        }

        .student-list-item + .student-list-item {
            border-top: 1px solid var(--line);
        }

        .student-list-copy {
            min-width: 0;
        }

        .student-list-title {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--ink-900);
        }

        .student-list-text {
            margin-top: 4px;
            font-size: 0.86rem;
            line-height: 1.55;
            color: var(--ink-700);
        }

        .student-list-badge {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            background: var(--accent-soft);
            color: var(--accent-deep);
        }

        .student-list-badge.green {
            background: var(--teal-soft);
            color: #0b7a69;
        }

        .student-list-badge.gold {
            background: var(--gold-soft);
            color: #b26a00;
        }

        .student-snapshot-stack {
            display: grid;
            gap: 12px;
        }

        .student-snapshot-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 15px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: linear-gradient(180deg, #ffffff, #f9fbff);
        }

        .student-snapshot-label {
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--ink-500);
            margin-bottom: 4px;
        }

        .student-snapshot-value {
            font-size: 0.96rem;
            font-weight: 800;
            color: var(--ink-900);
            line-height: 1.35;
            text-align: right;
        }

        .student-snapshot-note {
            margin-top: 2px;
            font-size: 0.8rem;
            color: var(--ink-700);
            text-align: right;
            line-height: 1.45;
        }

        .student-help-card {
            padding: 14px 16px;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: linear-gradient(180deg, #ffffff, #f9fbff);
            font-size: 0.86rem;
            line-height: 1.6;
            color: var(--ink-700);
        }

        /* ── Student profile trigger (clickable) ── */
        .student-topbar-trigger {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 16px;
            background: linear-gradient(180deg, rgba(255,255,255,0.96), rgba(247,251,255,0.96));
            border: 1px solid var(--line);
            box-shadow: var(--shadow-soft);
            justify-content: flex-start;
            cursor: pointer;
            font-family: inherit;
            color: inherit;
            transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
            appearance: none;
            -webkit-appearance: none;
        }
        .student-topbar-trigger:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 32px rgba(28,58,109,0.13);
            border-color: var(--accent-soft);
        }
        .student-topbar-chevron {
            margin-left: auto;
            opacity: 0.5;
            transition: transform .2s ease;
        }
        .student-topbar-trigger[aria-expanded="true"] .student-topbar-chevron {
            transform: rotate(180deg);
        }

        /* ── Student profile dropdown panel ── */
        .student-profile-panel {
            position: absolute;
            top: calc(100% + 12px);
            right: 0;
            width: min(340px, calc(100vw - 40px));
            background: rgba(255,255,255,0.98);
            border: 1px solid var(--line);
            border-radius: 22px;
            box-shadow: 0 24px 60px rgba(28,58,109,0.18);
            padding: 18px;
            display: none;
            z-index: 300;
        }
        .student-profile-panel.open { display: block; }

        .student-panel-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 14px;
        }
        .student-panel-avatar {
            width: 52px;
            height: 52px;
            border-radius: 18px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #5c7cff, #7d4eff);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-size: 1.08rem;
            font-weight: 800;
            flex-shrink: 0;
            box-shadow: 0 10px 24px rgba(109,77,255,0.20);
            overflow: hidden;
        }
        .student-panel-avatar img {
            width: 100%; height: 100%; object-fit: cover; display: block;
        }
        .student-panel-name {
            font-family: 'Outfit', sans-serif;
            font-size: 1.02rem;
            font-weight: 800;
            color: var(--ink-900);
            line-height: 1.2;
        }
        .student-panel-role {
            margin-top: 3px;
            font-size: 0.8rem;
            color: var(--ink-500);
            text-transform: capitalize;
        }
        .student-panel-id {
            margin-top: 2px;
            font-size: 0.74rem;
            color: var(--ink-500);
        }
        .student-panel-section {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .student-panel-label {
            font-size: 0.68rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--ink-500);
        }
        .student-panel-links {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .student-panel-link,
        .student-panel-logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 44px;
            padding: 11px 14px;
            border-radius: 14px;
            border: 1px solid var(--line);
            background: var(--surface-soft);
            color: var(--ink-900);
            text-decoration: none;
            font-size: 0.86rem;
            font-weight: 800;
            font-family: inherit;
            cursor: pointer;
            transition: transform .15s ease, border-color .15s ease, box-shadow .15s ease, background .15s ease;
        }
        .student-panel-link:hover,
        .student-panel-logout:hover {
            transform: translateY(-1px);
            border-color: var(--accent-soft);
            background: #f8fbff;
            box-shadow: 0 8px 18px rgba(28,58,109,0.08);
        }
        .student-panel-link span,
        .student-panel-logout span {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        .student-panel-link svg,
        .student-panel-logout svg {
            width: 16px; height: 16px; fill: currentColor; flex-shrink: 0;
        }
        .student-panel-logout {
            color: #9a3412;
            background: #fff7ed;
            border-color: #fed7aa;
        }
        .student-panel-logout:hover {
            background: #ffedd5;
            border-color: #fdba74;
        }

        @media (max-width: 1240px) {
            .metric-grid,
            .status-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 1080px) {
            .student-sidebar {
                position: static;
                width: 100%;
                min-height: auto;
            }

            .main-hero,
            .page-header,
            .topbar,
            .page-toolbar {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-actions,
            .topbar-actions,
            .page-toolbar-actions {
                justify-content: flex-start;
            }

            .topbar {
                width: 100%;
            }

            .student-topbar-profile {
                justify-content: flex-start;
            }

            .student-topbar-text {
                text-align: left;
            }

            .hero-layout {
                grid-template-columns: 1fr;
            }

            .student-main {
                margin: 0 18px 18px;
                min-height: auto;
            }
        }

        @media (max-width: 760px) {
            .student-sidebar {
                padding: 14px;
            }

            .student-sidebar-panel,
            .student-main {
                border-radius: 24px;
            }

            .student-main {
                margin: 0 14px 14px;
                padding: 18px 18px 20px;
            }

            .metric-grid,
            .status-grid,
            .data-grid,
            .split-grid {
                grid-template-columns: 1fr;
            }

            .card-body,
            .card-head,
            .hero-panel {
                padding: 20px;
            }

            .page-title {
                font-size: 2.3rem;
            }

            .student-dashboard-shell {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <aside class="student-sidebar">
        <div class="student-sidebar-panel">
            <a href="{{ route('student.dashboard') }}" class="brand">
                <div class="brand-mark">
                    <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm-7 10.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
                </div>
                <div class="brand-copy">Student<span>IS</span></div>
            </a>

            <div class="nav-group">
                <span class="nav-label">Main</span>
                <div class="nav-list">
                    <a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('student.profile') }}" class="nav-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.88-2.18 4.88-4.88S14.7 2.25 12 2.25 7.12 4.43 7.12 7.12 9.3 12 12 12zm0 2.25c-3.26 0-9.75 1.64-9.75 4.88V21h19.5v-1.88c0-3.24-6.49-4.87-9.75-4.87z"/></svg>
                        <span>My Profile</span>
                    </a>
                </div>
            </div>

            <div class="nav-group">
                <span class="nav-label">Account</span>
                <div class="nav-list">
                    <a href="{{ route('student.account-status') }}" class="nav-link {{ request()->routeIs('student.account-status') ? 'active' : '' }}">
                        <svg viewBox="0 0 24 24"><path d="M12 1l7 3v6c0 5.05-3.41 9.78-7 11-3.59-1.22-7-5.95-7-11V4l7-3zm0 2.18L7 5.3v4.7c0 4.07 2.66 7.95 5 9.11 2.34-1.16 5-5.04 5-9.11V5.3l-5-2.12z"/></svg>
                        <span>Account Status</span>
                    </a>
                </div>
            </div>

            <div class="sidebar-footer">
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="logout-button">Logout</button>
                </form>
            </div>
        </div>
    </aside>

    <main class="student-main">
        <section class="main-hero">
            <div class="main-hero-copy">
                <header class="page-header">
                    <div class="page-heading">
                        <div class="eyebrow">@yield('eyebrow', 'Student Portal')</div>
                        <h1 class="page-title">@yield('page-title')</h1>
                        <p class="page-subtitle">@yield('page-subtitle')</p>
                    </div>
                </header>
            </div>

            <div class="topbar">
            <div class="topbar-actions">
                <div class="student-topbar-profile">
                    <button type="button" class="student-topbar-trigger" id="studentProfileToggle" aria-label="Profile menu" aria-expanded="false">
                        <div class="student-topbar-avatar">
                            @if(!empty($user?->profile_photo_path))
                                <img src="{{ asset($user->profile_photo_path) }}" alt="{{ $displayName }}">
                            @else
                                {{ $initials }}
                            @endif
                        </div>
                        <div class="student-topbar-text">
                            <div class="student-topbar-name">{{ $displayName }}</div>
                            <div class="student-topbar-role">Student account</div>
                        </div>
                        <svg class="student-topbar-chevron" viewBox="0 0 24 24" width="16" height="16"><path d="M7.41 8.59L12 13.17l4.59-4.58L18 10l-6 6-6-6z" fill="currentColor"/></svg>
                    </button>

                    {{-- Student profile dropdown panel --}}
                    <div class="student-profile-panel" id="studentProfilePanel" aria-hidden="true">
                        <div class="student-panel-header">
                            <div class="student-panel-avatar">
                                @if(!empty($user?->profile_photo_path))
                                    <img src="{{ asset($user->profile_photo_path) }}" alt="{{ $displayName }}">
                                @else
                                    {{ $initials }}
                                @endif
                            </div>
                            <div>
                                <div class="student-panel-name">{{ $displayName }}</div>
                                <div class="student-panel-role">Student account</div>
                                <div class="student-panel-id">ID: {{ $student->student_id ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="student-panel-section">
                            <div class="student-panel-label">Quick Access</div>
                            <div class="student-panel-links">
                                <a href="{{ route('student.dashboard') }}" class="student-panel-link">
                                    <span><svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg> Dashboard</span>
                                    <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5v10z"/></svg>
                                </a>
                                <a href="{{ route('student.profile') }}" class="student-panel-link">
                                    <span><svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.88-2.18 4.88-4.88S14.7 2.25 12 2.25 7.12 4.43 7.12 7.12 9.3 12 12 12zm0 2.25c-3.26 0-9.75 1.64-9.75 4.88V21h19.5v-1.88c0-3.24-6.49-4.87-9.75-4.87z"/></svg> My Profile</span>
                                    <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5v10z"/></svg>
                                </a>
                                <a href="{{ route('student.account-status') }}" class="student-panel-link">
                                    <span><svg viewBox="0 0 24 24"><path d="M12 1l7 3v6c0 5.05-3.41 9.78-7 11-3.59-1.22-7-5.95-7-11V4l7-3z"/></svg> Account Status</span>
                                    <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5v10z"/></svg>
                                </a>
                                <form method="POST" action="/logout">
                                    @csrf
                                    <button type="submit" class="student-panel-logout">
                                        <span><svg viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg> Logout</span>
                                        <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5v10z"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </section>

        <div class="page-toolbar">
            <div class="topbar-time">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.49 2 2 6.49 2 12s4.49 10 10 10 10-4.49 10-10S17.51 2 12 2zm4.35 14.35l-5.1-3.1V7h1.5v5.4l4.38 2.66-.78 1.29z"/></svg>
                <div class="topbar-time-copy">
                    <span class="topbar-time-label">Philippine Time</span>
                    <span class="topbar-time-value" id="studentTimeValue">--:--:--</span>
                    <span class="topbar-time-date" id="studentTimeDate">Loading current date...</span>
                </div>
            </div>

            <div class="page-toolbar-actions">
                @yield('topbar-actions')
                @yield('page-actions')
            </div>
        </div>

        <div class="page-stack">
            @yield('content')
        </div>
    </main>

<script>
// ── Clock ──
(() => {
    const timeValue = document.getElementById('studentTimeValue');
    const timeDate = document.getElementById('studentTimeDate');
    if (!timeValue || !timeDate) return;

    const timeFormatter = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila', hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true,
    });
    const dateFormatter = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila', weekday: 'long', month: 'long', day: 'numeric', year: 'numeric',
    });
    const updateClock = () => {
        const now = new Date();
        timeValue.textContent = timeFormatter.format(now);
        timeDate.textContent = dateFormatter.format(now) + ' (GMT+8)';
    };
    updateClock();
    setInterval(updateClock, 1000);
})();

// ── Student profile dropdown ──
(() => {
    const toggle = document.getElementById('studentProfileToggle');
    const panel = document.getElementById('studentProfilePanel');
    if (!toggle || !panel) return;

    const open = () => {
        panel.classList.add('open');
        panel.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');
    };
    const close = () => {
        panel.classList.remove('open');
        panel.setAttribute('aria-hidden', 'true');
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        panel.classList.contains('open') ? close() : open();
    });
    panel.addEventListener('click', (e) => e.stopPropagation());
    document.addEventListener('click', close);
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
})();
</script>

{{-- ═══════════════════════════════════════════════════════════
     FLOATING MESSAGING WIDGET (Student)
     ═══════════════════════════════════════════════════════════ --}}
<style>
    .msg-fab{position:fixed;bottom:24px;right:24px;z-index:9000;width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#2f6df6,#5e3ff5);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 20px rgba(47,109,246,.35);transition:transform .2s,box-shadow .2s}
    .msg-fab:hover{transform:scale(1.08);box-shadow:0 6px 28px rgba(47,109,246,.45)}
    .msg-fab svg{width:24px;height:24px;fill:#fff}
    .msg-fab-badge{position:absolute;top:-2px;right:-2px;min-width:18px;height:18px;border-radius:9px;background:#ef4444;color:#fff;font-size:10px;font-weight:800;display:flex;align-items:center;justify-content:center;padding:0 5px;font-family:'Outfit',sans-serif;border:2px solid #fff;display:none}
    .msg-fab-badge.show{display:flex}

    .msg-panel{position:fixed;bottom:86px;right:24px;z-index:9001;width:380px;height:500px;background:#fff;border-radius:18px;box-shadow:0 12px 48px rgba(0,0,0,.18);display:flex;flex-direction:column;overflow:hidden;opacity:0;transform:translateY(16px) scale(.96);pointer-events:none;transition:opacity .25s,transform .25s}
    .msg-panel.open{opacity:1;transform:translateY(0) scale(1);pointer-events:all}

    .msg-header{background:linear-gradient(135deg,#0f172a,#1e293b);padding:14px 16px;display:flex;align-items:center;justify-content:space-between}
    .msg-header-title{color:#fff;font-size:14px;font-weight:700;font-family:'Outfit',sans-serif}
    .msg-header-close{background:none;border:none;cursor:pointer;color:rgba(255,255,255,.6);transition:color .15s}
    .msg-header-close:hover{color:#fff}
    .msg-header-close svg{width:18px;height:18px;fill:currentColor}

    .msg-tabs{display:flex;border-bottom:1px solid #e5e7eb;background:#f8fafc}
    .msg-tab{flex:1;padding:10px;text-align:center;font-size:12px;font-weight:700;font-family:'Outfit',sans-serif;color:#64748b;cursor:pointer;border:none;background:none;border-bottom:2px solid transparent;transition:all .15s;text-transform:uppercase;letter-spacing:.5px}
    .msg-tab.active{color:#2f6df6;border-bottom-color:#2f6df6;background:#fff}
    .msg-tab .tab-badge{display:inline-flex;align-items:center;justify-content:center;min-width:16px;height:16px;border-radius:8px;background:#ef4444;color:#fff;font-size:9px;font-weight:800;margin-left:5px;padding:0 4px}

    .msg-body{flex:1;overflow-y:auto;display:flex;flex-direction:column}
    .msg-body::-webkit-scrollbar{width:4px}
    .msg-body::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:4px}

    /* Announcements read-only */
    .ann-list{padding:8px}
    .ann-item{padding:10px 12px;border-radius:12px;border:1px solid #e5e7eb;margin-bottom:6px;transition:background .15s}
    .ann-item:hover{background:#f8fafc}
    .ann-item-title{font-size:12px;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:6px}
    .ann-item-title .ann-priority{display:inline-block;padding:2px 6px;border-radius:4px;font-size:9px;font-weight:800;text-transform:uppercase}
    .ann-priority.important{background:#fef2f2;color:#dc2626}
    .ann-priority.normal{background:#f0f9ff;color:#0284c7}
    .ann-item-msg{font-size:11.5px;color:#475569;margin-top:4px;line-height:1.4}
    .ann-item-meta{font-size:10px;color:#94a3b8;margin-top:4px}

    /* Conversations */
    .conv-list{padding:6px}
    .conv-item{display:flex;align-items:center;gap:10px;padding:10px;border-radius:12px;cursor:pointer;transition:background .15s;border:1px solid transparent}
    .conv-item:hover{background:#f1f5f9;border-color:#e2e8f0}
    .conv-avatar{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#5c7cff,#7d4eff);color:#fff;font-size:11px;font-weight:800;font-family:'Outfit',sans-serif;flex-shrink:0;overflow:hidden}
    .conv-avatar img{width:100%;height:100%;object-fit:cover}
    .conv-info{flex:1;min-width:0}
    .conv-name{font-size:12.5px;font-weight:700;color:#0f172a}
    .conv-last{font-size:11px;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;margin-top:1px}
    .conv-meta{display:flex;flex-direction:column;align-items:flex-end;gap:4px;flex-shrink:0}
    .conv-time{font-size:10px;color:#94a3b8}
    .conv-unread{min-width:18px;height:18px;border-radius:9px;background:#2f6df6;color:#fff;font-size:9px;font-weight:800;display:flex;align-items:center;justify-content:center;padding:0 5px}

    /* Chat thread */
    .chat-header{display:flex;align-items:center;gap:10px;padding:10px 14px;border-bottom:1px solid #e5e7eb;background:#f8fafc}
    .chat-back{background:none;border:none;cursor:pointer;color:#64748b;transition:color .15s;padding:2px}
    .chat-back:hover{color:#0f172a}
    .chat-back svg{width:18px;height:18px;fill:currentColor}
    .chat-user-name{font-size:13px;font-weight:700;color:#0f172a;font-family:'Outfit',sans-serif}
    .chat-user-role{font-size:10px;color:#94a3b8}

    .chat-messages{flex:1;overflow-y:auto;padding:12px;display:flex;flex-direction:column;gap:6px}
    .chat-messages::-webkit-scrollbar{width:4px}
    .chat-messages::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:4px}
    .chat-bubble{max-width:80%;padding:8px 12px;border-radius:14px;font-size:12px;line-height:1.45;word-wrap:break-word}
    .chat-bubble.mine{align-self:flex-end;background:linear-gradient(135deg,#2f6df6,#5e3ff5);color:#fff;border-bottom-right-radius:4px}
    .chat-bubble.theirs{align-self:flex-start;background:#f1f5f9;color:#0f172a;border-bottom-left-radius:4px}
    .chat-bubble-time{font-size:9px;opacity:.6;margin-top:2px}

    .chat-input-area{display:flex;align-items:center;gap:8px;padding:10px 12px;border-top:1px solid #e5e7eb;background:#f8fafc}
    .chat-input{flex:1;padding:8px 12px;border:1px solid #e2e8f0;border-radius:20px;font-size:12px;font-family:inherit;outline:none;transition:border-color .15s}
    .chat-input:focus{border-color:#2f6df6}
    .chat-send{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#2f6df6,#5e3ff5);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:transform .15s;flex-shrink:0}
    .chat-send:hover{transform:scale(1.08)}
    .chat-send svg{width:16px;height:16px;fill:#fff}

    .msg-empty{display:flex;flex-direction:column;align-items:center;justify-content:center;height:100%;color:#94a3b8;font-size:12px;gap:8px;padding:24px}
    .msg-empty svg{width:36px;height:36px;fill:#cbd5e1}
</style>

{{-- FAB Button --}}
<button class="msg-fab" id="msgFab" aria-label="Messages">
    <svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm0 14H5.17L4 17.17V4h16v12z"/><path d="M7 9h10v2H7zm0-3h10v2H7zm0 6h7v2H7z"/></svg>
    <span class="msg-fab-badge" id="msgFabBadge">0</span>
</button>

{{-- Panel --}}
<div class="msg-panel" id="msgPanel">
    <div class="msg-header">
        <span class="msg-header-title">💬 Messages & Announcements</span>
        <button class="msg-header-close" id="msgPanelClose"><svg viewBox="0 0 24 24"><path d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/></svg></button>
    </div>
    <div class="msg-tabs">
        <button class="msg-tab active" data-tab="announcements">📢 Announcements</button>
        <button class="msg-tab" data-tab="messages">💬 Messages <span class="tab-badge" id="dmBadge" style="display:none">0</span></button>
    </div>
    <div class="msg-body" id="msgBody"></div>
</div>

<script>
(function(){
    const fab = document.getElementById('msgFab');
    const msgPanel = document.getElementById('msgPanel');
    const closeBtn = document.getElementById('msgPanelClose');
    const body = document.getElementById('msgBody');
    const fabBadge = document.getElementById('msgFabBadge');
    const dmBadge = document.getElementById('dmBadge');
    const tabs = document.querySelectorAll('.msg-tab');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    let currentTab = 'announcements';
    let currentChatUserId = null;
    let pollInterval = null;
    let newAnnouncementCount = 0;
    let unreadMsgCount = 0;

    fab.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = msgPanel.classList.toggle('open');
        if (isOpen) { loadTab(currentTab); startPolling(); }
        else stopPolling();
    });
    closeBtn.addEventListener('click', () => { msgPanel.classList.remove('open'); stopPolling(); });

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentTab = tab.dataset.tab;
            currentChatUserId = null;
            loadTab(currentTab);
        });
    });

    function loadTab(tab) {
        if (tab === 'announcements') loadAnnouncements();
        else loadConversations();
    }

    // ── ANNOUNCEMENTS (read-only) ──
    async function loadAnnouncements() {
        body.innerHTML = '<div class="msg-empty">Loading...</div>';
        try {
            const res = await fetch('/api/announcements');
            const data = await res.json();
            if (data.length === 0) {
                body.innerHTML = '<div class="msg-empty"><svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>No announcements yet</div>';
                return;
            }
            // Mark as seen — store latest ID in localStorage
            localStorage.setItem('lastSeenAnnId', data[0].id);
            newAnnouncementCount = 0;
            updateBadges();

            let html = '<div class="ann-list">';
            data.forEach(a => {
                html += `<div class="ann-item">
                    <div class="ann-item-title">${esc(a.title)} <span class="ann-priority ${a.priority}">${a.priority}</span></div>
                    <div class="ann-item-msg">${esc(a.message)}</div>
                    <div class="ann-item-meta">${a.creator} · ${a.created_at}</div>
                </div>`;
            });
            html += '</div>';
            body.innerHTML = html;
        } catch(e) { body.innerHTML = '<div class="msg-empty">Failed to load</div>'; }
    }

    // ── CONVERSATIONS ──
    async function loadConversations() {
        body.innerHTML = '<div class="msg-empty">Loading...</div>';
        try {
            const res = await fetch('/api/messages/conversations');
            const data = await res.json();
            if (data.length === 0) {
                body.innerHTML = '<div class="msg-empty"><svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>No conversations yet.<br>Your admin will reach out!</div>';
                return;
            }
            let html = '<div class="conv-list">';
            data.forEach(c => {
                const avatar = c.photo ? `<img src="${c.photo}" alt="${esc(c.name)}">` : esc(c.initials);
                const unread = c.unread > 0 ? `<span class="conv-unread">${c.unread}</span>` : '';
                html += `<div class="conv-item" onclick="window._openStudentChat(${c.user_id}, '${esc(c.name)}', '${c.role}', '${c.photo||''}', '${esc(c.initials)}')">
                    <div class="conv-avatar">${avatar}</div>
                    <div class="conv-info">
                        <div class="conv-name">${esc(c.name)}</div>
                        <div class="conv-last">${c.last_msg ? esc(c.last_msg) : 'Start a conversation...'}</div>
                    </div>
                    <div class="conv-meta">
                        ${c.last_time ? `<span class="conv-time">${c.last_time}</span>` : ''}
                        ${unread}
                    </div>
                </div>`;
            });
            html += '</div>';
            body.innerHTML = html;
        } catch(e) { body.innerHTML = '<div class="msg-empty">Failed to load</div>'; }
    }

    // ── CHAT THREAD ──
    window._openStudentChat = async function(userId, name, role, photo, initials) {
        currentChatUserId = userId;
        const avatarHtml = photo
            ? `<div class="conv-avatar"><img src="${photo}" alt="${esc(name)}"></div>`
            : `<div class="conv-avatar">${esc(initials)}</div>`;

        body.innerHTML = `
            <div class="chat-header">
                <button class="chat-back" onclick="window._backToStudentConvos()"><svg viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg></button>
                ${avatarHtml}
                <div><div class="chat-user-name">${esc(name)}</div><div class="chat-user-role">${role}</div></div>
            </div>
            <div class="chat-messages" id="chatMessages"><div class="msg-empty">Loading...</div></div>
            <div class="chat-input-area">
                <input class="chat-input" id="chatInput" placeholder="Type a message..." maxlength="1000">
                <button class="chat-send" onclick="window._sendStudentMsg(${userId})"><svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg></button>
            </div>`;

        try {
            const res = await fetch(`/api/messages/${userId}`);
            const msgs = await res.json();
            const container = document.getElementById('chatMessages');
            if (msgs.length === 0) {
                container.innerHTML = '<div class="msg-empty" style="height:100%"><svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>No messages yet.<br>Say hello!</div>';
            } else {
                container.innerHTML = msgs.map(m =>
                    `<div class="chat-bubble ${m.is_mine ? 'mine' : 'theirs'}">${esc(m.message)}<div class="chat-bubble-time">${m.time}</div></div>`
                ).join('');
                container.scrollTop = container.scrollHeight;
            }
            // Refresh badge — messages are now marked as read on server
            fetchUnread();
        } catch(e) {}

        document.getElementById('chatInput')?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); window._sendStudentMsg(userId); }
        });
        document.getElementById('chatInput')?.focus();
    };

    window._backToStudentConvos = function() { currentChatUserId = null; loadConversations(); };

    window._sendStudentMsg = async function(userId) {
        const input = document.getElementById('chatInput');
        const text = input?.value?.trim();
        if (!text) return;
        input.value = '';
        const container = document.getElementById('chatMessages');
        const emptyMsg = container.querySelector('.msg-empty');
        if (emptyMsg) emptyMsg.remove();
        const now = new Date();
        const timeStr = now.toLocaleTimeString([], {hour:'numeric',minute:'2-digit'});
        container.insertAdjacentHTML('beforeend',
            `<div class="chat-bubble mine">${esc(text)}<div class="chat-bubble-time">${timeStr}</div></div>`
        );
        container.scrollTop = container.scrollHeight;
        await fetch('/api/messages', {
            method:'POST',
            headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrfToken},
            body: JSON.stringify({receiver_id: userId, message: text})
        });
    };

    // ── Badge logic ──
    function updateBadges() {
        const total = unreadMsgCount + newAnnouncementCount;
        fabBadge.textContent = total;
        fabBadge.classList.toggle('show', total > 0);
        // Messages tab badge
        dmBadge.textContent = unreadMsgCount;
        dmBadge.style.display = unreadMsgCount > 0 ? 'inline-flex' : 'none';
        // Announcements tab badge
        const annTab = document.querySelector('.msg-tab[data-tab="announcements"]');
        if (annTab) {
            let annBadgeEl = annTab.querySelector('.tab-badge');
            if (newAnnouncementCount > 0) {
                if (!annBadgeEl) {
                    annBadgeEl = document.createElement('span');
                    annBadgeEl.className = 'tab-badge';
                    annTab.appendChild(annBadgeEl);
                }
                annBadgeEl.textContent = newAnnouncementCount;
                annBadgeEl.style.display = 'inline-flex';
            } else if (annBadgeEl) {
                annBadgeEl.style.display = 'none';
            }
        }
    }

    async function fetchUnread() {
        try {
            // Get unread message count
            const res = await fetch('/api/messages/unread-count');
            const d = await res.json();
            unreadMsgCount = d.messages;

            // Get new announcements count (compare with localStorage)
            const lastSeenId = parseInt(localStorage.getItem('lastSeenAnnId') || '0');
            const annRes = await fetch('/api/announcements');
            const annData = await annRes.json();
            newAnnouncementCount = annData.filter(a => a.id > lastSeenId).length;

            updateBadges();
        } catch(e) {}
    }

    function startPolling() { fetchUnread(); pollInterval = setInterval(fetchUnread, 15000); }
    function stopPolling() { clearInterval(pollInterval); }

    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && msgPanel.classList.contains('open')) { msgPanel.classList.remove('open'); stopPolling(); } });
    document.addEventListener('click', (e) => {
        const path = e.composedPath();
        if (msgPanel.classList.contains('open') && !path.includes(msgPanel) && !path.includes(fab)) {
            msgPanel.classList.remove('open');
            stopPolling();
        }
    });

    function esc(s) { const d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; }

    fetchUnread();
    setInterval(fetchUnread, 30000);
})();
</script>


@stack('page-scripts')
<script>
// Force reload when loaded from browser back-forward cache (bfcache)
window.addEventListener('pageshow', function(e) {
    if (e.persisted) { window.location.reload(); }
});
</script>
</body>
</html>
