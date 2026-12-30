<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

return new class extends Migration
{
    /**
     * Tambah constraint DB: setiap departemen hanya boleh punya 1 admin_departemen.
     *
     * Teknik: tambah generated column nullable yang nilainya = id_departemen
     * HANYA jika peran = 'admin_departemen', NULL untuk baris lain.
     * Lalu buat UNIQUE index pada generated column tersebut.
     * NULL diabaikan oleh UNIQUE index di MySQL, sehingga banyak admin_support
     * dengan id_departemen NULL tidak bertabrakan, dan hanya satu
     * admin_departemen per id_departemen yang diizinkan.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE pengguna
            ADD COLUMN dept_admin_unique
                VARCHAR(36)
                GENERATED ALWAYS AS (
                    CASE WHEN peran = 'admin_departemen' THEN id_departemen ELSE NULL END
                ) STORED
        ");

        DB::statement("
            ALTER TABLE pengguna
            ADD UNIQUE INDEX pengguna_dept_admin_unique (dept_admin_unique)
        ");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE pengguna DROP INDEX pengguna_dept_admin_unique');
        DB::statement('ALTER TABLE pengguna DROP COLUMN dept_admin_unique');
    }
};
