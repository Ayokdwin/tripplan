<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('itinerary_item', function (Blueprint $table) {
            $table->id();
            $table->foreignId('itinerary_id')->constrained('itinerary')->cascadeOnDelete();
            $table->foreignId('destinasi_id')->constrained('destinasi')->cascadeOnDelete();
            $table->unsignedTinyInteger('hari_ke')->nullable();  
            $table->unsignedTinyInteger('urutan')->nullable();
            $table->time('jam_mulai')->nullable();
            $table->time('jam_selesai')->nullable();
            $table->decimal('jarak_dari_sebelumnya', 10, 2)->nullable();
            $table->boolean('terjadwal')->default(true);
            $table->timestamps();

            $table->unique(['itinerary_id', 'destinasi_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('itinerary_item');
    }
};
