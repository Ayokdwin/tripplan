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
        Schema::create('destinasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kota_id')->constrained('kota')->restrictOnDelete();
            $table->string('nama');
            $table->string('kategori');
            $table->text('deskripsi')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->unsignedInteger('harga_tiket')->default(0);
            $table->time('jam_buka');
            $table->time('jam_tutup');
            $table->unsignedSmallInteger('durasi_kunjungan');
            $table->decimal('rating', 2, 1)->default(0);
            $table->string('foto')->nullable();
            $table->timestamps();

            $table->index(['kota_id', 'rating']);
        });

        DB::statement('ALTER TABLE destinasi ADD CONSTRAINT chk_destinasi_rating CHECK (rating BETWEEN 0 AND 5)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinasi');
    }
};
