<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArsipSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ArsipSuratController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $divisi_list = ['Kepegawaian', 'Program', 'Keuangan', 'Ekraf', 'Destinasi', 'Pemasaran', 'Sdm'];

        $query = ArsipSurat::aktif()->with('uploader')->latest('uploaded_at');

        if ($user->isAdminDivisi()) {
            $query->where('divisi', $user->divisi);
        } elseif ($request->filled('divisi')) {
            $query->where('divisi', $request->get('divisi'));
        }

        if ($request->filled('search')) {
            $keyword = $request->get('search');
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_surat', 'like', "%{$keyword}%")
                    ->orWhere('perihal', 'like', "%{$keyword}%")
                    ->orWhere('keterangan', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('jenis')) {
            $query->where('jenis_surat', $request->get('jenis'));
        }

        // Group by jenis_surat untuk tampilan explorer
        $arsipAll = $query->get();
        $byJenis = $arsipAll->groupBy('jenis_surat');
        $arsip = $query->paginate(15)->withQueryString();

        $stats = ArsipSurat::aktif()
            ->when($user->isAdminDivisi(), fn ($q) => $q->where('divisi', $user->divisi))
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN jenis_surat = 'masuk' THEN 1 ELSE 0 END) as masuk, SUM(CASE WHEN jenis_surat = 'keluar' THEN 1 ELSE 0 END) as keluar, SUM(CASE WHEN jenis_surat = 'internal' THEN 1 ELSE 0 END) as internal")
            ->first();

        return view('admin.arsip-surat', [
            'arsip' => $arsip,
            'byJenis' => $byJenis,
            'divisi_list' => $divisi_list,
            'totalArsip' => (int) ($stats->total ?? 0),
            'totalMasuk' => (int) ($stats->masuk ?? 0),
            'totalKeluar' => (int) ($stats->keluar ?? 0),
            'totalInternal' => (int) ($stats->internal ?? 0),
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $divisiOptions = ['Kepegawaian', 'Program', 'Keuangan', 'Ekraf', 'Destinasi', 'Pemasaran', 'Sdm', 'Umum'];

        $request->validate([
            'nomor_surat' => 'required|string|max:100',
            'tanggal_surat' => 'required|date',
            'perihal' => 'required|string|max:255',
            'jenis_surat' => 'required|in:masuk,keluar,internal',
            'divisi' => 'nullable|string|in:'.implode(',', $divisiOptions),
            'file_surat' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:10240',
            'keterangan' => 'nullable|string|max:2000',
        ]);

        $divisi = $user->isAdminDivisi()
            ? $user->divisi
            : ($request->filled('divisi') ? (string) $request->divisi : 'Umum');
        $file = $request->file('file_surat');
        $folder = 'arsip/'.strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', $divisi) ?: 'umum');
        $filePath = $file->store($folder, 'public');

        // Sinkronkan ke public/storage juga
        $pubDir = public_path('storage/'.$folder);
        if (! file_exists($pubDir)) {
            @mkdir($pubDir, 0755, true);
        }
        $src = storage_path('app/public/'.$filePath);
        $dst = public_path('storage/'.$filePath);
        if (file_exists($src) && ! file_exists($dst)) {
            @copy($src, $dst);
        }

        ArsipSurat::create([
            'divisi' => $divisi,
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $request->perihal,
            'jenis_surat' => $request->jenis_surat,
            'file_path' => $filePath,
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'uploaded_by' => $user->id,
            'uploaded_at' => now(),
            'keterangan' => $request->keterangan,
            'is_deleted' => false,
        ]);

        // Hapus cache dashboard agar angka statistik langsung update
        Cache::forget('dashboard_stats');
        Cache::forget('dashboard_aktivitas');

        return redirect()->route('admin.arsip.index')->with('success', 'Arsip surat berhasil diunggah!');
    }

    public function download(ArsipSurat $arsip)
    {
        $user = Auth::user();

        if ($user->isAdminDivisi() && $arsip->divisi !== $user->divisi) {
            abort(403, 'Akses ditolak.');
        }

        $relativePath = ltrim(str_replace('..', '', (string) $arsip->file_path), '/');
        $downloadName = basename((string) $arsip->file_name);

        if (Storage::disk('public')->exists($relativePath)) {
            return Storage::disk('public')->download($relativePath, $downloadName);
        }

        $candidates = [
            public_path('storage/'.$relativePath),
            storage_path('app/public/'.$relativePath),
        ];

        foreach ($candidates as $c) {
            if (is_file($c)) {
                return response()->download($c, $downloadName, [
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
        }

        return back()->with('error', 'File arsip "'.$arsip->file_name.'" tidak ditemukan di server.');
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'delete_id' => 'required|integer',
        ]);
        $arsip = ArsipSurat::findOrFail((int) $validated['delete_id']);

        if ($user->isAdminDivisi() && $arsip->divisi !== $user->divisi) {
            abort(403, 'Akses ditolak.');
        }

        Storage::disk('public')->delete($arsip->file_path);
        $pubPath = public_path('storage/'.$arsip->file_path);
        if (file_exists($pubPath)) {
            @unlink($pubPath);
        }

        $arsip->update(['is_deleted' => true]);

        Cache::forget('dashboard_stats');

        return redirect()->route('admin.arsip.index')->with('success', 'Arsip surat berhasil dihapus!');
    }

    public function cetak(Request $request)
    {
        $user = Auth::user();
        $divisiAllowed = ['Kepegawaian', 'Program', 'Keuangan', 'Ekraf', 'Destinasi', 'Pemasaran', 'Sdm', 'Umum'];
        $validated = $request->validate([
            'divisi' => 'nullable|string|in:'.implode(',', $divisiAllowed),
            'dari' => 'nullable|date',
            'sampai' => 'nullable|date',
        ]);

        $query = ArsipSurat::aktif()->with('uploader')->orderBy('uploaded_at');

        if ($user->isAdminDivisi()) {
            $query->where('divisi', $user->divisi);
        } elseif (! empty($validated['divisi'])) {
            $query->where('divisi', $validated['divisi']);
        }

        if (! empty($validated['dari']) && ! empty($validated['sampai'])) {
            $query->whereBetween('tanggal_surat', [$validated['dari'], $validated['sampai']]);
        }

        // Batasi 500 data saat cetak — cegah server OOM kalau data ribuan
        $arsip = $query->limit(500)->get();
        $divisiNama = $user->isAdminDivisi() ? $user->divisi : ($validated['divisi'] ?? 'Semua Divisi');

        return view('admin.arsip-cetak', compact('arsip', 'divisiNama'));
    }
}
