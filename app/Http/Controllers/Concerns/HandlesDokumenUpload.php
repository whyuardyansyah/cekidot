<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;

trait HandlesDokumenUpload
{
    /**
     * Ekstensi dokumen yang diizinkan pada modul AKIP & IKI.
     *
     * @var array<int, string>
     */
    private const ALLOWED_EXTENSIONS = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx',
        'jpg', 'jpeg', 'png', 'gif', 'webp',
        'zip', 'rar', '7z', 'txt', 'csv',
    ];

    /**
     * Batas ukuran unggahan maksimal dalam kilobyte (25 MB = 25600 KB).
     */
    private const MAX_FILE_KB = 25600;

    /**
     * Simpan file unggahan langsung ke public/storage/uploads/{folder} dalam satu kali tulis.
     *
     * @return array{name: string, type: string, size: int}
     */
    private function uploadFile(UploadedFile $file, string $folder): array
    {
        $ext = strtolower((string) $file->getClientOriginalExtension());
        $stem = preg_replace(
            '/[^a-zA-Z0-9_-]+/',
            '_',
            (string) pathinfo(basename((string) $file->getClientOriginalName()), PATHINFO_FILENAME)
        );
        $stem = trim($stem ?? '', '_') ?: 'dokumen';
        $name = time().'_'.$stem.($ext !== '' ? '.'.$ext : '');
        $size = (int) $file->getSize();

        $dest = public_path('storage/uploads/'.$folder);
        if (! is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        $file->move($dest, $name);

        return ['name' => $name, 'type' => $ext, 'size' => $size];
    }

    /**
     * Hapus file dokumen lama dari direktori public maupun storage jika ada.
     */
    private function deleteFile(?string $name, string $folder): void
    {
        if (! $name) {
            return;
        }

        $safeName = basename($name);
        if ($safeName === '' || $safeName === '.' || $safeName === '..') {
            return;
        }

        foreach ([
            public_path('storage/uploads/'.$folder.'/'.$safeName),
            storage_path('app/public/uploads/'.$folder.'/'.$safeName),
        ] as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }
}
