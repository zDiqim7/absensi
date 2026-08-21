<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Student;
use App\Services\CardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CardController extends Controller
{
    public function __construct(private readonly CardService $cards) {}

    /**
     * Terbitkan kartu baru; kartu lama otomatis dinonaktifkan.
     */
    public function store(Request $request, Student $student): RedirectResponse
    {
        $card = $this->cards->issue($student);

        return redirect()
            ->route('students.edit', $student)
            ->with('status', "Kartu baru diterbitkan: {$card->card_identifier}. Cetak kartu untuk siswa ini.");
    }

    public function disable(Card $card): RedirectResponse
    {
        $this->cards->disable($card);

        return redirect()
            ->route('students.edit', $card->student_id)
            ->with('status', 'Kartu dinonaktifkan.');
    }

    public function print(Student $student): View
    {
        $card = $student->activeCard()->firstOrFail();

        return view('students.card', [
            'student' => $student->load('schoolClass.major'),
            'card' => $card,
        ]);
    }
}
