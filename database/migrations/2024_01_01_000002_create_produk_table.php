<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('produk', function (Blueprint $table) {
            $table->id(); $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('user')->restrictOnDelete();
            $table->boolean('status')->default(true); $table->string('nama_produk');
            $table->text('detail'); $table->double('harga'); $table->unsignedInteger('stok');
            $table->double('berat'); $table->string('foto')->nullable(); $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('produk'); }
};
