<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('monev_bulanan') && ! Schema::hasColumn('monev_bulanan', 'file_sumber')) {
            Schema::table('monev_bulanan', function (Blueprint $table) {
                $table->string('file_sumber', 255)->nullable()->after('sumber_data');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('monev_bulanan') && Schema::hasColumn('monev_bulanan', 'file_sumber')) {
            Schema::table('monev_bulanan', function (Blueprint $table) {
                $table->dropColumn('file_sumber');
            });
        }
    }
};
