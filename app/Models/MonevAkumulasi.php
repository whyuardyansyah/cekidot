<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MonevAkumulasi extends Model
{
    protected $table = 'monev_akumulasi';

    protected $fillable = [
        'renaksi_item_id',
        'urutan',
        'tahun',
        'sub_kegiatan',
        'indikator',
        'target_ik',
        'target_keu',
        'realisasi_ik',
        'realisasi_keu',
        'capaian_ik',
        'capaian_keu',
        'predikat_ik',
        'predikat_keu',
        'status',
        'status_ik',
        'status_keu',
    ];

    /**
     * Get the master renaksi item that owns this accumulation row.
     */
    public function renaksiItem(): BelongsTo
    {
        return $this->belongsTo(MonevRenaksiItem::class, 'renaksi_item_id');
    }
}
