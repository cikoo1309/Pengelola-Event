<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color: #18181b; line-height: 1.6;">
    <h1 style="color: #ef233c;">Tiket event Anda</h1>
    <p>Halo {{ $registration->name }},</p>
    <p>Pendaftaran Anda untuk <strong>{{ $registration->event->title }}</strong> berhasil.</p>
    <p>{{ $registration->event->starts_at->locale('id')->translatedFormat('l, d F Y • H:i') }} WIB · {{ $registration->event->venue }}</p>
    <p>Tunjukkan QR berikut kepada panitia untuk check-in:</p>
    <p><img src="{{ $message->embedData($qrImage, 'ticket.png', 'image/png') }}" alt="QR tiket" width="240" height="240"></p>
    <p>Jika gambar QR tidak tampil, buka tiket dari tautan aman ini:</p>
    <p><a href="{{ $ticketUrl }}">Buka tiket peserta</a></p>
    <p>Jangan teruskan tautan tiket ini karena tautan memuat akses QR pribadi Anda.</p>
</body>
</html>
