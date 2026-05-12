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
    Schema::table('users', function (Blueprint $table) {
        $table->foreignId('departemen_id')->nullable()->after('email')->constrained()->nullOnDelete();
        $table->string('nip', 30)->nullable()->after('departemen_id')->comment('Nomor Induk Pegawai');
        $table->string('jabatan')->nullable()->after('nip');
        $table->string('telepon', 20)->nullable()->after('jabatan');
        $table->string('avatar')->nullable()->after('telepon');
        $table->boolean('aktif')->default(true)->after('avatar');
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['departemen_id']);
        $table->dropColumn(['departemen_id', 'nip', 'jabatan', 'telepon', 'avatar', 'aktif']);
    });
}
};
