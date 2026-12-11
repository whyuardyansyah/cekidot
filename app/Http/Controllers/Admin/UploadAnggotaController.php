<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ArsipSurat;
use App\Models\FolderDokumen;
use App\Models\LogAktivitas;
use App\Models\SuratMasuk;
use App\Models\UploadAnggota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UploadAnggotaController extends Controller
{
    private const DIVISI_LIST = [
        'Kepegawaian',
        'Program',
        'Keuangan',
        'Ekraf',
        'Destinasi',
        'Pemasaran',
        'Sdm',
    ];

    private function authorizeUpload(UploadAnggota $upload): void
    {
        $user = Auth::user();
        if (! $user->isSuperAdmin()) {
            $upload->loadMissing('user');
            if (! $upload->user || $upload->user->divisi !== $user->divisi) {
                abort(403, 'Anda tidak berhak mengakses dokumen divisi lain.');
            }
        }
    }

    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = UploadAnggota::with(['user', 'folder']);

        if (! $user->isSuperAdmin()) {
            $query->whereHas('user', fn ($q) => $q->where('divisi', $user->divisi));
        }

        if ($request->filled('search')) {
            $search = (string) $request->search;
            $query->where(fn ($q) => $q->where('judul', 'like', '%'.$search.'%')
                ->orWhereHas('user', fn ($q2) => $q2->where('nama_admin', 'like', '%'.$search.'%')));
        }
        if ($request->filled('folder_id')) {
            $query->where('folder_id', $request->folder_id);
        }
        if ($user->isSuperAdmin() && $request->filled('divisi')) {
            $query->whereHas('user', fn ($q) => $q->where('divisi', $request->divisi));
        }
        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }
        if ($request->filled('bulan')) {
            $query->where('bulan', $request->bulan);
        }

        $uploads = $query->orderByDesc('tanggal_upload')->paginate(20)->withQueryString();
        $folders = FolderDokumen::when(! $user->isSuperAdmin(), fn ($q) => $q->where(fn ($sub) => $sub->where('divisi', $user->divisi)->orWhere('divisi', 'Semua')))
            ->orderBy('nama')
            ->get();
        $total_baru = SuratMasuk::where('status', 'baru')->count();
        $divisi_list = self::DIVISI_LIST;

        return view('admin.upload-anggota', compact('uploads', 'folders', 'total_baru', 'divisi_list'));
    }

    public function arsipkan(Request $request, UploadAnggota $upload): RedirectResponse
    {
        $this->authorizeUpload($upload);

        $request->validate([
            'nomor_surat' => 'required|string|max:100',
            'tanggal_surat' => 'required|date',
            'jenis_surat' => 'required|in:masuk,keluar,internal',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        $upload->loadMissing('user');
        $divisi = $upload->user->divisi ?? $user->divisi;

        ArsipSurat::create([
            'divisi' => $divisi,
            'nomor_surat' => $request->nomor_surat,
            'tanggal_surat' => $request->tanggal_surat,
            'perihal' => $upload->judul,
            'jenis_surat' => $request->jenis_surat,
            'file_path' => 'uploads/anggota/'.basename((string) $upload->file_name),
            'file_name' => basename((string) $upload->file_name),
            'file_size' => $upload->file_size,
            'uploaded_by' => $user->id,
            'uploaded_at' => now(),
            'keterangan' => $request->keterangan ?? 'Diarsipkan dari upload anggota: '.$upload->judul,
            'is_deleted' => false,
        ]);

        LogAktivitas::create([
            'user_id' => $user->id,
            'upload_id' => $upload->id,
            'aksi' => 'arsip',
            'detail' => 'Diarsipkan: '.$upload->judul,
        ]);

        return back()->with('success', 'Dokumen "'.$upload->judul.'" berhasil diarsipkan!');
    }

    public function download(UploadAnggota $upload): BinaryFileResponse|StreamedResponse|RedirectResponse
    {
        $this->authorizeUpload($upload);

        $safeFileName = basename((string) $upload->file_name);
        $path = 'uploads/anggota/'.$safeFileName;
        $downloadName = preg_replace('/["\\\\\r\n\/]/', '_', (string) $upload->judul).'.'.strtolower((string) $upload->file_type);

        if (Storage::disk('public')->exists($path)) {
            LogAktivitas::create([
                'user_id' => Auth::id(),
                'upload_id' => $upload->id,
                'aksi' => 'unduh',
                'detail' => $upload->judul,
            ]);

            return Storage::disk('public')->download($path, $downloadName);
        }

        $candidates = [
            public_path('storage/'.$path),
            storage_path('app/public/'.$path),
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate)) {
                LogAktivitas::create([
                    'user_id' => Auth::id(),
                    'upload_id' => $upload->id,
                    'aksi' => 'unduh',
                    'detail' => $upload->judul,
                ]);

                return response()->download($candidate, $downloadName, [
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
        }

        return back()->with('error', 'File "'.$upload->judul.'" tidak ditemukan di server.');
    }

    public function destroy(UploadAnggota $upload): RedirectResponse
    {
        $this->authorizeUpload($upload);

        LogAktivitas::create([
            'user_id' => Auth::id(),
            'upload_id' => $upload->id,
            'aksi' => 'hapus',
            'detail' => $upload->judul,
        ]);

        $safeFileName = basename((string) $upload->file_name);
        Storage::disk('public')->delete('uploads/anggota/'.$safeFileName);
        $pubPath = public_path('storage/uploads/anggota/'.$safeFileName);
        if (is_file($pubPath)) {
            @unlink($pubPath);
        }

        $upload->delete();

        return back()->with('success', 'Dokumen berhasil dihapus!');
    }
}
