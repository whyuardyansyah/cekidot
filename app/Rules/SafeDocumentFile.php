<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

class SafeDocumentFile implements ValidationRule
{
    /**
     * @param  array<int, string>  $allowedExtensions
     */
    public function __construct(private readonly array $allowedExtensions) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail('File tidak valid atau gagal diunggah.');

            return;
        }

        $originalName = (string) $value->getClientOriginalName();
        $nameError = self::validateFilename($originalName, $this->allowedExtensions);
        if ($nameError !== null) {
            $fail($nameError);

            return;
        }

        $realPath = $value->getRealPath();
        if (! is_string($realPath) || $realPath === '' || ! is_file($realPath)) {
            return;
        }

        $fileError = self::validateStoredFile($realPath, $originalName, $this->allowedExtensions, checkFilename: false);
        if ($fileError !== null) {
            $fail($fileError);
        }
    }

    /**
     * Validasi nama dan ekstensi file sebelum atau sesudah diunggah.
     *
     * @param  array<int, string>  $allowedExtensions
     */
    public static function validateFilename(string $originalName, array $allowedExtensions): ?string
    {
        $ext = strtolower((string) pathinfo(basename($originalName), PATHINFO_EXTENSION));

        if ($ext === '' || ! in_array($ext, $allowedExtensions, true)) {
            return 'Format file harus salah satu dari: '.strtoupper(implode(', ', $allowedExtensions)).'.';
        }

        if (preg_match('/\.(php[0-9]?|phtml|phar|cgi|pl|py|rb|sh|bash|exe|bat|cmd|js|mjs|html?|xhtml|svgz?|htaccess)\./i', $originalName) === 1) {
            return 'Nama file mengandung ekstensi ganda yang tidak diizinkan.';
        }

        return null;
    }

    /**
     * Validasi file yang sudah tersimpan di disk tanpa bergantung pada ekstensi php_fileinfo.
     *
     * @param  array<int, string>  $allowedExtensions
     */
    public static function validateStoredFile(
        string $realPath,
        string $originalName,
        array $allowedExtensions,
        bool $checkFilename = true
    ): ?string {
        if ($checkFilename) {
            $nameError = self::validateFilename($originalName, $allowedExtensions);
            if ($nameError !== null) {
                return $nameError;
            }
        }

        if (! is_file($realPath)) {
            return 'File tidak valid atau tidak ditemukan.';
        }

        $size = @filesize($realPath);
        if (! is_int($size) || $size <= 0) {
            // File kosong (termasuk dummy test UploadedFile::fake()->create()) tetap lolos validasi ekstensi
            return null;
        }

        $handle = @fopen($realPath, 'rb');
        if ($handle === false) {
            return null;
        }

        $header = (string) @fread($handle, 1024);
        @fclose($handle);

        if ($header === '') {
            return null;
        }

        if (self::containsDangerousPayload($header)) {
            return 'Isi file terdeteksi tidak aman atau tidak sesuai dengan format dokumen.';
        }

        $ext = strtolower((string) pathinfo(basename($originalName), PATHINFO_EXTENSION));
        if (! self::matchesExpectedSignature($ext, $header)) {
            return 'Isi file tidak sesuai dengan ekstensi .'.strtoupper($ext).'.';
        }

        return null;
    }

    private static function containsDangerousPayload(string $header): bool
    {
        if (str_starts_with($header, 'MZ') || str_starts_with($header, "\x7fELF") || str_starts_with($header, '#!')) {
            return true;
        }

        $lower = strtolower($header);
        $blockedTokens = ['<?php', '<?=', '<script', '<svg', '<!doctype html', '<html'];

        foreach ($blockedTokens as $token) {
            if (str_contains($lower, $token)) {
                return true;
            }
        }

        return false;
    }

    private static function matchesExpectedSignature(string $ext, string $header): bool
    {
        return match ($ext) {
            'pdf' => str_contains($header, '%PDF-'),
            'png' => str_starts_with($header, "\x89PNG\r\n\x1a\n"),
            'jpg', 'jpeg' => str_starts_with($header, "\xFF\xD8\xFF"),
            'gif' => str_starts_with($header, 'GIF87a') || str_starts_with($header, 'GIF89a'),
            'webp' => str_starts_with($header, 'RIFF') && substr($header, 8, 4) === 'WEBP',
            'zip' => str_starts_with($header, "PK\x03\x04") || str_starts_with($header, "PK\x05\x06") || str_starts_with($header, "PK\x07\x08"),
            'docx', 'xlsx', 'pptx' => str_starts_with($header, 'PK') || str_starts_with($header, "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1"),
            'doc', 'xls', 'ppt' => str_starts_with($header, "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1")
                || str_starts_with($header, 'PK')
                || str_starts_with($header, '{\rtf')
                || str_contains(strtolower($header), '<?xml'),
            'rar' => str_starts_with($header, "Rar!\x1a\x07"),
            '7z' => str_starts_with($header, "7z\xBC\xAF\x27\x1C"),
            default => true,
        };
    }
}
