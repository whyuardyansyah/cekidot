<?php

namespace App\Http\Controllers\Concerns;

use App\Rules\SafeDocumentFile;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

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
     * Batas ukuran per potongan chunk dalam kilobyte (2 MB = 2048 KB).
     */
    private const MAX_CHUNK_KB = 2048;

    /**
     * Bangun nama file penyimpanan yang aman dan unik dari nama file asli.
     *
     * @return array{name: string, ext: string}
     */
    private function buildStoredFilename(string $originalName): array
    {
        $base = basename($originalName);
        $ext = strtolower((string) pathinfo($base, PATHINFO_EXTENSION));
        $stem = preg_replace('/[^a-zA-Z0-9_-]+/', '_', (string) pathinfo($base, PATHINFO_FILENAME));
        $stem = trim($stem ?? '', '_') ?: 'dokumen';
        $name = time().'_'.$stem.($ext !== '' ? '.'.$ext : '');

        return ['name' => $name, 'ext' => $ext];
    }

    /**
     * Simpan file unggahan langsung ke public/storage/uploads/{folder} dalam satu kali tulis.
     *
     * @return array{name: string, type: string, size: int}
     */
    private function uploadFile(UploadedFile $file, string $folder): array
    {
        $info = $this->buildStoredFilename((string) $file->getClientOriginalName());
        $size = (int) $file->getSize();

        $dest = public_path('storage/uploads/'.$folder);
        if (! is_dir($dest)) {
            mkdir($dest, 0755, true);
        }

        $file->move($dest, $info['name']);

        return ['name' => $info['name'], 'type' => $info['ext'], 'size' => $size];
    }

    /**
     * Direktori staging sementara per user di luar public/.
     */
    private function tempUploadDir(?int $userId = null): string
    {
        $uid = $userId ?? (int) (Auth::id() ?? 0);

        return storage_path('app/temp_uploads/'.$uid);
    }

    /**
     * Pindahkan file hasil chunk upload dari staging sementara ke public/storage/uploads/{folder}.
     *
     * @return array{name: string, type: string, size: int}
     */
    private function promoteTempUpload(string $token, string $folder, string $errorField): array
    {
        if (preg_match('/^[a-f0-9]{32}$/', $token) !== 1) {
            throw ValidationException::withMessages([
                $errorField => 'Token unggahan tidak valid. Silakan pilih ulang file dokumen.',
            ]);
        }

        $dir = $this->tempUploadDir();
        $metaPath = $dir.'/'.$token.'.json';
        $binPath = $dir.'/'.$token.'.bin';

        if (! is_file($metaPath) || ! is_file($binPath)) {
            throw ValidationException::withMessages([
                $errorField => 'File sementara sudah kedaluwarsa atau tidak ditemukan. Silakan unggah ulang file.',
            ]);
        }

        $meta = json_decode((string) @file_get_contents($metaPath), true);
        if (! is_array($meta) || empty($meta['original_name']) || (int) ($meta['user_id'] ?? 0) !== (int) Auth::id()) {
            $this->discardTempUpload($token);
            throw ValidationException::withMessages([
                $errorField => 'Metadata unggahan tidak valid. Silakan unggah ulang file.',
            ]);
        }

        $originalName = (string) $meta['original_name'];
        $size = (int) (@filesize($binPath) ?: ($meta['size'] ?? 0));
        if ($size <= 0 || $size > self::MAX_FILE_KB * 1024) {
            $this->discardTempUpload($token);
            throw ValidationException::withMessages([
                $errorField => 'Ukuran file melebihi batas maksimal 25 MB.',
            ]);
        }

        $validationError = SafeDocumentFile::validateStoredFile($binPath, $originalName, self::ALLOWED_EXTENSIONS);
        if ($validationError !== null) {
            $this->discardTempUpload($token);
            throw ValidationException::withMessages([
                $errorField => $validationError,
            ]);
        }

        $info = $this->buildStoredFilename($originalName);
        $destDir = public_path('storage/uploads/'.$folder);
        if (! is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $destPath = $destDir.'/'.$info['name'];
        if (! @rename($binPath, $destPath)) {
            if (! @copy($binPath, $destPath)) {
                throw ValidationException::withMessages([
                    $errorField => 'Gagal menyimpan file ke direktori tujuan.',
                ]);
            }
            @unlink($binPath);
        }

        @unlink($metaPath);

        return ['name' => $info['name'], 'type' => $info['ext'], 'size' => $size];
    }

    /**
     * Ambil file dari staging chunked upload (token) atau multipart langsung.
     *
     * @return array{name: string, type: string, size: int}|null
     */
    private function resolveIncomingFile(Request $request, string $fileField, string $tokenField, string $folder): ?array
    {
        if ($request->filled($tokenField)) {
            return $this->promoteTempUpload($request->string($tokenField)->toString(), $folder, $fileField);
        }

        if ($request->hasFile($fileField)) {
            return $this->uploadFile($request->file($fileField), $folder);
        }

        return null;
    }

    /**
     * Hapus file staging sementara jika dibatalkan atau tidak terpakai.
     */
    private function discardTempUpload(?string $token): void
    {
        if (! is_string($token) || preg_match('/^[a-f0-9]{32}$/', $token) !== 1) {
            return;
        }

        $dir = $this->tempUploadDir();
        foreach ([$dir.'/'.$token.'.bin', $dir.'/'.$token.'.json'] as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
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
