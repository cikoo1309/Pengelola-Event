<?php

namespace App\Http\Controllers;

use App\Mail\SurveyInvitation;
use App\Models\Registration;
use App\Services\QrCodeService;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function show(string $token, QrCodeService $qrCodeService): View
    {
        $registration = Registration::query()
            ->with('event')
            ->where('ticket_token_hash', hash('sha256', $token))
            ->firstOrFail();

        $registration->ensureManualCodeAndToken($token);

        return view('tickets.show', [
            'registration' => $registration,
            'token' => $token,
            'qrDataUri' => $qrCodeService->dataUri($token),
            'surveyUrl' => SurveyInvitation::SURVEY_URL,
        ]);
    }
}
