<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonevBulanan extends Model
{
    protected $table = 'monev_bulanan';

    protected $fillable = [
        'renaksi_item_id',
        'urutan',
        'tahun',
        'bulan',
        'sub_kegiatan',
        'indikator',
        'target_ik',
        'target_keu',
        'realisasi_ik',
        'realisasi_keu',
        'capaian_ik',
        'capaian_keu',
        'sumber_data',
        'file_sumber',
        'faktor_penghambat',
        'faktor_pendukung',
    ];

    /**
     * Get the master renaksi item that owns this monthly row.
     */
    public function renaksiItem(): BelongsTo
    {
        return $this->belongsTo(MonevRenaksiItem::class, 'renaksi_item_id');
    }
}
