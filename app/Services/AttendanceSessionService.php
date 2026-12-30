<?php

namespace App\Services;

use App\Models\AttendanceSession;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;

class AttendanceSessionService
{
    /**
     * Sesi hari ini, dibuat otomatis dengan waktu default dari config
     * pada scan pertama hari itu.
     */
    public function today(?Carbon $date = null): AttendanceSession
    {
        $date ??= today();
        $dateKey = $date->toDateString();

        $session = AttendanceSession::query()
            ->whereDate('session_date', $dateKey)
            ->first();

        if ($session !== null) {
            return $session;
        }

        try {
            return AttendanceSession::create([
                'session_date' => $dateKey,
                'opens_at' => config('attendance.session.opens_at'),
                'late_after_at' => config('attendance.session.late_after'),
                'closes_at' => config('attendance.session.closes_at'),
                'status' => 'open',
            ]);
        } catch (UniqueConstraintViolationException) {
            return AttendanceSession::query()
                ->whereDate('session_date', $dateKey)
                ->firstOrFail();
        }
    }

    public function close(AttendanceSession $session): AttendanceSession
    {
        $session->update(['status' => 'closed']);

        return $session;
    }

    public function reopen(AttendanceSession $session): AttendanceSession
    {
        $session->update(['status' => 'open']);

        return $session;
    }

    /**
     * Sesi terbuka untuk absensi pada waktu tertentu.
     */
    public function isWithinWindow(AttendanceSession $session, Carbon $at): bool
    {
        $time = $at->format('H:i:s');

        return $time >= $session->opens_at->format('H:i:s')
            && $time <= $session->closes_at->format('H:i:s');
    }
}
