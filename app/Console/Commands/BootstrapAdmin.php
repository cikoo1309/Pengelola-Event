<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

#[Signature('admin:bootstrap')]
#[Description('Create the first administrator interactively')]
class BootstrapAdmin extends Command
{
    public function handle(): int
    {
        if (User::query()->where('role', 'admin')->exists()) {
            $this->error('An administrator already exists. Manage additional admins from the admin dashboard.');

            return self::FAILURE;
        }

        if (! $this->input->isInteractive()) {
            $this->error('Run this command in an interactive terminal so you can enter the password securely.');

            return self::FAILURE;
        }

        $name = trim((string) $this->ask('Admin name', 'Administrator'));
        $email = mb_strtolower(trim((string) $this->ask('Admin email', 'admin@example.test')));
        $password = (string) $this->secret('Password (minimum 12 characters)');
        $passwordConfirmation = (string) $this->secret('Confirm password');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $created = DB::transaction(function () use ($name, $email, $password): bool {
            if (User::query()->where('role', 'admin')->lockForUpdate()->exists()) {
                return false;
            }

            $admin = (new User)->forceFill([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'role' => 'admin',
            ]);
            $admin->save();

            return true;
        });

        if (! $created) {
            $this->error('An administrator was created while this command was running. No account was changed.');

            return self::FAILURE;
        }

        $this->info('Administrator created. Sign in at /login using the email you entered.');

        return self::SUCCESS;
    }
}
