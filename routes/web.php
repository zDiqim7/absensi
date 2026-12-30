<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AttendanceExportController;
use App\Http\Controllers\AttendanceScanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DemoLogController;
use App\Http\Controllers\DemoQrController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TerminalController;
use Illuminate\Support\Facades\Route;

// Terminal scanner (kiosk di LAN sekolah, tanpa login).
Route::get('/terminal', [TerminalController::class, 'index'])->name('terminal');
Route::post('/attendance/scan', [AttendanceScanController::class, 'store'])->name('attendance.scan');
Route::get('/demo/qr-codes', [DemoQrController::class, 'index'])->name('demo.qr-codes');
Route::get('/demo/qr-codes/custom', [DemoQrController::class, 'custom'])->name('demo.qr-codes.custom');
Route::get('/demo/logs', [DemoLogController::class, 'index'])->name('demo.logs');

// Auth.
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Area admin.
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('students', StudentController::class)->except(['show']);
    Route::post('/students/{student}/cards', [CardController::class, 'store'])->name('cards.store');
    Route::post('/cards/{card}/disable', [CardController::class, 'disable'])->name('cards.disable');
    Route::get('/students/{student}/card/print', [CardController::class, 'print'])->name('cards.print');

    Route::resource('majors', MajorController::class)->except(['show']);
    Route::resource('classes', SchoolClassController::class)->except(['show']);

    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance/sessions/{session}/close', [AttendanceController::class, 'closeSession'])->name('attendance.sessions.close');
    Route::post('/attendance/sessions/{session}/reopen', [AttendanceController::class, 'reopenSession'])->name('attendance.sessions.reopen');
    Route::post('/attendance/records/{record}/correct', [AttendanceController::class, 'correct'])->name('attendance.records.correct');
    Route::get('/attendance/export', [AttendanceExportController::class, 'export'])->name('attendance.export');
});
