<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information System</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Sora:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        }

        body { font-family: 'DM Sans', sans-serif; background: var(--gray-50); color: var(--gray-800); min-height: 100vh; }

        /* NAV */
        nav { background: var(--white); border-bottom: 1px solid var(--gray-200); position: sticky; top: 0; z-index: 100; box-shadow: var(--shadow-sm); }
        .nav-inner { max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; padding: 0 24px; height: 62px; }
        .nav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .nav-icon { width: 36px; height: 36px; background: var(--blue-500); border-radius: 8px; display: flex; align-items: center; justify-content: center; }
        .nav-icon svg { width: 20px; height: 20px; fill: white; }
        .nav-brand-text { font-family: 'Sora', sans-serif; font-size: 16px; font-weight: 700; color: var(--blue-900); letter-spacing: -.3px; }
        .nav-brand-text span { color: var(--blue-500); }
        .nav-brand-wrap { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }
        .nav-links { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .nav-link { text-decoration: none; font-size: 14px; font-weight: 500; color: var(--gray-600); padding: 7px 14px; border-radius: 7px; transition: background .15s, color .15s; }
        .nav-link:hover, .nav-link.active { background: var(--blue-50); color: var(--blue-500); }
        .nav-btn { display: flex; align-items: center; gap: 6px; background: var(--blue-500); color: white; text-decoration: none; font-size: 13.5px; font-weight: 600; padding: 8px 16px; border-radius: 8px; transition: background .15s, transform .1s; }
        .nav-btn:hover { background: var(--blue-700); transform: translateY(-1px); }
        .nav-btn svg { width: 15px; height: 15px; fill: white; }

        /* PAGE */
        .page { max-width: 1200px; margin: 0 auto; padding: 36px 24px 64px; }
        .page-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 28px; gap: 16px; flex-wrap: wrap; }
        .page-heading { display: flex; flex-direction: column; gap: 4px; }
        .page-title-row { display: flex; align-items: baseline; gap: 12px; flex-wrap: wrap; }
        .page-header-meta { display: flex; align-items: center; justify-content: flex-end; gap: 8px; flex-wrap: wrap; }
        .page-title { font-family: 'Sora', sans-serif; font-size: 24px; font-weight: 700; color: var(--blue-900); letter-spacing: -.4px; }
        .page-subtitle { font-size: 14px; color: var(--gray-400); margin-top: 3px; }
        .time-inline {
            display: inline-flex;
            align-items: baseline;
            gap: 8px;
            padding: 0 4px 0 0;
            color: var(--gray-600);
            white-space: nowrap;
        }
        .time-inline-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--blue-500);
        }
        .time-inline-value {
            font-family: 'Sora', sans-serif;
            font-size: 13px;
            font-weight: 700;
            color: var(--blue-900);
            line-height: 1;
        }
        .time-inline-date {
            font-size: 10px;
            color: var(--gray-400);
        }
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

        /* CARD */
        .card { background: var(--white); border: 1px solid var(--gray-200); border-radius: 14px; box-shadow: var(--shadow-md); overflow: hidden; }
        .card-body { padding: 28px 32px; }
        .card-header { padding: 18px 28px; border-bottom: 1px solid var(--gray-100); display: flex; align-items: center; justify-content: space-between; }
        .card-title { font-family: 'Sora', sans-serif; font-size: 15px; font-weight: 700; color: var(--blue-900); }

        /* STATS */
        .stats-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card { background: var(--white); border: 1px solid var(--gray-200); border-radius: 12px; padding: 20px 22px; box-shadow: var(--shadow-sm); position: relative; overflow: hidden; }
        .stat-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background: var(--blue-500); }
        .stat-card.green::before { background: var(--success); }
        .stat-card.orange::before { background: var(--warning); }
        .stat-card.red::before { background: var(--danger); }
        .stat-label { font-size: 11.5px; font-weight: 600; color: var(--gray-400); text-transform: uppercase; letter-spacing: .5px; }
        .stat-value { font-family: 'Sora', sans-serif; font-size: 28px; font-weight: 700; color: var(--blue-900); margin-top: 4px; }
        .stat-accent { color: var(--blue-500); }

        /* TABLE */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        thead tr { background: var(--blue-50); border-bottom: 2px solid var(--blue-100); }
        th { padding: 13px 16px; text-align: left; font-family: 'Sora', sans-serif; font-size: 11.5px; font-weight: 600; color: var(--blue-700); text-transform: uppercase; letter-spacing: .6px; white-space: nowrap; }
        td { padding: 13px 16px; border-bottom: 1px solid var(--gray-100); vertical-align: middle; }
        tbody tr { transition: background .12s; }
        tbody tr:hover { background: var(--blue-50); }
        tbody tr:last-child td { border-bottom: none; }
        .td-name { font-weight: 600; color: var(--gray-800); }
        .td-id { font-size: 12px; color: var(--gray-400); font-weight: 500; }
        .badge { display: inline-block; padding: 3px 10px; background: var(--blue-100); color: var(--blue-700); border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-year { background: #fef3c7; color: #92400e; }

        /* ACTIONS */
        .actions { display: flex; align-items: center; gap: 8px; }
        .btn-edit { display: inline-flex; align-items: center; gap: 5px; padding: 5px 11px; border-radius: 7px; font-size: 12px; font-weight: 600; background: var(--blue-50); color: var(--blue-500); text-decoration: none; border: 1px solid var(--blue-100); transition: background .15s; }
        .btn-edit:hover { background: var(--blue-100); }
        .btn-edit svg { width: 12px; height: 12px; fill: var(--blue-500); }
        .btn-delete { display: inline-flex; align-items: center; gap: 5px; padding: 5px 11px; border-radius: 7px; font-size: 12px; font-weight: 600; background: var(--danger-light); color: var(--danger); border: 1px solid #fecaca; cursor: pointer; transition: background .15s; font-family: inherit; }
        .btn-delete:hover { background: #fca5a5; }
        .btn-delete svg { width: 12px; height: 12px; fill: var(--danger); }

        /* FORM */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group.full { grid-column: 1 / -1; }
        label { font-size: 13px; font-weight: 600; color: var(--gray-600); }
        input[type="text"], input[type="number"], select {
            width: 100%; padding: 10px 14px; border: 1.5px solid var(--gray-200); border-radius: 8px;
            font-size: 14px; font-family: inherit; color: var(--gray-800); background: var(--white); outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        input:focus, select:focus { border-color: var(--blue-400); box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
        input.is-invalid, select.is-invalid { border-color: var(--danger); }
        input::placeholder { color: var(--gray-400); }
        .invalid-feedback { font-size: 12px; color: var(--danger); font-weight: 500; margin-top: 2px; }
        .form-actions { display: flex; gap: 12px; margin-top: 8px; }

        /* BUTTONS */
        .btn-primary { padding: 10px 24px; background: var(--blue-500); color: white; border: none; border-radius: 8px; font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; transition: background .15s, transform .1s; }
        .btn-primary:hover { background: var(--blue-700); transform: translateY(-1px); }
        .btn-secondary { padding: 10px 20px; background: var(--white); color: var(--gray-600); border: 1.5px solid var(--gray-200); border-radius: 8px; font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; transition: background .15s; }
        .btn-secondary:hover { background: var(--gray-100); }
        .btn-export { display: inline-flex; align-items: center; gap: 4px; padding: 5px 9px; border-radius: 8px; font-size: 10.5px; font-weight: 600; text-decoration: none; border: 1.5px solid; transition: background .15s; cursor: pointer; font-family: inherit; min-height: 32px; }
        .btn-export-csv { background: #f0fdf4; color: #166534; border-color: #bbf7d0; }
        .btn-export-csv:hover { background: #dcfce7; }
        .btn-export-pdf { background: #fff7ed; color: #9a3412; border-color: #fed7aa; }
        .btn-export-pdf:hover { background: #ffedd5; }
        .btn-export svg { width: 11px; height: 11px; fill: currentColor; }

        /* SEARCH BAR */
        .search-bar { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; align-items: center; }
        .search-input-wrap { position: relative; flex: 1; min-width: 200px; }
        .search-input-wrap svg { display: none; }
        .search-input { width: 100%; padding: 11px 14px; border: 1.5px solid var(--gray-200); border-radius: 8px; font-size: 14px; font-family: inherit; outline: none; transition: border-color .15s; }
        .search-input:focus { border-color: var(--blue-400); box-shadow: 0 0 0 3px rgba(59,130,246,.12); }
        .search-input::placeholder { color: var(--gray-400); }
        .filter-select { padding: 9px 14px; border: 1.5px solid var(--gray-200); border-radius: 8px; font-size: 14px; font-family: inherit; outline: none; background: white; color: var(--gray-800); min-width: 150px; }
        .filter-select:focus { border-color: var(--blue-400); }

        /* PAGINATION */
        .pagination-wrap { display: flex; justify-content: space-between; align-items: center; padding: 16px 20px; border-top: 1px solid var(--gray-100); font-size: 13px; color: var(--gray-600); flex-wrap: wrap; gap: 12px; }
        .pagination { display: flex; gap: 4px; }
        .pagination a, .pagination span { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 7px; font-size: 13px; font-weight: 600; text-decoration: none; border: 1.5px solid var(--gray-200); color: var(--gray-600); transition: all .15s; }
        .pagination a:hover { background: var(--blue-50); border-color: var(--blue-400); color: var(--blue-500); }
        .pagination .active { background: var(--blue-500); border-color: var(--blue-500); color: white; }
        .pagination .disabled { opacity: .4; pointer-events: none; }

        /* ALERT */
        .alert { padding: 13px 18px; border-radius: 9px; font-size: 14px; font-weight: 500; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; animation: slideIn .3s ease; }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
        .alert svg { width: 16px; height: 16px; fill: currentColor; flex-shrink: 0; }
        @keyframes slideIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }

        /* EMPTY */
        .empty { text-align: center; padding: 64px 24px; color: var(--gray-400); }
        .empty svg { width: 48px; height: 48px; margin: 0 auto 16px; fill: var(--gray-200); display: block; }

        /* DIVIDER */
        .section-divider { height: 1px; background: var(--gray-100); margin: 24px 0; }

        /* EXPORT ROW */
        .export-row { display: flex; gap: 6px; flex-wrap: wrap; }

        @media (max-width: 768px) {
            .stats-row { grid-template-columns: 1fr 1fr; }
            .form-grid { grid-template-columns: 1fr; }
            .page-header { flex-direction: column; align-items: flex-start; }
            .page-title-row { gap: 8px; }
            .nav-inner { height: auto; padding-top: 12px; padding-bottom: 12px; align-items: flex-start; }
            .nav-brand-wrap { width: 100%; gap: 8px; }
            .nav-links { width: 100%; justify-content: flex-start; gap: 10px; }
            .page-header-meta { width: 100%; justify-content: flex-start; }
            .time-inline {
                width: 100%;
                justify-content: flex-start;
                flex-wrap: wrap;
                gap: 4px 8px;
            }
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
        }
    </style>
</head>
<body>
<nav>
    <div class="nav-inner">
        <div class="nav-brand-wrap">
            <a class="nav-brand" href="/students">
                <div class="nav-icon">
                    <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zM5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
                </div>
                <span class="nav-brand-text">Student<span>IS</span></span>
            </a>
        </div>
        <div class="nav-links">
            <a href="/students" class="nav-link {{ request()->is('students') && !request()->is('students/create') ? 'active' : '' }}">Students</a>
            <a href="/students?modal=create" class="nav-btn" id="openCreateStudentModal">
                <svg viewBox="0 0 24 24"><path d="M19 13h-6v6h-2v-6H5v-2h6V5h2v6h6v2z"/></svg>
                Add Student
            </a>
        </div>
    </div>
</nav>

<div class="page">
    @if(session('success'))
        <div class="alert alert-success">
            <svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">
            <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>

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
</script>
</body>
</html>
