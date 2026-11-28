<?php

use App\Mail\TicketIssued;
use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

test('database seeder provisions the configured admin account', function () {
    config([
        'admin.name' => 'Event Admin',
        'admin.email' => 'event-admin@example.com',
        'admin.password' => 'A-long-test-password-123',
    ]);

    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->where('email', 'event-admin@example.com')->sole();

    expect($admin->name)->toBe('Event Admin')
        ->and($admin->isAdmin())->toBeTrue()
        ->and(Hash::check('A-long-test-password-123', $admin->password))->toBeTrue();
});

test('admin can log in and log out while regular accounts cannot log in', function () {
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'password' => Hash::make('A-long-test-password-123'),
    ]);
    $admin->forceFill(['role' => 'admin'])->save();

    $this->post(route('login.store'), [
        'email' => 'admin@example.com',
        'password' => 'A-long-test-password-123',
    ])->assertRedirect(route('admin.index'));
    $this->assertAuthenticatedAs($admin);

    $this->post(route('logout'))->assertRedirect(route('home'));
    $this->assertGuest();

    $this->post(route('login.store'), [
        'email' => 'admin@example.com',
        'password' => 'incorrect-password',
    ])->assertSessionHasErrors('email');
    $this->assertGuest();

    $attendee = User::factory()->create([
        'email' => 'attendee@example.com',
        'password' => Hash::make('A-long-test-password-123'),
    ]);

    $this->post(route('login.store'), [
        'email' => $attendee->email,
        'password' => 'A-long-test-password-123',
    ])->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('a participant can resend a ticket email using the original QR token', function () {
    Mail::fake();
    $event = Event::create([
        'title' => 'Seminar AI',
        'starts_at' => now()->addMonth(),
        'venue' => 'Jakarta',
        'registration_open' => true,
    ]);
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
        ->assertRedirect(route('tickets.show', $token));

    Mail::assertSent(TicketIssued::class);
    $mail = Mail::sent(TicketIssued::class)->sole();

    expect($mail->ticketToken)->toBe($token)
        ->and($mail->registration->is($registration))->toBeTrue()
        ->and($mail->render())->toContain('data:image/png;base64,')
        ->and($mail->render())->toContain(route('tickets.show', $token))
        ->and($mail->render())->toContain('Kode QR manual (8 karakter)')
        ->and($mail->render())->toContain($registration->fresh()->manual_code);
});
