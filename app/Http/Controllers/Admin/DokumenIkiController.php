<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesDokumenUpload;
use App\Http\Controllers\Controller;
use App\Models\DokumenIki;
use App\Models\SuratMasuk;
use App\Rules\SafeDocumentFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class DokumenIkiController extends Controller
{
    use HandlesDokumenUpload;

    /**
     * @var array<int, int>
     */
    private array $tahun_list;

    /**
     * @var array<int, string>
     */
    private array $divisi_list;

    public function __construct()
    {
        $this->tahun_list = range(2025, 2030);
        $this->divisi_list = ['Kepegawaian', 'Program', 'Keuangan', 'Ekraf', 'Destinasi', 'Pemasaran', 'Sdm'];
    }

    private function tahunAktif(): int
    {
        $tahun = (int) request('tahun', date('Y'));

        return in_array($tahun, $this->tahun_list, true) ? $tahun : $this->tahun_list[0];
    }

    private function authorizeOwner(DokumenIki $dokumen): void
    {
        $user = Auth::user();
        if ($user->isAdminDivisi() && $dokumen->divisi !== $user->divisi) {
            abort(403, 'Anda hanya dapat mengelola dokumen divisi Anda.');
        }
    }

    private function clearCache(): void
    {
        Cache::deleteMultiple(['iki_total', 'home_total_iki', 'dashboard_stats']);
    }

    public function index(): View
    {
        $user = Auth::user();
        $tahun_aktif = $this->tahunAktif();
        $kategori_aktif = (string) request('kategori', '');

        $dokumen = DokumenIki::where('tahun', $tahun_aktif)
            ->when($user->isAdminDivisi(), fn ($q) => $q->where('divisi', $user->divisi))
            ->when($kategori_aktif !== '', fn ($q) => $q->where('kategori', $kategori_aktif))
            ->orderBy('urutan')
            ->get();

        $year_counts = DokumenIki::where('status', 'aktif')
            ->when($user->isAdminDivisi(), fn ($q) => $q->where('divisi', $user->divisi))
            ->selectRaw('tahun, COUNT(*) as total')
            ->groupBy('tahun')
            ->pluck('total', 'tahun')
            ->all();

        $kategori_list = DokumenIki::whereNotNull('kategori')
            ->where('kategori', '!=', '')
            ->when($user->isAdminDivisi(), fn ($q) => $q->where('divisi', $user->divisi))
            ->orderBy('kategori')
            ->distinct()
            ->pluck('kategori');

        return view('admin.iki', [
            'dokumen' => $dokumen,
            'tahun_aktif' => $tahun_aktif,
            'tahun_list' => $this->tahun_list,
            'year_counts' => $year_counts,
            'total_baru' => SuratMasuk::where('status', 'baru')->count(),
            'divisi_list' => $this->divisi_list,
            'is_admin_divisi' => $user->isAdminDivisi(),
            'kategori_list' => $kategori_list,
            'kategori_aktif' => $kategori_aktif,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'tahun' => 'required|integer|in:'.implode(',', $this->tahun_list),
            'divisi' => 'nullable|string|in:'.implode(',', $this->divisi_list),
            'tipe_konten' => 'required|in:file,link',
            'file_dokumen' => [
                'required_if:tipe_konten,file',
                'nullable',
                'file',
                'max:'.self::MAX_FILE_KB,
                new SafeDocumentFile(self::ALLOWED_EXTENSIONS),
            ],
            'link_url' => 'required_if:tipe_konten,link|nullable|url:http,https',
            'deskripsi' => 'nullable|string|max:2000',
        ], [
            'judul.required' => 'Judul dokumen wajib diisi.',
            'file_dokumen.required_if' => 'File dokumen wajib dipilih.',
            'file_dokumen.max' => 'Ukuran file maksimal 25 MB.',
            'link_url.required_if' => 'URL/Link dokumen wajib diisi.',
            'link_url.url' => 'URL/Link harus diawali http:// atau https://.',
        ]);

        $user = Auth::user();
        $fileData = ['name' => '', 'type' => '', 'size' => 0];
        if ($request->hasFile('file_dokumen')) {
            $fileData = $this->uploadFile($request->file('file_dokumen'), 'iki');
        }

        DokumenIki::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'file_dokumen' => $fileData['name'],
            'tipe_konten' => $request->tipe_konten,
            'link_url' => $request->tipe_konten === 'link' ? $request->link_url : null,
            'file_type' => $fileData['type'],
            'file_size' => $fileData['size'],
            'tahun' => $request->tahun,
            'divisi' => $user->isAdminDivisi() ? $user->divisi : $request->divisi,
            'urutan' => (DokumenIki::where('tahun', $request->tahun)->max('urutan') ?? 0) + 1,
            'status' => 'aktif',
        ]);

        $this->clearCache();

        return redirect(route('admin.iki.index', ['tahun' => $request->tahun], false))
            ->with('success', 'Dokumen berhasil ditambahkan!');
    }

    public function update(Request $request): RedirectResponse
    {
        $dokumen = DokumenIki::findOrFail($request->edit_id);
        $this->authorizeOwner($dokumen);

        $request->validate([
            'edit_judul' => 'required|string|max:255',
            'edit_kategori' => 'nullable|string|max:100',
            'edit_tahun' => 'required|integer|in:'.implode(',', $this->tahun_list),
            'edit_divisi' => 'nullable|string|in:'.implode(',', $this->divisi_list),
            'edit_tipe_konten' => 'required|in:file,link',
            'edit_link_url' => 'required_if:edit_tipe_konten,link|nullable|url:http,https',
            'edit_file' => [
                'nullable',
                'file',
                'max:'.self::MAX_FILE_KB,
                new SafeDocumentFile(self::ALLOWED_EXTENSIONS),
            ],
            'edit_deskripsi' => 'nullable|string|max:2000',
        ], [
            'edit_judul.required' => 'Judul dokumen wajib diisi.',
            'edit_file.max' => 'Ukuran file maksimal 25 MB.',
            'edit_link_url.required_if' => 'URL/Link dokumen wajib diisi.',
            'edit_link_url.url' => 'URL/Link harus diawali http:// atau https://.',
        ]);

        if (
            $request->edit_tipe_konten === 'file'
            && ! $request->hasFile('edit_file')
            && empty($dokumen->file_dokumen)
        ) {
            return back()->withErrors([
                'edit_file' => 'Silakan pilih file dokumen karena sebelumnya dokumen bertipe Link.',
            ])->withInput();
        }

        $user = Auth::user();
        $data = [
            'judul' => $request->edit_judul,
            'kategori' => $request->has('edit_kategori') ? $request->edit_kategori : $dokumen->kategori,
            'deskripsi' => $request->edit_deskripsi,
            'tahun' => $request->edit_tahun,
            'tipe_konten' => $request->edit_tipe_konten,
        ];

        if ($user->isAdminDivisi()) {
            $data['divisi'] = $user->divisi;
        } elseif ($request->filled('edit_divisi')) {
            $data['divisi'] = $request->edit_divisi;
        }

        if ($request->edit_tipe_konten === 'link') {
            $this->deleteFile($dokumen->file_dokumen, 'iki');
            $data += [
                'link_url' => $request->edit_link_url,
                'file_dokumen' => null,
                'file_type' => '',
                'file_size' => 0,
            ];
        } else {
            $data['link_url'] = null;
            if ($request->hasFile('edit_file')) {
                $this->deleteFile($dokumen->file_dokumen, 'iki');
                $f = $this->uploadFile($request->file('edit_file'), 'iki');
                $data += [
                    'file_dokumen' => $f['name'],
                    'file_type' => $f['type'],
                    'file_size' => $f['size'],
                ];
            }
        }

        $dokumen->update($data);
        $this->clearCache();

        return redirect(route('admin.iki.index', ['tahun' => $request->edit_tahun], false))
            ->with('success', 'Dokumen berhasil diupdate!');
    }

    public function destroy(int|string $id): RedirectResponse
    {
        $dokumen = DokumenIki::findOrFail($id);
        $this->authorizeOwner($dokumen);
        $tahunRedirect = in_array((int) request('tahun'), $this->tahun_list, true)
            ? (int) request('tahun')
            : (int) $dokumen->tahun;

        $this->deleteFile($dokumen->file_dokumen, 'iki');
        $dokumen->delete();
        $this->clearCache();

        return redirect(route('admin.iki.index', ['tahun' => $tahunRedirect], false))
            ->with('success', 'Dokumen berhasil dihapus!');
    }

    public function toggleStatus(int|string $id): RedirectResponse
    {
        $dokumen = DokumenIki::findOrFail($id);
        $this->authorizeOwner($dokumen);
        $tahunRedirect = in_array((int) request('tahun'), $this->tahun_list, true)
            ? (int) request('tahun')
            : (int) $dokumen->tahun;

        $dokumen->update(['status' => $dokumen->status === 'aktif' ? 'nonaktif' : 'aktif']);
        $this->clearCache();

        return redirect(route('admin.iki.index', ['tahun' => $tahunRedirect], false))
            ->with('success', 'Status dokumen berhasil diubah!');
    }
}
