<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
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
                  ->orWhere('last_name',  'like', "%{$search}%");
            });
        }

        if ($request->filled('course')) {
            $query->where('course', $request->course);
        }

        $students    = $query->paginate(10)->withQueryString();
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

        Student::create($request->only([
            'first_name',
            'last_name',
            'age',
            'course',
        ]));

        return redirect('/students')->with('success', 'Student added successfully!');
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
            fputcsv($file, ['#', 'First Name', 'Last Name', 'Age', 'Course', 'Created At']);
            foreach ($students as $i => $s) {
                fputcsv($file, [
                    $i + 1,
                    $s->first_name,
                    $s->last_name,
                    $s->age,
                    $s->course,
                    $s->created_at->format('Y-m-d'),
                ]);
            }
            fclose($file);
        };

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
        return view('students.pdf', compact('students'));
    }
}
