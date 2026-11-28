<!DOCTYPE html>
<html lang="id">
<body style="font-family: Arial, sans-serif; color: #18181b; line-height: 1.6;">
    <h1 style="color: #ef233c;">Tiket event Anda</h1>
    <p>Halo {{ $registration->name }},</p>
    <p>Pendaftaran Anda untuk <strong>{{ $registration->event->title }}</strong> berhasil.</p>
    <p>{{ $registration->event->starts_at->locale('id')->translatedFormat('l, d F Y • H:i') }} WIB · {{ $registration->event->venue }}</p>
    <p>Tunjukkan QR berikut kepada panitia untuk check-in:</p>
    <p><img src="{{ $message->embedData($qrImage, 'ticket.png', 'image/png') }}" alt="QR tiket" width="240" height="240"></p>
    <p><strong>Kode QR manual (8 karakter):</strong></p>
    <p style="background: #f4f4f5; border: 1px solid #e4e4e7; border-radius: 8px; padding: 10px 12px; font-family: monospace; font-size: 16px; font-weight: bold; letter-spacing: 0.14em; user-select: all; color: #18181b; display: inline-block;">{{ $registration->manual_code }}</p>
    <p style="font-size: 13px; color: #52525b;">Salin kode di atas jika panitia menggunakan kolom <em>Input kode QR manual</em>.</p>
    <p>Jika gambar QR tidak tampil, buka tiket dari tautan aman ini:</p>
    <p><a href="{{ $ticketUrl }}">Buka tiket peserta</a></p>
    <p>Jangan teruskan email, kode tiket, atau tautan ini karena memuat akses QR pribadi Anda.</p>
</body>
</html>
