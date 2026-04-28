@extends('layouts.app')

@section('content')

<div class="page-header">
    <div class="page-heading">
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Overview of your Student Information System</p>
    </div>
</div>

<div class="page-toolbar">
    <div class="page-header-meta">
        <div class="time-inline" aria-live="polite">
            <span class="time-inline-label">Philippine Time</span>
            <span class="time-inline-value" id="philippineTimeValue">--:--:--</span>
            <span class="time-inline-date" id="philippineTimeDate">Loading Manila time...</span>
        </div>
    </div>
</div>

<div class="dashboard-shell">
    <div class="dashboard-main">
        <div class="dashboard-overview-stack">
            <div class="dashboard-kpi-grid">
                <a href="/students" style="text-decoration:none;color:inherit;display:block;">
                    <div class="stat-card" style="cursor:pointer;height:100%;">
                        <div class="stat-label">Total Students</div>
                        <div class="stat-value">{{ $totalStudents }}<span class="stat-accent">.</span></div>
                    </div>
                </a>
                <a href="/students?status=registered" style="text-decoration:none;color:inherit;display:block;">
                    <div class="stat-card green" style="cursor:pointer;height:100%;">
                        <div class="stat-label">Registered</div>
                        <div class="stat-value" style="color:#166534;">{{ $registeredAccounts }}<span style="color:var(--success);">.</span></div>
                    </div>
                </a>
                <a href="/students?status=pending_signup" style="text-decoration:none;color:inherit;display:block;">
                    <div class="stat-card orange" style="cursor:pointer;height:100%;">
                        <div class="stat-label">Pending Signup</div>
                        <div class="stat-value" style="color:#92400e;">{{ $pendingSignupCount }}<span style="color:var(--warning);">.</span></div>
                    </div>
                </a>
                <a href="/students" style="text-decoration:none;color:inherit;display:block;">
                    <div class="stat-card" style="cursor:pointer;height:100%;">
                        <div class="stat-label">Courses</div>
                        <div class="stat-value">{{ $totalCourses }}<span class="stat-accent">.</span></div>
                    </div>
                </a>
            </div>
        </div>

        <div class="dashboard-section-stack">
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
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(collect($recentStudents)->take(3) as $student)
                            <tr>
                                <td><span class="td-id" style="font-family:'Sora',sans-serif;font-weight:700;color:var(--blue-500);font-size:13px;">{{ $student->student_id }}</span></td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <div class="student-avatar-sm">
                                            @if($student->user && $student->user->profile_photo_path)
                                                <img src="{{ asset($student->user->profile_photo_path) }}" alt="{{ $student->first_name }}">
                                            @else
                                                {{ strtoupper(substr($student->first_name, 0, 1) . substr($student->last_name, 0, 1)) }}
                                            @endif
                                        </div>
                                        <div class="td-name">{{ $student->first_name }} {{ $student->last_name }}</div>
                                    </div>
                                </td>
                                <td><span class="badge">{{ $student->course }}</span></td>
                                <td>
                                    @if($student->user_exists)
                                        <span class="badge" style="background:#dcfce7;color:#166534;">Registered</span>
                                    @else
                                        <span class="badge" style="background:#fef3c7;color:#92400e;">Pending Signup</span>
                                    @endif
                                </td>
                                <td><a href="/students?edit={{ $student->id }}" class="btn-edit">Manage</a></td>
                            </tr>
                            @empty
                            <tr><td colspan="5" style="text-align:center;padding:28px;color:var(--gray-400);">No students yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card dashboard-slim-card">
                <div class="card-header">
                    <span class="card-title">Recent Activity</span>
                </div>
                <div class="card-body" style="padding-top:12px;">
                    @forelse(collect($recentActivity)->take(3) as $activity)
                        <a href="{{ $activity['url'] }}" style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:14px 0;text-decoration:none;color:inherit;{{ !$loop->last ? 'border-bottom:1px solid var(--gray-100);' : '' }}">
                            <div style="min-width:0;">
                                <div style="font-size:14px;font-weight:700;color:var(--blue-900);">{{ $activity['label'] }}</div>
                                <div style="font-size:13px;line-height:1.55;color:var(--gray-600);margin-top:4px;">{{ $activity['message'] }}</div>
                            </div>
                            <div style="font-size:12px;color:var(--gray-400);white-space:nowrap;flex-shrink:0;">{{ $activity['time'] }}</div>
                        </a>
                    @empty
                        <div style="padding:18px 14px;border:1px dashed var(--gray-200);border-radius:14px;text-align:center;font-size:13px;color:var(--gray-400);background:var(--gray-50);">
                            No recent activity yet. Add or update a student to begin tracking admin actions.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="dashboard-secondary-grid">
                <div class="card dashboard-chart-card dashboard-compact-card">
                    <div class="card-header">
                        <span class="card-title">Registration Status</span>
                    </div>
                    <div class="card-body">
                        <div class="dashboard-chart-frame compact">
                            <canvas id="registrationChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="card dashboard-compact-card">
                    <div class="card-header">
                        <span class="card-title">Pending Signup</span>
                        <a href="/students?status=pending_signup" style="font-size:13px;color:var(--blue-500);text-decoration:none;font-weight:700;">Manage</a>
                    </div>
                    <div class="card-body">
                        @forelse($pendingSignupStudents->take(3) as $student)
                            <a href="/students?edit={{ $student->id }}" style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 0;text-decoration:none;color:inherit;{{ !$loop->last ? 'border-bottom:1px solid var(--gray-100);' : '' }}">
                                <div style="min-width:0;">
                                    <div style="font-size:13px;font-weight:700;color:var(--blue-900);">{{ $student->first_name }} {{ $student->last_name }}</div>
                                    <div style="margin-top:3px;font-size:12px;color:var(--gray-400);">{{ $student->student_id }} · {{ $student->course }}</div>
                                </div>
                                <span class="badge" style="background:#fef3c7;color:#92400e;flex-shrink:0;">Review</span>
                            </a>
                        @empty
                            <div style="padding:16px 12px;border:1px dashed var(--gray-200);border-radius:14px;text-align:center;font-size:13px;color:var(--gray-400);background:var(--gray-50);">
                                All students are already registered.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <aside class="dashboard-side">
        <div class="card dashboard-slim-card">
            <div class="card-header">
                <span class="card-title">System Snapshot</span>
            </div>
            <div class="card-body" style="padding-top:14px;">
                <div class="dashboard-snapshot-list">
                    <div class="dashboard-snapshot-item">
                        <div class="stat-label">Current Admin</div>
                        <div>
                            <div class="dashboard-snapshot-item-value">{{ $currentAdmin->name }}</div>
                            <div class="dashboard-snapshot-item-copy">{{ $currentAdmin->username }}</div>
                        </div>
                    </div>
                    <div class="dashboard-snapshot-item">
                        <div class="stat-label">Active Sessions</div>
                        <div>
                            <div class="dashboard-snapshot-item-value" style="color:#166534;">{{ $activeSessions }} active</div>
                            <div class="dashboard-snapshot-item-copy">Current database session activity</div>
                        </div>
                    </div>
                    <div class="dashboard-snapshot-item">
                        <div class="stat-label">Last Export</div>
                        <div>
                            <div class="dashboard-snapshot-item-value" style="color:#92400e;">{{ $lastExportStatus['label'] }}</div>
                            <div class="dashboard-snapshot-item-copy">{{ $lastExportStatus['time'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card dashboard-chart-card">
            <div class="card-header">
                <span class="card-title">Students per Course</span>
            </div>
            <div class="card-body">
                <div class="dashboard-chart-frame">
                    <canvas id="courseChart"></canvas>
                </div>
                <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--gray-100);display:flex;flex-direction:column;gap:10px;">
                    @forelse($topCourses->take(2) as $index => $course)
                        <a href="/students?course={{ urlencode($course->course) }}" style="display:flex;align-items:center;justify-content:space-between;gap:12px;text-decoration:none;color:inherit;">
                            <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                                <div style="width:28px;height:28px;border-radius:9px;background:var(--blue-50);color:var(--blue-500);display:flex;align-items:center;justify-content:center;font-family:'Sora',sans-serif;font-size:12px;font-weight:700;flex-shrink:0;">{{ $index + 1 }}</div>
                                <div style="min-width:0;">
                                    <div style="font-size:13px;font-weight:700;color:var(--blue-900);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $course->course }}</div>
                                    <div style="font-size:11px;color:var(--gray-400);margin-top:1px;">Top enrolled course</div>
                                </div>
                            </div>
                            <div style="font-family:'Sora',sans-serif;font-size:16px;font-weight:700;color:var(--blue-500);flex-shrink:0;">{{ $course->total }}</div>
                        </a>
                    @empty
                        <div style="padding:14px;border:1px dashed var(--gray-200);border-radius:12px;text-align:center;font-size:12px;color:var(--gray-400);background:var(--gray-50);">
                            No course ranking data yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </aside>
</div>

@push('page-scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
<script>
(() => {
    const timeValue = document.getElementById('philippineTimeValue');
    const timeDate = document.getElementById('philippineTimeDate');

    if (!timeValue || !timeDate) {
        return;
    }

    const timeFormatter = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        hour: 'numeric',
        minute: '2-digit',
        second: '2-digit',
        hour12: true,
    });

    const dateFormatter = new Intl.DateTimeFormat('en-PH', {
        timeZone: 'Asia/Manila',
        weekday: 'long',
        month: 'long',
        day: 'numeric',
        year: 'numeric',
    });

    const updatePhilippineTime = () => {
        const now = new Date();
        timeValue.textContent = timeFormatter.format(now);
        timeDate.textContent = `${dateFormatter.format(now)} (GMT+8)`;
    };

    updatePhilippineTime();
    window.setInterval(updatePhilippineTime, 1000);
})();

window.addEventListener('load', () => {
if (typeof Chart === 'undefined') {
    return;
}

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
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    font: { family: 'DM Sans', size: 11 },
                    padding: 12,
                    boxWidth: 12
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
            maxBarThickness: 52
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1,
                    font: { family: 'DM Sans', size: 11 }
                },
                grid: { color: '#f1f5f9' }
            },
            x: {
                ticks: { font: { family: 'DM Sans', size: 11 } },
                grid: { display: false }
            }
        }
    }
});
});
</script>
@endpush
@endsection
