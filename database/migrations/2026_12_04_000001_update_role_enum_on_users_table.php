<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $this->setRoleColumn(['super_admin', 'staff', 'siswa']);

        // Akun admin lama otomatis menjadi super admin.
        DB::table('users')->where('role', 'admin')->update(['role' => 'super_admin']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')->whereIn('role', ['super_admin', 'staff'])->update(['role' => 'admin']);

        $this->setRoleColumn(['admin', 'siswa']);
    }

    private function setRoleColumn(array $roles): void
    {
        if (DB::getDriverName() === 'mysql') {
            // Ubah ke VARCHAR dulu supaya nilai role lama tidak terpotong.
            DB::statement("ALTER TABLE users MODIFY role VARCHAR(20) NOT NULL DEFAULT 'siswa'");

            return;
        }

        // SQLite/PostgreSQL tidak memakai enum MySQL, cukup kolom string.
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('siswa')->change();
        });
    }
};
