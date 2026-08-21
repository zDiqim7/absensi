<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSchoolClassRequest;
use App\Http\Requests\UpdateSchoolClassRequest;
use App\Models\Major;
use App\Models\SchoolClass;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    public function index(): View
    {
        return view('classes.index', [
            'classes' => SchoolClass::with(['major'])->withCount('students')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('classes.form', [
            'class' => new SchoolClass,
            'majors' => Major::orderBy('code')->get(),
        ]);
    }

    public function store(StoreSchoolClassRequest $request): RedirectResponse
    {
        SchoolClass::create($request->validated());

        return redirect()->route('classes.index')->with('status', 'Kelas ditambahkan.');
    }

    public function edit(SchoolClass $class): View
    {
        return view('classes.form', [
            'class' => $class,
            'majors' => Major::orderBy('code')->get(),
        ]);
    }

    public function update(UpdateSchoolClassRequest $request, SchoolClass $class): RedirectResponse
    {
        $class->update($request->validated());

        return redirect()->route('classes.index')->with('status', 'Kelas diperbarui.');
    }

    public function destroy(SchoolClass $class): RedirectResponse
    {
        if ($class->students()->exists()) {
            return redirect()
                ->route('classes.index')
                ->with('error', 'Kelas masih memiliki siswa. Pindahkan siswanya dulu.');
        }

        $class->delete();

        return redirect()->route('classes.index')->with('status', 'Kelas dihapus.');
    }
}
