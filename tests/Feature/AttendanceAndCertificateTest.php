<?php

use App\Mail\SurveyInvitation;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;

function testScannerToken(): string
{
    return str_repeat('o', 64);
}

function testTicketToken(): string
{
    return str_repeat('t', 64);
}

function eventWithScanner(): Event
{
    $scannerToken = testScannerToken();
    $event = Event::create([
        'title' => 'Seminar AI',
        'starts_at' => now()->addMonth(),
        'venue' => 'Jakarta',
        'registration_open' => true,
        'scanner_enabled' => true,
    ]);
    $event->scanner_token_hash = hash('sha256', $scannerToken);
    $event->save();

    return $event;
}

function attendeeRegistration(Event $event): Registration
{
    $ticketToken = testTicketToken();
    $registration = new Registration;
    $registration->event()->associate($event);
    $registration->forceFill([
        'name' => 'Nadia Peserta',
        'email' => 'nadia@example.com',
        'ticket_token_hash' => hash('sha256', $ticketToken),
        'certificate_number' => 'AI2026TEST01',
    ])->save();

    return $registration;
}

test('scanner records check-in and check-out once and rejects invalid transitions', function () {
    Mail::fake();
    $event = eventWithScanner();
    $registration = attendeeRegistration($event);
    $url = route('scanner.attendance', testScannerToken());

    $this->postJson($url, ['ticket_token' => testTicketToken(), 'action' => 'check_out'])
        ->assertStatus(409);

    $this->postJson($url, ['ticket_token' => str_repeat('x', 64), 'action' => 'check_in'])
        ->assertNotFound();

    $this->postJson($url, ['ticket_token' => testTicketToken(), 'action' => 'check_in'])
        ->assertOk()
        ->assertJsonPath('action', 'check_in')
        ->assertJsonPath('name', 'Nadia Peserta')
        ->assertJsonMissingPath('registration_id');

    expect($registration->fresh()->checked_in_at)->not->toBeNull()
        ->and($registration->fresh()->checked_out_at)->toBeNull();

    $this->postJson($url, ['ticket_token' => testTicketToken(), 'action' => 'check_in'])
        ->assertStatus(409);

    $this->postJson($url, ['ticket_token' => testTicketToken(), 'action' => 'check_out'])
        ->assertOk()
        ->assertJsonPath('action', 'check_out')
        ->assertJsonPath('survey_email_sent', true);

    $this->postJson($url, ['ticket_token' => testTicketToken(), 'action' => 'check_out'])
        ->assertStatus(409);

    expect($registration->fresh()->checked_out_at)->not->toBeNull();

    Mail::assertSent(SurveyInvitation::class, function (SurveyInvitation $mail) use ($registration): bool {
        $attachments = $mail->attachments();

        return $mail->registration->is($registration)
            && $mail->surveyUrl === SurveyInvitation::SURVEY_URL
            && $mail->certificateUrl === route('tickets.certificate', testTicketToken())
            && str_starts_with($mail->pdfContents, '%PDF-')
            && count($attachments) === 1
            && $attachments[0]->as === 'sertifikat-AI2026TEST01.pdf'
            && $attachments[0]->mime === 'application/pdf'
            && str_contains($mail->render(), SurveyInvitation::SURVEY_URL);
    });
});

test('check-out unlocks the certificate independently of survey completion', function () {
    Mail::fake();
    $event = eventWithScanner();
    $registration = attendeeRegistration($event);
    $ticketToken = testTicketToken();
    $feedbackUrl = route('tickets.feedback', $ticketToken);
    $certificateUrl = route('tickets.certificate', $ticketToken);

    $this->post($feedbackUrl, ['rating' => 5, 'comment' => 'Sangat bermanfaat'])
        ->assertForbidden();
    $this->get($certificateUrl)->assertForbidden();
    $this->get(route('tickets.show', $ticketToken))
        ->assertOk()
        ->assertSee('Survei dan sertifikat belum tersedia')
        ->assertDontSee('Penilaian materi dan pembicara');

    $registration->forceFill(['checked_in_at' => now()])->save();

    $this->post($feedbackUrl, ['rating' => 6, 'comment' => 'Sangat bermanfaat'])
        ->assertForbidden();

    $registration->forceFill(['checked_out_at' => now()])->save();
    $this->get(route('tickets.show', $ticketToken))
        ->assertOk()
        ->assertSee('Isi survei Google Form')
        ->assertSee(SurveyInvitation::SURVEY_URL)
        ->assertSee('Unduh sertifikat PDF');
    $this->get($certificateUrl)->assertDownload('sertifikat-AI2026TEST01.pdf');
    $this->get(route('certificates.verify', 'AI2026TEST01'))
        ->assertOk()
        ->assertSee('Nadia Peserta');

    $this->post($feedbackUrl, ['rating' => 6, 'comment' => 'Sangat bermanfaat'])
        ->assertSessionHasErrors('rating');

    $this->post($feedbackUrl, ['rating' => 5, 'comment' => 'Sangat bermanfaat'])
        ->assertRedirect()
        ->assertSessionHas('status', 'Umpan balik berhasil disimpan.');

    expect($registration->fresh()->feedback_rating)->toBe(5)
        ->and($registration->fresh()->hasCompletedFeedback())->toBeTrue();
    Mail::assertNothingSent();

    $this->post($feedbackUrl, ['rating' => 1, 'comment' => 'Duplikat'])
        ->assertSessionHasErrors('feedback');

    expect($registration->fresh()->feedback_rating)->toBe(5);

    $this->get(route('tickets.show', $ticketToken))
        ->assertOk()
        ->assertSee('Unduh sertifikat PDF')
        ->assertSee('Kirim ulang link survei dan e-sertifikat');

    $this->get(route('certificates.verify', 'AI2026TEST01'))
        ->assertOk()
        ->assertSee('Nadia Peserta')
        ->assertSee('Seminar AI');
});

test('survey and certificate email resend actions require only check-out', function () {
    Mail::fake();
    $event = eventWithScanner();
    $registration = attendeeRegistration($event);
    $ticketToken = testTicketToken();

    $this->post(route('tickets.survey.email', $ticketToken))->assertForbidden();
    $this->post(route('tickets.certificate.email', $ticketToken))->assertForbidden();

    $registration->forceFill(['checked_out_at' => now()])->save();

    $this->post(route('tickets.survey.email', $ticketToken))
        ->assertRedirect()
        ->assertSessionHas('status', 'Link survei Google Form dan e-sertifikat PDF berhasil dikirim ulang ke email terdaftar.');

    $this->post(route('tickets.certificate.email', $ticketToken))
        ->assertRedirect()
        ->assertSessionHas('status', 'Link survei Google Form dan e-sertifikat PDF berhasil dikirim ulang ke email terdaftar.');

    Mail::assertSent(SurveyInvitation::class, 2);
});

test('a failed survey email leaves check-out recorded and reports the failure safely', function () {
    $event = eventWithScanner();
    $registration = attendeeRegistration($event);
    $registration->forceFill(['checked_in_at' => now()])->save();
    $mailer = Mockery::mock();
    $secretUsername = 'smtp-user-test';
    $secretPassword = 'smtp-password-test';
    config([
        'mail.mailers.smtp.username' => $secretUsername,
        'mail.mailers.smtp.password' => $secretPassword,
    ]);
    Log::spy();
    Mail::shouldReceive('to')->once()->with($registration->email)->andReturn($mailer);
    $mailer->shouldReceive('send')
        ->once()
        ->with(Mockery::type(SurveyInvitation::class))
        ->andThrow(new TransportException("Authentication failed for {$secretUsername} {$secretPassword}"));

    $this->postJson(route('scanner.attendance', testScannerToken()), [
        'ticket_token' => testTicketToken(),
        'action' => 'check_out',
    ])->assertOk()
        ->assertJsonPath('survey_email_sent', false)
        ->assertJsonPath('survey_email_message', 'Absen pulang tercatat, tetapi email berisi link survei dan sertifikat belum terkirim. Coba kirim ulang dari halaman tiket.');

    expect($registration->fresh()->checked_out_at)->not->toBeNull();

    Log::shouldHaveReceived('error')->once()->withArgs(function (string $message, array $context) use ($secretUsername, $secretPassword): bool {
        return $message === 'Survey and certificate email delivery failed.'
            && ! str_contains($context['message'], $secretUsername)
            && ! str_contains($context['message'], $secretPassword);
    });
});

test('scanner accepts 8-character manual code case-insensitively for check-in and check-out', function () {
    Mail::fake();
    $event = eventWithScanner();
    $ticketToken = testTicketToken();
    $registration = new Registration;
    $registration->event()->associate($event);
    $registration->forceFill([
        'name' => 'Nadia Manual',
        'email' => 'manual@example.com',
        'ticket_token_hash' => hash('sha256', $ticketToken),
        'manual_code' => 'AB34CD78',
        'ticket_token_encrypted' => $ticketToken,
        'certificate_number' => 'AI2026MANUAL',
    ])->save();

    $url = route('scanner.attendance', testScannerToken());

    $this->postJson($url, ['ticket_token' => 'ab34cd78', 'action' => 'check_in'])
        ->assertOk()
        ->assertJsonPath('action', 'check_in')
        ->assertJsonPath('name', 'Nadia Manual');

    $this->postJson($url, ['ticket_token' => 'AB34CD78', 'action' => 'check_out'])
        ->assertOk()
        ->assertJsonPath('action', 'check_out')
        ->assertJsonPath('survey_email_sent', true);

    Mail::assertSent(SurveyInvitation::class, fn (SurveyInvitation $mail) => $mail->certificateUrl === route('tickets.certificate', $ticketToken));
});
