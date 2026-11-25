<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

function manageableAdmin(): User
{
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    return $admin;
}

test('an admin can create update and delete another admin account', function () {
    $owner = manageableAdmin();
    $this->actingAs($owner)
        ->get(route('admin.index'))
        ->assertOk()
        ->assertSee('Kelola akun admin')
        ->assertSee($owner->email);

    $this->post(route('admin.users.store'), [
        'name' => '  Admin Kedua  ',
        'email' => '  KEDUA@EXAMPLE.TEST ',
        'password' => 'initial-admin-password-123',
        'password_confirmation' => 'initial-admin-password-123',
        'role' => 'attendee',
    ])->assertRedirect(route('admin.index'));

    $otherAdmin = User::query()->where('email', 'kedua@example.test')->sole();

    expect($otherAdmin->name)->toBe('Admin Kedua')
        ->and($otherAdmin->isAdmin())->toBeTrue()
        ->and(Hash::check('initial-admin-password-123', $otherAdmin->password))->toBeTrue();

    $this->put(route('admin.users.update', $otherAdmin), [
        'name' => 'Admin Diperbarui',
        'email' => 'BARU@EXAMPLE.TEST',
        'password' => '',
        'password_confirmation' => '',
    ])->assertRedirect(route('admin.index'));

    $otherAdmin->refresh();
    expect($otherAdmin->name)->toBe('Admin Diperbarui')
        ->and($otherAdmin->email)->toBe('baru@example.test')
        ->and(Hash::check('initial-admin-password-123', $otherAdmin->password))->toBeTrue();

    $this->put(route('admin.users.update', $otherAdmin), [
        'name' => 'Admin Diperbarui',
        'email' => 'baru@example.test',
        'password' => 'replacement-admin-password-456',
        'password_confirmation' => 'replacement-admin-password-456',
    ])->assertRedirect(route('admin.index'));

    expect(Hash::check('replacement-admin-password-456', $otherAdmin->fresh()->password))->toBeTrue();

    $this->delete(route('admin.users.destroy', $otherAdmin))
        ->assertRedirect(route('admin.index'));

    expect(User::find($otherAdmin->id))->toBeNull();
    $this->assertModelExists($owner);
});

test('admins cannot delete their active account or manage regular accounts as admins', function () {
    $owner = manageableAdmin();
    $attendee = User::factory()->create();

    $this->actingAs($owner)
        ->delete(route('admin.users.destroy', $owner))
        ->assertSessionHasErrors('admin_account');

    $this->put(route('admin.users.update', $attendee), [
        'name' => 'Promoted',
        'email' => $attendee->email,
        'password' => '',
        'password_confirmation' => '',
    ])->assertNotFound();

    $attendee->refresh();
    expect($attendee->name)->not->toBe('Promoted')
        ->and($attendee->isAdmin())->toBeFalse();

    $this->actingAs($attendee)
        ->post(route('admin.users.store'), [
            'name' => 'Unauthorized',
            'email' => 'unauthorized@example.test',
            'password' => 'unauthorized-password-123',
            'password_confirmation' => 'unauthorized-password-123',
        ])
        ->assertForbidden();

    $this->assertDatabaseMissing('users', ['email' => 'unauthorized@example.test']);
});
