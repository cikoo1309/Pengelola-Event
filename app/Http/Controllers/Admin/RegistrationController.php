<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TicketIssued;
use App\Models\Event;
use App\Models\Registration;
use App\Services\MailFailureLogger;
use App\Services\QrCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class RegistrationController extends Controller
{
    public function store(
        Request $request,
        QrCodeService $qrCodeService,
        MailFailureLogger $mailFailureLogger,
    ): RedirectResponse {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
        ]);

        $validated = $request->validate([
            'event_id' => ['required', 'integer', Rule::exists('events', 'id')->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('registrations', 'email')->where('event_id', $request->integer('event_id')),
            ],
            'send_email' => ['nullable', 'boolean'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar pada event tersebut.',
        ]);

        $event = Event::query()->findOrFail($validated['event_id']);
        $token = Str::random(64);
        $registration = new Registration;
        $registration->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);
        $registration->event()->associate($event);
        $registration->forceFill([
            'ticket_token_hash' => hash('sha256', $token),
            'manual_code' => Registration::generateManualCode(),
            'ticket_token_encrypted' => $token,
            'certificate_number' => Str::upper(Str::random(12)),
        ]);
        $registration->save();

        $statusMessage = "Peserta {$registration->name} berhasil ditambahkan (kode manual: {$registration->manual_code}).";

        if ($request->boolean('send_email') && config('mail.default') !== 'log') {
            try {
                Mail::to($registration->email)->send(new TicketIssued(
                    $registration->loadMissing('event'),
                    $token,
                    route('tickets.show', $token),
                    $qrCodeService->png($token),
                ));
                $statusMessage .= ' Tiket QR juga dikirim ke email peserta.';
            } catch (TransportExceptionInterface $exception) {
                $mailFailureLogger->log('Admin/panitia participant ticket delivery failed.', [
                    'registration_id' => $registration->id,
                ], $exception);

                return redirect($this->redirectTarget($request))
                    ->with('status', $statusMessage)
                    ->with('email_error', 'Peserta tersimpan, tetapi email tiket gagal dikirim.');
            }
        }

        return redirect($this->redirectTarget($request))->with('status', $statusMessage);
    }

    public function update(Request $request, Registration $registration): RedirectResponse
    {
        $request->merge([
            'name' => trim((string) $request->input('name', '')),
            'email' => mb_strtolower(trim((string) $request->input('email', ''))),
        ]);

        $validated = $request->validate([
            'event_id' => ['required', 'integer', Rule::exists('events', 'id')->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('registrations', 'email')
                    ->where('event_id', $request->integer('event_id'))
                    ->ignore($registration->id),
            ],
            'checked_in' => ['nullable', 'boolean'],
            'checked_out' => ['nullable', 'boolean'],
        ], [
            'email.unique' => 'Email ini sudah terdaftar pada event tersebut.',
        ]);

        $checkedIn = $request->boolean('checked_in');
        $checkedOut = $checkedIn && $request->boolean('checked_out');

        $registration->fill([
            'event_id' => $validated['event_id'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'checked_in_at' => $checkedIn ? ($registration->checked_in_at ?? now()) : null,
            'checked_out_at' => $checkedOut ? ($registration->checked_out_at ?? now()) : null,
        ]);
        $registration->save();

        return redirect($this->redirectTarget($request))->with('status', "Data peserta {$registration->name} berhasil diperbarui.");
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'registration_ids' => ['required', 'array', 'min:1'],
            'registration_ids.*' => ['required', 'integer', 'distinct', 'exists:registrations,id'],
        ]);

        $deletedCount = Registration::query()
            ->whereIn('id', $validated['registration_ids'])
            ->delete();

        return redirect($this->redirectTarget($request))
            ->with('status', "{$deletedCount} pendaftaran peserta berhasil dihapus permanen.");
    }

    public function destroy(Request $request, Registration $registration): RedirectResponse
    {
        $registration->delete();

        return redirect($this->redirectTarget($request))->with('status', 'Pendaftaran peserta beserta tiket, absensi, dan surveinya dihapus permanen.');
    }

    private function redirectTarget(Request $request): string
    {
        return route($request->routeIs('panitia.*') ? 'panitia.index' : 'admin.index');
    }
}
