<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

use function Laravel\Prompts\password;

Artisan::command('admin:create {email}', function (string $email) {
    $password = password('Password (at least 12 characters)', validate: fn ($v) => strlen($v) < 12 ? 'Too short.' : null, required: true);
    User::updateOrCreate(['email' => $email], ['name' => 'Admin', 'password' => $password]);
    $this->info("Admin $email saved.");
})->purpose('Create an admin user, or reset its password');
