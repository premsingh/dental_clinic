<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:create', function () {
    $name = $this->ask('Administrator name');
    $email = $this->ask('Administrator email');
    $password = $this->secret('Choose a password (at least 12 characters)');
    $confirmation = $this->secret('Confirm password');

    $validator = Validator::make(
        ['name' => $name, 'email' => $email, 'password' => $password],
        ['name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', 'unique:users,email'], 'password' => ['required', 'string', 'min:12']],
    );

    if ($validator->fails() || ! is_string($confirmation) || ! hash_equals((string) $password, $confirmation)) {
        $this->error($validator->fails() ? $validator->errors()->first() : 'The passwords did not match.');

        return \Illuminate\Console\Command::FAILURE;
    }

    User::create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
        'is_admin' => true,
    ]);

    $this->info('Administrator account created.');

    return \Illuminate\Console\Command::SUCCESS;
})->purpose('Create a secure M Dental clinic administrator account');
