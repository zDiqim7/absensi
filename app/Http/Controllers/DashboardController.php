<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Student;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = today()->toDateString();

        $records = AttendanceRecord::query()
            ->where('attendance_date', $today)
            ->with(['student.schoolClass.major'])
            ->orderByDesc('scanned_at')
            ->get();

        $activeStudents = Student::where('active', true)->count();

        return view('dashboard', [
            'activeStudents' => $activeStudents,
            'presentCount' => $records->where('status', AttendanceRecord::STATUS_PRESENT)->count(),
            'lateCount' => $records->where('status', AttendanceRecord::STATUS_LATE)->count(),
            'absentCount' => max($activeStudents - $records->count(), 0),
            'recentRecords' => $records->take(8),
            'today' => Carbon::parse($today),
        ]);
    }
}
