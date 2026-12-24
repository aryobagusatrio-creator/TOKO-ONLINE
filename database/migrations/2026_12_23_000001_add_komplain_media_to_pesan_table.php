<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pesan', function (Blueprint $table) {
            $table->boolean('is_komplain')->default(false)->after('isi');
            $table->string('kode_pesanan', 60)->nullable()->after('is_komplain');
            $table->string('foto', 255)->nullable()->after('kode_pesanan');
            $table->string('video', 255)->nullable()->after('foto');
        });
    }

    public function down(): void
    {
        Schema::table('pesan', function (Blueprint $table) {
            $table->dropColumn(['is_komplain', 'kode_pesanan', 'foto', 'video']);
        });
    }
};
