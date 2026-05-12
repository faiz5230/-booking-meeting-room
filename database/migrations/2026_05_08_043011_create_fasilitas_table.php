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
    Schema::create('fasilitas', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('icon')->nullable()->comment('Heroicon name');
        $table->text('deskripsi')->nullable();
        $table->timestamps();
    });

    // Pivot table: ruangan ↔ fasilitas (many-to-many)
    Schema::create('fasilitas_ruangan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ruangan_id')->constrained()->cascadeOnDelete();
        $table->foreignId('fasilitas_id')->constrained('fasilitas')->cascadeOnDelete();
        $table->integer('jumlah')->default(1);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('fasilitas_ruangan');
    Schema::dropIfExists('fasilitas');
}
};
