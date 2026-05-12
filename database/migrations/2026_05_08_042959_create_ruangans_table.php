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
    Schema::create('ruangans', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('kode', 20)->unique();
        $table->string('lokasi')->comment('Contoh: Lantai 3, Gedung A');
        $table->integer('kapasitas');
        $table->text('deskripsi')->nullable();
        $table->string('foto')->nullable();
        $table->enum('status', ['aktif', 'maintenance', 'nonaktif'])->default('aktif');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ruangans');
    }
};
