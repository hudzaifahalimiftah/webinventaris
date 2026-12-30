<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. Tambah kolom username (nullable dulu, diisi dari email existing) ──
        Schema::table('pengguna', function (Blueprint $table) {
            $table->string('username', 50)->nullable()->unique()->after('id_pengguna');
        });

        // ── 2. Isi username dari bagian sebelum '@' pada email yang sudah ada ──
        //       Jika ada duplikat, tambahkan suffix angka
        $pengguna = DB::table('pengguna')->orderBy('dibuat_pada')->get(['id_pengguna', 'email']);
        $usedUsernames = [];

        foreach ($pengguna as $p) {
            $base    = strtolower(explode('@', $p->email)[0]);
            // Bersihkan karakter non-alfanumerik kecuali titik dan underscore
            $base    = preg_replace('/[^a-z0-9._]/', '', $base);
            $base    = substr($base, 0, 45); // maks 45 agar ada ruang suffix

            $candidate = $base;
            $suffix    = 1;
            while (in_array($candidate, $usedUsernames)) {
                $candidate = $base . $suffix;
                $suffix++;
            }

            $usedUsernames[] = $candidate;
            DB::table('pengguna')
              ->where('id_pengguna', $p->id_pengguna)
              ->update(['username' => $candidate]);
        }

        // ── 3. Jadikan username NOT NULL, email nullable, tambah email_terverifikasi ──
        Schema::table('pengguna', function (Blueprint $table) {
            $table->string('username', 50)->nullable(false)->change();
            $table->string('email', 150)->nullable()->change();
            $table->boolean('email_terverifikasi')->default(false)->after('email');
        });

        // ── 4. Akun existing yang sudah punya email → tandai sebagai terverifikasi ──
        DB::table('pengguna')
            ->whereNotNull('email')
            ->update(['email_terverifikasi' => true]);
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            // Kembalikan email menjadi NOT NULL (isi dulu yang null dengan placeholder)
            DB::table('pengguna')
              ->whereNull('email')
              ->update(['email' => DB::raw("CONCAT(username, '@placeholder.invalid')")]);

            $table->string('email', 150)->nullable(false)->change();
            $table->dropColumn(['username', 'email_terverifikasi']);
        });
    }
};
