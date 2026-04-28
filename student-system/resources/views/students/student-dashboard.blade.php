<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Student Information System</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --blue-900: #143b78;
            --blue-700: #2152a3;
            --blue-500: #3f6af4;
            --blue-400: #6385ff;
            --blue-100: #dbe7ff;
            --blue-50: #eff4ff;
            --green-700: #1f7a46;
            --green-100: #dcfce7;
            --orange-700: #b45309;
            --purple-700: #7c3aed;
            --gray-900: #1f2937;
            --gray-700: #475569;
            --gray-500: #94a3b8;
            --gray-300: #cbd5e1;
            --gray-200: #e2e8f0;
            --gray-100: #f1f5f9;
            --white: #ffffff;
            --sidebar-width: 250px;
            --content-gutter: 38px;
            --shadow-sm: 0 6px 16px rgba(20, 59, 120, 0.08);
            --shadow-md: 0 14px 36px rgba(20, 59, 120, 0.10);
            --shadow-lg: 0 28px 70px rgba(20, 59, 120, 0.14);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            font-family: 'DM Sans', sans-serif;
            background:
                radial-gradient(circle at top left, rgba(63, 106, 244, 0.10), transparent 34%),
                radial-gradient(circle at top right, rgba(34, 197, 94, 0.10), transparent 24%),
                linear-gradient(180deg, #d8e5f8 0%, #e7effa 45%, #eef4fb 100%);
            color: var(--gray-900);
            display: flex;
        }

        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 20;
            display: flex;
            flex-direction: column;
            padding: 20px 14px;
        }

        .sidebar-inner {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: rgba(255, 255, 255, .88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, .82);
            box-shadow: 0 10px 50px rgba(15, 47, 94, .12), 0 2px 6px rgba(15, 47, 94, .05);
            padding: 24px 14px 18px;
            overflow: hidden;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            padding: 0 6px;
            margin-bottom: 36px;
        }

        .sidebar-brand-icon {
            width: 38px;
            height: 38px;
            background: var(--blue-500);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(37, 99, 235, .35);
        }

        .sidebar-brand-icon svg {
            width: 20px;
            height: 20px;
            fill: #fff;
        }

        .sidebar-brand-text {
            font-family: 'Sora', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--blue-900);
            letter-spacing: -.02em;
        }

        .sidebar-brand-text span {
            color: var(--blue-500);
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .sidebar-nav-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--gray-500);
            padding: 18px 14px 8px;
        }

        .sidebar-nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            color: var(--gray-700);
            transition: all .18s ease;
        }

        .sidebar-nav-item svg {
            width: 20px;
            height: 20px;
            fill: var(--gray-500);
            flex-shrink: 0;
            transition: fill .18s ease;
        }

        .sidebar-nav-item:hover {
            background: var(--blue-50);
            color: var(--blue-500);
        }

        .sidebar-nav-item:hover svg {
            fill: var(--blue-500);
        }

        .sidebar-nav-item.active {
            background: var(--blue-500);
            color: #fff;
            box-shadow: 0 4px 14px rgba(37, 99, 235, .30);
        }

        .sidebar-nav-item.active svg {
            fill: #fff;
        }

        .sidebar-profile-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin: 16px 6px 0;
            padding: 13px 16px;
            background: var(--blue-500);
            color: #fff;
            border-radius: 12px;
            text-decoration: none;
            font-size: 15px;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(37, 99, 235, .30);
            transition: .18s ease;
        }

        .sidebar-profile-btn svg {
            width: 18px;
            height: 18px;
            fill: #fff;
        }

        .sidebar-profile-btn:hover {
            background: var(--blue-700);
            transform: translateY(-1px);
        }

        .sidebar-student-card {
            margin-top: 18px;
            padding: 16px 14px;
            border-top: 1px solid var(--gray-100);
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .sidebar-student-meta {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-avatar {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-family: 'Sora', sans-serif;
            font-weight: 700;
            font-size: 15px;
            flex-shrink: 0;
        }

        .sidebar-student-name {
            font-size: 15px;
            font-weight: 700;
            color: var(--gray-900);
        }

        .sidebar-student-role {
            font-size: 13px;
            color: var(--gray-500);
        }

        .sidebar-logout {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 0 14px;
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            background: var(--white);
            color: var(--gray-700);
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: .18s ease;
        }

        .sidebar-logout svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }

        .sidebar-logout:hover {
            border-color: #fecaca;
            background: #fff5f5;
            color: #dc2626;
        }

        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            min-height: calc(100vh - 40px);
            background: var(--white);
            margin-top: 20px;
            margin-right: 14px;
            margin-bottom: 20px;
            border-radius: 28px;
            box-shadow: -6px 0 30px rgba(15, 47, 94, .06);
            position: relative;
            overflow: hidden;
        }

        .content-topbar {
            position: absolute;
            top: 24px;
            right: var(--content-gutter);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 5;
        }

        .time-pill,
        .logout-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            min-height: 46px;
            padding: 0 16px;
            border-radius: 14px;
            border: 1px solid var(--gray-200);
            background: var(--white);
            box-shadow: var(--shadow-sm);
        }

        .time-pill svg,
        .logout-pill svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
            flex-shrink: 0;
        }

        .time-pill-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--blue-500);
            text-transform: uppercase;
            letter-spacing: .12em;
        }

        .time-pill-value {
            font-family: 'Sora', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: var(--blue-900);
        }

        .time-pill-date {
            font-size: 12px;
            color: var(--gray-500);
        }

        .logout-pill {
            color: var(--gray-700);
            font-family: inherit;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .18s ease;
        }

        .logout-pill:hover {
            border-color: #fecaca;
            background: #fff5f5;
            color: #dc2626;
        }

        .page {
            padding: 96px var(--content-gutter) 34px;
        }

        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 26px;
            margin-bottom: 24px;
        }

        .page-eyebrow {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: var(--blue-500);
            margin-bottom: 10px;
        }

        .page-title {
            font-family: 'Sora', sans-serif;
            font-size: 42px;
            font-weight: 800;
            line-height: 1.02;
            letter-spacing: -.04em;
            color: var(--blue-900);
            margin-bottom: 12px;
        }

        .page-subtitle {
            max-width: 760px;
            font-size: 18px;
            line-height: 1.6;
            color: #90a6c8;
        }

        .header-chip-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 10px;
            padding-right: 210px;
        }

        .header-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 14px;
            background: var(--white);
            border: 1px solid var(--gray-200);
            color: var(--gray-700);
            font-size: 14px;
            font-weight: 700;
            box-shadow: var(--shadow-sm);
        }

        .header-chip svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
        }

        .header-chip.primary {
            color: var(--blue-700);
            background: var(--blue-50);
            border-color: #d6e4ff;
        }

        .header-chip.success {
            color: var(--green-700);
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 20px;
        }

        .stat-card,
        .card {
            background: var(--white);
            border: 1px solid #e8edf6;
            box-shadow: var(--shadow-md);
        }

        .stat-card {
            position: relative;
            min-height: 126px;
            padding: 18px;
            border-radius: 18px;
            overflow: hidden;
        }

        .stat-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--blue-500);
        }

        .stat-card.green::before { background: #22c55e; }
        .stat-card.orange::before { background: #f59e0b; }
        .stat-card.purple::before { background: #8b5cf6; }

        .stat-label {
            font-size: 12px;
            font-weight: 700;
            color: #9aaaca;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 10px;
        }

        .stat-value {
            font-family: 'Sora', sans-serif;
            font-size: 22px;
            font-weight: 800;
            color: var(--blue-900);
            letter-spacing: -.03em;
            margin-bottom: 8px;
        }

        .stat-note {
            font-size: 12px;
            line-height: 1.55;
            color: var(--gray-500);
        }

        .grid-2,
        .lower-grid {
            display: grid;
            gap: 18px;
        }

        .grid-2 {
            grid-template-columns: minmax(0, 1.18fr) minmax(340px, .82fr);
            margin-bottom: 18px;
        }

        .lower-grid {
            grid-template-columns: minmax(0, 1.1fr) minmax(320px, .9fr);
        }

        .card {
            border-radius: 22px;
            overflow: hidden;
        }

        .hero-card {
            position: relative;
            padding: 28px;
            background: linear-gradient(135deg, rgba(63, 106, 244, .07), rgba(139, 92, 246, .06)), var(--white);
        }

        .hero-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3f6af4, #5b7cfa, #8b5cf6);
        }

        .hero-layout {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .hero-avatar {
            width: 74px;
            height: 74px;
            border-radius: 22px;
            background: linear-gradient(135deg, #3f6af4 0%, #7c3aed 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Sora', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: #fff;
            box-shadow: 0 14px 26px rgba(63, 106, 244, .25);
            flex-shrink: 0;
        }

        .hero-title {
            font-family: 'Sora', sans-serif;
            font-size: 30px;
            font-weight: 800;
            color: var(--blue-900);
            letter-spacing: -.04em;
            margin-bottom: 8px;
        }

        .hero-subtitle {
            font-size: 16px;
            line-height: 1.6;
            color: #8fa2c2;
            margin-bottom: 14px;
        }

        .hero-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 14px;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        .pill.student {
            background: var(--blue-50);
            color: var(--blue-500);
        }

        .pill.verified {
            background: #ecfdf3;
            color: var(--green-700);
        }

        .hero-note {
            font-size: 14px;
            line-height: 1.7;
            color: var(--gray-700);
        }

        .panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 20px 22px;
            border-bottom: 1px solid var(--gray-100);
        }

        .panel-title {
            font-family: 'Sora', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: var(--blue-900);
        }

        .panel-subtitle {
            margin-top: 4px;
            font-size: 14px;
            color: var(--gray-500);
        }

        .panel-body {
            padding: 20px 22px 22px;
        }

        .status-list,
        .overview-list {
            display: grid;
            gap: 14px;
        }

        .status-item,
        .overview-item {
            padding: 16px 18px;
            border-radius: 16px;
            border: 1px solid var(--gray-100);
            background: #fafcff;
        }

        .status-item-label {
            font-size: 12px;
            font-weight: 700;
            color: #9aaaca;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 8px;
        }

        .status-item-value {
            font-family: 'Sora', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--blue-900);
            letter-spacing: -.03em;
        }

        .status-item-text,
        .overview-item-text {
            margin-top: 6px;
            font-size: 14px;
            line-height: 1.55;
            color: var(--gray-500);
        }

        .status-item.success .status-item-value {
            color: var(--green-700);
        }

        .status-item.purple .status-item-value {
            color: var(--purple-700);
        }

        .overview-item-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--blue-900);
        }

        .overview-item-text strong {
            color: var(--blue-900);
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table tr + tr {
            border-top: 1px solid var(--gray-100);
        }

        .info-table th,
        .info-table td {
            padding: 15px 0;
            text-align: left;
            vertical-align: middle;
        }

        .info-table th {
            width: 170px;
            font-size: 14px;
            font-weight: 700;
            color: #8fa2c2;
        }

        .info-table td {
            font-size: 15px;
            font-weight: 700;
            color: var(--gray-900);
        }

        .info-badge {
            display: inline-flex;
            align-items: center;
            padding: 7px 12px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            background: var(--blue-100);
            color: var(--blue-700);
        }

        @media (max-width: 1180px) {
            .stats-row,
            .grid-2,
            .lower-grid {
                grid-template-columns: 1fr 1fr;
            }

            .grid-2 .hero-card,
            .lower-grid .card:first-child {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 960px) {
            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
                padding: 16px;
            }

            .main-content {
                margin: 0 16px 16px;
                min-height: auto;
            }

            body {
                display: block;
            }

            .page {
                padding: 92px 22px 26px;
            }

            .page-header {
                flex-direction: column;
            }

            .content-topbar {
                position: static;
                padding: 22px 22px 0;
                justify-content: flex-start;
                flex-wrap: wrap;
            }

            .header-chip-row {
                padding-right: 0;
                justify-content: flex-start;
            }

            .stats-row,
            .grid-2,
            .lower-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 580px) {
            .hero-layout {
                flex-direction: column;
                align-items: flex-start;
            }

            .page-title {
                font-size: 34px;
            }

            .page-subtitle {
                font-size: 16px;
            }

            .info-table th,
            .info-table td {
                display: block;
                width: 100%;
                padding: 10px 0;
            }

            .info-table td {
                padding-top: 0;
            }
        }
    </style>
</head>
<body>
@php
    $fullName = trim(($student->first_name ?? '') . ' ' . ($student->last_name ?? ''));
    $initials = strtoupper(substr($student->first_name ?? 'S', 0, 1) . substr($student->last_name ?? 'T', 0, 1));
@endphp

<aside class="sidebar">
    <div class="sidebar-inner">
        <a href="/student/dashboard" class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
            </div>
            <span class="sidebar-brand-text">Student<span>IS</span></span>
        </a>

        <nav class="sidebar-nav">
            <span class="sidebar-nav-label">Main</span>

            <a href="/student/dashboard" class="sidebar-nav-item active">
                <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                <span>Overview</span>
            </a>

            <a href="#my-profile" class="sidebar-nav-item">
                <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.88-2.18 4.88-4.88S14.7 2.25 12 2.25 7.12 4.43 7.12 7.12 9.3 12 12 12zm0 2.25c-3.26 0-9.75 1.64-9.75 4.88V21h19.5v-1.88c0-3.24-6.49-4.87-9.75-4.87z"/></svg>
                <span>My Profile</span>
            </a>

            <span class="sidebar-nav-label">Account</span>

            <a href="#account-status" class="sidebar-nav-item">
                <svg viewBox="0 0 24 24"><path d="M12 1l7 3v6c0 5.05-3.41 9.78-7 11-3.59-1.22-7-5.95-7-11V4l7-3zm0 2.18L7 5.3v4.7c0 4.07 2.66 7.95 5 9.11 2.34-1.16 5-5.04 5-9.11V5.3l-5-2.12z"/></svg>
                <span>Account Status</span>
            </a>
        </nav>

        <a href="#my-profile" class="sidebar-profile-btn">
            <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.88-2.18 4.88-4.88S14.7 2.25 12 2.25 7.12 4.43 7.12 7.12 9.3 12 12 12zm0 2.25c-3.26 0-9.75 1.64-9.75 4.88V21h19.5v-1.88c0-3.24-6.49-4.87-9.75-4.87z"/></svg>
            My Profile
        </a>

        <div class="sidebar-student-card">
            <div class="sidebar-student-meta">
                <div class="sidebar-avatar">{{ $initials }}</div>
                <div>
                    <div class="sidebar-student-name">{{ $fullName !== '' ? $fullName : 'Student' }}</div>
                    <div class="sidebar-student-role">Student</div>
                </div>
            </div>

            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="sidebar-logout">
                    <svg viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </div>
</aside>

<main class="main-content">
    <div class="content-topbar">
        <div class="time-pill">
            <svg viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zm.01 18c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67V7z"/></svg>
            <div>
                <div class="time-pill-label">Philippine Time</div>
                <div class="time-pill-value" id="timeValue">--:--:--</div>
                <div class="time-pill-date" id="timeDate">Loading...</div>
            </div>
        </div>

        <form method="POST" action="/logout">
            @csrf
            <button type="submit" class="logout-pill">
                <svg viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                Logout
            </button>
        </form>
    </div>

    <div class="page">
        <div class="page-header">
            <div>
                <div class="page-eyebrow">Student Overview</div>
                <h1 class="page-title">Welcome, {{ $student->first_name ?? 'Student' }}</h1>
                <p class="page-subtitle">Your dashboard now follows the same cleaner overview style as the admin panel, while staying fully view-only for student access.</p>
            </div>

            <div class="header-chip-row">
                <div class="header-chip primary">
                    <svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 4.88-2.18 4.88-4.88S14.7 2.25 12 2.25 7.12 4.43 7.12 7.12 9.3 12 12 12zm0 2.25c-3.26 0-9.75 1.64-9.75 4.88V21h19.5v-1.88c0-3.24-6.49-4.87-9.75-4.87z"/></svg>
                    Student Access
                </div>
                <div class="header-chip success">
                    <svg viewBox="0 0 24 24"><path d="M12 2l7 3v6c0 5.05-3.41 9.78-7 11-3.59-1.22-7-5.95-7-11V5l7-3zm-1 13.17l5.59-5.58L18 11l-7 7-3-3 1.41-1.41L11 15.17z"/></svg>
                    Verified Profile
                </div>
            </div>
        </div>

        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-label">Student ID</div>
                <div class="stat-value">{{ $student->student_id ?? '-' }}</div>
                <div class="stat-note">Use this as your account username.</div>
            </div>
            <div class="stat-card green">
                <div class="stat-label">Course</div>
                <div class="stat-value">{{ $student->course ?? '-' }}</div>
                <div class="stat-note">Your currently assigned academic program.</div>
            </div>
            <div class="stat-card orange">
                <div class="stat-label">Age</div>
                <div class="stat-value">{{ $student->age ?? '-' }}</div>
                <div class="stat-note">Student profile age on record.</div>
            </div>
            <div class="stat-card purple">
                <div class="stat-label">Member Since</div>
                <div class="stat-value">{{ $student->created_at ? $student->created_at->format('M d, Y') : '-' }}</div>
                <div class="stat-note">Date your student record was created.</div>
            </div>
        </div>

        <div class="grid-2">
            <section class="card hero-card">
                <div class="hero-layout">
                    <div class="hero-avatar">{{ $initials }}</div>
                    <div>
                        <div class="hero-title">{{ $fullName !== '' ? $fullName : 'Student Profile' }}</div>
                        <div class="hero-subtitle">Here is a clean summary of your identity, enrollment details, and account access inside the Student Information System.</div>
                        <div class="hero-badges">
                            <span class="pill student">Student</span>
                            <span class="pill verified">Account Verified</span>
                        </div>
                        <div class="hero-note">This page is read-only. You can review your information here, but only the admin can update student records or manage enrollment details.</div>
                    </div>
                </div>
            </section>

            <section class="card" id="account-status">
                <div class="panel-header">
                    <div>
                        <div class="panel-title">Account Status</div>
                        <div class="panel-subtitle">Your access and registration details</div>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="status-list">
                        <div class="status-item success">
                            <div class="status-item-label">Login Status</div>
                            <div class="status-item-value">Active</div>
                            <div class="status-item-text">You are currently authenticated as a student account.</div>
                        </div>
                        <div class="status-item">
                            <div class="status-item-label">Username</div>
                            <div class="status-item-value">{{ $user->username }}</div>
                            <div class="status-item-text">Your student ID is also your login username.</div>
                        </div>
                        <div class="status-item purple">
                            <div class="status-item-label">Role</div>
                            <div class="status-item-value">{{ ucfirst($user->role) }}</div>
                            <div class="status-item-text">Student accounts can only view their own dashboard information.</div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <div class="lower-grid">
            <section class="card" id="my-profile">
                <div class="panel-header">
                    <div>
                        <div class="panel-title">Personal Information</div>
                        <div class="panel-subtitle">Official details stored in the system</div>
                    </div>
                    <span class="header-chip success" style="box-shadow:none;">Verified</span>
                </div>
                <div class="panel-body">
                    <table class="info-table">
                        <tr>
                            <th>Student ID</th>
                            <td>{{ $student->student_id ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>First Name</th>
                            <td>{{ $student->first_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Last Name</th>
                            <td>{{ $student->last_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Full Name</th>
                            <td>{{ $fullName !== '' ? $fullName : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Age</th>
                            <td>{{ $student->age ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Course</th>
                            <td><span class="info-badge">{{ $student->course ?? '-' }}</span></td>
                        </tr>
                        <tr>
                            <th>Date Enrolled</th>
                            <td>{{ $student->created_at ? $student->created_at->format('F d, Y') : '-' }}</td>
                        </tr>
                    </table>
                </div>
            </section>

            <section class="card">
                <div class="panel-header">
                    <div>
                        <div class="panel-title">Student Overview</div>
                        <div class="panel-subtitle">Quick reminders about your account</div>
                    </div>
                </div>
                <div class="panel-body">
                    <div class="overview-list">
                        <div class="overview-item">
                            <div class="overview-item-title">View-Only Access</div>
                            <div class="overview-item-text">Your account can review personal information and enrollment details, but cannot add, edit, or delete any record in the system.</div>
                        </div>
                        <div class="overview-item">
                            <div class="overview-item-title">Use Your Student ID</div>
                            <div class="overview-item-text">Your Student ID is the official username for logging in, so keep it available whenever you access the portal.</div>
                        </div>
                        <div class="overview-item">
                            <div class="overview-item-title">Need Changes?</div>
                            <div class="overview-item-text">If any detail here is incorrect, contact the admin so they can update your student information from the admin panel.</div>
                        </div>
                        <div class="overview-item">
                            <div class="overview-item-title">Current Date and Time</div>
                            <div class="overview-item-text"><strong id="timeSummary">Loading current date and time...</strong></div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</main>

<script>
(() => {
    const timeValue = document.getElementById('timeValue');
    const timeDate = document.getElementById('timeDate');
    const timeSummary = document.getElementById('timeSummary');

    const timeFmt = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        hour: 'numeric',
        minute: '2-digit',
        second: '2-digit',
        hour12: true,
    });

    const dateFmt = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        weekday: 'long',
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    });

    const update = () => {
        const now = new Date();
        const formattedTime = timeFmt.format(now);
        const formattedDate = dateFmt.format(now);

        timeValue.textContent = formattedTime;
        timeDate.textContent = formattedDate + ' (GMT+8)';
        timeSummary.textContent = formattedDate + ' at ' + formattedTime + ' (GMT+8)';
    };

    update();
    setInterval(update, 1000);
})();
</script>

</body>
</html>
