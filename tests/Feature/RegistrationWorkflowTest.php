<?php

use App\Mail\TicketIssued;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Support\Facades\Mail;

function registrationEvent(array $attributes = []): Event
{
    return Event::create($attributes + [
        'title' => 'Seminar AI',
        'description' => 'Pembahasan AI',
        'starts_at' => now()->addMonth(),
        'venue' => 'Jakarta',
        'registration_open' => true,
    ]);
}

test('a participant registration persists and sends a unique QR ticket by email', function () {
    Mail::fake();
    $event = registrationEvent();

    $response = $this->post(route('registrations.store', $event), [
        'name' => '  Nadia Peserta  ',
        'email' => ' Nadia@Example.com ',
    ]);

    $response->assertRedirect();
    $token = basename((string) parse_url($response->headers->get('Location'), PHP_URL_PATH));
    $registration = Registration::query()->sole();

    expect(mb_strlen($token))->toBe(64)
        ->and(mb_strlen((string) $registration->manual_code))->toBe(8)
        ->and($registration->name)->toBe('Nadia Peserta')
        ->and($registration->email)->toBe('nadia@example.com')
        ->and($registration->ticket_token_hash)->toBe(hash('sha256', $token))
        ->and($registration->ticket_token_hash)->not->toBe($token);

    Mail::assertSent(TicketIssued::class, fn (TicketIssued $mail) => $mail->ticketToken === $token
        && $mail->registration->is($registration)
        && str_starts_with($mail->qrImage, "\x89PNG"));

    $this->get(route('tickets.show', $token))
        ->assertOk()
        ->assertSee('Seminar AI')
        ->assertSee('data:image/png;base64,', false)
        ->assertSee($registration->manual_code)
        ->assertSee('Kirim ulang QR ke email terdaftar');
});

test('registration keeps the ticket page but does not log QR data when mailer is log', function () {
    Mail::fake();
    config(['mail.default' => 'log']);
    $event = registrationEvent();

    $response = $this->post(route('registrations.store', $event), [
        'name' => 'Nadia Peserta',
        'email' => 'nadia@example.com',
    ]);

    $response->assertRedirect()
        ->assertSessionHas('email_error');

    expect(Registration::query()->count())->toBe(1);
    Mail::assertNothingSent();
});

test('ticket resend warns and sends nothing while mailer is log', function () {
    Mail::fake();
    config(['mail.default' => 'log']);
    $event = registrationEvent();
    $token = str_repeat('r', 64);
    $registration = new Registration;
    $registration->event()->associate($event);
    $registration->forceFill([
        'name' => 'Nadia Peserta',
        'email' => 'nadia@example.com',
        'ticket_token_hash' => hash('sha256', $token),
        'certificate_number' => 'AI2026RESEND',
    ])->save();

    $this->from(route('tickets.show', $token))
        ->post(route('tickets.email', $token))
        ->assertRedirect(route('tickets.show', $token))
        ->assertSessionHas('email_error');

    Mail::assertNothingSent();
});

test('the same email cannot register twice for one event but can register for another', function () {
    Mail::fake();
    $firstEvent = registrationEvent();
    $secondEvent = registrationEvent(['title' => 'Event Kedua']);

    $this->post(route('registrations.store', $firstEvent), [
        'name' => 'Nadia',
        'email' => 'nadia@example.com',
    ])->assertRedirect();

    $this->from(route('events.register', $firstEvent))
        ->post(route('registrations.store', $firstEvent), [
            'name' => 'Nadia',
            'email' => 'nadia@example.com',
        ])
        ->assertSessionHasErrors('email');

    $this->post(route('registrations.store', $secondEvent), [
        'name' => 'Nadia',
        'email' => 'nadia@example.com',
    ])->assertRedirect();

    expect(Registration::count())->toBe(2);
});

test('closed or past events do not accept registrations', function () {
    Mail::fake();
    $event = registrationEvent(['registration_open' => false]);
    $pastEvent = registrationEvent([
        'title' => 'Event Berlalu',
        'starts_at' => now()->subDay(),
    ]);

    $this->get(route('events.register', $event))->assertNotFound();
    $this->post(route('registrations.store', $event), [
        'name' => 'Nadia',
        'email' => 'nadia@example.com',
    ])->assertNotFound();
    $this->get(route('events.register', $pastEvent))->assertNotFound();
    $this->post(route('registrations.store', $pastEvent), [
        'name' => 'Nadia',
        'email' => 'nadia@example.com',
    ])->assertNotFound();

    expect(Registration::count())->toBe(0);
});

test('homepage separates upcoming event cards from all active events', function () {
    $upcomingEvent = registrationEvent([
        'title' => 'Event Mendatang AI',
        'description' => 'Jadwal akan datang',
    ]);
    $closedEvent = registrationEvent([
        'title' => 'Event Pendaftaran Ditutup',
        'starts_at' => now()->addDays(2),
        'registration_open' => false,
    ]);
    $pastEvent = registrationEvent([
        'title' => 'Event Sudah Selesai',
        'starts_at' => now()->subDay(),
    ]);
    $deletedEvent = registrationEvent([
        'title' => 'Event Terhapus',
        'starts_at' => now()->addDays(3),
    ]);
    $deletedEvent->delete();

    $response = $this->get(route('home'))
        ->assertOk()
        ->assertSee('Cari event')
        ->assertSee('data-event-search-input', false)
        ->assertSee('data-event-mode-button="upcoming"', false)
        ->assertSee('data-event-mode-button="all"', false)
        ->assertSee('data-event-panel="upcoming"', false)
        ->assertSee('data-event-panel="all"', false)
        ->assertSee($upcomingEvent->title)
        ->assertSee($closedEvent->title)
        ->assertSee($pastEvent->title)
        ->assertSee('Pendaftaran ditutup')
        ->assertSee('Selesai')
        ->assertDontSee($deletedEvent->title)
        ->assertDontSee(route('events.register', $closedEvent), false)
        ->assertDontSee(route('events.register', $pastEvent), false);

    expect(substr_count($response->getContent(), $upcomingEvent->title))->toBe(4)
        ->and(substr_count($response->getContent(), $closedEvent->title))->toBe(2)
        ->and(substr_count($response->getContent(), $pastEvent->title))->toBe(2);
});
