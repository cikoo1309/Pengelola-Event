<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Services\MailFailureLogger;
use App\Services\SurveyCertificateMailer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class OrganizerScannerController extends Controller
{
    public function show(string $token): View
    {
        $event = $this->eventForToken($token);

        return view('scanner.show', compact('event', 'token'));
    }

    public function recordAttendance(
        Request $request,
        string $token,
        MailFailureLogger $mailFailureLogger,
        SurveyCertificateMailer $surveyCertificateMailer,
    ): JsonResponse {
        $event = $this->eventForToken($token);
        $validated = $request->validate([
            'ticket_token' => ['required', 'string', function (string $attribute, mixed $value, \Closure $fail): void {
                $length = mb_strlen(trim((string) $value));

                if ($length !== 8 && $length !== 64) {
                    $fail('Kode tiket harus 8 karakter (manual) atau 64 karakter (QR).');
                }
            }],
            'action' => ['required', Rule::in(['check_in', 'check_out'])],
        ]);
        $ticketInput = trim($validated['ticket_token']);

        $result = DB::transaction(function () use ($event, $validated, $ticketInput): array {
            $registrationQuery = Registration::query()->whereBelongsTo($event);

            if (mb_strlen($ticketInput) === 8) {
                $registrationQuery->where('manual_code', Str::upper($ticketInput));
            } else {
                $registrationQuery->where('ticket_token_hash', hash('sha256', $ticketInput));
            }

            $registration = $registrationQuery->lockForUpdate()->first();

            if (! $registration) {
                return ['status' => 'invalid'];
            }

            if ($validated['action'] === 'check_in') {
                if ($registration->checked_in_at) {
                    return ['status' => 'duplicate', 'action' => 'check_in'];
                }

                $registration->checked_in_at = now();
            } else {
                if (! $registration->checked_in_at) {
                    return ['status' => 'not_checked_in'];
                }

                if ($registration->checked_out_at) {
                    return ['status' => 'duplicate', 'action' => 'check_out'];
                }

                $registration->checked_out_at = now();
            }

            $registration->save();

            return [
                'status' => 'success',
                'name' => $registration->name,
                'email' => $registration->email,
                'registration_id' => $registration->id,
                'certificate_token' => mb_strlen($ticketInput) === 64 ? $ticketInput : $registration->ticket_token_encrypted,
                'action' => $validated['action'],
                'recorded_at' => now()->toIso8601String(),
            ];
        });

        if ($result['status'] !== 'success') {
            return match ($result['status']) {
                'invalid' => response()->json(['message' => 'QR tidak terdaftar pada event ini.'], 404),
                'duplicate' => response()->json([
                    'message' => $result['action'] === 'check_in'
                        ? 'Peserta sudah tercatat masuk.'
                        : 'Peserta sudah tercatat pulang.',
                ], 409),
                'not_checked_in' => response()->json(['message' => 'Peserta belum tercatat masuk. Catat masuk terlebih dahulu.'], 409),
            };
        }

        if ($validated['action'] === 'check_out') {
            $result['survey_email_sent'] = false;
            $result['survey_email_message'] = 'Absen pulang tercatat, tetapi email berisi link survei dan sertifikat belum terkirim. Coba kirim ulang dari halaman tiket.';

            if (config('mail.default') !== 'log') {
                $registration = Registration::query()
                    ->with('event')
                    ->findOrFail($result['registration_id']);

                try {
                    $surveyCertificateMailer->send($registration, $result['certificate_token']);
                    $result['survey_email_sent'] = true;
                    $result['survey_email_message'] = 'Absen pulang tercatat dan link survei beserta e-sertifikat PDF telah dikirim ke email peserta.';
                } catch (TransportExceptionInterface $exception) {
                    $mailFailureLogger->log('Survey and certificate email delivery failed.', [
                        'event_id' => $event->id,
                        'registration_id' => $result['registration_id'],
                    ], $exception);
                }
            }

        }

        unset($result['registration_id'], $result['certificate_token']);

        return response()->json($result);
    }

    private function eventForToken(string $token): Event
    {
        return Event::query()
            ->where('scanner_token_hash', hash('sha256', $token))
            ->where('scanner_enabled', true)
            ->firstOrFail();
    }
}
