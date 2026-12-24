<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Hapus seluruh data rating dan ulasan lama tanpa menyentuh produk, transaksi, atau user
        DB::table('review_produk')->delete();

        // 2. Perbarui struktur tabel review_produk agar terhubung ke transaksi & item pesanan
        Schema::table('review_produk', function (Blueprint $table) {
            $table->foreignId('pesanan_id')->nullable()->after('user_id')->constrained('pesanan')->cascadeOnDelete();
            $table->unsignedBigInteger('item_pesanan_id')->nullable()->after('pesanan_id');
            $table->string('video')->nullable()->after('foto');
            $table->boolean('verified_purchase')->default(false)->after('video');
            $table->unique(['pesanan_id', 'produk_id'], 'review_produk_pesanan_produk_unique');
        });
    }

    public function down(): void
    {
        Schema::table('review_produk', function (Blueprint $table) {
            $table->dropUnique('review_produk_pesanan_produk_unique');
            $table->dropConstrainedForeignId('pesanan_id');
            $table->dropColumn(['item_pesanan_id', 'video', 'verified_purchase']);
        });
    }
};
