<?php

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;

function adminAccount(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    return $admin;
}

function adminEvent(): Event
{
    return Event::create([
        'title' => 'Seminar AI',
        'starts_at' => now()->addMonth(),
        'venue' => 'Jakarta',
        'registration_open' => true,
    ]);
}

test('only admin accounts can access event management', function () {
    $this->get(route('admin.index'))->assertRedirect(route('login'));

    $attendee = User::factory()->create();
    $this->actingAs($attendee)->get(route('admin.index'))->assertForbidden();

    $this->actingAs(adminAccount())
        ->get(route('admin.index'))
        ->assertOk()
        ->assertDontSee('Rata-rata rating survei')
        ->assertDontSee('>Survei</th>', false);
});

test('admin can create update and archive events without deleting attendee records', function () {
    $admin = adminAccount();

    $this->actingAs($admin)->post(route('admin.events.store'), [
        'title' => 'Event Baru',
        'starts_at' => now()->addMonths(2)->format('Y-m-d H:i:s'),
        'venue' => 'Bandung',
        'description' => 'Deskripsi',
        'registration_open' => '1',
    ])->assertRedirect(route('admin.index'));

    $event = Event::query()->where('title', 'Event Baru')->sole();
    $registration = new Registration;
    $registration->event()->associate($event);
    $registration->forceFill([
        'name' => 'Peserta',
        'email' => 'peserta@example.com',
        'ticket_token_hash' => hash('sha256', 'secret-ticket'),
        'certificate_number' => 'CERT12345678',
    ])->save();

    $this->put(route('admin.events.update', $event), [
        'title' => 'Nama Diubah',
        'starts_at' => now()->addMonths(3)->format('Y-m-d H:i:s'),
        'venue' => 'Surabaya',
        'registration_open' => '0',
    ])->assertRedirect(route('admin.index'));

    expect($event->fresh()->title)->toBe('Nama Diubah')
        ->and($event->fresh()->registration_open)->toBeFalse();

    $this->delete(route('admin.events.destroy', $event))
        ->assertRedirect(route('admin.index'));

    expect(Event::withTrashed()->findOrFail($event->id)->trashed())->toBeTrue()
        ->and(Registration::count())->toBe(1);
});

test('scanner links are secret hashed revocable and disabled on demand', function () {
    $admin = adminAccount();
    $event = adminEvent();

    $this->actingAs($admin)
        ->post(route('admin.events.scanner-link', $event))
        ->assertRedirect(route('admin.index'))
        ->assertSessionHas('scannerLink');

    $firstLink = session('scannerLink');
    $firstToken = basename((string) parse_url($firstLink, PHP_URL_PATH));

    expect($event->fresh()->scanner_token_hash)->toBe(hash('sha256', $firstToken));

    $this->get(route('scanner.show', $firstToken))->assertOk();

    $this->post(route('admin.events.scanner-link', $event))->assertRedirect(route('admin.index'));
    $secondToken = basename((string) parse_url((string) session('scannerLink'), PHP_URL_PATH));

    $this->get(route('scanner.show', $firstToken))->assertNotFound();
    $this->get(route('scanner.show', $secondToken))->assertOk();

    $this->patch(route('admin.events.scanner', $event), ['scanner_enabled' => '0'])
        ->assertRedirect(route('admin.index'));
    $this->get(route('scanner.show', $secondToken))->assertNotFound();
});
