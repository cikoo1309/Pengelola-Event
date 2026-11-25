<?php

namespace App\Services;

use App\Models\Registration;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificatePdfService
{
    public function generate(Registration $registration, QrCodeService $qrCodeService): string
    {
        $verifyUrl = $this->verificationUrl($registration);

        return Pdf::loadView('certificates.pdf', [
            'registration' => $registration,
            'verifyUrl' => $verifyUrl,
            'verifyQrDataUri' => $qrCodeService->dataUri($verifyUrl),
        ])->setPaper('a4', 'landscape')
            ->output();
    }

    public function filename(Registration $registration): string
    {
        return 'sertifikat-'.$registration->certificate_number.'.pdf';
    }

    public function verificationUrl(Registration $registration): string
    {
        return route('certificates.verify', $registration->certificate_number);
    }
}
