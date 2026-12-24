<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Bersihkan seluruh riwayat percakapan lama (tidak menyentuh produk, user, atau transaksi)
        DB::table('pesan')->delete();

        // 2. Buat tabel ruang percakapan khusus per kombinasi pengguna & produk
        Schema::create('chat_room', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('user')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'produk_id']);
        });

        // 3. Hubungkan tabel pesan ke chat_room dan tambahkan penanda pengirim (admin / pengguna)
        Schema::table('pesan', function (Blueprint $table) {
            $table->foreignId('chat_room_id')->nullable()->after('id')->constrained('chat_room')->cascadeOnDelete();
            $table->string('pengirim', 20)->default('pengguna')->after('sender_id');
        });
    }

    public function down(): void
    {
        Schema::table('pesan', function (Blueprint $table) {
            $table->dropConstrainedForeignId('chat_room_id');
            $table->dropColumn('pengirim');
        });
        Schema::dropIfExists('chat_room');
    }
};
