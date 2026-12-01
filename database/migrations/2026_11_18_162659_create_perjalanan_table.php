<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('perjalanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kota_id')->constrained('kota')->restrictOnDelete();
            $table->string('judul');
            $table->date('tanggal_mulai');
            $table->unsignedTinyInteger('jumlah_hari');
            $table->unsignedInteger('batas_harga_tiket')->nullable();
            $table->json('minat')->nullable();
            $table->string('status')->default('draft');
            $table->timestamps();
        });

        DB::statement('ALTER TABLE perjalanan ADD CONSTRAINT chk_perjalanan_hari CHECK (jumlah_hari BETWEEN 1 AND 7)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perjalanan');
    }
};
