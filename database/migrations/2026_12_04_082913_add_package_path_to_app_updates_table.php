<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('app_updates', function (Blueprint $table) {
            $table->string('package_path')->nullable()->after('download_url');
        });
    }

    public function down(): void
    {
        Schema::table('app_updates', function (Blueprint $table) {
            $table->dropColumn('package_path');
        });
    }
};
