<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('the interactive bootstrap command creates the first admin with a private password prompt', function () {
    $this->artisan('admin:bootstrap')
        ->expectsQuestion('Admin name', 'First Administrator')
        ->expectsQuestion('Admin email', 'first-admin@example.test')
        ->expectsQuestion('Password (minimum 12 characters)', 'private-test-password-123')
        ->expectsQuestion('Confirm password', 'private-test-password-123')
        ->expectsOutputToContain('Administrator created.')
        ->assertSuccessful();

    $admin = User::query()->where('email', 'first-admin@example.test')->sole();

    expect($admin->name)->toBe('First Administrator')
        ->and($admin->isAdmin())->toBeTrue()
        ->and(Hash::check('private-test-password-123', $admin->password))->toBeTrue();
});

test('the bootstrap command refuses to overwrite an existing admin account', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();

    $this->artisan('admin:bootstrap')
        ->expectsOutputToContain('An administrator already exists.')
        ->assertExitCode(1);

    $this->assertModelExists($admin);
});

test('the bootstrap command rejects passwords that are too short or unconfirmed', function () {
    $this->artisan('admin:bootstrap')
        ->expectsQuestion('Admin name', 'First Administrator')
        ->expectsQuestion('Admin email', 'first-admin@example.test')
        ->expectsQuestion('Password (minimum 12 characters)', 'short')
        ->expectsQuestion('Confirm password', 'different')
        ->expectsOutputToContain('The password field must be at least 12 characters.')
        ->assertExitCode(1);

    $this->assertDatabaseMissing('users', ['email' => 'first-admin@example.test']);
});
