<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('approved_by')->nullable()->after('aktif')->constrained('users')->nullOnDelete();
            $table->datetime('approved_at')->nullable()->after('approved_by');
            $table->datetime('rejected_at')->nullable()->after('approved_at');
            $table->text('rejection_reason')->nullable()->after('rejected_at');
        });

        // Penting: Set semua user lama (yang ada di seeder) sebagai sudah-approved
        // supaya tidak terkena workflow baru
        \DB::table('users')
            ->whereNull('approved_at')
            ->update([
                'approved_at' => now(),
                'aktif' => true,
                'email_verified_at' => now(),
            ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['approved_by', 'approved_at', 'rejected_at', 'rejection_reason']);
        });
    }
};
