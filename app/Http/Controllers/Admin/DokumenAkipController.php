<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesDokumenUpload;
use App\Http\Controllers\Controller;
use App\Models\DokumenAkip;
use App\Models\SuratMasuk;
use App\Rules\SafeDocumentFile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DokumenAkipController extends Controller
{
    use HandlesDokumenUpload;

    /**
     * @var array<int, int>
     */
    private array $tahun_list;

    public function __construct()
    {
        $this->tahun_list = range(2025, 2030);
    }

    private function tahunAktif(): int
    {
        $tahun = (int) request('tahun', date('Y'));

        return in_array($tahun, $this->tahun_list, true) ? $tahun : $this->tahun_list[0];
    }

    private function clearCache(): void
    {
        Cache::deleteMultiple(['akip_total', 'home_total_akip', 'dashboard_stats']);
    }

    public function index(): View
    {
        $tahun_aktif = $this->tahunAktif();

        $year_counts = DokumenAkip::where('status', 'aktif')
            ->selectRaw('tahun, COUNT(*) as total')
            ->groupBy('tahun')
            ->pluck('total', 'tahun')
            ->all();

        return view('admin.akip', [
            'dokumen' => DokumenAkip::where('tahun', $tahun_aktif)->orderBy('urutan')->get(),
            'tahun_aktif' => $tahun_aktif,
            'tahun_list' => $this->tahun_list,
            'year_counts' => $year_counts,
            'total_baru' => SuratMasuk::where('status', 'baru')->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'tahun' => 'required|integer|in:'.implode(',', $this->tahun_list),
            'tipe_konten' => 'required|in:file,link',
            'temp_upload_token' => 'nullable|string|regex:/^[a-f0-9]{32}$/',
            'file_dokumen' => [
                Rule::requiredIf(fn (): bool => $request->input('tipe_konten') === 'file' && ! $request->filled('temp_upload_token')),
                'nullable',
                'file',
                'max:'.self::MAX_FILE_KB,
                new SafeDocumentFile(self::ALLOWED_EXTENSIONS),
            ],
            'link_url' => 'required_if:tipe_konten,link|nullable|url:http,https',
            'deskripsi' => 'nullable|string|max:2000',
        ], [
            'judul.required' => 'Judul dokumen wajib diisi.',
            'file_dokumen.required' => 'File dokumen wajib dipilih.',
            'file_dokumen.max' => 'Ukuran file maksimal 25 MB.',
            'link_url.required_if' => 'URL/Link dokumen wajib diisi.',
            'link_url.url' => 'URL/Link harus diawali http:// atau https://.',
        ]);

        $fileData = ['name' => '', 'type' => '', 'size' => 0];
        if ($request->tipe_konten === 'file') {
            $fileData = $this->resolveIncomingFile($request, 'file_dokumen', 'temp_upload_token', 'akip') ?? $fileData;
        } else {
            $this->discardTempUpload($request->input('temp_upload_token'));
        }

        DokumenAkip::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'file_dokumen' => $fileData['name'],
            'tipe_konten' => $request->tipe_konten,
            'link_url' => $request->tipe_konten === 'link' ? $request->link_url : null,
            'file_type' => $fileData['type'],
            'file_size' => $fileData['size'],
            'tahun' => $request->tahun,
            'urutan' => (DokumenAkip::where('tahun', $request->tahun)->max('urutan') ?? 0) + 1,
            'status' => 'aktif',
        ]);

        $this->clearCache();

        return redirect(route('admin.akip.index', ['tahun' => $request->tahun], false))
            ->with('success', 'Dokumen berhasil ditambahkan!');
    }

    public function update(Request $request): RedirectResponse
    {
        $dokumen = DokumenAkip::findOrFail($request->edit_id);

        $request->validate([
            'edit_judul' => 'required|string|max:255',
            'edit_tahun' => 'required|integer|in:'.implode(',', $this->tahun_list),
            'edit_tipe_konten' => 'required|in:file,link',
            'edit_link_url' => 'required_if:edit_tipe_konten,link|nullable|url:http,https',
            'edit_temp_upload_token' => 'nullable|string|regex:/^[a-f0-9]{32}$/',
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
            && ! $request->filled('edit_temp_upload_token')
            && empty($dokumen->file_dokumen)
        ) {
            return back()->withErrors([
                'edit_file' => 'Silakan pilih file dokumen karena sebelumnya dokumen bertipe Link.',
            ])->withInput();
        }

        $data = [
            'judul' => $request->edit_judul,
            'deskripsi' => $request->edit_deskripsi,
            'tahun' => $request->edit_tahun,
            'tipe_konten' => $request->edit_tipe_konten,
        ];

        if ($request->edit_tipe_konten === 'link') {
            $this->discardTempUpload($request->input('edit_temp_upload_token'));
            $this->deleteFile($dokumen->file_dokumen, 'akip');
            $data += [
                'link_url' => $request->edit_link_url,
                'file_dokumen' => null,
                'file_type' => '',
                'file_size' => 0,
            ];
        } else {
            $data['link_url'] = null;
            $incomingFile = $this->resolveIncomingFile($request, 'edit_file', 'edit_temp_upload_token', 'akip');
            if ($incomingFile !== null) {
                $this->deleteFile($dokumen->file_dokumen, 'akip');
                $data += [
                    'file_dokumen' => $incomingFile['name'],
                    'file_type' => $incomingFile['type'],
                    'file_size' => $incomingFile['size'],
                ];
            }
        }

        $dokumen->update($data);
        $this->clearCache();

        return redirect(route('admin.akip.index', ['tahun' => $request->edit_tahun], false))
            ->with('success', 'Dokumen berhasil diupdate!');
    }

    public function destroy(int|string $id): RedirectResponse
    {
        $dokumen = DokumenAkip::findOrFail($id);
        $tahunRedirect = in_array((int) request('tahun'), $this->tahun_list, true)
            ? (int) request('tahun')
            : (int) $dokumen->tahun;

        $this->deleteFile($dokumen->file_dokumen, 'akip');
        $dokumen->delete();
        $this->clearCache();

        return redirect(route('admin.akip.index', ['tahun' => $tahunRedirect], false))
            ->with('success', 'Dokumen berhasil dihapus!');
    }

    public function toggleStatus(int|string $id): RedirectResponse
    {
        $dokumen = DokumenAkip::findOrFail($id);
        $tahunRedirect = in_array((int) request('tahun'), $this->tahun_list, true)
            ? (int) request('tahun')
            : (int) $dokumen->tahun;

        $dokumen->update(['status' => $dokumen->status === 'aktif' ? 'nonaktif' : 'aktif']);
        $this->clearCache();

        return redirect(route('admin.akip.index', ['tahun' => $tahunRedirect], false))
            ->with('success', 'Status dokumen berhasil diubah!');
    }
}
