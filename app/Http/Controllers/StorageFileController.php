<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StorageFileController extends Controller
{
    private const BLOCKED_EXTENSIONS = [
        'php', 'phtml', 'php3', 'php4', 'php5', 'php7', 'php8', 'phar',
        'pl', 'py', 'rb', 'sh', 'bash', 'cgi', 'exe', 'bat', 'cmd',
        'js', 'mjs', 'html', 'htm', 'xhtml', 'svg', 'svgz', 'xml',
        'htaccess', 'htpasswd', 'sql', 'log', 'env', 'yml', 'yaml', 'ini', 'md',
    ];

    private const SAFE_INLINE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'];

    private const MIME_MAP = [
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls' => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'ppt' => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'txt' => 'text/plain',
        'csv' => 'text/csv',
        'zip' => 'application/zip',
        'rar' => 'application/vnd.rar',
        '7z' => 'application/x-7z-compressed',
    ];

    /**
     * Fallback handler untuk melayani file dari /storage/{path}
     * dengan validasi ketat agar tidak dapat mengakses file privat atau mengeksekusi script.
     */
    public function show(Request $request, string $path): BinaryFileResponse
    {
        if (str_contains($path, "\0")) {
            abort(404);
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');
        if ($normalized === '') {
            abort(404);
        }

        $segments = explode('/', $normalized);
        foreach ($segments as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..' || str_starts_with($segment, '.')) {
                abort(403, 'Akses path tidak diizinkan.');
            }
        }

        $filename = basename($normalized);
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (
            $ext === ''
            || in_array($ext, self::BLOCKED_EXTENSIONS, true)
            || preg_match('/\.(php[0-9]?|phtml|phar|cgi|pl|py|rb|sh|bash|exe|bat|cmd|js|mjs|html?|xhtml|svgz?|htaccess)\./i', $filename) === 1
        ) {
            abort(403, 'Tipe file tidak diizinkan.');
        }

        $publicStorageRoot = realpath(public_path('storage'));
        $appPublicRoot = realpath(storage_path('app/public'));
        $publicUploadsRoot = realpath(public_path('uploads'));

        $candidateRoots = array_filter([
            ['root' => $publicStorageRoot, 'path' => public_path('storage/'.$normalized), 'sync' => false],
            ['root' => $appPublicRoot, 'path' => storage_path('app/public/'.$normalized), 'sync' => true],
            ['root' => $publicUploadsRoot, 'path' => public_path('uploads/'.preg_replace('#^uploads/#', '', $normalized)), 'sync' => false],
        ], fn (array $entry): bool => is_string($entry['root']) && $entry['root'] !== '');

        $foundPath = null;
        $shouldSyncToPublic = false;

        foreach ($candidateRoots as $entry) {
            $realCandidate = realpath($entry['path']);
            $rootPrefix = rtrim($entry['root'], DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR;

            if ($realCandidate !== false && is_file($realCandidate) && str_starts_with($realCandidate, $rootPrefix)) {
                $foundPath = $realCandidate;
                $shouldSyncToPublic = $entry['sync'];
                break;
            }
        }

        if ($foundPath === null) {
            abort(404, 'File tidak ditemukan di server.');
        }

        if ($shouldSyncToPublic) {
            $publicTarget = public_path('storage/'.$normalized);
            if (! file_exists($publicTarget)) {
                $dir = dirname($publicTarget);
                if (! is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }
                @copy($foundPath, $publicTarget);
            }
        }

        $safeFilename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename) ?: 'file';
        $mime = self::MIME_MAP[$ext] ?? 'application/octet-stream';

        if ($request->has('download') || $request->routeIs('*.download') || ! in_array($ext, self::SAFE_INLINE_EXTENSIONS, true)) {
            return response()->download($foundPath, $safeFilename, [
                'Content-Type' => $mime,
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' => "default-src 'none'; sandbox",
            ]);
        }

        return response()->file($foundPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.$safeFilename.'"',
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "script-src 'none'; frame-ancestors 'self'; base-uri 'none'; form-action 'none'",
        ]);
    }
}
