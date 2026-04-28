<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Information System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
            --warning:  #f59e0b;
            --radius:   10px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,.07);
            --shadow-md: 0 4px 16px rgba(15,47,94,.10);
            --shadow-lg: 0 8px 32px rgba(15,47,94,.13);
            --sidebar-width: 250px;
            --content-gutter: 38px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(160deg, #c7d8f0 0%, #d6e3f5 25%, #e4edf8 50%, #edf2f9 100%);
            color: var(--gray-800);
            min-height: 100vh;
            display: flex;
        }

        /* ═══════════════════════════════════════════════════
           SIDEBAR
           ═══════════════════════════════════════════════════ */
        .sidebar {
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

        .sidebar-inner {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: rgba(255,255,255,.88);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255,255,255,.8);
            box-shadow:
                0 10px 50px rgba(15,47,94,.12),
                0 2px 6px rgba(15,47,94,.05);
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
            box-shadow: 0 4px 12px rgba(37,99,235,.35);
        }

        .sidebar-brand-icon svg {
            width: 20px;
            height: 20px;
            fill: white;
        }

        .sidebar-brand-text {
            font-family: 'Sora', sans-serif;
            font-size: 20px;
            font-weight: 700;
            color: var(--blue-900);
            letter-spacing: -.3px;
        }

        .sidebar-brand-text span {
            color: var(--blue-500);
        }

        /* NAV ITEMS */
        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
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
            color: var(--gray-600);
            transition: all .18s ease;
            position: relative;
        }

        .sidebar-nav-item:hover {
            background: var(--blue-50);
            color: var(--blue-500);
        }

        .sidebar-nav-item.active {
            background: var(--blue-500);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(37,99,235,.30);
        }

        .sidebar-nav-item.active svg {
            fill: white;
        }

        .sidebar-nav-item svg {
            width: 20px;
            height: 20px;
            fill: var(--gray-400);
            flex-shrink: 0;
            transition: fill .18s;
        }

        .sidebar-nav-item:hover svg {
            fill: var(--blue-500);
        }

        .sidebar-nav-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--gray-400);
            padding: 18px 14px 8px;
        }

        /* Sidebar footer */
        .sidebar-footer {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 16px 14px 0;
            border-top: 1px solid var(--gray-100);
            margin-top: 16px;
        }
        .sidebar-logout-form {
            width: 100%;
        }
        .sidebar-logout-btn {
            width: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 44px;
            padding: 11px 14px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            color: var(--blue-900);
            border: 1px solid var(--blue-100);
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease, background .15s ease;
            box-shadow: 0 6px 18px rgba(37,99,235,.08);
        }
        .sidebar-logout-btn:hover {
            transform: translateY(-1px);
            border-color: var(--blue-200);
            box-shadow: 0 10px 24px rgba(37,99,235,.12);
            background: linear-gradient(180deg, #ffffff 0%, #eef5ff 100%);
        }
        .sidebar-logout-btn svg {
            width: 15px;
            height: 15px;
            fill: currentColor;
        }

        /* ═══════════════════════════════════════════════════
           MAIN CONTENT AREA
           ═══════════════════════════════════════════════════ */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            min-height: calc(100vh - 40px);
            display: flex;
            flex-direction: column;
            background: var(--white);
            margin-top: 20px;
            margin-right: 14px;
            margin-bottom: 20px;
            border-radius: 28px;
            box-shadow: -6px 0 30px rgba(15,47,94,.06);
            position: relative;
            overflow-x: hidden;
            overflow-y: auto;
        }

        /* Top bar */
        .content-topbar {
            position: absolute;
            top: 24px;
            right: var(--content-gutter);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            padding: 0;
            z-index: 5;
        }

        .content-topbar + .page .page-header {
            padding-right: 190px;
        }

        .topbar-icon-btn {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            border: 1px solid var(--gray-100);
            background: var(--gray-50);
            color: var(--gray-600);
            cursor: pointer;
            transition: background .15s, color .15s, transform .1s;
            box-shadow: none;
        }

        .topbar-icon-btn:hover {
            background: var(--white);
            color: var(--blue-500);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .topbar-icon-btn svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
        }

        .topbar-notification,
        .topbar-profile {
            position: relative;
        }

        .topbar-notification-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            min-width: 18px;
            height: 18px;
            padding: 0 5px;
            border-radius: 999px;
            background: var(--danger);
            color: var(--white);
            font-size: 10px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--white);
            box-shadow: 0 4px 12px rgba(239,68,68,.24);
        }

        .notification-panel {
            position: absolute;
            top: calc(100% + 14px);
            right: 0;
            width: min(420px, calc(100vw - 40px));
            background: rgba(255,255,255,.98);
            border: 1px solid var(--gray-200);
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(15,23,42,.18);
            padding: 18px;
            display: none;
            z-index: 20;
        }

        .notification-panel.open {
            display: block;
        }

        .profile-panel {
            position: absolute;
            top: calc(100% + 14px);
            right: 0;
            width: min(320px, calc(100vw - 40px));
            background: rgba(255,255,255,.98);
            border: 1px solid var(--gray-200);
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(15,23,42,.18);
            padding: 18px;
            display: none;
            z-index: 20;
        }

        .profile-panel.open {
            display: block;
        }

        .notification-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .notification-panel-title {
            font-family: 'Sora', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--blue-900);
        }

        .notification-panel-subtitle {
            font-size: 12px;
            color: var(--gray-400);
        }

        .notification-clear-btn {
            padding: 6px 10px;
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            background: var(--white);
            color: var(--gray-600);
            font-size: 12px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: background .15s, color .15s;
        }

        .notification-clear-btn:hover {
            background: var(--gray-50);
            color: var(--blue-500);
        }

        .profile-panel-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--gray-100);
            margin-bottom: 14px;
        }

        .profile-panel-avatar {
            width: 52px;
            height: 52px;
            border-radius: 16px;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-family: 'Sora', sans-serif;
            font-size: 18px;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 10px 24px rgba(124,58,237,.22);
            overflow: hidden;
        }
        .profile-panel-avatar img,
        .topbar-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .profile-panel-title {
            font-family: 'Sora', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--blue-900);
            line-height: 1.2;
        }

        .profile-panel-subtitle {
            margin-top: 4px;
            font-size: 12px;
            color: var(--gray-400);
            text-transform: capitalize;
        }

        .profile-panel-copy {
            margin-top: 3px;
            font-size: 12px;
            color: var(--gray-500);
        }

        .profile-panel-section {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .profile-panel-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--gray-400);
        }

        .profile-panel-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .profile-panel-link,
        .profile-panel-logout {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            min-height: 46px;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid var(--gray-200);
            background: var(--gray-50);
            color: var(--blue-900);
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            transition: transform .15s ease, border-color .15s ease, box-shadow .15s ease, background .15s ease;
        }

        .profile-panel-link:hover,
        .profile-panel-logout:hover {
            transform: translateY(-1px);
            border-color: var(--blue-100);
            background: #f8fbff;
            box-shadow: 0 10px 20px rgba(15,47,94,.08);
        }

        .profile-panel-link span,
        .profile-panel-logout span {
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .profile-panel-link svg,
        .profile-panel-logout svg {
            width: 16px;
            height: 16px;
            fill: currentColor;
            flex-shrink: 0;
        }

        .profile-panel-logout {
            color: #9a3412;
            background: #fff7ed;
            border-color: #fed7aa;
        }

        .profile-panel-logout:hover {
            background: #ffedd5;
            border-color: #fdba74;
        }

        .notification-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: min(420px, calc(100vh - 180px));
            overflow-y: auto;
            padding-right: 4px;
        }

        .notification-list::-webkit-scrollbar {
            width: 8px;
        }

        .notification-list::-webkit-scrollbar-thumb {
            background: var(--gray-200);
            border-radius: 999px;
        }

        .notification-list::-webkit-scrollbar-track {
            background: transparent;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 14px;
            border: 1px solid var(--gray-100);
            border-radius: 14px;
            background: var(--gray-50);
            transition: background .15s, border-color .15s, transform .1s;
        }

        .notification-item.is-unread {
            background: #f8fbff;
            border-color: var(--blue-100);
            box-shadow: inset 3px 0 0 var(--blue-500);
        }

        .notification-item.is-read {
            opacity: .9;
        }

        .notification-item:hover {
            background: var(--white);
            border-color: var(--blue-100);
            transform: translateY(-1px);
        }

        .notification-item.type-primary .notification-item-icon {
            background: var(--blue-50);
        }

        .notification-item.type-primary .notification-item-icon svg {
            fill: var(--blue-500);
        }

        .notification-item.type-warning .notification-item-icon {
            background: #fff7ed;
        }

        .notification-item.type-warning .notification-item-icon svg {
            fill: #ea580c;
        }

        .notification-item.type-success .notification-item-icon {
            background: #f0fdf4;
        }

        .notification-item.type-success .notification-item-icon svg {
            fill: #16a34a;
        }

        .notification-item.type-info .notification-item-icon {
            background: #eff6ff;
        }

        .notification-item.type-info .notification-item-icon svg {
            fill: #2563eb;
        }

        .notification-item.type-neutral .notification-item-icon {
            background: var(--gray-100);
        }

        .notification-item.type-neutral .notification-item-icon svg {
            fill: var(--gray-600);
        }

        .notification-item-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: var(--blue-50);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .notification-item-icon svg {
            width: 18px;
            height: 18px;
            fill: var(--blue-500);
        }

        .notification-item-link {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            min-width: 0;
            flex: 1;
            text-decoration: none;
            color: inherit;
        }

        .notification-item-text {
            font-size: 13px;
            line-height: 1.6;
            color: var(--gray-600);
        }

        .notification-item-meta {
            display: block;
            margin-top: 4px;
            font-size: 11px;
            color: var(--gray-400);
            line-height: 1.4;
        }

        .notification-item-action {
            display: inline-flex;
            align-items: center;
            margin-top: 8px;
            font-size: 11px;
            font-weight: 700;
            color: var(--blue-500);
            line-height: 1.2;
        }

        .notification-dismiss-form {
            flex-shrink: 0;
        }

        .notification-dismiss-btn {
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--gray-200);
            border-radius: 9px;
            background: var(--white);
            color: var(--gray-400);
            cursor: pointer;
            transition: background .15s, color .15s, border-color .15s;
        }

        .notification-dismiss-btn:hover {
            background: var(--gray-50);
            color: var(--blue-500);
            border-color: var(--blue-100);
        }

        .notification-dismiss-btn svg {
            width: 14px;
            height: 14px;
            fill: currentColor;
        }

        .notification-empty {
            padding: 18px 14px;
            border: 1px dashed var(--gray-200);
            border-radius: 14px;
            text-align: center;
            font-size: 13px;
            color: var(--gray-400);
            background: var(--gray-50);
        }

        .topbar-avatar {
            width: 42px;
            height: 42px;
            padding: 0;
            border-radius: 50%;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-family: 'Sora', sans-serif;
            font-size: 15px;
            font-weight: 700;
            box-shadow: 0 3px 10px rgba(109,40,217,.30);
            border: 2.5px solid var(--white);
            margin-left: 4px;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease;
            overflow: hidden;
            appearance: none;
            -webkit-appearance: none;
        }

        .topbar-avatar:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(124,58,237,.34);
        }

        /* ═══════════════════════════════════════════════════
           PAGE AREA (inside main-content)
           ═══════════════════════════════════════════════════ */
        .page {
            flex: 1;
            padding: 24px var(--content-gutter) 48px;
            width: 100%;
            overflow: visible;
        }

        .page-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 14px; gap: 12px; flex-wrap: wrap; }
        .page-heading { display: flex; flex-direction: column; gap: 4px; }
        .page-title-row { display: flex; align-items: baseline; gap: 12px; flex-wrap: wrap; }
        .page-toolbar { display: flex; justify-content: flex-end; margin-bottom: 12px; width: 100%; }
        .page-header-meta {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            width: 100%;
            max-width: 100%;
            padding-right: 0;
        }
        .page-title { font-family: 'Sora', sans-serif; font-size: 32px; font-weight: 700; color: var(--blue-900); letter-spacing: -.5px; line-height: 1.05; }
        .page-subtitle { font-size: 19px; color: var(--gray-400); margin-top: 0; line-height: 1.3; }
        .page-count { font-size: 17px; color: var(--gray-400); margin-top: 0; line-height: 1.3; }

        .time-inline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0 4px 0 0;
            color: var(--gray-600);
            white-space: nowrap;
            flex-shrink: 0;
        }
        .time-inline-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--blue-500);
        }
        .time-inline-value {
            font-family: 'Sora', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--blue-900);
            line-height: 1;
        }
        .time-inline-date {
            font-size: 12px;
            color: var(--gray-400);
        }

        /* Modal page */
        .modal-page {
            min-height: calc(100vh - 134px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px 0;
        }
        .modal-backdrop {
            width: 100%;
            max-width: 920px;
            padding: 28px;
            border-radius: 28px;
            background:
                radial-gradient(circle at top left, rgba(59,130,246,.14), transparent 34%),
                radial-gradient(circle at bottom right, rgba(15,47,94,.08), transparent 30%),
                rgba(15, 23, 42, .05);
            box-shadow: inset 0 1px 0 rgba(255,255,255,.55);
        }
        .modal-card {
            width: 100%;
            max-width: 720px;
            margin: 0 auto;
            background: var(--white);
            border: 1px solid rgba(219, 234, 254, .9);
            border-radius: 24px;
            box-shadow: 0 28px 60px rgba(15,47,94,.16);
            overflow: hidden;
        }
        .modal-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 18px;
            padding: 28px 32px 22px;
            border-bottom: 1px solid var(--gray-100);
        }
        .modal-kicker {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--blue-500);
            margin-bottom: 8px;
        }
        .modal-close {
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-600);
            text-decoration: none;
            flex-shrink: 0;
            cursor: pointer;
            transition: background .15s, color .15s, transform .1s;
        }
        .modal-close:hover {
            background: var(--gray-100);
            color: var(--blue-700);
            transform: translateY(-1px);
        }
        .modal-close svg {
            width: 18px;
            height: 18px;
            fill: currentColor;
        }
        .modal-body {
            padding: 28px 32px 32px;
        }

        /* Confirm overlay */
        .confirm-overlay {
            position: fixed;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(15, 23, 42, .48);
            backdrop-filter: blur(5px);
            z-index: 300;
        }
        .confirm-overlay.open {
            display: flex;
        }
        .confirm-dialog {
            width: 100%;
            max-width: 480px;
            background: var(--white);
            border: 1px solid rgba(226,232,240,.95);
            border-radius: 24px;
            box-shadow: 0 28px 60px rgba(15,23,42,.24);
            overflow: hidden;
        }
        .confirm-dialog-header {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 24px 28px 18px;
        }
        .confirm-dialog-icon {
            width: 48px;
            height: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: var(--danger-light);
            color: var(--danger);
            flex-shrink: 0;
        }
        .confirm-dialog-icon svg {
            width: 22px;
            height: 22px;
            fill: currentColor;
        }
        .confirm-dialog-body {
            padding: 0 28px 24px;
        }
        .confirm-dialog-text {
            font-size: 14px;
            line-height: 1.7;
            color: var(--gray-600);
        }
        .confirm-dialog-name {
            color: var(--blue-900);
            font-weight: 700;
        }
        .confirm-dialog-actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding: 18px 28px 28px;
            border-top: 1px solid var(--gray-100);
        }

        /* ═══════════════════════════════════════════════════
           CARD
           ═══════════════════════════════════════════════════ */
        .card { background: var(--white); border: 1px solid var(--gray-200); border-radius: 14px; box-shadow: var(--shadow-md); overflow: hidden; }
        .card-body { padding: 28px 32px; }
        .card-header { padding: 18px 28px; border-bottom: 1px solid var(--gray-100); display: flex; align-items: center; justify-content: space-between; }
        .card-title { font-family: 'Sora', sans-serif; font-size: 18px; font-weight: 700; color: var(--blue-900); }

        /* ═══════════════════════════════════════════════════
           STATS
           ═══════════════════════════════════════════════════ */
        .stats-row { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 12px; margin-bottom: 18px; }
        .stat-card { background: var(--gray-50); border: 1px solid var(--gray-100); border-radius: 10px; padding: 14px 16px; box-shadow: none; position: relative; overflow: hidden; min-width: 0; }
        .stat-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background: var(--blue-500); }
        .stat-card.green::before { background: var(--success); }
        .stat-card.orange::before { background: var(--warning); }
        .stat-card.red::before { background: var(--danger); }
        .stat-label { font-size: 10px; font-weight: 700; color: var(--gray-400); text-transform: uppercase; letter-spacing: .5px; }
        .stat-value { font-family: 'Sora', sans-serif; font-size: 28px; font-weight: 700; color: var(--blue-900); margin-top: 6px; line-height: 1.1; }
        .stat-accent { color: var(--blue-500); }

        /* ═══════════════════════════════════════════════════
           TABLE
           ═══════════════════════════════════════════════════ */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 15px; }
        thead tr { background: var(--blue-50); border-bottom: 2px solid var(--blue-100); }
        th { padding: 13px 16px; text-align: left; font-family: 'Sora', sans-serif; font-size: 11.5px; font-weight: 700; color: var(--blue-700); text-transform: uppercase; letter-spacing: .7px; white-space: nowrap; }
        td { padding: 14px 16px; border-bottom: 1px solid var(--gray-100); vertical-align: middle; }
        tbody tr { transition: all .18s ease; }
        tbody tr:hover { background: var(--blue-50); box-shadow: inset 3px 0 0 var(--blue-500); }
        tbody tr:last-child td { border-bottom: none; }
        .td-name { font-weight: 700; color: var(--gray-800); font-size: 15px; }
        .td-id { font-size: 13px; color: var(--gray-400); font-weight: 600; }
        .badge { display: inline-block; padding: 5px 11px; background: var(--blue-100); color: var(--blue-700); border-radius: 20px; font-size: 12.5px; font-weight: 700; }
        .badge-year { background: #fef3c7; color: #92400e; }

        /* Student avatar in tables */
        .student-avatar-sm {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #5c7cff, #7d4eff);
            color: #fff;
            font-size: 10px;
            font-weight: 800;
            font-family: 'Outfit', 'Sora', sans-serif;
            flex-shrink: 0;
            overflow: hidden;
        }
        .student-avatar-sm img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ═══════════════════════════════════════════════════
           ACTIONS
           ═══════════════════════════════════════════════════ */
        .actions { display: flex; align-items: center; gap: 8px; }
        .btn-edit { display: inline-flex; align-items: center; gap: 5px; padding: 7px 12px; border-radius: 8px; font-size: 12.5px; font-weight: 700; background: var(--blue-50); color: var(--blue-500); text-decoration: none; border: 1px solid var(--blue-100); transition: all .15s; cursor: pointer; font-family: inherit; }
        .btn-edit:hover { background: var(--blue-100); }
        .btn-edit svg { width: 12px; height: 12px; fill: var(--blue-500); }
        .btn-delete { display: inline-flex; align-items: center; gap: 5px; padding: 7px 12px; border-radius: 8px; font-size: 12.5px; font-weight: 700; background: var(--danger-light); color: var(--danger); border: 1px solid #fecaca; cursor: pointer; transition: all .15s; font-family: inherit; }
        .btn-delete:hover { background: #fca5a5; }
        .btn-delete svg { width: 12px; height: 12px; fill: var(--danger); }

        /* ═══════════════════════════════════════════════════
           FORM
           ═══════════════════════════════════════════════════ */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .form-group { display: flex; flex-direction: column; gap: 7px; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: 14px; font-weight: 700; color: var(--gray-600); }
        input[type="text"], input[type="number"], input[type="email"], input[type="password"], select {
            width: 100%; padding: 12px 14px; border: 1.5px solid var(--gray-200); border-radius: 10px;
            font-size: 15px; font-family: inherit; color: var(--gray-800); background: var(--white); outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid var(--gray-200);
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: var(--gray-600);
            background: var(--white);
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        input[type="file"]::file-selector-button {
            margin-right: 12px;
            padding: 8px 12px;
            border: 1px solid var(--blue-100);
            border-radius: 8px;
            background: #eff6ff;
            color: var(--blue-700);
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
        }
        input:disabled {
            background: var(--gray-50);
            color: var(--gray-500);
            cursor: not-allowed;
        }
        input:focus, select:focus { border-color: var(--blue-400); box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
        input.is-invalid, select.is-invalid { border-color: var(--danger); }
        input::placeholder { color: var(--gray-400); font-size: 14px; }
        .invalid-feedback { font-size: 12.5px; color: var(--danger); font-weight: 600; margin-top: 2px; }
        .form-actions { display: flex; gap: 12px; margin-top: 8px; }

        /* ═══════════════════════════════════════════════════
           BUTTONS
           ═══════════════════════════════════════════════════ */
        .btn-primary { padding: 11px 22px; background: var(--blue-500); color: white; border: none; border-radius: 10px; font-size: 14px; font-weight: 700; font-family: inherit; cursor: pointer; transition: background .15s, transform .1s; }
        .btn-primary:hover { background: var(--blue-700); transform: translateY(-1px); }
        .btn-secondary { padding: 11px 18px; background: var(--white); color: var(--gray-600); border: 1.5px solid var(--gray-200); border-radius: 10px; font-size: 14px; font-weight: 700; font-family: inherit; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; transition: background .15s; }
        .btn-secondary:hover { background: var(--gray-100); }
        .btn-export { display: inline-flex; align-items: center; gap: 6px; padding: 8px 12px; border-radius: 10px; font-size: 12px; font-weight: 700; text-decoration: none; border: 1.5px solid; transition: background .15s; cursor: pointer; font-family: inherit; min-height: 38px; }
        .btn-export-add { background: var(--blue-500); color: white; border-color: var(--blue-500); box-shadow: 0 8px 18px rgba(37,99,235,.18); }
        .btn-export-add:hover { background: var(--blue-700); border-color: var(--blue-700); }
        .btn-export-csv { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .btn-export-csv:hover { background: #dcfce7; }
        .btn-export-pdf { background: #fff7ed; color: #9a3412; border-color: #fed7aa; }
        .btn-export-pdf:hover { background: #ffedd5; }
        .btn-export svg { width: 13px; height: 13px; fill: currentColor; }

        /* ═══════════════════════════════════════════════════
           SEARCH BAR
           ═══════════════════════════════════════════════════ */
        .filters-panel {
            background: rgba(255,255,255,.94);
            border: 1px solid var(--gray-200);
            border-radius: 16px;
            box-shadow: var(--shadow-sm);
            padding: 18px 20px;
            margin-bottom: 18px;
        }
        .filters-panel-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
            flex-wrap: wrap;
        }
        .filters-panel-title {
            font-family: 'Sora', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--blue-900);
        }
        .filters-panel-copy {
            font-size: 14px;
            color: var(--gray-400);
            margin-top: 4px;
        }
        .search-bar {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(220px, 1fr);
            gap: 14px;
            align-items: end;
        }
        .search-input-wrap,
        .filter-field {
            position: relative;
            min-width: 0;
        }
        .student-filter-strip {
            margin-bottom: 16px;
        }
        .student-filter-grid {
            display: grid;
            grid-template-columns: minmax(280px, 520px) minmax(220px, 280px);
            gap: 16px;
            align-items: end;
        }
        .student-search-field {
            max-width: 520px;
        }
        .student-course-field {
            max-width: 280px;
        }
        .field-label {
            display: block;
            margin-bottom: 8px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--gray-400);
        }
        .search-input-wrap svg {
            position: absolute;
            left: 14px;
            top: calc(50% + 10px);
            transform: translateY(-50%);
            width: 14px;
            height: 14px;
            min-width: 14px;
            min-height: 14px;
            fill: var(--gray-400);
            display: block;
            pointer-events: none;
            overflow: visible;
            z-index: 1;
        }
        .search-input,
        .filter-select {
            width: 100%;
            min-height: 48px;
            border: 1.5px solid var(--gray-200);
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color .15s, box-shadow .15s, background .15s;
        }
        .search-input { padding: 12px 14px 12px 42px; background: var(--gray-50); }
        .search-input:focus { border-color: var(--blue-400); box-shadow: 0 0 0 4px rgba(59,130,246,.12); background: var(--white); }
        .search-input::placeholder { color: var(--gray-400); font-size: 12.5px; }
        .filter-select { padding: 12px 14px; background: var(--white); color: var(--gray-800); }
        .filter-select:focus { border-color: var(--blue-400); box-shadow: 0 0 0 4px rgba(59,130,246,.12); }

        /* ═══════════════════════════════════════════════════
           PAGINATION
           ═══════════════════════════════════════════════════ */
        .pagination-wrap { display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; border-top: 1px solid var(--gray-100); font-size: 12px; color: var(--gray-600); flex-wrap: wrap; gap: 10px; }
        .pagination { display: flex; gap: 4px; }
        .pagination a, .pagination span { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 6px; font-size: 12px; font-weight: 600; text-decoration: none; border: 1.5px solid var(--gray-200); color: var(--gray-600); transition: all .15s; }
        .pagination a:hover { background: var(--blue-50); border-color: var(--blue-400); color: var(--blue-500); }
        .pagination .active { background: var(--blue-500); border-color: var(--blue-500); color: white; }
        .pagination .disabled { opacity: .4; pointer-events: none; }

        /* ═══════════════════════════════════════════════════
           ALERT
           ═══════════════════════════════════════════════════ */
        .alert { padding: 13px 18px; border-radius: 9px; font-size: 14px; font-weight: 500; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; animation: slideIn .3s ease; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert svg { width: 16px; height: 16px; fill: currentColor; flex-shrink: 0; }
        @keyframes slideIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }

        /* ═══════════════════════════════════════════════════
           EMPTY STATE
           ═══════════════════════════════════════════════════ */
        .empty { text-align: center; padding: 64px 24px; color: var(--gray-400); }
        .empty svg { width: 48px; height: 48px; margin: 0 auto 16px; fill: var(--gray-200); display: block; }

        /* ═══════════════════════════════════════════════════
           MISC
           ═══════════════════════════════════════════════════ */
        .section-divider { height: 1px; background: var(--gray-100); margin: 24px 0; }
        .export-row { display: flex; gap: 6px; flex-wrap: nowrap; flex-shrink: 0; }

        /* Charts grid (dashboard) */
        .charts-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }
        .chart-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 14px;
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }
        .chart-body {
            padding: 20px 24px 24px;
        }

        .dashboard-toolbar-grid {
            display: grid;
            grid-template-columns: minmax(280px, 1.15fr) minmax(320px, 0.85fr);
            gap: 14px 18px;
            align-items: end;
            width: 100%;
        }

        .dashboard-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(280px, 0.65fr);
            gap: 18px;
            align-items: stretch;
        }

        .dashboard-attention-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .dashboard-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(300px, 340px);
            gap: 20px;
            align-items: start;
            margin-bottom: 24px;
        }

        .dashboard-main,
        .dashboard-side {
            min-width: 0;
        }

        .dashboard-main > *:last-child,
        .dashboard-side > *:last-child {
            margin-bottom: 0;
        }

        .dashboard-side {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .dashboard-mini-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .dashboard-mini-card {
            padding: 16px 18px;
            border: 1px solid var(--gray-100);
            border-radius: 14px;
            background: var(--gray-50);
        }

        .dashboard-snapshot-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .dashboard-snapshot-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
            padding: 10px 12px;
            border: 1px solid var(--gray-100);
            border-radius: 12px;
            background: var(--gray-50);
        }

        .dashboard-snapshot-item-value {
            font-family: 'Sora', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: var(--blue-900);
            line-height: 1.2;
            text-align: right;
        }

        .dashboard-snapshot-item-copy {
            margin-top: 2px;
            font-size: 11px;
            color: var(--gray-400);
            text-align: right;
        }

        .dashboard-section-stack {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .dashboard-overview-stack {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 18px;
        }

        .dashboard-focus-card {
            padding: 18px 20px;
            border: 1px solid var(--gray-100);
            border-radius: 16px;
            background: var(--gray-50);
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: 112px;
        }

        .dashboard-focus-kicker {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--gray-400);
            margin-bottom: 8px;
        }

        .dashboard-focus-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--blue-900);
            line-height: 1.5;
            max-width: 560px;
        }

        .dashboard-focus-copy {
            margin-top: 8px;
            font-size: 12px;
            color: var(--gray-400);
        }

        .dashboard-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .dashboard-secondary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .dashboard-chart-card .card-body {
            padding: 18px 20px 20px;
        }

        .dashboard-chart-frame {
            position: relative;
            width: 100%;
            height: 180px;
        }

        .dashboard-chart-frame.compact {
            height: 150px;
        }

        .dashboard-chart-card canvas {
            width: 100% !important;
            height: 100% !important;
        }

        .dashboard-side .card-header,
        .dashboard-side .card-body {
            padding-left: 18px;
            padding-right: 18px;
        }

        .dashboard-side-compact {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .dashboard-compact-card .card-header {
            padding-top: 16px;
            padding-bottom: 16px;
        }

        .dashboard-compact-card .card-body {
            padding-top: 10px;
            padding-bottom: 14px;
        }

        .dashboard-slim-card .card-header {
            padding-top: 14px;
            padding-bottom: 14px;
        }

        .dashboard-slim-card .card-body {
            padding-top: 10px;
            padding-bottom: 12px;
        }

        .dashboard-compact-table th,
        .dashboard-compact-table td {
            padding: 12px 14px;
        }
        .profile-overview-card .card-body {
            padding: 22px 24px;
        }
        .profile-page-shell {
            width: min(100%, 1240px);
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .profile-summary {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr);
            gap: 18px;
            align-items: center;
        }
        .profile-summary-name {
            font-family: 'Sora', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--blue-900);
            line-height: 1.15;
        }
        .profile-summary-role {
            margin-top: 4px;
            font-size: 12px;
            color: var(--gray-400);
            text-transform: capitalize;
        }
        .profile-summary-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 14px;
        }
        .profile-summary-meta-item {
            padding: 10px 12px;
            border: 1px solid var(--gray-100);
            border-radius: 12px;
            background: var(--gray-50);
        }
        .profile-summary-meta-label {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--gray-400);
        }
        .profile-summary-meta-value {
            margin-top: 4px;
            font-size: 13px;
            font-weight: 600;
            color: var(--blue-900);
            word-break: break-word;
        }
        .profile-form-card .card-body {
            padding: 22px 24px;
        }
        .profile-form-section-title {
            font-size: 11px;
            font-weight: 700;
            color: var(--gray-400);
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 12px;
        }
        .profile-form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* ═══════════════════════════════════════════════════
           HAMBURGER (MOBILE)
           ═══════════════════════════════════════════════════ */
        .hamburger {
            display: none;
            position: fixed;
            top: 18px;
            left: 18px;
            z-index: 250;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: none;
            background: rgba(255,255,255,.9);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-md);
            cursor: pointer;
            align-items: center;
            justify-content: center;
        }

        .hamburger svg {
            width: 22px;
            height: 22px;
            fill: var(--gray-800);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,.32);
            backdrop-filter: blur(3px);
            z-index: 190;
        }

        .sidebar-overlay.open {
            display: block;
        }

        /* ═══════════════════════════════════════════════════
           RESPONSIVE
           ═══════════════════════════════════════════════════ */
        @media (max-width: 900px) {
            .stats-row { grid-template-columns: 1fr 1fr; }
            .charts-grid { grid-template-columns: 1fr; }
            .export-row { flex-wrap: wrap; }
            .dashboard-toolbar-grid,
            .dashboard-hero-grid,
            .dashboard-attention-grid,
            .dashboard-shell,
            .dashboard-mini-grid,
            .dashboard-kpi-grid,
            .dashboard-secondary-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .hamburger { display: flex; }

            .sidebar {
                transform: translateX(-110%);
                transition: transform .3s cubic-bezier(.4,0,.2,1);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-inner {
                overflow-y: auto;
            }

            .main-content {
                margin-left: 0;
                margin-top: 0;
                margin-right: 0;
                margin-bottom: 0;
                border-radius: 0;
                height: 100vh;
            }

            .page {
                padding: 16px 20px 48px;
                padding-top: 72px;
            }

            .content-topbar {
                position: static;
                padding: 18px 20px 0;
            }

            .stats-row { grid-template-columns: 1fr 1fr; }
            .dashboard-secondary-grid { grid-template-columns: 1fr; }
            .form-grid,
            .profile-summary,
            .profile-summary-meta { grid-template-columns: 1fr; }
            .page-header { flex-direction: column; align-items: flex-start; }
            .page-title-row { gap: 8px; }
            .page-toolbar { justify-content: flex-start; margin-bottom: 16px; }
            .page-header-meta { width: 100%; justify-content: flex-start; padding-right: 0; flex-wrap: wrap; }
            .search-bar,
            .student-filter-grid { grid-template-columns: 1fr; }
            .time-inline {
                width: 100%;
                justify-content: flex-start;
                flex-wrap: wrap;
                gap: 4px 8px;
            }
            .export-row { flex-wrap: wrap; }
            .filters-panel { padding: 16px; }
            .student-search-field,
            .student-course-field { max-width: none; }
            .modal-backdrop { padding: 14px; border-radius: 20px; }
            .modal-header, .modal-body { padding-left: 20px; padding-right: 20px; }
            .confirm-dialog-header,
            .confirm-dialog-body,
            .confirm-dialog-actions { padding-left: 20px; padding-right: 20px; }
            .confirm-dialog-actions { flex-direction: column-reverse; }
            .confirm-dialog-actions .btn-primary,
            .confirm-dialog-actions .btn-secondary { width: 100%; justify-content: center; }
        }

        @media (max-width: 480px) {
            .stats-row { grid-template-columns: 1fr; }
            .dashboard-kpi-grid { grid-template-columns: 1fr; }
            .dashboard-secondary-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<!-- Mobile hamburger toggle -->
<button class="hamburger" id="sidebarToggle" aria-label="Toggle sidebar menu">
    <svg viewBox="0 0 24 24"><path d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"/></svg>
</button>

<!-- Mobile overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ═══ SIDEBAR ═══ -->
<aside class="sidebar" id="sidebar">
    <div class="sidebar-inner">
        <a class="sidebar-brand" href="/students">
            <div class="sidebar-brand-icon">
                <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
            </div>
            <span class="sidebar-brand-text">Student<span>IS</span></span>
        </a>

        <nav class="sidebar-nav">
            <span class="sidebar-nav-label">Main</span>

            <a href="/dashboard" class="sidebar-nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                Dashboard
            </a>

            <a href="/students" class="sidebar-nav-item {{ request()->is('students') && !request()->is('students/create') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                Students
            </a>

            <span class="sidebar-nav-label">Manage</span>

            <a href="#" class="sidebar-nav-item" style="opacity:.45;pointer-events:none;">
                <svg viewBox="0 0 24 24"><path d="M19 3h-4.18C14.4 1.84 13.3 1 12 1c-1.3 0-2.4.84-2.82 2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-7 0c.55 0 1 .45 1 1s-.45 1-1 1-1-.45-1-1 .45-1 1-1zm2 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"/></svg>
                Courses
            </a>

            <a href="#" class="sidebar-nav-item" style="opacity:.45;pointer-events:none;">
                <svg viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zM9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4z"/></svg>
                Reports
            </a>

            <a href="#" class="sidebar-nav-item" style="opacity:.45;pointer-events:none;">
                <svg viewBox="0 0 24 24"><path d="M19.14 12.94c.04-.3.06-.61.06-.94 0-.32-.02-.64-.07-.94l2.03-1.58a.49.49 0 00.12-.61l-1.92-3.32a.49.49 0 00-.59-.22l-2.39.96c-.5-.38-1.03-.7-1.62-.94l-.36-2.54a.484.484 0 00-.48-.41h-3.84c-.24 0-.43.17-.47.41l-.36 2.54c-.59.24-1.13.57-1.62.94l-2.39-.96a.49.49 0 00-.59.22L2.74 8.87c-.12.21-.08.47.12.61l2.03 1.58c-.05.3-.07.62-.07.94s.02.64.07.94l-2.03 1.58a.49.49 0 00-.12.61l1.92 3.32c.12.22.37.29.59.22l2.39-.96c.5.38 1.03.7 1.62.94l.36 2.54c.05.24.24.41.48.41h3.84c.24 0 .44-.17.47-.41l.36-2.54c.59-.24 1.13-.56 1.62-.94l2.39.96c.22.08.47 0 .59-.22l1.92-3.32c.12-.22.07-.47-.12-.61l-2.01-1.58zM12 15.6c-1.98 0-3.6-1.62-3.6-3.6s1.62-3.6 3.6-3.6 3.6 1.62 3.6 3.6-1.62 3.6-3.6 3.6z"/></svg>
                Settings
            </a>
        </nav>

        <div class="sidebar-footer">
            <form method="POST" action="/logout" class="sidebar-logout-form">
                @csrf
                <button type="submit" class="sidebar-logout-btn">
                    <svg viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                    Logout
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- ═══ MAIN CONTENT ═══ -->
<div class="main-content">
    <!-- Top bar with notifications and profile -->
    <div class="content-topbar">
        <div class="topbar-notification">
            <button class="topbar-icon-btn" id="notificationToggle" aria-label="Notifications" aria-expanded="false">
                <svg viewBox="0 0 24 24"><path d="M12 22c1.1 0 2-.9 2-2h-4c0 1.1.89 2 2 2zm6-6v-5c0-3.07-1.64-5.64-4.5-6.32V4c0-.83-.67-1.5-1.5-1.5s-1.5.67-1.5 1.5v.68C7.63 5.36 6 7.92 6 11v5l-2 2v1h16v-1l-2-2z"/></svg>
            </button>
            @if(!empty($alerts ?? []) && !empty($hasUnreadAlerts ?? false))
                <span class="topbar-notification-badge">{{ count($alerts) }}</span>
            @endif
            <div class="notification-panel" id="notificationPanel" aria-hidden="true">
                <div class="notification-panel-header">
                    <div>
                        <div class="notification-panel-title">Notifications</div>
                        <div class="notification-panel-subtitle">Admin alerts and reminders</div>
                    </div>
                    @if(!empty($alerts ?? []) && !empty($notificationIds ?? []))
                        <form method="POST" action="{{ route('notifications.clear') }}">
                            @csrf
                            @foreach(($notificationIds ?? []) as $notificationId)
                                <input type="hidden" name="notification_ids[]" value="{{ $notificationId }}">
                            @endforeach
                            <button type="submit" class="notification-clear-btn">Clear</button>
                        </form>
                    @endif
                </div>
                @if(!empty($alerts ?? []) && !empty($notificationIds ?? []))
                    <form id="notificationSeenForm" action="{{ route('notifications.seen') }}" method="POST" style="display:none;">
                        @csrf
                        @foreach(($notificationIds ?? []) as $notificationId)
                            <input type="hidden" name="notification_ids[]" value="{{ $notificationId }}">
                        @endforeach
                    </form>
                @endif
                @if(!empty($alerts ?? []))
                    <div class="notification-list">
                        @foreach($alerts as $alert)
                            <div class="notification-item type-{{ $alert['type'] }} {{ !empty($hasUnreadAlerts ?? false) ? 'is-unread' : 'is-read' }}">
                                <a href="{{ $alert['url'] }}" class="notification-item-link">
                                    <div class="notification-item-icon">
                                        @if($alert['icon'] === 'account')
                                            <svg viewBox="0 0 24 24"><path d="M12 12c2.76 0 5-2.24 5-5S14.76 2 12 2 7 4.24 7 7s2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/></svg>
                                        @elseif($alert['icon'] === 'calendar')
                                            <svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5c-1.11 0-2 .89-2 2v14a2 2 0 002 2h14a2 2 0 002-2V6c0-1.11-.89-2-2-2zm0 16H5V9h14v11zm0-13H5V6h14v1z"/></svg>
                                        @elseif($alert['icon'] === 'trend')
                                            <svg viewBox="0 0 24 24"><path d="M16 6l2.29 2.29-5.88 5.88-4-4L2 16.59 3.41 18l5-5 4 4 7.3-7.29L22 12V6z"/></svg>
                                        @elseif($alert['icon'] === 'course')
                                            <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm0 14l-7-3.82V17l7 4 7-4v-3.82L12 17z"/></svg>
                                        @else
                                            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                                        @endif
                                    </div>
                                    <div class="notification-item-text">
                                    {{ $alert['message'] }}
                                    @if(!empty($alert['time']))
                                        <span class="notification-item-meta">{{ $alert['time'] }}</span>
                                    @endif
                                    @if(!empty($alert['action_label']))
                                        <span class="notification-item-action">{{ $alert['action_label'] }}</span>
                                    @endif
                                </div>
                                </a>
                                <form method="POST" action="{{ route('notifications.dismiss') }}" class="notification-dismiss-form">
                                    @csrf
                                    <input type="hidden" name="notification_id" value="{{ $alert['id'] }}">
                                    <button type="submit" class="notification-dismiss-btn" aria-label="Dismiss notification">
                                        <svg viewBox="0 0 24 24"><path d="M18.3 5.71L12 12l6.3 6.29-1.41 1.41L10.59 13.41 4.29 19.7 2.88 18.29 9.17 12 2.88 5.71 4.29 4.3l6.3 6.29 6.29-6.3z"/></svg>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="notification-empty">No notifications right now.</div>
                @endif
            </div>
        </div>
        <div class="topbar-profile">
            <button type="button" class="topbar-avatar" id="profileToggle" aria-label="Admin menu" aria-expanded="false" title="{{ auth()->user()->name ?? 'User' }}">
                @if(!empty(auth()->user()?->profile_photo_path))
                    <img src="{{ asset(auth()->user()->profile_photo_path) }}" alt="{{ auth()->user()->name ?? 'User' }}">
                @else
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                @endif
            </button>
            <div class="profile-panel" id="profilePanel" aria-hidden="true">
                <div class="profile-panel-header">
                    <div class="profile-panel-avatar">
                        @if(!empty(auth()->user()?->profile_photo_path))
                            <img src="{{ asset(auth()->user()->profile_photo_path) }}" alt="{{ auth()->user()->name ?? 'User' }}">
                        @else
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        @endif
                    </div>
                    <div>
                        <div class="profile-panel-title">{{ auth()->user()->name ?? 'Administrator' }}</div>
                        <div class="profile-panel-subtitle">{{ auth()->user()->role ?? 'admin' }}</div>
                        <div class="profile-panel-copy">Manage your workspace and account actions.</div>
                    </div>
                </div>
                <div class="profile-panel-section">
                    <div class="profile-panel-label">Quick Access</div>
                    <div class="profile-panel-actions">
                        <a href="/profile" class="profile-panel-link">
                            <span>
                                <svg viewBox="0 0 24 24"><path d="M12 12c2.76 0 5-2.24 5-5S14.76 2 12 2 7 4.24 7 7s2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/></svg>
                                My Profile
                            </span>
                            <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5v10z"/></svg>
                        </a>
                        <a href="/dashboard" class="profile-panel-link">
                            <span>
                                <svg viewBox="0 0 24 24"><path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/></svg>
                                Dashboard
                            </span>
                            <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5v10z"/></svg>
                        </a>
                        <a href="/students" class="profile-panel-link">
                            <span>
                                <svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg>
                                Student Directory
                            </span>
                            <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5v10z"/></svg>
                        </a>
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit" class="profile-panel-logout">
                                <span>
                                    <svg viewBox="0 0 24 24"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5-5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg>
                                    Logout
                                </span>
                                <svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5v10z"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page">
        @if(session('error'))
            <div class="alert alert-error">
                <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</div>

<!-- Delete confirmation modal -->
<div class="confirm-overlay" id="deleteConfirmModal" aria-hidden="true">
    <div class="confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="deleteConfirmTitle">
        <div class="confirm-dialog-header">
            <div class="confirm-dialog-icon">
                <svg viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zm3.46-7.12l1.41-1.41L12 11.59l1.12-1.12 1.41 1.41L13.41 13l1.12 1.12-1.41 1.41L12 14.41l-1.12 1.12-1.41-1.41L10.59 13l-1.13-1.12zM15.5 4l-1-1h-5l-1 1H5v2h14V4z"/></svg>
            </div>
            <div>
                <h2 class="card-title" id="deleteConfirmTitle">Delete Student</h2>
                <p class="page-subtitle" style="margin-top:6px;">This action cannot be undone.</p>
            </div>
        </div>
        <div class="confirm-dialog-body">
            <p class="confirm-dialog-text">
                You are about to delete <span class="confirm-dialog-name" id="deleteStudentName">this student</span>.
                Their record will be removed permanently.
            </p>
        </div>
        <div class="confirm-dialog-actions">
            <button type="button" class="btn-secondary" id="cancelDeleteButton">Cancel</button>
            <button type="button" class="btn-primary" id="confirmDeleteButton" style="background:var(--danger);">Delete Student</button>
        </div>
    </div>
</div>

<script>
// ── Delete confirmation modal ──
(() => {
    const modal = document.getElementById('deleteConfirmModal');
    const nameTarget = document.getElementById('deleteStudentName');
    const confirmButton = document.getElementById('confirmDeleteButton');
    const cancelButton = document.getElementById('cancelDeleteButton');
    let activeForm = null;

    if (!modal || !nameTarget || !confirmButton || !cancelButton) {
        return;
    }

    const openModal = (form, studentName) => {
        activeForm = form;
        nameTarget.textContent = studentName || 'this student';
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        activeForm = null;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-delete-trigger]').forEach((button) => {
        button.addEventListener('click', () => {
            const form = button.closest('form');
            openModal(form, button.getAttribute('data-student-name'));
        });
    });

    cancelButton.addEventListener('click', closeModal);

    confirmButton.addEventListener('click', () => {
        if (activeForm) {
            activeForm.submit();
        }
    });

    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('open')) {
            closeModal();
        }
    });
})();

// ── Sidebar mobile toggle ──
(() => {
    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    if (!sidebar || !toggle || !overlay) return;

    const openSidebar = () => {
        sidebar.classList.add('open');
        overlay.classList.add('open');
        document.body.style.overflow = 'hidden';
    };

    const closeSidebar = () => {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
        document.body.style.overflow = '';
    };

    toggle.addEventListener('click', () => {
        sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
    });

    overlay.addEventListener('click', closeSidebar);

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar.classList.contains('open')) {
            closeSidebar();
        }
    });
})();

// Notification dropdown
(() => {
    const toggle = document.getElementById('notificationToggle');
    const panel = document.getElementById('notificationPanel');
    const seenForm = document.getElementById('notificationSeenForm');
    const profileToggle = document.getElementById('profileToggle');
    const profilePanel = document.getElementById('profilePanel');
    let seenMarked = false;

    if (!toggle || !panel) {
        return;
    }

    const markSeen = () => {
        if (!seenForm || seenMarked) {
            return;
        }

        seenMarked = true;

        fetch(seenForm.action, {
            method: 'POST',
            body: new FormData(seenForm),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
            },
        }).then(() => {
            document.querySelector('.topbar-notification-badge')?.remove();
            document.querySelectorAll('.notification-item.is-unread').forEach((item) => {
                item.classList.remove('is-unread');
                item.classList.add('is-read');
            });
        }).catch(() => {
            seenMarked = false;
        });
    };

    const openPanel = () => {
        if (profilePanel && profileToggle) {
            profilePanel.classList.remove('open');
            profilePanel.setAttribute('aria-hidden', 'true');
            profileToggle.setAttribute('aria-expanded', 'false');
        }
        panel.classList.add('open');
        panel.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');
        markSeen();
    };

    const closePanel = () => {
        panel.classList.remove('open');
        panel.setAttribute('aria-hidden', 'true');
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', (event) => {
        event.stopPropagation();
        panel.classList.contains('open') ? closePanel() : openPanel();
    });

    panel.addEventListener('click', (event) => {
        event.stopPropagation();
    });

    if (profileToggle && profilePanel) {
        const openProfile = () => {
            closePanel();
            profilePanel.classList.add('open');
            profilePanel.setAttribute('aria-hidden', 'false');
            profileToggle.setAttribute('aria-expanded', 'true');
        };

        const closeProfile = () => {
            profilePanel.classList.remove('open');
            profilePanel.setAttribute('aria-hidden', 'true');
            profileToggle.setAttribute('aria-expanded', 'false');
        };

        profileToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            profilePanel.classList.contains('open') ? closeProfile() : openProfile();
        });

        profilePanel.addEventListener('click', (event) => {
            event.stopPropagation();
        });

        document.addEventListener('click', () => {
            closePanel();
            closeProfile();
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                closePanel();
                closeProfile();
            }
        });
        return;
    }

    document.addEventListener('click', closePanel);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && panel.classList.contains('open')) {
            closePanel();
        }
    });
})();
</script>

{{-- ═══════════════════════════════════════════════════════════
     FLOATING MESSAGING WIDGET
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

    /* Announcements */
    .ann-form{padding:12px;border-bottom:1px solid #e5e7eb;background:#f8fafc}
    .ann-form input,.ann-form textarea{width:100%;padding:8px 10px;border:1px solid #e2e8f0;border-radius:10px;font-size:12px;font-family:inherit;resize:none;outline:none;transition:border-color .15s;box-sizing:border-box}
    .ann-form input:focus,.ann-form textarea:focus{border-color:#2f6df6}
    .ann-form textarea{margin-top:6px;height:50px}
    .ann-form-row{display:flex;align-items:center;gap:8px;margin-top:8px}
    .ann-form select{padding:6px 8px;border:1px solid #e2e8f0;border-radius:8px;font-size:11px;font-family:inherit;outline:none;background:#fff}
    .ann-form button{margin-left:auto;padding:6px 14px;border:none;border-radius:8px;background:linear-gradient(135deg,#2f6df6,#5e3ff5);color:#fff;font-size:11px;font-weight:700;font-family:'Outfit',sans-serif;cursor:pointer;transition:transform .15s}
    .ann-form button:hover{transform:scale(1.03)}

    .ann-list{padding:8px}
    .ann-item{padding:10px 12px;border-radius:12px;border:1px solid #e5e7eb;margin-bottom:6px;position:relative;transition:background .15s}
    .ann-item:hover{background:#f8fafc}
    .ann-item-title{font-size:12px;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:6px}
    .ann-item-title .ann-priority{display:inline-block;padding:2px 6px;border-radius:4px;font-size:9px;font-weight:800;text-transform:uppercase}
    .ann-priority.important{background:#fef2f2;color:#dc2626}
    .ann-priority.normal{background:#f0f9ff;color:#0284c7}
    .ann-item-msg{font-size:11.5px;color:#475569;margin-top:4px;line-height:1.4}
    .ann-item-meta{font-size:10px;color:#94a3b8;margin-top:4px}
    .ann-item-del{position:absolute;top:8px;right:8px;background:none;border:none;cursor:pointer;color:#94a3b8;transition:color .15s;padding:2px}
    .ann-item-del:hover{color:#ef4444}
    .ann-item-del svg{width:14px;height:14px;fill:currentColor}

    /* Conversations list */
    .conv-list{padding:6px}
    .conv-item{display:flex;align-items:center;gap:10px;padding:10px;border-radius:12px;cursor:pointer;transition:background .15s;border:1px solid transparent}
    .conv-item:hover{background:#f1f5f9;border-color:#e2e8f0}
    .conv-avatar{width:34px;height:34px;border-radius:50%;display:flex;align-items:center;justify-content:center;background:linear-gradient(135deg,#5c7cff,#7d4eff);color:#fff;font-size:11px;font-weight:800;font-family:'Outfit',sans-serif;flex-shrink:0;overflow:hidden}
    .conv-avatar img{width:100%;height:100%;object-fit:cover}
    .conv-info{flex:1;min-width:0}
    .conv-name{font-size:12.5px;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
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
        <button class="msg-tab active" data-tab="announcements">📢 Announcements <span class="tab-badge" id="annBadge" style="display:none">0</span></button>
        <button class="msg-tab" data-tab="messages">💬 Messages <span class="tab-badge" id="dmBadge" style="display:none">0</span></button>
    </div>
    <div class="msg-body" id="msgBody">
        {{-- Dynamic content loaded via JS --}}
    </div>
</div>

<script>
(function(){
    const fab = document.getElementById('msgFab');
    const panel = document.getElementById('msgPanel');
    const closeBtn = document.getElementById('msgPanelClose');
    const body = document.getElementById('msgBody');
    const fabBadge = document.getElementById('msgFabBadge');
    const annBadge = document.getElementById('annBadge');
    const dmBadge = document.getElementById('dmBadge');
    const tabs = document.querySelectorAll('.msg-tab');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    let currentTab = 'announcements';
    let currentChatUserId = null;
    let pollInterval = null;

    // Toggle panel
    fab.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = panel.classList.toggle('open');
        if (isOpen) {
            loadTab(currentTab);
            startPolling();
        } else {
            stopPolling();
        }
    });

    closeBtn.addEventListener('click', () => { panel.classList.remove('open'); stopPolling(); });

    // Tabs
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            currentTab = tab.dataset.tab;
            currentChatUserId = null;
            loadTab(currentTab);
        });
    });

    // ── Load Tab Content ──
    function loadTab(tab) {
        if (tab === 'announcements') loadAnnouncements();
        else loadConversations();
    }

    // ── ANNOUNCEMENTS ──
    async function loadAnnouncements() {
        body.innerHTML = '<div class="msg-empty"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>Loading...</div>';
        try {
            const res = await fetch('/api/announcements');
            const data = await res.json();
            let html = `<div class="ann-form">
                <input type="text" id="annTitle" placeholder="Announcement title..." maxlength="255">
                <textarea id="annMsg" placeholder="Write your announcement..." maxlength="1000"></textarea>
                <div class="ann-form-row">
                    <select id="annPriority"><option value="normal">Normal</option><option value="important">Important</option></select>
                    <button onclick="window._postAnnouncement()">Post</button>
                </div>
            </div><div class="ann-list">`;
            if (data.length === 0) {
                html += '<div class="msg-empty" style="padding:28px"><svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>No announcements yet</div>';
            } else {
                data.forEach(a => {
                    html += `<div class="ann-item">
                        <div class="ann-item-title">${esc(a.title)} <span class="ann-priority ${a.priority}">${a.priority}</span></div>
                        <div class="ann-item-msg">${esc(a.message)}</div>
                        <div class="ann-item-meta">${a.creator} · ${a.created_at}</div>
                        <button class="ann-item-del" onclick="window._deleteAnn(${a.id})"><svg viewBox="0 0 24 24"><path d="M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z"/></svg></button>
                    </div>`;
                });
            }
            html += '</div>';
            body.innerHTML = html;
        } catch(e) { body.innerHTML = '<div class="msg-empty">Failed to load</div>'; }
    }

    window._postAnnouncement = async function() {
        const title = document.getElementById('annTitle')?.value?.trim();
        const message = document.getElementById('annMsg')?.value?.trim();
        const priority = document.getElementById('annPriority')?.value;
        if (!title || !message) return;
        await fetch('/api/announcements', {
            method: 'POST',
            headers: {'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':csrfToken},
            body: JSON.stringify({title, message, priority})
        });
        loadAnnouncements();
    };

    window._deleteAnn = async function(id) {
        if (!confirm('Delete this announcement?')) return;
        await fetch(`/api/announcements/${id}`, { method:'DELETE', headers:{'Accept':'application/json','X-CSRF-TOKEN':csrfToken} });
        loadAnnouncements();
    };

    // ── CONVERSATIONS ──
    async function loadConversations() {
        body.innerHTML = '<div class="msg-empty"><svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"/></svg>Loading...</div>';
        try {
            const res = await fetch('/api/messages/conversations');
            const data = await res.json();
            if (data.length === 0) {
                body.innerHTML = '<div class="msg-empty"><svg viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>No conversations yet</div>';
                return;
            }
            let html = '<div class="conv-list">';
            data.forEach(c => {
                const avatar = c.photo
                    ? `<img src="${c.photo}" alt="${esc(c.name)}">`
                    : esc(c.initials);
                const unread = c.unread > 0 ? `<span class="conv-unread">${c.unread}</span>` : '';
                html += `<div class="conv-item" onclick="window._openChat(${c.user_id}, '${esc(c.name)}', '${c.role}', '${c.photo||''}', '${esc(c.initials)}')">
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
    window._openChat = async function(userId, name, role, photo, initials) {
        currentChatUserId = userId;
        const avatarHtml = photo
            ? `<div class="conv-avatar"><img src="${photo}" alt="${esc(name)}"></div>`
            : `<div class="conv-avatar">${esc(initials)}</div>`;

        body.innerHTML = `
            <div class="chat-header">
                <button class="chat-back" onclick="window._backToConvos()"><svg viewBox="0 0 24 24"><path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z"/></svg></button>
                ${avatarHtml}
                <div><div class="chat-user-name">${esc(name)}</div><div class="chat-user-role">${role}</div></div>
            </div>
            <div class="chat-messages" id="chatMessages"><div class="msg-empty">Loading...</div></div>
            <div class="chat-input-area">
                <input class="chat-input" id="chatInput" placeholder="Type a message..." maxlength="1000">
                <button class="chat-send" onclick="window._sendMsg(${userId})"><svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg></button>
            </div>`;

        // Load messages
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
        } catch(e) {}

        // Enter key
        document.getElementById('chatInput')?.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); window._sendMsg(userId); }
        });
        document.getElementById('chatInput')?.focus();
        fetchUnread();
    };

    window._backToConvos = function() {
        currentChatUserId = null;
        loadConversations();
    };

    window._sendMsg = async function(userId) {
        const input = document.getElementById('chatInput');
        const text = input?.value?.trim();
        if (!text) return;
        input.value = '';

        // Optimistic add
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

    // ── Unread badge polling ──
    async function fetchUnread() {
        try {
            const res = await fetch('/api/messages/unread-count');
            const d = await res.json();
            const total = d.messages;
            fabBadge.textContent = total;
            fabBadge.classList.toggle('show', total > 0);
            dmBadge.textContent = d.messages;
            dmBadge.style.display = d.messages > 0 ? 'inline-flex' : 'none';
        } catch(e) {}
    }

    function startPolling() { fetchUnread(); pollInterval = setInterval(() => {
        fetchUnread();
        if (currentChatUserId && currentTab === 'messages') { window._openChat(currentChatUserId, '', '', '', ''); }
    }, 15000); }
    function stopPolling() { clearInterval(pollInterval); }

    // Escape to close
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && panel.classList.contains('open')) { panel.classList.remove('open'); stopPolling(); } });

    // Click outside to close
    document.addEventListener('click', (e) => {
        const path = e.composedPath();
        if (panel.classList.contains('open') && !path.includes(panel) && !path.includes(fab)) {
            panel.classList.remove('open');
            stopPolling();
        }
    });

    // HTML escape
    function esc(s) { const d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; }

    // Initial unread check
    fetchUnread();
    setInterval(fetchUnread, 30000);
})();
</script>

@stack('page-scripts')
</body>
</html>
