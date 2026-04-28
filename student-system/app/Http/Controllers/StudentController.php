<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = $this->applyStudentFilters(
            Student::query()
                ->select(['id', 'student_id', 'first_name', 'last_name', 'age', 'course', 'created_at'])
                ->with('user:id,student_id,profile_photo_path')
                ->withExists('user')
                ->latest(),
            $request
        );

        $students = $query->paginate(5)->withQueryString();
        $courses     = Student::distinct()->pluck('course')->filter()->sort()->values();
        $editStudent = null;

        if ($request->filled('edit')) {
            $editStudent = Student::findOrFail($request->edit);
        }

        $totalStudents = Student::count();
        $totalCourses = Student::distinct('course')->count('course');
        $registeredAccounts = Student::has('user')->count();
        $pendingSignupCount = Student::doesntHave('user')->count();
        $recentlyAddedToday = Student::whereDate('created_at', today())->count();
        [$alerts, $notificationIds, $hasUnreadAlerts] = $this->getNotificationFeed();

        return view('students.index', compact(
            'students','courses','editStudent',
            'totalStudents','totalCourses','registeredAccounts','pendingSignupCount','recentlyAddedToday',
            'alerts', 'notificationIds', 'hasUnreadAlerts'
        ));
    }

    // ── DASHBOARD ──────────────────────────────────────────────
    public function dashboard()
    {
        $totalStudents = Student::count();
        $totalCourses = Student::distinct('course')->count('course');
        $registeredAccounts = Student::has('user')->count();
        $pendingSignupCount = Student::doesntHave('user')->count();
        $recentlyAddedToday = Student::whereDate('created_at', today())->count();
        $addedThisWeek = Student::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $recentStudents = Student::query()
            ->take(5)
            ->latest()
            ->with('user:id,student_id,profile_photo_path')
            ->withExists('user')
            ->get(['id', 'student_id', 'first_name', 'last_name', 'course']);
        $pendingSignupStudents = Student::query()
            ->doesntHave('user')
            ->latest()
            ->take(5)
            ->get(['id', 'student_id', 'first_name', 'last_name', 'course']);
        $currentAdmin = Auth::user();
        $activeSessions = DB::table('sessions')
            ->where('last_activity', '>=', now()->subMinutes(config('session.lifetime'))->timestamp)
            ->count();
        $lastExportStatus = $this->getLastExportStatus();

        $courseData = Student::selectRaw('course, count(*) as total')
            ->groupBy('course')
            ->orderByDesc('total')
            ->get();
        $topCourses = $courseData->take(5)->values();
        $recentActivity = $this->getRecentActivity();

        $registrationStatusData = collect([
            ['label' => 'Registered', 'total' => $registeredAccounts],
            ['label' => 'Pending Signup', 'total' => $pendingSignupCount],
        ]);
        [$alerts, $notificationIds, $hasUnreadAlerts] = $this->getNotificationFeed();

        return view('students.dashboard', compact(
            'totalStudents',
            'totalCourses',
            'registeredAccounts',
            'pendingSignupCount',
            'recentlyAddedToday',
            'recentStudents',
            'pendingSignupStudents',
            'courseData',
            'topCourses',
            'recentActivity',
            'registrationStatusData',
            'alerts',
            'notificationIds',
            'hasUnreadAlerts',
            'currentAdmin',
            'activeSessions',
            'lastExportStatus'
        ));
    }

    public function markNotificationsSeen(Request $request)
    {
        $request->validate([
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'required|string',
        ]);

        $state = $this->getNotificationState();

        $seen = collect($state['seen'] ?? [])
            ->merge($request->notification_ids)
            ->unique()
            ->values()
            ->all();

        $state['seen'] = $seen;
        $this->storeNotificationState($state);

        return response()->noContent();
    }

    public function clearNotifications(Request $request)
    {
        $request->validate([
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'required|string',
        ]);

        $state = $this->getNotificationState();

        $dismissed = collect($state['dismissed'] ?? [])
            ->merge($request->notification_ids)
            ->unique()
            ->values()
            ->all();

        $state['dismissed'] = $dismissed;
        $this->storeNotificationState($state);

        return back()->with('success', 'Notifications cleared.');
    }

    public function dismissNotification(Request $request)
    {
        $request->validate([
            'notification_id' => 'required|string',
        ]);

        $state = $this->getNotificationState();

        $dismissed = collect($state['dismissed'] ?? [])
            ->push($request->notification_id)
            ->unique()
            ->values()
            ->all();

        $state['dismissed'] = $dismissed;
        $this->storeNotificationState($state);

        return back()->with('success', 'Notification dismissed.');
    }

    // ── CREATE ──────────────────────────────────────────────────
    public function create()
    {
        return redirect('/students?modal=create');
    }

    // ── STORE ───────────────────────────────────────────────────
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'age'        => 'required|integer|min:1|max:99',
            'course'     => 'required|string|max:100',
        ]);

        $student = Student::create($request->only([
            'first_name',
            'last_name',
            'age',
            'course',
        ]));

        $this->recordActivity(
            'Student added',
            "{$student->first_name} {$student->last_name} was added to {$student->course}.",
            '/students'
        );
        $this->recordNotification(
            'Student added',
            "{$student->first_name} {$student->last_name} was added to {$student->course}.",
            '/students',
            'calendar',
            'info',
            'View student list'
        );

        return redirect('/students')->with('success', "Student added successfully. Generated Student ID: {$student->student_id}");
    }

    // ── EDIT ────────────────────────────────────────────────────
    public function edit($id)
    {
        Student::findOrFail($id);

        return redirect("/students?modal=edit&edit={$id}");
    }

    // ── UPDATE ──────────────────────────────────────────────────
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'age'        => 'required|integer|min:1|max:99',
            'course'     => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return redirect("/students?modal=edit&edit={$id}")
                ->withErrors($validator)
                ->withInput();
        }

        $student->update($request->only([
            'first_name',
            'last_name',
            'age',
            'course',
        ]));

        $this->recordActivity(
            'Student updated',
            "{$student->first_name} {$student->last_name} record was updated.",
            '/students?edit=' . $student->id
        );
        $this->recordNotification(
            'Student updated',
            "{$student->first_name} {$student->last_name} record was updated.",
            '/students?edit=' . $student->id,
            'trend',
            'primary',
            'Review changes'
        );

        return redirect('/students')->with('success', 'Student updated successfully!');
    }

    // ── DESTROY ─────────────────────────────────────────────────
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $studentName = "{$student->first_name} {$student->last_name}";
        $student->delete();

        $this->recordActivity(
            'Student deleted',
            "{$studentName} was removed from the student list.",
            '/students'
        );
        $this->recordNotification(
            'Student deleted',
            "{$studentName} was removed from the student list.",
            '/students',
            'account',
            'warning',
            'Open student list'
        );

        return redirect('/students')->with('success', 'Student deleted successfully!');
    }

    // ── EXPORT CSV ──────────────────────────────────────────────
    public function exportCsv(Request $request)
    {
        $query = $this->applyStudentFilters(Student::query(), $request);

        $students = $query->get();
        $filename = 'students_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($students) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['#', 'Student ID', 'First Name', 'Last Name', 'Age', 'Course', 'Created At']);
            foreach ($students as $i => $s) {
                fputcsv($file, [
                    $i + 1,
                    $s->student_id ?? '—',
                    $s->first_name,
                    $s->last_name,
                    $s->age,
                    $s->course,
                    $s->created_at->format('Y-m-d'),
                ]);
            }
            fclose($file);
        };

        $this->recordExportEvent('CSV');
        $this->recordActivity(
            'CSV exported',
            "Student list was exported as CSV.",
            '/dashboard'
        );
        $this->recordNotification(
            'CSV exported',
            'Student list was exported as CSV.',
            '/dashboard',
            'course',
            'success',
            'Open dashboard'
        );

        return response()->stream($callback, 200, $headers);
    }

    // ── EXPORT PDF (printable HTML) ──────────────────────────────
    public function exportPdf(Request $request)
    {
        $query = $this->applyStudentFilters(Student::query(), $request);

        $students = $query->get();
        $this->recordExportEvent('PDF');
        $this->recordActivity(
            'PDF exported',
            "Student list was exported as PDF.",
            '/dashboard'
        );
        $this->recordNotification(
            'PDF exported',
            'Student list was exported as PDF.',
            '/dashboard',
            'course',
            'success',
            'Open dashboard'
        );
        return view('students.pdf', compact('students'));
    }

    protected function applyStudentFilters(Builder $query, Request $request): Builder
    {
        if ($request->filled('search')) {
            $search = trim($request->string('search')->value());

            $query->where(function (Builder $q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('student_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('course')) {
            $query->where('course', $request->string('course')->value());
        }

        if ($request->filled('status')) {
            if ($request->status === 'pending_signup') {
                $query->doesntHave('user');
            } elseif ($request->status === 'registered') {
                $query->has('user');
            }
        }

        if ($request->filled('added')) {
            if ($request->added === 'today') {
                $query->whereDate('created_at', today());
            } elseif ($request->added === 'week') {
                $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            }
        }

        return $query;
    }

    protected function recordExportEvent(string $type): void
    {
        $path = storage_path('app/private/dashboard-status.json');
        $directory = dirname($path);

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        File::put($path, json_encode([
            'type' => $type,
            'time' => now()->toIso8601String(),
        ]));
    }

    protected function recordActivity(string $label, string $message, string $url = '/dashboard'): void
    {
        $path = storage_path('app/private/dashboard-activity.json');
        $directory = dirname($path);

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $existing = [];

        if (File::exists($path)) {
            $decoded = json_decode(File::get($path), true);

            if (is_array($decoded)) {
                $existing = $decoded;
            }
        }

        array_unshift($existing, [
            'label' => $label,
            'message' => $message,
            'url' => $url,
            'time' => now()->toIso8601String(),
        ]);

        File::put($path, json_encode(array_slice($existing, 0, 10)));
    }

    protected function recordNotification(
        string $label,
        string $message,
        string $url = '/dashboard',
        string $icon = 'account',
        string $type = 'info',
        string $actionLabel = 'Open details'
    ): void {
        $path = storage_path('app/private/dashboard-notifications.json');
        $directory = dirname($path);

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $existing = [];

        if (File::exists($path)) {
            $decoded = json_decode(File::get($path), true);

            if (is_array($decoded)) {
                $existing = $decoded;
            }
        }

        array_unshift($existing, [
            'id' => (string) Str::uuid(),
            'label' => $label,
            'message' => $message,
            'url' => $url,
            'icon' => $icon,
            'type' => $type,
            'action_label' => $actionLabel,
            'time' => now()->toIso8601String(),
        ]);

        File::put($path, json_encode(array_slice($existing, 0, 20)));
    }

    protected function getNotificationFeed(): array
    {
        $notificationsPath = storage_path('app/private/dashboard-notifications.json');
        $state = $this->getNotificationState();
        $dismissedIds = $state['dismissed'] ?? [];
        $seenIds = $state['seen'] ?? [];
        $payload = [];

        if (File::exists($notificationsPath)) {
            $decoded = json_decode(File::get($notificationsPath), true);

            if (is_array($decoded)) {
                $payload = $decoded;
            }
        }

        if (empty($payload)) {
            $payload = $this->getLegacyActivityNotifications();
        }

        $alerts = collect($payload)
            ->filter(fn ($item) => is_array($item) && !empty($item['id']) && !empty($item['message']) && !empty($item['time']))
            ->reject(fn ($item) => in_array($item['id'], $dismissedIds, true))
            ->map(function (array $item) {
                return [
                    'id' => $item['id'],
                    'label' => $item['label'] ?? 'Notification',
                    'message' => $item['message'],
                    'url' => $item['url'] ?? '/dashboard',
                    'icon' => $item['icon'] ?? 'account',
                    'type' => $item['type'] ?? 'info',
                    'action_label' => $item['action_label'] ?? 'Open details',
                    'time' => \Carbon\Carbon::parse($item['time'])->diffForHumans(),
                ];
            })
            ->values();

        $notificationIds = $alerts->pluck('id')->all();
        $hasUnreadAlerts = collect($notificationIds)->diff($seenIds)->isNotEmpty();

        return [$alerts->all(), $notificationIds, $hasUnreadAlerts];
    }

    protected function getNotificationState(): array
    {
        $userId = Auth::id();

        if (!$userId) {
            return ['dismissed' => [], 'seen' => []];
        }

        $path = storage_path("app/private/notification-state/user-{$userId}.json");

        if (!File::exists($path)) {
            return ['dismissed' => [], 'seen' => []];
        }

        $decoded = json_decode(File::get($path), true);

        if (!is_array($decoded)) {
            return ['dismissed' => [], 'seen' => []];
        }

        return [
            'dismissed' => array_values(array_unique(array_filter($decoded['dismissed'] ?? [], 'is_string'))),
            'seen' => array_values(array_unique(array_filter($decoded['seen'] ?? [], 'is_string'))),
        ];
    }

    protected function storeNotificationState(array $state): void
    {
        $userId = Auth::id();

        if (!$userId) {
            return;
        }

        $directory = storage_path('app/private/notification-state');

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true);
        }

        $path = $directory . "/user-{$userId}.json";

        File::put($path, json_encode([
            'dismissed' => array_values(array_unique($state['dismissed'] ?? [])),
            'seen' => array_values(array_unique($state['seen'] ?? [])),
        ]));
    }

    protected function getLegacyActivityNotifications(): array
    {
        $path = storage_path('app/private/dashboard-activity.json');

        if (!File::exists($path)) {
            return [];
        }

        $decoded = json_decode(File::get($path), true);

        if (!is_array($decoded)) {
            return [];
        }

        return collect($decoded)
            ->filter(fn ($item) => is_array($item) && !empty($item['message']) && !empty($item['time']))
            ->map(function (array $item) {
                return [
                    'id' => 'legacy-' . md5(($item['label'] ?? 'notice') . ($item['message'] ?? '') . ($item['time'] ?? '')),
                    'label' => $item['label'] ?? 'Notification',
                    'message' => $item['message'],
                    'url' => $item['url'] ?? '/dashboard',
                    'icon' => $this->inferNotificationIcon($item['label'] ?? '', $item['message'] ?? ''),
                    'type' => $this->inferNotificationType($item['label'] ?? ''),
                    'action_label' => 'Open details',
                    'time' => $item['time'],
                ];
            })
            ->all();
    }

    protected function inferNotificationIcon(string $label, string $message): string
    {
        $haystack = strtolower($label . ' ' . $message);

        if (str_contains($haystack, 'export')) {
            return 'course';
        }

        if (str_contains($haystack, 'update')) {
            return 'trend';
        }

        if (str_contains($haystack, 'add')) {
            return 'calendar';
        }

        return 'account';
    }

    protected function inferNotificationType(string $label): string
    {
        $label = strtolower($label);

        if (str_contains($label, 'delete')) {
            return 'warning';
        }

        if (str_contains($label, 'export')) {
            return 'success';
        }

        if (str_contains($label, 'update')) {
            return 'primary';
        }

        return 'info';
    }

    protected function buildDashboardAlerts(
        int $totalStudents,
        int $registeredAccounts,
        int $recentlyAddedToday,
        int $addedThisWeek,
        ?object $topCourse,
        $latestPendingSignupAt = null,
        $latestStudentAddedAt = null,
        $latestWeeklyAddedAt = null,
        $topCourseLatestAt = null
    ): array {
        $pendingSignupCount = $totalStudents - $registeredAccounts;

        $alerts = [
            [
                'id' => 'pending-signup',
                'type' => $pendingSignupCount > 0 ? 'warning' : 'success',
                'icon' => 'account',
                'action_label' => $pendingSignupCount > 0 ? 'Review students' : 'Open students',
                'message' => $pendingSignupCount > 0
                    ? "{$pendingSignupCount} students still pending signup."
                    : 'All students already have accounts.',
                'url' => $pendingSignupCount > 0 ? '/students?status=pending_signup' : '/students',
                'time' => $pendingSignupCount > 0
                    ? $this->formatAlertTime($latestPendingSignupAt, 'Needs review')
                    : 'Up to date',
            ],
            [
                'id' => 'added-today',
                'type' => $recentlyAddedToday > 0 ? 'info' : 'neutral',
                'icon' => 'calendar',
                'action_label' => $recentlyAddedToday > 0 ? 'View today\'s students' : 'Open students',
                'message' => $recentlyAddedToday > 0
                    ? "{$recentlyAddedToday} new student" . ($recentlyAddedToday > 1 ? 's' : '') . " added today."
                    : 'No new student added today.',
                'url' => '/students?added=today',
                'time' => $recentlyAddedToday > 0
                    ? $this->formatAlertTime($latestStudentAddedAt, 'Today')
                    : 'Today',
            ],
            [
                'id' => 'added-week',
                'type' => $addedThisWeek > 0 ? 'info' : 'neutral',
                'icon' => 'trend',
                'action_label' => $addedThisWeek > 0 ? 'View this week' : 'Open students',
                'message' => $addedThisWeek > 0
                    ? "{$addedThisWeek} student" . ($addedThisWeek > 1 ? 's' : '') . " added this week."
                    : 'No students added this week.',
                'url' => '/students?added=week',
                'time' => $addedThisWeek > 0
                    ? $this->formatAlertTime($latestWeeklyAddedAt, 'This week')
                    : 'This week',
            ],
            [
                'id' => $topCourse ? 'top-course-' . md5((string) $topCourse->course) : 'top-course-empty',
                'type' => $topCourse ? 'primary' : 'neutral',
                'icon' => 'course',
                'action_label' => $topCourse ? 'Open course list' : 'Open students',
                'message' => $topCourse
                    ? "Course with highest enrollment: {$topCourse->course} ({$topCourse->total} students)."
                    : 'No course enrollment data available yet.',
                'url' => $topCourse ? '/students?course=' . urlencode($topCourse->course) : '/students',
                'time' => $topCourse
                    ? $this->formatAlertTime($topCourseLatestAt, 'Latest enrollment snapshot')
                    : 'No data yet',
            ],
        ];

        $dismissedAlertIds = session('dismissed_alert_ids', []);
        $alerts = array_values(array_filter($alerts, fn (array $alert) => !in_array($alert['id'], $dismissedAlertIds, true)));

        $currentAlertHash = sha1(json_encode(array_column($alerts, 'message')));

        $hasUnreadAlerts = !empty($alerts) && session('seen_alerts_hash') !== $currentAlertHash;

        if (session('dismissed_alerts_hash') === $currentAlertHash) {
            $alerts = [];
            $hasUnreadAlerts = false;
        }

        return [$alerts, $currentAlertHash, $hasUnreadAlerts];
    }

    protected function formatAlertTime($timestamp, string $fallback): string
    {
        if (empty($timestamp)) {
            return $fallback;
        }

        return \Carbon\Carbon::parse($timestamp)->diffForHumans();
    }

    protected function getLastExportStatus(): array
    {
        $path = storage_path('app/private/dashboard-status.json');

        if (!File::exists($path)) {
            return [
                'label' => 'No export yet',
                'time' => 'Waiting for first CSV or PDF export',
            ];
        }

        $payload = json_decode(File::get($path), true);

        if (!is_array($payload) || empty($payload['time']) || empty($payload['type'])) {
            return [
                'label' => 'No export yet',
                'time' => 'Waiting for first CSV or PDF export',
            ];
        }

        return [
            'label' => "Last export: {$payload['type']}",
            'time' => \Carbon\Carbon::parse($payload['time'])->format('F d, Y g:i A'),
        ];
    }

    protected function getRecentActivity(): array
    {
        $path = storage_path('app/private/dashboard-activity.json');

        if (!File::exists($path)) {
            return [];
        }

        $payload = json_decode(File::get($path), true);

        if (!is_array($payload)) {
            return [];
        }

        return collect($payload)
            ->filter(fn ($item) => is_array($item) && !empty($item['label']) && !empty($item['message']) && !empty($item['time']))
            ->map(function (array $item) {
                return [
                    'label' => $item['label'],
                    'message' => $item['message'],
                    'url' => $item['url'] ?? '/dashboard',
                    'time' => \Carbon\Carbon::parse($item['time'])->diffForHumans(),
                ];
            })
            ->values()
            ->all();
    }
}
