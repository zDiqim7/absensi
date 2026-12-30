<?php

namespace App\Http\Controllers;

use App\Http\Requests\ScanRequest;
use App\Models\Device;
use App\Services\AttendanceService;
use Illuminate\Http\JsonResponse;

class AttendanceScanController extends Controller
{
    public function __construct(private readonly AttendanceService $attendance) {}

    public function store(ScanRequest $request): JsonResponse
    {
        $device = Device::where('active', true)->find($request->input('device_id'));

        $result = $this->attendance->scan($request->validated('identifier'), $device);

        return response()->json($result, $result['kind'] === 'error' ? 422 : 200);
    }
}
