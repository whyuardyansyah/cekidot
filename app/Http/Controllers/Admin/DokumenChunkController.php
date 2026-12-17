<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesDokumenUpload;
use App\Http\Controllers\Controller;
use App\Rules\SafeDocumentFile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DokumenChunkController extends Controller
{
    use HandlesDokumenUpload;

    /**
     * Unggah potongan file secara bertahap (chunked pre-upload) agar terhindar dari timeout/503 server.
     */
    public function uploadChunk(Request $request): JsonResponse
    {
        $maxTotalBytes = self::MAX_FILE_KB * 1024;

        $validated = $request->validate([
            'upload_id' => ['required', 'string', 'regex:/^[a-zA-Z0-9-]{16,64}$/'],
            'chunk_index' => ['required', 'integer', 'min:0'],
            'total_chunks' => ['required', 'integer', 'min:1', 'max:64'],
            'total_size' => ['required', 'integer', 'min:1', 'max:'.$maxTotalBytes],
            'original_name' => ['required', 'string', 'max:255'],
            'chunk' => ['required', 'file', 'max:'.self::MAX_CHUNK_KB],
        ], [
            'total_size.max' => 'Ukuran file maksimal 25 MB.',
            'chunk.max' => 'Ukuran bagian unggahan melebihi batas server.',
        ]);

        $uploadId = (string) $validated['upload_id'];
        $chunkIndex = (int) $validated['chunk_index'];
        $totalChunks = (int) $validated['total_chunks'];
        $totalSize = (int) $validated['total_size'];
        $originalName = basename((string) $validated['original_name']);

        if ($chunkIndex >= $totalChunks) {
            return response()->json(['message' => 'Indeks bagian file tidak valid.'], 422);
        }

        $nameError = SafeDocumentFile::validateFilename($originalName, self::ALLOWED_EXTENSIONS);
        if ($nameError !== null) {
            return response()->json(['message' => $nameError], 422);
        }

        $dir = $this->tempUploadDir();
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $partPath = $dir.'/'.$uploadId.'.part';
        $metaPath = $dir.'/'.$uploadId.'.meta.json';

        if ($chunkIndex === 0) {
            $this->cleanupExpiredTempFiles($dir);
            $meta = [
                'user_id' => (int) Auth::id(),
                'original_name' => $originalName,
                'total_chunks' => $totalChunks,
                'total_size' => $totalSize,
                'received_chunks' => 0,
                'created_at' => time(),
            ];
            file_put_contents($metaPath, json_encode($meta, JSON_THROW_ON_ERROR));
            file_put_contents($partPath, '');
        } else {
            if (! is_file($metaPath) || ! is_file($partPath)) {
                return response()->json(['message' => 'Sesi unggahan tidak ditemukan. Silakan ulangi pemilihan file.'], 422);
            }

            $meta = json_decode((string) @file_get_contents($metaPath), true);
            if (
                ! is_array($meta)
                || (int) ($meta['user_id'] ?? 0) !== (int) Auth::id()
                || (string) ($meta['original_name'] ?? '') !== $originalName
                || (int) ($meta['total_chunks'] ?? 0) !== $totalChunks
                || (int) ($meta['total_size'] ?? 0) !== $totalSize
            ) {
                return response()->json(['message' => 'Metadata unggahan tidak cocok. Silakan ulangi.'], 422);
            }

            $received = (int) ($meta['received_chunks'] ?? 0);
            if ($chunkIndex < $received) {
                return response()->json([
                    'completed' => false,
                    'chunk_index' => $chunkIndex,
                    'received_chunks' => $received,
                ]);
            }

            if ($chunkIndex > $received) {
                return response()->json(['message' => 'Urutan bagian file tidak sesuai.'], 422);
            }
        }

        $chunkFile = $request->file('chunk');
        $chunkSize = (int) $chunkFile->getSize();
        $currentSize = (int) (@filesize($partPath) ?: 0);

        if ($chunkSize <= 0 || ($currentSize + $chunkSize) > $maxTotalBytes) {
            $this->cleanupPartFiles($partPath, $metaPath);

            return response()->json(['message' => 'Ukuran file melebihi batas maksimal 25 MB.'], 422);
        }

        $in = @fopen($chunkFile->getRealPath(), 'rb');
        $out = @fopen($partPath, 'ab');
        if ($in === false || $out === false) {
            if (is_resource($in)) {
                @fclose($in);
            }
            if (is_resource($out)) {
                @fclose($out);
            }

            return response()->json(['message' => 'Gagal menulis bagian file di server.'], 500);
        }

        stream_copy_to_stream($in, $out);
        @fclose($in);
        @fclose($out);

        $meta['received_chunks'] = $chunkIndex + 1;
        file_put_contents($metaPath, json_encode($meta, JSON_THROW_ON_ERROR));

        if ($chunkIndex < $totalChunks - 1) {
            return response()->json([
                'completed' => false,
                'chunk_index' => $chunkIndex,
                'received_chunks' => $meta['received_chunks'],
            ]);
        }

        clearstatcache(true, $partPath);
        $actualSize = (int) (@filesize($partPath) ?: 0);
        if ($actualSize !== $totalSize) {
            $this->cleanupPartFiles($partPath, $metaPath);

            return response()->json(['message' => 'Ukuran file hasil penggabungan tidak lengkap. Silakan unggah ulang.'], 422);
        }

        $fileError = SafeDocumentFile::validateStoredFile($partPath, $originalName, self::ALLOWED_EXTENSIONS);
        if ($fileError !== null) {
            $this->cleanupPartFiles($partPath, $metaPath);

            return response()->json(['message' => $fileError], 422);
        }

        $token = bin2hex(random_bytes(16));
        $binPath = $dir.'/'.$token.'.bin';
        $tokenMetaPath = $dir.'/'.$token.'.json';
        $ext = strtolower((string) pathinfo($originalName, PATHINFO_EXTENSION));

        if (! @rename($partPath, $binPath)) {
            $this->cleanupPartFiles($partPath, $metaPath);

            return response()->json(['message' => 'Gagal menyiapkan file sementara di server.'], 500);
        }

        @unlink($metaPath);

        file_put_contents($tokenMetaPath, json_encode([
            'user_id' => (int) Auth::id(),
            'original_name' => $originalName,
            'ext' => $ext,
            'size' => $actualSize,
            'created_at' => time(),
        ], JSON_THROW_ON_ERROR));

        return response()->json([
            'completed' => true,
            'token' => $token,
            'original_name' => $originalName,
            'ext' => $ext,
            'size' => $actualSize,
        ]);
    }

    /**
     * Batalkan dan hapus file sementara baik yang sedang maupun selesai diunggah.
     */
    public function cancelChunk(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'upload_id' => ['nullable', 'string', 'regex:/^[a-zA-Z0-9-]{16,64}$/'],
            'token' => ['nullable', 'string', 'regex:/^[a-f0-9]{32}$/'],
        ]);

        if (! empty($validated['upload_id'])) {
            $dir = $this->tempUploadDir();
            $id = (string) $validated['upload_id'];
            $this->cleanupPartFiles($dir.'/'.$id.'.part', $dir.'/'.$id.'.meta.json');
        }

        if (! empty($validated['token'])) {
            $this->discardTempUpload((string) $validated['token']);
        }

        return response()->json(['ok' => true]);
    }

    private function cleanupPartFiles(string $partPath, string $metaPath): void
    {
        foreach ([$partPath, $metaPath] as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    private function cleanupExpiredTempFiles(string $dir): void
    {
        if (! is_dir($dir)) {
            return;
        }

        $cutoff = time() - 7200;
        $files = @scandir($dir);
        if (! is_array($files)) {
            return;
        }

        foreach ($files as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $path = $dir.'/'.$entry;
            if (is_file($path) && (@filemtime($path) ?: 0) < $cutoff) {
                @unlink($path);
            }
        }
    }
}
