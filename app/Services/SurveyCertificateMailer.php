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

    public function send(Registration $registration, ?string $ticketToken): void
    {
        $registration->loadMissing('event');
        $pdfContents = $this->certificatePdfService->generate($registration, $this->qrCodeService);
        $certificateUrl = $ticketToken
            ? route('tickets.certificate', $ticketToken)
            : route('certificates.verify', $registration->certificate_number);

        Mail::to($registration->email)->send(new SurveyInvitation(
            $registration,
            $certificateUrl,
            $this->certificatePdfService->filename($registration),
            $pdfContents,
        ));
    }
}
