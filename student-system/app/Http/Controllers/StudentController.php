<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name',  'like', "%{$search}%")
                  ->orWhere('last_name',  'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }

        if ($request->filled('course')) {
            $query->where('course', $request->course);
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

        $students    = $query->paginate(5)->withQueryString();
        $courses     = Student::distinct()->pluck('course')->filter()->sort()->values();
        $editStudent = null;

        if ($request->filled('edit')) {
            $editStudent = Student::findOrFail($request->edit);
        }

        $totalStudents      = Student::count();
        $totalCourses = Student::distinct('course')->count('course');
        $recentlyAddedToday = Student::whereDate('created_at', today())->count();

        return view('students.index', compact(
            'students','courses','editStudent',
            'totalStudents','totalCourses','recentlyAddedToday'
        ));
    }

    // ── DASHBOARD ──────────────────────────────────────────────
    public function dashboard()
    {
        $totalStudents = Student::count();
        $totalCourses = Student::distinct('course')->count('course');
        $registeredAccounts = User::where('role', 'student')->count();
        $pendingSignupCount = $totalStudents - $registeredAccounts;
        $recentlyAddedToday = Student::whereDate('created_at', today())->count();
        $addedThisWeek = Student::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $recentStudents = Student::with('user')->latest()->take(5)->get();
        $pendingSignupStudents = Student::with('user')
            ->doesntHave('user')
            ->latest()
            ->take(5)
            ->get();
        $topCourse = Student::selectRaw('course, count(*) as total')
            ->whereNotNull('course')
            ->groupBy('course')
            ->orderByDesc('total')
            ->first();
        $currentAdmin = Auth::user();
        $activeSessions = DB::table('sessions')
            ->where('last_activity', '>=', now()->subMinutes(config('session.lifetime'))->timestamp)
            ->count();
        $lastExportStatus = $this->getLastExportStatus();

        $courseData = Student::selectRaw('course, count(*) as total')
            ->groupBy('course')
            ->orderByDesc('total')
            ->get();

        $registrationStatusData = collect([
            ['label' => 'Registered', 'total' => $registeredAccounts],
            ['label' => 'Pending Signup', 'total' => $pendingSignupCount],
        ]);
        $alerts = [
            [
                'type' => $pendingSignupCount > 0 ? 'warning' : 'success',
                'icon' => 'account',
                'message' => $pendingSignupCount > 0
                    ? "{$pendingSignupCount} students still pending signup."
                    : 'All students already have accounts.',
                'url' => $pendingSignupCount > 0 ? '/students?status=pending_signup' : '/students',
            ],
            [
                'type' => $recentlyAddedToday > 0 ? 'info' : 'neutral',
                'icon' => 'calendar',
                'message' => $recentlyAddedToday > 0
                    ? "{$recentlyAddedToday} new student" . ($recentlyAddedToday > 1 ? 's' : '') . " added today."
                    : 'No new student added today.',
                'url' => '/students?added=today',
            ],
            [
                'type' => $addedThisWeek > 0 ? 'info' : 'neutral',
                'icon' => 'trend',
                'message' => $addedThisWeek > 0
                    ? "{$addedThisWeek} student" . ($addedThisWeek > 1 ? 's' : '') . " added this week."
                    : 'No students added this week.',
                'url' => '/students?added=week',
            ],
            [
                'type' => $topCourse ? 'primary' : 'neutral',
                'icon' => 'course',
                'message' => $topCourse
                    ? "Course with highest enrollment: {$topCourse->course} ({$topCourse->total} students)."
                    : 'No course enrollment data available yet.',
                'url' => $topCourse ? '/students?course=' . urlencode($topCourse->course) : '/students',
            ],
        ];
        $currentAlertHash = sha1(json_encode(array_column($alerts, 'message')));

        if (session('dismissed_alerts_hash') === $currentAlertHash) {
            $alerts = [];
        }

        return view('students.dashboard', compact(
            'totalStudents',
            'totalCourses',
            'registeredAccounts',
            'pendingSignupCount',
            'recentlyAddedToday',
            'recentStudents',
            'pendingSignupStudents',
            'courseData',
            'registrationStatusData',
            'alerts',
            'currentAlertHash',
            'currentAdmin',
            'activeSessions',
            'lastExportStatus'
        ));
    }

    public function clearNotifications(Request $request)
    {
        $request->validate([
            'alert_hash' => 'required|string',
        ]);

        $request->session()->put('dismissed_alerts_hash', $request->alert_hash);

        return back()->with('success', 'Notifications cleared.');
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

        return redirect('/students')->with('success', 'Student updated successfully!');
    }

    // ── DESTROY ─────────────────────────────────────────────────
    public function destroy($id)
    {
        Student::findOrFail($id)->delete();
        return redirect('/students')->with('success', 'Student deleted successfully!');
    }

    // ── EXPORT CSV ──────────────────────────────────────────────
    public function exportCsv(Request $request)
    {
        $query = Student::query();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('first_name','like',"%{$s}%")->orWhere('last_name','like',"%{$s}%"));
        }
        if ($request->filled('course')) $query->where('course', $request->course);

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

        return response()->stream($callback, 200, $headers);
    }

    // ── EXPORT PDF (printable HTML) ──────────────────────────────
    public function exportPdf(Request $request)
    {
        $query = Student::query();
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('first_name','like',"%{$s}%")->orWhere('last_name','like',"%{$s}%"));
        }
        if ($request->filled('course')) $query->where('course', $request->course);

        $students = $query->get();
        $this->recordExportEvent('PDF');
        return view('students.pdf', compact('students'));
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
}
