<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student List - Export</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; font-size: 13px; color: #1e293b; padding: 32px; }
        .header { text-align: center; margin-bottom: 28px; border-bottom: 2px solid #2563eb; padding-bottom: 16px; }
        .header h1 { font-size: 22px; font-weight: 700; color: #0f2f5e; }
        .header p { font-size: 12px; color: #94a3b8; margin-top: 4px; }
        .meta { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 12px; color: #475569; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        thead tr { background: #eff6ff; }
        th { padding: 10px 12px; text-align: left; font-weight: 700; color: #1a4a8f; text-transform: uppercase; font-size: 10px; letter-spacing: .5px; border-bottom: 2px solid #dbeafe; }
        td { padding: 9px 12px; border-bottom: 1px solid #f1f5f9; }
        tr:nth-child(even) { background: #f8fafc; }
        .badge { display: inline-block; padding: 2px 8px; background: #dbeafe; color: #1a4a8f; border-radius: 10px; font-size: 11px; font-weight: 600; }
        .badge-year { background: #fef3c7; color: #92400e; }
        .footer { margin-top: 24px; text-align: center; font-size: 11px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 16px; }
        @media print {
            body { padding: 16px; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<div class="no-print" style="text-align:right;margin-bottom:16px;">
    <button onclick="window.print()" style="padding:8px 20px;background:#2563eb;color:white;border:none;border-radius:6px;font-size:13px;cursor:pointer;font-weight:600;">
        🖨️ Print / Save as PDF
    </button>
    <a href="/students" style="margin-left:8px;padding:8px 16px;background:#f1f5f9;color:#475569;border-radius:6px;text-decoration:none;font-size:13px;font-weight:600;">← Back</a>
</div>

<div class="header">
    <h1>Student Information System</h1>
    <p>Student List Export — Generated on {{ now()->format('F d, Y \a\t h:i A') }}</p>
</div>

<div class="meta">
    <span>Total Students: <strong>{{ $students->count() }}</strong></span>
    <span>Courses: <strong>{{ $students->pluck('course')->unique()->count() }}</strong></span>
    @if(request('search') || request('course'))
        <span>Filters applied</span>
    @endif
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Age</th>
            <th>Course</th>
        </tr>
    </thead>
    <tbody>
        @foreach($students as $index => $student)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $student->first_name }}</td>
            <td>{{ $student->last_name }}</td>
            <td>{{ $student->age }}</td>
            <td><span class="badge">{{ $student->course }}</span></td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    Student Information System &mdash; Exported {{ now()->format('Y-m-d') }}
</div>

</body>
</html>
