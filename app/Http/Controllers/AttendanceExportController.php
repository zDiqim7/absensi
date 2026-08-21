<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendanceExportController extends Controller
{
    public function export(Request $request): StreamedResponse
    {
        $date = ($request->date('date') ?? today())->toDateString();

        $records = AttendanceRecord::query()
            ->where('attendance_date', $date)
            ->with(['student.schoolClass.major', 'device'])
            ->when($request->filled('class_id'), function ($query) use ($request) {
                $query->whereHas('student', fn ($q) => $q->where('class_id', $request->class_id));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->orderBy('scanned_at')
            ->get();

        return response()->streamDownload(function () use ($records) {
            $out = fopen('php://output', 'w');

            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8.
            fputcsv($out, ['NIS', 'Nama', 'Kelas', 'Jurusan', 'Status', 'Waktu Scan', 'Perangkat']);

            foreach ($records as $record) {
                fputcsv($out, [
                    $record->student->student_number,
                    $record->student->name,
                    $record->student->schoolClass?->name,
                    $record->student->schoolClass?->major?->name,
                    $record->status === AttendanceRecord::STATUS_LATE ? 'Terlambat' : 'Tepat Waktu',
                    $record->scanned_at->format('H:i:s'),
                    $record->device?->name,
                ]);
            }

            fclose($out);
        }, "absensi-{$date}.csv", ['Content-Type' => 'text/csv']);
    }
}
