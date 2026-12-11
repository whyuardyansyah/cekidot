<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    public function index()
    {
        $surat = SuratMasuk::orderByDesc('id')->paginate(20)->withQueryString();
        $total_baru = SuratMasuk::where('status', 'baru')->count();

        return view('admin.surat-masuk', compact('surat', 'total_baru'));
    }

    public function download($id)
    {
        $surat = SuratMasuk::findOrFail($id);
        if (! $surat->file_surat) {
            return back()->with('error', 'Surat ini tidak memiliki lampiran file.');
        }

        $filePath = $this->findSuratFilePath($surat->file_surat);
        if (! $filePath) {
            return back()->with('error', 'File fisik surat tidak ditemukan di server: '.$surat->file_surat);
        }

        $this->syncToPublicStorage($surat->file_surat, $filePath);

        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename((string) $surat->file_surat)) ?: 'lampiran';
        $mime = $this->getMimeType($safeName, $filePath);

        return response()->download($filePath, $safeName, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; sandbox",
        ]);
    }

    public function preview($id)
    {
        $surat = SuratMasuk::findOrFail($id);
        if (! $surat->file_surat) {
            abort(404, 'Surat tidak memiliki lampiran file.');
        }

        $filePath = $this->findSuratFilePath($surat->file_surat);
        if (! $filePath) {
            abort(404, 'File surat tidak ditemukan di server: '.$surat->file_surat);
        }

        $this->syncToPublicStorage($surat->file_surat, $filePath);

        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename((string) $surat->file_surat)) ?: 'lampiran';
        $ext = strtolower(pathinfo($safeName, PATHINFO_EXTENSION));
        $mime = $this->getMimeType($safeName, $filePath);
        $disposition = in_array($ext, ['pdf', 'png', 'jpg', 'jpeg', 'gif', 'webp'], true)
            ? 'inline; filename="'.$safeName.'"'
            : 'attachment; filename="'.$safeName.'"';

        return response()->file($filePath, [
            'Content-Type' => $mime,
            'Content-Disposition' => $disposition,
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "script-src 'none'; frame-ancestors 'self'; base-uri 'none'; form-action 'none'",
        ]);
    }

    public function destroy(Request $request)
    {
        $validated = $request->validate([
            'delete_id' => 'required|integer',
        ]);
        $surat = SuratMasuk::findOrFail((int) $validated['delete_id']);

        if ($surat->file_surat) {
            $safeName = basename((string) $surat->file_surat);
            $paths = [
                storage_path('app/public/uploads/surat/'.$safeName),
                public_path('storage/uploads/surat/'.$safeName),
                public_path('uploads/surat/'.$safeName),
            ];
            foreach ($paths as $p) {
                if (is_file($p)) {
                    @unlink($p);
                }
            }
            Storage::disk('public')->delete('uploads/surat/'.$safeName);
        }

        $surat->delete();

        return redirect()->route('admin.surat.index')->with('success', 'Surat berhasil dihapus!');
    }

    public function tandaiDibaca($id)
    {
        $surat = SuratMasuk::findOrFail($id);
        $surat->update([
            'dibaca' => true,
            'status' => 'dibaca',
        ]);

        return redirect()->route('admin.surat.index')->with('success', 'Surat ditandai sudah dibaca!');
    }

    private function findSuratFilePath(string $fileName): ?string
    {
        $safeName = basename($fileName);
        if ($safeName === '' || $safeName === '.' || $safeName === '..') {
            return null;
        }

        $candidates = [
            public_path('storage/uploads/surat/'.$safeName),
            storage_path('app/public/uploads/surat/'.$safeName),
            public_path('uploads/surat/'.$safeName),
        ];

        foreach ($candidates as $c) {
            if (is_file($c)) {
                return $c;
            }
        }

        return null;
    }

    private function syncToPublicStorage(string $fileName, string $sourcePath): void
    {
        $safeName = basename($fileName);
        $target = public_path('storage/uploads/surat/'.$safeName);
        if (! is_file($target) && realpath($sourcePath) !== realpath($target)) {
            $dir = dirname($target);
            if (! is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            @copy($sourcePath, $target);
        }
    }

    private function getMimeType(string $fileName, string $filePath): string
    {
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $mimes = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
        ];

        return $mimes[$ext] ?? (mime_content_type($filePath) ?: 'application/octet-stream');
    }
}
