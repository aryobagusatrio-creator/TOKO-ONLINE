<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('user', function (Blueprint $table) {
            $table->id(); $table->string('nama'); $table->string('email')->unique();
            $table->enum('role', ['0','1','2'])->default('0'); $table->boolean('status')->default(true);
            $table->string('password'); $table->string('hp',13); $table->string('foto')->nullable();
            $table->rememberToken(); $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('user'); }
};
