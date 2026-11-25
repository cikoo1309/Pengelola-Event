<?php

namespace App\Services;

use App\Mail\SurveyInvitation;
use App\Models\Registration;
use Illuminate\Support\Facades\Mail;

class SurveyCertificateMailer
{
    public function __construct(
        private CertificatePdfService $certificatePdfService,
        private QrCodeService $qrCodeService,
    ) {}

    public function send(Registration $registration, string $ticketToken): void
    {
        $registration->loadMissing('event');
        $pdfContents = $this->certificatePdfService->generate($registration, $this->qrCodeService);

        Mail::to($registration->email)->send(new SurveyInvitation(
            $registration,
            route('tickets.certificate', $ticketToken),
            $this->certificatePdfService->filename($registration),
            $pdfContents,
        ));
    }
}
