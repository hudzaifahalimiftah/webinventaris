<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('entitas', function (Blueprint $table) {
            // Path relatif ke storage/app/public — nullable, entitas boleh tidak punya logo
            $table->string('logo', 255)->nullable()->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('entitas', function (Blueprint $table) {
            $table->dropColumn('logo');
        });
    }
};
