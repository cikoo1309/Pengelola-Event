<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterAttendeeRequest;
use App\Mail\TicketIssued;
use App\Models\Event;
use App\Models\Registration;
use App\Models\Testimonial;
use App\Services\MailFailureLogger;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class PublicRegistrationController extends Controller
{
    private const LOG_MAILER_WARNING = 'Email belum dikirim karena aplikasi masih memakai MAIL_MAILER=log. Atur SMTP di .env, jalankan php artisan config:clear, lalu kirim ulang tiket.';

    public function index(): View
    {
        $allEvents = Event::query()
            ->orderBy('starts_at')
            ->get();

        return view('welcome', [
            'events' => $allEvents
                ->filter(fn (Event $event): bool => $event->registration_open && $event->starts_at->isFuture())
                ->values(),
            'allEvents' => $allEvents,
            'testimonials' => Testimonial::query()
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    public function show(Event $event): View
    {
        abort_unless($event->registration_open && $event->starts_at->isFuture(), 404);

        return view('events.register', compact('event'));
    }

    public function store(
        RegisterAttendeeRequest $request,
        Event $event,
        QrCodeService $qrCodeService,
        MailFailureLogger $mailFailureLogger,
    ): RedirectResponse {
        abort_unless($event->registration_open && $event->starts_at->isFuture(), 404);

        $token = Str::random(64);
        $registration = new Registration;
        $registration->fill($request->validated());
        $registration->event()->associate($event);
        $registration->forceFill([
            'ticket_token_hash' => hash('sha256', $token),
            'manual_code' => Registration::generateManualCode(),
            'ticket_token_encrypted' => $token,
            'certificate_number' => Str::upper(Str::random(12)),
        ]);
        $registration->save();

        if (config('mail.default') === 'log') {
            return redirect()
                ->route('tickets.show', $token)
                ->with('email_error', self::LOG_MAILER_WARNING);
        }

        try {
            $this->sendTicket($registration, $token, $qrCodeService);
        } catch (TransportExceptionInterface $exception) {
            $mailFailureLogger->log('Ticket email delivery failed.', [
                'event_id' => $event->id,
                'registration_id' => $registration->id,
            ], $exception);

            return redirect()
                ->route('tickets.show', $token)
                ->with('email_error', 'Pendaftaran tersimpan, tetapi SMTP menolak atau tidak dapat dijangkau. Periksa konfigurasi mail, lalu coba kirim ulang tiket.');
        }

        return redirect()
            ->route('tickets.show', $token)
            ->with('status', 'Pendaftaran berhasil. Tiket QR juga dikirim ke email Anda.');
    }

    public function resend(
        string $token,
        QrCodeService $qrCodeService,
        MailFailureLogger $mailFailureLogger,
    ): RedirectResponse {
        $registration = Registration::query()
            ->with('event')
            ->where('ticket_token_hash', hash('sha256', $token))
            ->firstOrFail();

        if (config('mail.default') === 'log') {
            return back()->with('email_error', self::LOG_MAILER_WARNING);
        }

        try {
            $this->sendTicket($registration, $token, $qrCodeService);
        } catch (TransportExceptionInterface $exception) {
            $mailFailureLogger->log('Ticket email resend failed.', [
                'registration_id' => $registration->id,
            ], $exception);

            return back()->with('email_error', 'Email belum berhasil dikirim. Periksa konfigurasi SMTP dan coba lagi.');
        }

        return back()->with('status', 'Tiket berhasil dikirim ulang ke email terdaftar.');
    }

    private function sendTicket(Registration $registration, string $token, QrCodeService $qrCodeService): void
    {
        $registration->ensureManualCodeAndToken($token);

        Mail::to($registration->email)->send(new TicketIssued(
            $registration,
            $token,
            route('tickets.show', $token),
            $qrCodeService->png($token),
        ));
    }
}
