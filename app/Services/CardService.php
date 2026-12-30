<?php

namespace App\Services;

use App\Models\Card;
use App\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CardService
{
    /**
     * @return Collection<int, Card>
     */
    public function forDemo(): Collection
    {
        return Card::query()
            ->with(['student.schoolClass.major'])
            ->orderBy('id')
            ->get();
    }

    /**
     * Terbitkan kartu baru untuk siswa. Kartu aktif lama dinonaktifkan
     * sehingga siswa hanya punya satu kartu aktif.
     */
    public function issue(Student $student): Card
    {
        return DB::transaction(function () use ($student) {
            $student->cards()->where('active', true)->update([
                'active' => false,
                'disabled_at' => now(),
            ]);

            return Card::create([
                'student_id' => $student->id,
                'card_identifier' => $this->generateIdentifier(),
                'active' => true,
                'registered_at' => now(),
            ]);
        });
    }

    /**
     * Identifier acak yang tidak bisa ditebak dari nomor siswa,
     * tercetak sebagai QR pada kartu pelajar.
     */
    public function generateIdentifier(): string
    {
        do {
            $identifier = 'ABS-'.strtoupper(bin2hex(random_bytes(16)));
        } while (Card::where('card_identifier', $identifier)->exists());

        return $identifier;
    }

    public function disable(Card $card): Card
    {
        $card->update([
            'active' => false,
            'disabled_at' => now(),
        ]);

        return $card;
    }
}
