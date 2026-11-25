<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color: #18181b; line-height: 1.6;">
    <h1>Survei dan e-sertifikat {{ $registration->event->title }}</h1>
    <p>Halo {{ $registration->name }}, terima kasih sudah menghadiri event.</p>
    <p>Silakan isi survei melalui Google Form:</p>
    <p><a href="{{ $surveyUrl }}">Isi survei Google Form</a></p>
    <p>PDF e-sertifikat Anda terlampir. Anda juga dapat mengunduhnya melalui tautan pribadi berikut:</p>
    <p><a href="{{ $certificateUrl }}">Unduh e-sertifikat PDF</a></p>
    <p>Nomor sertifikat: <strong>{{ $registration->certificate_number }}</strong></p>
    <p>Jangan bagikan tautan unduh sertifikat ini kepada orang lain.</p>
</body>
</html>
