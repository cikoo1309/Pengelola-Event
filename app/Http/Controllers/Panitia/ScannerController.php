<?php

namespace App\Http\Controllers\Panitia;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\AttendanceRecorder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    public function recordAttendance(
        Request $request,
        Event $event,
        AttendanceRecorder $attendanceRecorder,
    ): JsonResponse {
        return $attendanceRecorder->record($request, $event);
    }
}
