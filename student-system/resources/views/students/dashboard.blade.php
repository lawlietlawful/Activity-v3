@extends('layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Overview of your Student Information System</p>
    </div>
    <div class="export-row">
        <a href="/students/export/csv" class="btn-export btn-export-csv">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8l-6-6zm-1 1.5L18.5 9H13V3.5zM8 13h8v1.5H8V13zm0 3h5v1.5H8V16zm0-6h2v1.5H8V10z"/></svg>
            Export CSV
        </a>
        <a href="/students/export/pdf" class="btn-export btn-export-pdf">
            <svg viewBox="0 0 24 24"><path d="M20 2H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-8.5 7.5c0 .83-.67 1.5-1.5 1.5H9v2H7.5V9H10c.83 0 1.5.67 1.5 1.5v1zm5 2c0 .83-.67 1.5-1.5 1.5h-2.5V9H15c.83 0 1.5.67 1.5 1.5v3zm4-3H19v1h1.5V11H19v2h-1.5V9h3v1.5zM9 10.5h1v-1H9v1zM4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm10 5.5h1v-3h-1v3z"/></svg>
            Export PDF
        </a>
    </div>
</div>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-label">Total Students</div>
        <div class="stat-value">{{ $totalStudents }}<span class="stat-accent">.</span></div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Registered</div>
        <div class="stat-value" style="color:#166534;">{{ $registeredAccounts }}<span style="color:var(--success);">.</span></div>
    </div>
    <div class="stat-card orange">
        <div class="stat-label">Pending Signup</div>
        <div class="stat-value" style="color:#92400e;">{{ $pendingSignupCount }}<span style="color:var(--warning);">.</span></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Courses</div>
        <div class="stat-value">{{ $totalCourses }}<span class="stat-accent">.</span></div>
    </div>
</div>

<div class="charts-grid">
    <div class="card">
        <div class="card-header">
            <span class="card-title">System Status Widget</span>
        </div>
        <div class="card-body" style="padding-top:22px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
                <div style="padding:14px 16px;border:1px solid var(--gray-100);border-radius:14px;background:var(--gray-50);">
                    <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--gray-400);margin-bottom:8px;">Current Admin</div>
                    <div style="font-family:'Sora',sans-serif;font-size:18px;font-weight:700;color:var(--blue-900);">{{ $currentAdmin->name }}</div>
                    <div style="font-size:13px;color:var(--gray-400);margin-top:4px;">{{ $currentAdmin->username }}</div>
                </div>
                <div style="padding:14px 16px;border:1px solid var(--gray-100);border-radius:14px;background:var(--gray-50);">
                    <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--gray-400);margin-bottom:8px;">Active Sessions</div>
                    <div style="font-family:'Sora',sans-serif;font-size:18px;font-weight:700;color:var(--blue-900);">{{ $activeSessions }}</div>
                    <div style="font-size:13px;color:var(--gray-400);margin-top:4px;">Based on active database sessions</div>
                </div>
                <div style="padding:14px 16px;border:1px solid var(--gray-100);border-radius:14px;background:var(--gray-50);">
                    <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--gray-400);margin-bottom:8px;">Last Backup / Export</div>
                    <div style="font-family:'Sora',sans-serif;font-size:18px;font-weight:700;color:var(--blue-900);">{{ $lastExportStatus['label'] }}</div>
                    <div style="font-size:13px;color:var(--gray-400);margin-top:4px;">{{ $lastExportStatus['time'] }}</div>
                </div>
                <div style="padding:14px 16px;border:1px solid var(--gray-100);border-radius:14px;background:var(--gray-50);">
                    <div style="font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--gray-400);margin-bottom:8px;">Current Date & Time</div>
                    <div style="font-family:'Sora',sans-serif;font-size:18px;font-weight:700;color:var(--blue-900);">{{ now()->format('F d, Y') }}</div>
                    <div style="font-size:13px;color:var(--gray-400);margin-top:4px;">{{ now()->format('g:i A') }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="charts-grid">
    <div class="chart-card">
        <div class="card-header">
            <span class="card-title">Students per Course</span>
        </div>
        <div class="chart-body">
            <canvas id="courseChart" height="220"></canvas>
        </div>
    </div>
    <div class="chart-card">
        <div class="card-header">
            <span class="card-title">Registration Status</span>
        </div>
        <div class="chart-body">
            <canvas id="registrationChart" height="220"></canvas>
        </div>
    </div>
</div>

<div class="charts-grid">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Recent Students</span>
            <a href="/students" style="font-size:13px;color:var(--blue-500);text-decoration:none;font-weight:700;">View all</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Course</th>
                        <th>Account</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentStudents as $student)
                    <tr>
                        <td><span class="td-id" style="font-family:'Sora',sans-serif;font-weight:700;color:var(--blue-500);font-size:13px;">{{ $student->student_id }}</span></td>
                        <td><div class="td-name">{{ $student->first_name }} {{ $student->last_name }}</div></td>
                        <td><span class="badge">{{ $student->course }}</span></td>
                        <td>
                            @if($student->user)
                                <span class="badge" style="background:#dcfce7;color:#166534;">Registered</span>
                            @else
                                <span class="badge" style="background:#fef3c7;color:#92400e;">Pending Signup</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:28px;color:var(--gray-400);">No students yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">Pending Signup List</span>
            <a href="/students" style="font-size:13px;color:var(--blue-500);text-decoration:none;font-weight:700;">Manage students</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Full Name</th>
                        <th>Course</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pendingSignupStudents as $student)
                    <tr>
                        <td><span class="td-id" style="font-family:'Sora',sans-serif;font-weight:700;color:var(--blue-500);font-size:13px;">{{ $student->student_id }}</span></td>
                        <td><div class="td-name">{{ $student->first_name }} {{ $student->last_name }}</div></td>
                        <td><span class="badge">{{ $student->course }}</span></td>
                        <td><span class="badge" style="background:#fef3c7;color:#92400e;">Pending Signup</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:28px;color:var(--gray-400);">All students are already registered.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const blueShades = ['#2563eb', '#3b82f6', '#60a5fa', '#93c5fd', '#bfdbfe', '#1a4a8f', '#1d4ed8', '#0f2f5e'];

const courseLabels = @json($courseData->pluck('course'));
const courseCounts = @json($courseData->pluck('total'));
new Chart(document.getElementById('courseChart'), {
    type: 'doughnut',
    data: {
        labels: courseLabels,
        datasets: [{
            data: courseCounts,
            backgroundColor: blueShades,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: { family: 'DM Sans', size: 12 },
                    padding: 16
                }
            }
        }
    }
});

const registrationLabels = @json($registrationStatusData->pluck('label'));
const registrationCounts = @json($registrationStatusData->pluck('total'));
new Chart(document.getElementById('registrationChart'), {
    type: 'bar',
    data: {
        labels: registrationLabels,
        datasets: [{
            data: registrationCounts,
            backgroundColor: ['#22c55e', '#f59e0b'],
            borderRadius: 8,
            maxBarThickness: 80
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1,
                    font: { family: 'DM Sans' }
                },
                grid: { color: '#f1f5f9' }
            },
            x: {
                ticks: { font: { family: 'DM Sans' } },
                grid: { display: false }
            }
        }
    }
});
</script>
@endsection
