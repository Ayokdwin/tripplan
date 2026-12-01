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
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('perjalanan_id')->nullable()->constrained('perjalanan')->nullOnDelete();
            $table->foreignId('penginapan_id')->constrained('penginapan')->restrictOnDelete();
            $table->foreignId('tipe_kamar_id')->constrained('tipe_kamar')->restrictOnDelete();
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar');
            $table->unsignedTinyInteger('jumlah_tamu');
            $table->decimal('estimasi_biaya', 10, 2);
            $table->string('status')->default('menunggu'); 
            $table->timestamp('diperbarui_pada')->nullable();
            $table->timestamps();
        });

        DB::statement('ALTER TABLE booking ADD CONSTRAINT chk_booking_tanggal CHECK (tanggal_keluar > tanggal_masuk)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
