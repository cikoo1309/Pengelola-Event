<?php

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;

function registrationDeletionAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    return $admin;
}

function registrationToDelete(Event $event): Registration
{
    $registration = new Registration;
    $registration->event()->associate($event);
    $registration->forceFill([
        'name' => 'Peserta Hapus',
        'email' => 'peserta-hapus@example.com',
        'ticket_token_hash' => hash('sha256', str_repeat('p', 64)),
        'certificate_number' => 'DELETE123456',
        'checked_in_at' => now(),
        'checked_out_at' => now(),
        'feedback_rating' => 4,
        'feedback_comment' => 'Masukan peserta',
        'feedback_submitted_at' => now(),
    ])->save();

    return $registration;
}

test('admin can permanently delete a participant registration and its ticket', function () {
    $admin = registrationDeletionAdmin();
    $event = Event::create([
        'title' => 'Seminar AI',
        'starts_at' => now()->addMonth(),
        'venue' => 'Jakarta',
        'registration_open' => true,
    ]);
    $registration = registrationToDelete($event);
    $ticketToken = str_repeat('p', 64);

    $this->actingAs($admin)
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('Hapus peserta')
        ->assertSee(route('admin.registrations.destroy', $registration));

    $this->delete(route('admin.registrations.destroy', $registration))
        ->assertRedirect(route('admin.index'))
        ->assertSessionHas('status');

    $this->assertModelMissing($registration);
    $this->get(route('tickets.show', $ticketToken))->assertNotFound();
});

test('non-admin users cannot delete participant registrations', function () {
    $event = Event::create([
        'title' => 'Seminar AI',
        'starts_at' => now()->addMonth(),
        'venue' => 'Jakarta',
        'registration_open' => true,
    ]);
    $registration = registrationToDelete($event);
    $attendee = User::factory()->create();

    $this->actingAs($attendee)
        ->delete(route('admin.registrations.destroy', $registration))
        ->assertForbidden();

    $this->assertModelExists($registration);
});
