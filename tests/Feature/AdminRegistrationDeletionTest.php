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

function registrationToDelete(Event $event, string $tokenCharacter = 'p'): Registration
{
    $registration = new Registration;
    $registration->event()->associate($event);
    $registration->forceFill([
        'name' => "Peserta Hapus {$tokenCharacter}",
        'email' => "peserta-hapus-{$tokenCharacter}@example.com",
        'ticket_token_hash' => hash('sha256', str_repeat($tokenCharacter, 64)),
        'certificate_number' => 'DELETE'.strtoupper($tokenCharacter).'12345',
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
        ->assertSee('Hapus peserta terpilih')
        ->assertSee('name="registration_ids[]"', false)
        ->assertSee('Pilih semua peserta di halaman ini')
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

test('admin can permanently delete only the selected participant registrations', function () {
    $admin = registrationDeletionAdmin();
    $event = Event::create([
        'title' => 'Seminar AI',
        'starts_at' => now()->addMonth(),
        'venue' => 'Jakarta',
        'registration_open' => true,
    ]);
    $firstRegistration = registrationToDelete($event, 'p');
    $secondRegistration = registrationToDelete($event, 'q');
    $unselectedRegistration = registrationToDelete($event, 'r');

    $this->actingAs($admin)
        ->delete(route('admin.registrations.bulk-destroy'), [
            'registration_ids' => [$firstRegistration->id, $secondRegistration->id],
        ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHas('status', '2 pendaftaran peserta berhasil dihapus permanen.');

    $this->assertModelMissing($firstRegistration);
    $this->assertModelMissing($secondRegistration);
    $this->assertModelExists($unselectedRegistration);
});

test('bulk participant deletion requires valid selections and an admin account', function () {
    $event = Event::create([
        'title' => 'Seminar AI',
        'starts_at' => now()->addMonth(),
        'venue' => 'Jakarta',
        'registration_open' => true,
    ]);
    $registration = registrationToDelete($event);

    $this->actingAs(registrationDeletionAdmin())
        ->from(route('admin.index'))
        ->delete(route('admin.registrations.bulk-destroy'), ['registration_ids' => []])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasErrors('registration_ids');

    $this->actingAs(registrationDeletionAdmin())
        ->from(route('admin.index'))
        ->delete(route('admin.registrations.bulk-destroy'), [
            'registration_ids' => [$registration->id, 99999],
        ])
        ->assertRedirect(route('admin.index'))
        ->assertSessionHasErrors('registration_ids.1');

    $this->actingAs(User::factory()->create())
        ->delete(route('admin.registrations.bulk-destroy'), [
            'registration_ids' => [$registration->id],
        ])
        ->assertForbidden();

    $this->assertModelExists($registration);
});
