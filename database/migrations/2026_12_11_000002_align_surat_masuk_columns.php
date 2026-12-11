<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('surat_masuk', function (Blueprint $table): void {
            if (! Schema::hasColumn('surat_masuk', 'nomor_surat')) {
                $table->string('nomor_surat', 100)->nullable()->after('id');
            }
            if (! Schema::hasColumn('surat_masuk', 'tanggal_surat')) {
                $table->date('tanggal_surat')->nullable()->after('nomor_surat');
            }
            if (! Schema::hasColumn('surat_masuk', 'asal_instansi')) {
                $table->string('asal_instansi')->nullable()->after('tanggal_surat');
            }
            if (! Schema::hasColumn('surat_masuk', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('perihal');
            }
            if (! Schema::hasColumn('surat_masuk', 'file_surat')) {
                $table->string('file_surat')->nullable()->after('keterangan');
            }
            if (! Schema::hasColumn('surat_masuk', 'tanggal_masuk')) {
                $table->timestamp('tanggal_masuk')->nullable()->after('file_surat');
            }
            if (! Schema::hasColumn('surat_masuk', 'ip_address')) {
                $table->string('ip_address', 45)->nullable()->after('tanggal_masuk');
            }
            if (! Schema::hasColumn('surat_masuk', 'dibaca')) {
                $table->boolean('dibaca')->default(false)->after('status');
            }
            if (Schema::hasColumn('surat_masuk', 'email')) {
                $table->string('email')->nullable()->change();
            }
            if (Schema::hasColumn('surat_masuk', 'isi')) {
                $table->text('isi')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        // Pertahankan kolom produksi surat_masuk
    }
};
