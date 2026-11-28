<?php

use App\Models\Event;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

function panitiaAdminUser(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    return $admin;
}

function panitiaAccountUser(string $username = 'panitia_utama', string $password = 'PanitiaPass123'): User
{
    $panitia = (new User)->forceFill([
        'name' => 'Panitia Lapangan',
        'username' => $username,
        'email' => null,
        'password' => Hash::make($password),
        'role' => 'panitia',
    ]);
    $panitia->save();

    return $panitia;
}

function panitiaEvent(): Event
{
    return Event::create([
        'title' => 'Seminar AI Panitia',
        'starts_at' => now()->addMonth(),
        'venue' => 'Jakarta',
        'registration_open' => true,
    ]);
}

test('admin can create update and delete panitia accounts without email or gmail', function () {
    $admin = panitiaAdminUser();

    $this->actingAs($admin)
        ->post(route('admin.panitia.store'), [
            'name' => 'Panitia Meja 1',
            'username' => 'Panitia_Meja1',
            'password' => 'Rahasia123',
            'password_confirmation' => 'Rahasia123',
        ])
        ->assertRedirect(route('admin.index'));

    $panitia = User::query()->where('username', 'panitia_meja1')->sole();

    expect($panitia->role)->toBe('panitia')
        ->and($panitia->email)->toBeNull()
        ->and($panitia->isPanitia())->toBeTrue()
        ->and($panitia->isAdmin())->toBeFalse();

    $this->actingAs($admin)
        ->put(route('admin.panitia.update', $panitia), [
            'name' => 'Panitia Meja 2',
            'username' => 'panitia_meja2',
            'password' => 'RahasiaBaru123',
            'password_confirmation' => 'RahasiaBaru123',
        ])
        ->assertRedirect(route('admin.index'));

    $panitia->refresh();

    expect($panitia->name)->toBe('Panitia Meja 2')
        ->and($panitia->username)->toBe('panitia_meja2')
        ->and(Hash::check('RahasiaBaru123', $panitia->password))->toBeTrue();

    $this->actingAs($admin)
        ->delete(route('admin.panitia.destroy', $panitia))
        ->assertRedirect(route('admin.index'));

    $this->assertModelMissing($panitia);
});

test('panitia logs in with username and can access qr scanner and participant crud but not admin routes', function () {
    $panitia = panitiaAccountUser();
    $event = panitiaEvent();

    $this->post(route('login.store'), [
        'email' => 'panitia_utama',
        'password' => 'PanitiaPass123',
    ])->assertRedirect(route('panitia.index'));

    $this->assertAuthenticatedAs($panitia);

    $this->get(route('panitia.index'))
        ->assertOk()
        ->assertSee('QR Scanner Kehadiran')
        ->assertSee('Daftar peserta');

    $this->get(route('admin.index'))->assertForbidden();
    $this->post(route('admin.events.store'), [
        'title' => 'Ditolak',
        'starts_at' => now()->addMonth(),
        'venue' => 'Bandung',
    ])->assertForbidden();

    Mail::fake();

    $this->post(route('panitia.registrations.store'), [
        'event_id' => $event->id,
        'name' => 'Peserta Baru',
        'email' => 'peserta@example.com',
    ])->assertRedirect(route('panitia.index'));

    $registration = Registration::query()->where('email', 'peserta@example.com')->sole();

    expect(mb_strlen((string) $registration->manual_code))->toBe(8);

    $this->postJson(route('panitia.scanner.attendance', $event), [
        'ticket_token' => $registration->manual_code,
        'action' => 'check_in',
    ])->assertOk()->assertJsonPath('action', 'check_in');

    $this->put(route('panitia.registrations.update', $registration), [
        'event_id' => $event->id,
        'name' => 'Peserta Diedit',
        'email' => 'diedit@example.com',
        'checked_in' => '1',
        'checked_out' => '1',
    ])->assertRedirect(route('panitia.index'));

    $registration->refresh();

    expect($registration->name)->toBe('Peserta Diedit')
        ->and($registration->email)->toBe('diedit@example.com')
        ->and($registration->checked_in_at)->not->toBeNull()
        ->and($registration->checked_out_at)->not->toBeNull();

    $this->delete(route('panitia.registrations.destroy', $registration))
        ->assertRedirect(route('panitia.index'));

    $this->assertModelMissing($registration);
});

test('admin can access panitia panel and attendee accounts are forbidden', function () {
    $admin = panitiaAdminUser();
    $attendee = User::factory()->create();

    $this->actingAs($admin)->get(route('panitia.index'))->assertOk();
    $this->actingAs($attendee)->get(route('panitia.index'))->assertForbidden();
});
