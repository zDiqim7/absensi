<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $students = Student::query()
            ->with(['schoolClass.major', 'activeCard'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->string('q');
                $query->where(fn ($q) => $q
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('student_number', 'like', "%{$term}%"));
            })
            ->when($request->filled('class_id'), fn ($query) => $query->where('class_id', $request->class_id))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'classes' => SchoolClass::orderBy('name')->with('major')->get(),
            'filters' => $request->only(['q', 'class_id']),
        ]);
    }

    public function create(): View
    {
        return view('students.form', [
            'student' => new Student,
            'classes' => SchoolClass::orderBy('name')->with('major')->get(),
        ]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $student = Student::create($request->validatedExceptPhoto());

        if ($photo = $request->file('photo')) {
            $student->update(['photo_path' => $photo->store('photos', 'public')]);
        }

        return redirect()
            ->route('students.edit', $student)
            ->with('status', 'Siswa ditambahkan. Terbitkan kartu QR untuk siswa ini.');
    }

    public function edit(Student $student): View
    {
        return view('students.form', [
            'student' => $student->load(['schoolClass.major', 'cards' => fn ($q) => $q->orderByDesc('created_at')]),
            'classes' => SchoolClass::orderBy('name')->with('major')->get(),
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validatedExceptPhoto());

        if ($photo = $request->file('photo')) {
            if ($student->photo_path) {
                Storage::disk('public')->delete($student->photo_path);
            }

            $student->update(['photo_path' => $photo->store('photos', 'public')]);
        }

        return redirect()->route('students.edit', $student)->with('status', 'Data siswa diperbarui.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        if ($student->attendanceRecords()->exists()) {
            return redirect()
                ->route('students.edit', $student)
                ->with('error', 'Siswa sudah memiliki riwayat absensi. Nonaktifkan saja, jangan dihapus.');
        }

        if ($student->photo_path) {
            Storage::disk('public')->delete($student->photo_path);
        }

        $student->delete();

        return redirect()->route('students.index')->with('status', 'Siswa dihapus.');
    }
}
