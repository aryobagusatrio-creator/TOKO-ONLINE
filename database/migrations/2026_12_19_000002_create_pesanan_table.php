<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pesanan')->unique();
            $table->foreignId('user_id')->nullable()->constrained('user')->nullOnDelete();
            $table->foreignId('produk_id')->constrained('produk')->restrictOnDelete();
            $table->string('nama_penerima');
            $table->string('no_telp', 13);
            $table->text('alamat');
            $table->unsignedInteger('qty');
            $table->double('harga_satuan');
            $table->double('subtotal');
            $table->boolean('proteksi_kerusakan')->default(false);
            $table->double('biaya_proteksi')->default(0);
            $table->enum('opsi_pengiriman', ['instant', 'sameday', 'reguler']);
            $table->double('biaya_pengiriman');
            $table->enum('metode_pembayaran', ['atm', 'qris']);
            $table->string('bank', 20)->nullable();
            $table->double('total');
            $table->string('status', 30)->default('menunggu_pembayaran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
