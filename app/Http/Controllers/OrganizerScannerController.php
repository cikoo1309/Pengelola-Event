<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Services\AttendanceRecorder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizerScannerController extends Controller
{
    public function show(string $token): View
    {
        $event = $this->eventForToken($token);

        return view('scanner.show', compact('event', 'token'));
    }

    public function recordAttendance(
        Request $request,
        string $token,
        AttendanceRecorder $attendanceRecorder,
    ): JsonResponse {
        $event = $this->eventForToken($token);

        return $attendanceRecorder->record($request, $event);
    }

    private function eventForToken(string $token): Event
    {
        return Event::query()
            ->where('scanner_token_hash', hash('sha256', $token))
            ->where('scanner_enabled', true)
            ->firstOrFail();
    }
}
