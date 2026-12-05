<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

#[Signature('app:provision-administrator {email?} {name?}')]
#[Description('Create an administrator with a securely prompted password')]
class ProvisionAdministrator extends Command
{
    public function handle(): int
    {
        if (PHP_SAPI !== 'cli' || ! $this->input->isInteractive()) {
            $this->error('Run this command in an interactive CLI terminal; password entry cannot be automated.');

            return self::FAILURE;
        }

        $email = $this->argument('email') ?? $this->ask('Email');
        $name = $this->argument('name') ?? $this->ask('Name');

        $identity = Validator::make(compact('email', 'name'), [
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'name' => ['required', 'string', 'max:255', 'not_regex:/^\s*$/u'],
        ]);

        if ($identity->fails()) {
            $this->error($identity->errors()->first());

            return self::FAILURE;
        }

        $password = $this->secret('Password (minimum 12 characters)');
        $confirmation = $this->secret('Confirm password');
        $credentials = Validator::make([
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], ['password' => ['required', 'string', 'min:12', 'confirmed']]);

        if ($credentials->fails()) {
            $this->error($credentials->errors()->first());

            return self::FAILURE;
        }

        try {
            DB::transaction(function () use ($email, $name, $password): void {
                $user = User::create(['email' => $email, 'name' => $name, 'password' => $password]);
                $user->forceFill(['is_admin' => true])->save();
            });
        } catch (UniqueConstraintViolationException $exception) {
            $this->error('This email is already registered; no account was changed.');

            return self::FAILURE;
        }

        $this->info('Administrator created.');

        return self::SUCCESS;
    }
}
