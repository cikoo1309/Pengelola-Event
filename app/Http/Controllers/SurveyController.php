<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Services\MailFailureLogger;
use App\Services\SurveyCertificateMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SurveyController extends Controller
{
    public function store(Request $request, string $token): RedirectResponse
    {
        $registration = $this->registrationForToken($token);
        abort_unless($registration->checked_out_at, 403, 'Survei hanya tersedia setelah peserta check-out.');

        if ($registration->hasCompletedFeedback()) {
            return back()->withErrors(['feedback' => 'Survei untuk tiket ini sudah pernah dikirim.']);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        $registration->forceFill([
            'feedback_rating' => $validated['rating'],
            'feedback_comment' => $validated['comment'],
            'feedback_submitted_at' => now(),
        ])->save();

        return back()->with('status', 'Umpan balik berhasil disimpan.');
    }

    public function resendInvitation(
        string $token,
        SurveyCertificateMailer $surveyCertificateMailer,
        MailFailureLogger $mailFailureLogger,
    ): RedirectResponse {
        $registration = $this->registrationForToken($token);
        abort_unless($registration->checked_out_at, 403, 'Survei hanya tersedia setelah peserta check-out.');

        if (config('mail.default') === 'log') {
            return back()->with('survey_email_error', 'Email survei dan sertifikat belum dikirim karena aplikasi masih memakai MAIL_MAILER=log. Atur SMTP di .env, jalankan php artisan config:clear, lalu coba lagi.');
        }

        try {
            $surveyCertificateMailer->send($registration, $token);
        } catch (TransportExceptionInterface $exception) {
            $mailFailureLogger->log('Survey and certificate email resend failed.', [
                'event_id' => $registration->event_id,
                'registration_id' => $registration->id,
            ], $exception);

            return back()->with('survey_email_error', 'Email survei dan sertifikat belum berhasil dikirim. Periksa konfigurasi SMTP dan coba lagi.');
        }

        return back()->with('status', 'Link survei Google Form dan e-sertifikat PDF berhasil dikirim ulang ke email terdaftar.');
    }

    private function registrationForToken(string $token): Registration
    {
        return Registration::query()
            ->with('event')
            ->where('ticket_token_hash', hash('sha256', $token))
            ->firstOrFail();
    }
}
