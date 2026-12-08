<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('password_requests', function (Blueprint $table) {
            $table->string('token', 64)->nullable()->after('status');
        });

        Schema::table('password_requests', function (Blueprint $table) {
            $table->dropColumn('kode');
        });
    }

    public function down(): void
    {
        Schema::table('password_requests', function (Blueprint $table) {
            $table->string('kode', 10)->nullable()->after('status');
        });

        Schema::table('password_requests', function (Blueprint $table) {
            $table->dropColumn('token');
        });
    }
};
