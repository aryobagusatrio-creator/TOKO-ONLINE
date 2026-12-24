<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->string('kecamatan', 100)->nullable()->after('alamat');
            $table->string('kota', 100)->nullable()->after('kecamatan');
            $table->string('provinsi', 100)->nullable()->after('kota');
            $table->string('kode_pos', 10)->nullable()->after('provinsi');
            $table->string('ekspedisi', 60)->nullable()->after('opsi_pengiriman');
            $table->string('nomor_resi', 60)->nullable()->after('ekspedisi');
            $table->unsignedTinyInteger('tahap_pengiriman')->default(1)->after('status_pengiriman');
            $table->timestamp('tanggal_dikirim')->nullable()->after('paid_at');
            $table->date('estimasi_tiba')->nullable()->after('tanggal_dikirim');
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn([
                'kecamatan',
                'kota',
                'provinsi',
                'kode_pos',
                'ekspedisi',
                'nomor_resi',
                'tahap_pengiriman',
                'tanggal_dikirim',
                'estimasi_tiba',
            ]);
        });
    }
};
