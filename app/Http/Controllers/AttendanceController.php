<?php

namespace App\Http\Controllers;

use App\Http\Requests\CorrectionRequest;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\SchoolClass;
use App\Services\AttendanceService;
use App\Services\AttendanceSessionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        private readonly AttendanceSessionService $sessions,
        private readonly AttendanceService $attendance,
    ) {}

    public function index(Request $request): View
    {
        $date = $request->date('date') ?? today();
        $dateKey = $date->toDateString();

        // Sesi hanya dibuat otomatis untuk hari ini.
        $session = $date->isToday() ? $this->sessions->today($date) : AttendanceSession::where('session_date', $dateKey)->first();

        $records = AttendanceRecord::query()
            ->where('attendance_date', $dateKey)
            ->with(['student.schoolClass.major', 'device'])
            ->when($request->filled('class_id'), function ($query) use ($request) {
                $query->whereHas('student', fn ($q) => $q->where('class_id', $request->class_id));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->orderByDesc('scanned_at')
            ->paginate(50)
            ->withQueryString();

        $presentCount = AttendanceRecord::where('attendance_date', $dateKey)->where('status', AttendanceRecord::STATUS_PRESENT)->count();
        $lateCount = AttendanceRecord::where('attendance_date', $dateKey)->where('status', AttendanceRecord::STATUS_LATE)->count();

        $absent = SchoolClass::when($request->filled('class_id'), fn ($q) => $q->where('id', $request->class_id))
            ->with(['students' => fn ($q) => $q->where('active', true)
                ->whereDoesntHave('attendanceRecords', fn ($r) => $r->where('attendance_date', $dateKey))
                ->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('attendance.index', [
            'date' => $date,
            'session' => $session,
            'records' => $records,
            'presentCount' => $presentCount,
            'lateCount' => $lateCount,
            'absentCount' => $absent->sum(fn ($c) => $c->students->count()),
            'absentByClass' => $absent->filter(fn ($c) => $c->students->isNotEmpty()),
            'classes' => SchoolClass::orderBy('name')->get(),
            'filters' => $request->only(['class_id', 'status']),
        ]);
    }

    public function closeSession(Request $request, AttendanceSession $session): RedirectResponse
    {
        $this->sessions->close($session);

        return redirect()
            ->route('attendance.index', ['date' => $session->session_date->toDateString()])
            ->with('status', 'Sesi absensi ditutup.');
    }

    public function reopenSession(Request $request, AttendanceSession $session): RedirectResponse
    {
        $this->sessions->reopen($session);

        return redirect()
            ->route('attendance.index', ['date' => $session->session_date->toDateString()])
            ->with('status', 'Sesi absensi dibuka kembali.');
    }

    public function correct(CorrectionRequest $request, AttendanceRecord $record): RedirectResponse
    {
        $this->attendance->correct(
            $record,
            $request->validated('status'),
            $request->validated('reason'),
            $request->user()?->id,
        );

        return redirect()
            ->route('attendance.index', ['date' => $record->attendance_date->toDateString()])
            ->with('status', 'Absensi dikoreksi.');
    }
}
