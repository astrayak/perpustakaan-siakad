<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            // Status sekarang: pending, disetujui, ditolak, selesai.
            DB::statement("ALTER TABLE password_requests MODIFY status VARCHAR(20) NOT NULL DEFAULT 'pending'");
        }

        Schema::table('password_requests', function (Blueprint $table) {
            $table->string('status', 20)->default('pending')->change();
            $table->string('kode', 10)->nullable()->after('status');
            $table->timestamp('diproses_at')->nullable()->after('kode');
        });
    }

    public function down(): void
    {
        Schema::table('password_requests', function (Blueprint $table) {
            $table->dropColumn(['kode', 'diproses_at']);
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE password_requests MODIFY status ENUM('pending', 'selesai') NOT NULL DEFAULT 'pending'");
        }
    }
};
