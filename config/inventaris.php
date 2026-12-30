<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Password Default Admin Departemen
    |--------------------------------------------------------------------------
    |
    | Password awal yang diberikan ke setiap akun Admin Departemen baru.
    | Admin Departemen wajib menggantinya lewat halaman Profil setelah login.
    |
    | Untuk mengubah nilai ini, set variabel lingkungan:
    |   ADMIN_DEPT_DEFAULT_PASSWORD=passwordbaru
    | di file .env, lalu jalankan: php artisan config:clear
    |
    */

    'password_default_admin_departemen' => env('ADMIN_DEPT_DEFAULT_PASSWORD', 'password123'),

];
