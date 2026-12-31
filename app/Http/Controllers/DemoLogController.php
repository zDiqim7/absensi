<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use Illuminate\View\View;

class DemoLogController extends Controller
{
    public function index(): View
    {
        $today = now('Asia/Jakarta')->toDateString();
        $records = AttendanceRecord::query()
            ->whereDate('attendance_date', $today)
            ->with(['student', 'card', 'device'])
            ->orderByDesc('scanned_at')
            ->paginate(20);

        return view('demo.logs', [
            'today' => $today,
            'records' => $records,
        ]);
    }
}
