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
        Schema::create('event', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_event_id')
                  ->constrained('kategori_event')
                  ->cascadeOnDelete();
            $table->string('judul', 150);
            $table->string('penyelenggara', 100);
            $table->string('lokasi', 150);
            $table->date('tanggal_event');
            $table->unsignedInteger('harga_tiket')->default(0);
            $table->unsignedInteger('kuota')->default(0);
            $table->string('poster')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event');
    }
};