<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Buat atau perbarui akun admin dari variabel ADMIN_EMAIL dan ADMIN_PASSWORD.
// Memakai getenv() supaya tetap terbaca walaupun config sudah di-cache.
Artisan::command('admin:ensure', function () {
    $email = getenv('ADMIN_EMAIL');
    $password = getenv('ADMIN_PASSWORD');

    if (! $email || ! $password) {
        $this->warn('ADMIN_EMAIL atau ADMIN_PASSWORD belum diisi, akun admin dilewati.');

        return;
    }

    if (! filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $this->warn('Email tidak valid atau password kurang dari 8 karakter, akun admin dilewati.');

        return;
    }

    $admin = User::firstOrNew(['email' => $email]);
    $admin->name = $admin->name ?: 'Admin';
    $admin->password = $password;
    $admin->is_admin = true;
    $admin->save();

    $this->info('Akun admin siap.');
})->purpose('Buat atau perbarui akun admin');
