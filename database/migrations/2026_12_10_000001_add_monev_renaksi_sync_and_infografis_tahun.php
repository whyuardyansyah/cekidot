<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('monev_renaksi_items')) {
            Schema::create('monev_renaksi_items', function (Blueprint $table) {
                $table->id();
                $table->text('sub_kegiatan');
                $table->integer('urutan')->default(0);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('monev_bulanan')) {
            if (! Schema::hasColumn('monev_bulanan', 'sub_kegiatan')) {
                Schema::drop('monev_bulanan');
                Schema::create('monev_bulanan', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('renaksi_item_id')
                        ->nullable()
                        ->constrained('monev_renaksi_items')
                        ->cascadeOnDelete();
                    $table->integer('urutan')->default(0);
                    $table->string('tahun', 4);
                    $table->string('bulan', 20);
                    $table->text('sub_kegiatan');
                    $table->text('indikator')->nullable();
                    $table->decimal('target_ik', 15, 2)->nullable()->default(0);
                    $table->decimal('target_keu', 15, 2)->nullable()->default(0);
                    $table->decimal('realisasi_ik', 15, 2)->nullable()->default(0);
                    $table->decimal('realisasi_keu', 15, 2)->nullable()->default(0);
                    $table->decimal('capaian_ik', 10, 2)->nullable()->default(0);
                    $table->decimal('capaian_keu', 10, 2)->nullable()->default(0);
                    $table->text('sumber_data')->nullable();
                    $table->text('faktor_penghambat')->nullable();
                    $table->text('faktor_pendukung')->nullable();
                    $table->timestamps();
                });
            } else {
                Schema::table('monev_bulanan', function (Blueprint $table) {
                    if (! Schema::hasColumn('monev_bulanan', 'renaksi_item_id')) {
                        $table->foreignId('renaksi_item_id')
                            ->nullable()
                            ->after('id')
                            ->constrained('monev_renaksi_items')
                            ->cascadeOnDelete();
                    }
                    if (! Schema::hasColumn('monev_bulanan', 'urutan')) {
                        $table->integer('urutan')->default(0)->after('renaksi_item_id');
                    }
                });
            }
        }

        if (Schema::hasTable('monev_akumulasi')) {
            if (! Schema::hasColumn('monev_akumulasi', 'sub_kegiatan')) {
                Schema::drop('monev_akumulasi');
                Schema::create('monev_akumulasi', function (Blueprint $table) {
                    $table->id();
                    $table->foreignId('renaksi_item_id')
                        ->nullable()
                        ->constrained('monev_renaksi_items')
                        ->cascadeOnDelete();
                    $table->integer('urutan')->default(0);
                    $table->string('tahun', 4);
                    $table->text('sub_kegiatan');
                    $table->text('indikator')->nullable();
                    $table->decimal('target_ik', 15, 2)->nullable()->default(0);
                    $table->decimal('target_keu', 15, 2)->nullable()->default(0);
                    $table->decimal('realisasi_ik', 15, 2)->nullable()->default(0);
                    $table->decimal('realisasi_keu', 15, 2)->nullable()->default(0);
                    $table->decimal('capaian_ik', 10, 2)->nullable()->default(0);
                    $table->decimal('capaian_keu', 10, 2)->nullable()->default(0);
                    $table->string('predikat_ik', 50)->nullable();
                    $table->string('predikat_keu', 50)->nullable();
                    $table->string('status', 50)->nullable();
                    $table->string('status_ik', 50)->nullable();
                    $table->string('status_keu', 50)->nullable();
                    $table->timestamps();
                });
            } else {
                Schema::table('monev_akumulasi', function (Blueprint $table) {
                    if (! Schema::hasColumn('monev_akumulasi', 'renaksi_item_id')) {
                        $table->foreignId('renaksi_item_id')
                            ->nullable()
                            ->after('id')
                            ->constrained('monev_renaksi_items')
                            ->cascadeOnDelete();
                    }
                    if (! Schema::hasColumn('monev_akumulasi', 'urutan')) {
                        $table->integer('urutan')->default(0)->after('renaksi_item_id');
                    }
                    if (! Schema::hasColumn('monev_akumulasi', 'status_ik')) {
                        $table->string('status_ik', 50)->nullable()->after('status');
                    }
                    if (! Schema::hasColumn('monev_akumulasi', 'status_keu')) {
                        $table->string('status_keu', 50)->nullable()->after('status_ik');
                    }
                });
            }
        }

        if (Schema::hasTable('iku_infografis') && ! Schema::hasColumn('iku_infografis', 'tahun')) {
            Schema::table('iku_infografis', function (Blueprint $table) {
                $table->string('tahun', 4)->nullable()->default('2025');
            });
        }
    }

    public function down(): void
    {
        // Non-destructive down to protect live production data
    }
};
