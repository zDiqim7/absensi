<?php

namespace App\Services;

use App\Models\AttendanceCorrection;
use App\Models\AttendanceRecord;
use App\Models\Card;
use App\Models\Device;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AttendanceService
{
    public function __construct(
        private readonly AttendanceSessionService $sessions,
    ) {}

    /**
     * Proses satu scan kartu dan kembalikan hasil untuk terminal.
     *
     * @return array{outcome:string, kind:string, title:string, message:string, status:?string, scanned_at:?string, student:?array}
     */
    public function scan(string $identifier, ?Device $device = null): array
    {
        $card = Card::query()
            ->where('card_identifier', $identifier)
            ->with(['student.schoolClass.major'])
            ->first();

        if ($card === null) {
            return $this->error('unknown_card', 'Kartu Tidak Dikenal', 'Kartu belum terdaftar. Hubungi petugas.');
        }

        if (! $card->active) {
            return $this->error('inactive_card', 'Kartu Nonaktif', 'Kartu telah dinonaktifkan. Hubungi petugas.');
        }

        $student = $card->student;

        if ($student === null || ! $student->active) {
            return $this->error('inactive_card', 'Siswa Tidak Aktif', 'Siswa tidak aktif. Hubungi petugas.');
        }

        $session = $this->sessions->today();

        if (! $session->isOpen()) {
            return $this->error('session_closed', 'Sesi Ditutup', 'Sesi absensi hari ini sudah ditutup.');
        }

        $now = now();

        if (! $this->sessions->isWithinWindow($session, $now)) {
            return $this->error('outside_window', 'Di Luar Jam Absensi', sprintf(
                'Absensi hanya diterima pukul %s sampai %s.',
                $session->opens_at->format('H:i'),
                $session->closes_at->format('H:i'),
            ));
        }

        $existing = AttendanceRecord::query()
            ->where('student_id', $student->id)
            ->where('attendance_date', $now->toDateString())
            ->first();

        if ($existing !== null) {
            return [
                'outcome' => 'duplicate',
                'kind' => 'duplicate',
                'title' => 'Absensi Duplikat',
                'message' => sprintf('Sudah tercatat pukul %s.', $existing->scanned_at->format('H:i:s')),
                'status' => $existing->status,
                'scanned_at' => $existing->scanned_at->format('H:i:s'),
                'student' => $this->studentPayload($student),
            ];
        }

        $status = $now->format('H:i:s') > $session->late_after_at->format('H:i:s')
            ? AttendanceRecord::STATUS_LATE
            : AttendanceRecord::STATUS_PRESENT;

        try {
            $record = DB::transaction(function () use ($student, $card, $device, $status, $now) {
                return AttendanceRecord::create([
                    'student_id' => $student->id,
                    'card_id' => $card->id,
                    'attendance_date' => $now->toDateString(),
                    'scanned_at' => $now,
                    'status' => $status,
                    'device_id' => $device?->id,
                ]);
            });
        } catch (QueryException) {
            // Unique (student_id, attendance_date) terlanggar oleh scan bersamaan.
            return [
                'outcome' => 'duplicate',
                'kind' => 'duplicate',
                'title' => 'Absensi Duplikat',
                'message' => 'Sudah tercatat pada hari ini.',
                'status' => $status,
                'scanned_at' => $now->format('H:i:s'),
                'student' => $this->studentPayload($student),
            ];
        }

        return [
            'outcome' => $status,
            'kind' => $status,
            'title' => $status === AttendanceRecord::STATUS_LATE ? 'Terlambat' : 'Tepat Waktu',
            'message' => $status === AttendanceRecord::STATUS_LATE
                ? 'Absensi tercatat, siswa terlambat.'
                : 'Absensi berhasil dicatat.',
            'status' => $record->status,
            'scanned_at' => $record->scanned_at->format('H:i:s'),
            'student' => $this->studentPayload($student),
        ];
    }

    /**
     * Koreksi status absensi oleh admin, tercatat beserta alasannya.
     */
    public function correct(AttendanceRecord $record, string $newStatus, string $reason, ?int $userId): AttendanceRecord
    {
        return DB::transaction(function () use ($record, $newStatus, $reason, $userId) {
            AttendanceCorrection::create([
                'attendance_record_id' => $record->id,
                'old_status' => $record->status,
                'new_status' => $newStatus,
                'reason' => $reason,
                'user_id' => $userId,
            ]);

            $record->update(['status' => $newStatus]);

            return $record;
        });
    }

    /**
     * @return array{name:string, student_number:string, class:?string, major:?string, photo_url:?string}
     */
    private function studentPayload($student): array
    {
        return [
            'name' => $student->name,
            'student_number' => $student->student_number,
            'class' => $student->schoolClass?->name,
            'major' => $student->schoolClass?->major?->name,
            'photo_url' => $student->photo_path ? Storage::disk('public')->url($student->photo_path) : null,
        ];
    }

    private function error(string $outcome, string $title, string $message): array
    {
        return [
            'outcome' => $outcome,
            'kind' => 'error',
            'title' => $title,
            'message' => $message,
            'status' => null,
            'scanned_at' => null,
            'student' => null,
        ];
    }
}
