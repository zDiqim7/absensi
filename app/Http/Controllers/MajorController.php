<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMajorRequest;
use App\Http\Requests\UpdateMajorRequest;
use App\Models\Major;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MajorController extends Controller
{
    public function index(): View
    {
        return view('majors.index', [
            'majors' => Major::withCount('classes')->orderBy('code')->get(),
        ]);
    }

    public function create(): View
    {
        return view('majors.form', ['major' => new Major]);
    }

    public function store(StoreMajorRequest $request): RedirectResponse
    {
        Major::create($request->validated());

        return redirect()->route('majors.index')->with('status', 'Jurusan ditambahkan.');
    }

    public function edit(Major $major): View
    {
        return view('majors.form', ['major' => $major]);
    }

    public function update(UpdateMajorRequest $request, Major $major): RedirectResponse
    {
        $major->update($request->validated());

        return redirect()->route('majors.index')->with('status', 'Jurusan diperbarui.');
    }

    public function destroy(Major $major): RedirectResponse
    {
        if ($major->classes()->exists()) {
            return redirect()
                ->route('majors.index')
                ->with('error', 'Jurusan masih memiliki kelas. Pindahkan atau hapus kelasnya dulu.');
        }

        $major->delete();

        return redirect()->route('majors.index')->with('status', 'Jurusan dihapus.');
    }
}
