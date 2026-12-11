<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FolderDokumen;
use App\Models\SuratMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FolderDokumenController extends Controller
{
    private const DIVISI_LIST = [
        'Kepegawaian',
        'Program',
        'Keuangan',
        'Ekraf',
        'Destinasi',
        'Pemasaran',
        'Sdm',
        'Semua',
    ];

    private function authorizeFolder(FolderDokumen $folder): void
    {
        $user = Auth::user();
        if (! $user->isSuperAdmin() && $folder->divisi !== $user->divisi) {
            abort(403, 'Anda hanya dapat mengelola folder divisi Anda.');
        }
    }

    public function index(): View
    {
        $user = Auth::user();
        $query = FolderDokumen::with(['pembuat']);

        if (! $user->isSuperAdmin()) {
            $query->where(fn ($q) => $q->where('divisi', $user->divisi)->orWhere('divisi', 'Semua'));
        }

        $folders = $query->withCount('uploads')->orderBy('nama')->get();
        $total_baru = SuratMasuk::where('status', 'baru')->count();
        $divisi_list = self::DIVISI_LIST;

        return view('admin.folder-dokumen', compact('folders', 'total_baru', 'divisi_list'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|exists:folder_dokumen,id',
            'divisi' => 'required|string|in:'.implode(',', self::DIVISI_LIST),
        ]);

        $parent = $request->filled('parent_id') ? FolderDokumen::findOrFail($request->parent_id) : null;
        if ($parent && ! $user->isSuperAdmin() && ! in_array($parent->divisi, [$user->divisi, 'Semua'], true)) {
            abort(403, 'Anda tidak berhak membuat sub-folder di divisi lain.');
        }

        if ($user->isSuperAdmin()) {
            $divisi = $parent ? $parent->divisi : $request->divisi;
        } else {
            $divisi = $parent && $parent->divisi === $user->divisi ? $parent->divisi : $user->divisi;
        }

        FolderDokumen::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'divisi' => $divisi,
            'parent_id' => $parent?->id,
            'status' => 'aktif',
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Folder berhasil dibuat!');
    }

    public function update(Request $request, FolderDokumen $folder): RedirectResponse
    {
        $this->authorizeFolder($folder);
        $user = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:1000',
            'parent_id' => 'nullable|exists:folder_dokumen,id|not_in:'.$folder->id,
        ]);

        $parent = $request->filled('parent_id') ? FolderDokumen::findOrFail($request->parent_id) : null;
        if ($parent && ! $user->isSuperAdmin() && ! in_array($parent->divisi, [$user->divisi, 'Semua'], true)) {
            abort(403, 'Parent folder tidak valid untuk divisi Anda.');
        }

        $folder->update([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'divisi' => $user->isSuperAdmin() ? ($parent ? $parent->divisi : $folder->divisi) : $user->divisi,
            'parent_id' => $parent?->id,
        ]);

        return back()->with('success', 'Folder berhasil diupdate!');
    }

    public function destroy(FolderDokumen $folder): RedirectResponse
    {
        $this->authorizeFolder($folder);

        if ($folder->uploads()->count() > 0 || $folder->children()->count() > 0) {
            return back()->with('error', 'Folder tidak bisa dihapus karena masih berisi dokumen atau sub-folder!');
        }
        $folder->delete();

        return back()->with('success', 'Folder berhasil dihapus!');
    }
}
