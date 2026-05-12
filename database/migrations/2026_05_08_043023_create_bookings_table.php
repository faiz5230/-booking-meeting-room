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
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->string('kode_booking', 20)->unique();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('ruangan_id')->constrained()->cascadeOnDelete();
        $table->foreignId('departemen_id')->nullable()->constrained()->nullOnDelete();
        $table->string('judul');
        $table->text('deskripsi')->nullable();
        $table->datetime('mulai');
        $table->datetime('selesai');
        $table->integer('jumlah_peserta');
        $table->enum('status', [
            'pending',
            'disetujui',
            'ditolak',
            'digunakan',
            'selesai',
            'dibatalkan',
            'expired'
        ])->default('pending');
        $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->nullOnDelete();
        $table->datetime('disetujui_pada')->nullable();
        $table->text('catatan_admin')->nullable();
        $table->json('konsumsi')->nullable()->comment('Snack, makan siang, dll');
        $table->timestamps();
        $table->softDeletes();
        $table->index(['ruangan_id', 'mulai', 'selesai']);
        $table->index('status');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
