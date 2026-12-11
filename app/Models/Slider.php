<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    protected $table = 'sliders';

    protected $fillable = [
        'gambar',
        'judul',
        'urutan',
        'status',
    ];

    /**
     * Resolve an existing image URL for this slide with graceful fallback for seeded assets.
     */
    public function resolveImageUrl(): ?string
    {
        $filename = basename((string) $this->gambar);
        if ($filename === '' || $filename === '.' || $filename === '..') {
            return null;
        }

        if (
            is_file(public_path('storage/uploads/slider/'.$filename))
            || is_file(storage_path('app/public/uploads/slider/'.$filename))
        ) {
            return asset('storage/uploads/slider/'.$filename);
        }

        if (is_file(public_path('assets/img/'.$filename))) {
            return asset('assets/img/'.$filename);
        }

        $legacyMap = [
            'slide.png' => 'assets/img/slide-1.jpg',
            'slide2.png' => 'assets/img/slide-2.jpg',
            'slide2..png' => 'assets/img/slide-2.jpg',
            'slide3.png' => 'assets/img/slide-3.jpg',
        ];

        $mappedPath = $legacyMap[strtolower($filename)] ?? null;
        if ($mappedPath !== null && is_file(public_path($mappedPath))) {
            return asset($mappedPath);
        }

        return null;
    }
}
