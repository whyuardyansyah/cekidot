<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonevRenaksiItem extends Model
{
    protected $table = 'monev_renaksi_items';

    protected $fillable = [
        'sub_kegiatan',
        'urutan',
    ];

    /**
     * Get all monthly monev rows associated with this renaksi item.
     */
    public function bulanan(): HasMany
    {
        return $this->hasMany(MonevBulanan::class, 'renaksi_item_id');
    }

    /**
     * Get all annual accumulation rows associated with this renaksi item.
     */
    public function akumulasi(): HasMany
    {
        return $this->hasMany(MonevAkumulasi::class, 'renaksi_item_id');
    }
}
