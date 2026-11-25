<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Services\CertificatePdfService;
use App\Services\MailFailureLogger;
use App\Services\QrCodeService;
use App\Services\SurveyCertificateMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class CertificateController extends Controller
{
    public function download(
        string $token,
        QrCodeService $qrCodeService,
        CertificatePdfService $certificatePdfService,
    ): Response {
        $registration = $this->eligibleRegistration($token);

        return response($certificatePdfService->generate($registration, $qrCodeService), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$certificatePdfService->filename($registration).'"',
        ]);
    }

    public function verify(string $certificate): View
    {
        $registration = Registration::query()
            ->with('event')
            ->where('certificate_number', $certificate)
            ->whereNotNull('checked_out_at')
            ->firstOrFail();

        return view('certificates.verify', compact('registration'));
    }

    public function resend(
        string $token,
        SurveyCertificateMailer $surveyCertificateMailer,
        MailFailureLogger $mailFailureLogger,
    ): RedirectResponse {
        $registration = $this->eligibleRegistration($token);

        if (config('mail.default') === 'log') {
            return back()->with('certificate_email_error', 'Email survei dan sertifikat belum dikirim karena aplikasi masih memakai MAIL_MAILER=log. Atur SMTP di .env, jalankan php artisan config:clear, lalu coba lagi.');
        }

        try {
            $surveyCertificateMailer->send($registration, $token);
        } catch (TransportExceptionInterface $exception) {
            $mailFailureLogger->log('Survey and certificate email resend failed.', [
                'event_id' => $registration->event_id,
                'registration_id' => $registration->id,
            ], $exception);

            return back()->with('certificate_email_error', 'Email survei dan sertifikat belum berhasil dikirim. Periksa konfigurasi SMTP dan coba lagi.');
        }

        return back()->with('status', 'Link survei Google Form dan e-sertifikat PDF berhasil dikirim ulang ke email terdaftar.');
    }

    private function eligibleRegistration(string $token): Registration
    {
        $registration = Registration::query()
            ->with('event')
            ->where('ticket_token_hash', hash('sha256', $token))
            ->firstOrFail();

        abort_unless(
            $registration->checked_out_at,
            403,
            'Sertifikat tersedia setelah peserta check-out.',
        );

        return $registration;
    }
}
