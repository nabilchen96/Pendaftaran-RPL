<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('rpl:role {email} {role}', function () {
    $role = $this->argument('role');
    if (!in_array($role, ['Panitia', 'Asesor RPL', 'Komite RPL', 'Direktur', 'Keuangan', \App\Models\User::ROLE_SUPER_ADMIN], true)) {
        $this->error('Gunakan peran Panitia, Asesor RPL, Komite RPL, Direktur, Keuangan, atau Super Admin.');
        return 1;
    }
    $user = \App\Models\User::where('email', $this->argument('email'))->first();
    if (!$user || $user->role === 'Pemohon RPL') {
        $this->error('Gunakan akun staf yang sudah disiapkan.');
        return 1;
    }
    $user->role = $role;
    $user->save();
    $this->info('Peran staf RPL diperbarui.');
})->purpose('Tetapkan peran untuk akun staf RPL yang sudah ada');
