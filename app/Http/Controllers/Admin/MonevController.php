<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MonevAkumulasi;
use App\Models\MonevBulanan;
use App\Models\MonevRenaksiItem;
use App\Models\SuratMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MonevController extends Controller
{
    private const TAHUN_LIST = ['2025', '2026', '2027', '2028', '2029', '2030'];

    private const BULAN_LIST = [
        'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember',
    ];

    private const BULAN_SINGKAT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

    private const ALLOWED_DOC_EXTENSIONS = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];

    private const MAX_DOC_BYTES = 2 * 1024 * 1024; // 2 MB per file

    public static function getPredikatStatic(mixed $capaian): array
    {
        return self::getPredikatLogic($capaian);
    }

    protected function getPredikat(mixed $capaian): array
    {
        return self::getPredikatLogic($capaian);
    }

    private static function getPredikatLogic(mixed $capaian): array
    {
        if ($capaian === null || $capaian === '') {
            return ['label' => 'BELUM ADA', 'class' => 'belum-ada'];
        }
        $capaian = (float) str_replace(',', '.', str_replace('.', '', (string) $capaian));
        if ($capaian > 100) {
            return ['label' => 'ISTIMEWA', 'class' => 'istimewa'];
        } elseif ($capaian >= 80) {
            return ['label' => 'BAIK', 'class' => 'baik'];
        } elseif ($capaian >= 60) {
            return ['label' => 'BUTUH PERBAIKAN', 'class' => 'butuh-perbaikan'];
        } elseif ($capaian >= 20) {
            return ['label' => 'KURANG', 'class' => 'kurang'];
        } elseif ($capaian > 0) {
            return ['label' => 'SANGAT KURANG', 'class' => 'sangat-kurang'];
        } else {
            return ['label' => 'BELUM ADA', 'class' => 'belum-ada'];
        }
    }

    private function parseIndoNumber(mixed $value): float
    {
        $raw = str_replace('.', '', (string) ($value ?? '0'));
        $raw = str_replace(',', '.', $raw);

        return (float) $raw;
    }

    private function storeMonevDocument(UploadedFile $file, int|string $rowRef): ?string
    {
        if (! $file->isValid()) {
            return null;
        }

        $ext = strtolower((string) $file->getClientOriginalExtension());
        if (! in_array($ext, self::ALLOWED_DOC_EXTENSIONS, true) || $file->getSize() > self::MAX_DOC_BYTES) {
            return null;
        }

        $safeRef = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $rowRef) ?: 'row';
        $filename = 'monev_'.$safeRef.'_'.time().'_'.Str::lower(Str::random(4)).'.'.$ext;

        $file->storeAs('uploads/monev', $filename, 'public');

        $pubDir = public_path('storage/uploads/monev');
        if (! is_dir($pubDir)) {
            @mkdir($pubDir, 0755, true);
        }

        $src = storage_path('app/public/uploads/monev/'.$filename);
        $dst = $pubDir.'/'.$filename;
        if (is_file($src) && ! is_file($dst)) {
            @copy($src, $dst);
        }

        return $filename;
    }

    private function deletePhysicalMonevFile(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $safeName = basename($filename);
        if ($safeName === '' || $safeName === '.' || $safeName === '..') {
            return;
        }

        Storage::disk('public')->delete('uploads/monev/'.$safeName);

        $pubPath = public_path('storage/uploads/monev/'.$safeName);
        if (is_file($pubPath)) {
            @unlink($pubPath);
        }

        $storagePath = storage_path('app/public/uploads/monev/'.$safeName);
        if (is_file($storagePath)) {
            @unlink($storagePath);
        }
    }

    private function populateMissingSlotsForItem(MonevRenaksiItem $item, ?string $skipTahun = null, ?string $skipBulan = null): void
    {
        $existingPairs = MonevBulanan::where('renaksi_item_id', $item->id)
            ->get(['tahun', 'bulan'])
            ->map(fn (MonevBulanan $row): string => $row->tahun.'|'.$row->bulan)
            ->flip()
            ->all();

        $now = now();
        $batch = [];

        foreach (self::TAHUN_LIST as $tahun) {
            foreach (self::BULAN_LIST as $bulan) {
                if ($tahun === $skipTahun && $bulan === $skipBulan) {
                    continue;
                }
                if (isset($existingPairs[$tahun.'|'.$bulan])) {
                    continue;
                }

                $batch[] = [
                    'renaksi_item_id' => $item->id,
                    'urutan' => $item->urutan,
                    'tahun' => $tahun,
                    'bulan' => $bulan,
                    'sub_kegiatan' => $item->sub_kegiatan,
                    'indikator' => '',
                    'target_ik' => 0,
                    'target_keu' => 0,
                    'realisasi_ik' => 0,
                    'realisasi_keu' => 0,
                    'capaian_ik' => 0,
                    'capaian_keu' => 0,
                    'sumber_data' => '',
                    'file_sumber' => null,
                    'faktor_penghambat' => '',
                    'faktor_pendukung' => '',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // PERBAIKAN: Pecah insert menjadi beberapa bagian (chunk) agar tidak timeout
        if ($batch !== []) {
            foreach (array_chunk($batch, 50) as $chunk) {
                MonevBulanan::insert($chunk);
            }
        }
    }

    private function ensureRenaksiSyncForPeriod(string $tahun, string $bulan): void
    {
        if (MonevRenaksiItem::count() === 0 && MonevBulanan::whereNotIn('sub_kegiatan', ['', '-'])->exists()) {
            DB::transaction(function (): void {
                $legacySubKegiatans = MonevBulanan::orderBy('id')
                    ->pluck('sub_kegiatan')
                    ->map(fn ($value): string => trim((string) $value))
                    ->filter(fn (string $value): bool => $value !== '' && $value !== '-')
                    ->unique()
                    ->values();

                $urutan = 1;
                foreach ($legacySubKegiatans as $subKegiatan) {
                    $item = MonevRenaksiItem::create([
                        'sub_kegiatan' => $subKegiatan,
                        'urutan' => $urutan,
                    ]);

                    MonevBulanan::where('sub_kegiatan', $subKegiatan)
                        ->update([
                            'renaksi_item_id' => $item->id,
                            'urutan' => $urutan,
                        ]);

                    $this->populateMissingSlotsForItem($item);
                    $urutan++;
                }

                foreach (self::TAHUN_LIST as $t) {
                    $this->updateAkumulasiOtomatis($t);
                }
            });
        }

        $items = MonevRenaksiItem::orderBy('urutan')->orderBy('id')->get();
        if ($items->isEmpty()) {
            return;
        }

        $existingItemIds = MonevBulanan::where('tahun', $tahun)
            ->where('bulan', $bulan)
            ->whereNotNull('renaksi_item_id')
            ->pluck('renaksi_item_id')
            ->flip()
            ->all();

        $now = now();
        $missing = [];
        foreach ($items as $item) {
            if (! isset($existingItemIds[$item->id])) {
                $missing[] = [
                    'renaksi_item_id' => $item->id,
                    'urutan' => $item->urutan,
                    'tahun' => $tahun,
                    'bulan' => $bulan,
                    'sub_kegiatan' => $item->sub_kegiatan,
                    'indikator' => '',
                    'target_ik' => 0,
                    'target_keu' => 0,
                    'realisasi_ik' => 0,
                    'realisasi_keu' => 0,
                    'capaian_ik' => 0,
                    'capaian_keu' => 0,
                    'sumber_data' => '',
                    'file_sumber' => null,
                    'faktor_penghambat' => '',
                    'faktor_pendukung' => '',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // PERBAIKAN: Pecah insert menjadi beberapa bagian (chunk)
        if ($missing !== []) {
            foreach (array_chunk($missing, 50) as $chunk) {
                MonevBulanan::insert($chunk);
            }
        }

        $akumulasiCount = MonevAkumulasi::where('tahun', $tahun)->count();
        if ($akumulasiCount < $items->count()) {
            $this->updateAkumulasiOtomatis($tahun);
        }
    }

    protected function updateAkumulasiOtomatis(string $tahun): void
    {
        MonevAkumulasi::where('tahun', $tahun)->delete();

        $bulanOrder = array_flip(self::BULAN_LIST);

        $rows = MonevBulanan::where('tahun', $tahun)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get()
            ->sortBy(function (MonevBulanan $row) use ($bulanOrder): array {
                return [
                    (int) $row->urutan,
                    $bulanOrder[$row->bulan] ?? 99,
                    (int) $row->id,
                ];
            });

        $grouped = $rows->groupBy(function (MonevBulanan $row): string {
            if ($row->renaksi_item_id !== null) {
                return 'item_'.$row->renaksi_item_id;
            }

            return 'legacy_'.$row->sub_kegiatan.'|||'.$row->indikator;
        });

        foreach ($grouped as $groupRows) {
            $first = $groupRows->first();

            $indikatorRow = $groupRows->first(
                fn (MonevBulanan $r): bool => trim((string) $r->indikator) !== '' && trim((string) $r->indikator) !== '-'
            );
            $indikator = $indikatorRow ? (string) $indikatorRow->indikator : '';

            $targetIkRow = $groupRows->first(fn (MonevBulanan $r): bool => (float) $r->target_ik > 0);
            $target_ik = $targetIkRow ? (float) $targetIkRow->target_ik : 0.0;

            $targetKeuRow = $groupRows->first(fn (MonevBulanan $r): bool => (float) $r->target_keu > 0);
            $target_keu = $targetKeuRow ? (float) $targetKeuRow->target_keu : 0.0;

            $realisasi_ik = (float) $groupRows->sum('realisasi_ik');
            $realisasi_keu = (float) $groupRows->sum('realisasi_keu');

            $capaian_ik = $target_ik > 0 ? round(($realisasi_ik / $target_ik) * 100, 2) : 0;
            $capaian_keu = $target_keu > 0 ? round(($realisasi_keu / $target_keu) * 100, 2) : 0;

            $predikat_ik = $this->getPredikat($capaian_ik)['label'];
            $predikat_keu = $this->getPredikat($capaian_keu)['label'];

            $status = ($target_ik == 0 && $target_keu == 0 && $realisasi_ik == 0 && $realisasi_keu == 0)
                ? 'Belum Ada'
                : ($capaian_ik >= $capaian_keu ? 'Efisien' : 'Tidak Efisien');

            MonevAkumulasi::create([
                'renaksi_item_id' => $first->renaksi_item_id,
                'urutan' => (int) $first->urutan,
                'tahun' => $tahun,
                'sub_kegiatan' => $first->sub_kegiatan,
                'indikator' => $indikator,
                'target_ik' => $target_ik,
                'target_keu' => $target_keu,
                'realisasi_ik' => $realisasi_ik,
                'realisasi_keu' => $realisasi_keu,
                'capaian_ik' => $capaian_ik,
                'capaian_keu' => $capaian_keu,
                'predikat_ik' => $predikat_ik,
                'predikat_keu' => $predikat_keu,
                'status' => $status,
            ]);
        }
    }

    public function index(): View
    {
        $tahun_list = self::TAHUN_LIST;
        $tahun_aktif = (string) request('tahun', self::TAHUN_LIST[0]);

        if (! in_array($tahun_aktif, $tahun_list, true)) {
            $tahun_aktif = $tahun_list[0];
        }

        $bulan_list = self::BULAN_LIST;
        $bulan_singkat = self::BULAN_SINGKAT;
        $bulan_aktif = (string) request('bulan', self::BULAN_LIST[0]);

        if (! in_array($bulan_aktif, $bulan_list, true)) {
            $bulan_aktif = $bulan_list[0];
        }

        $tab_aktif = request('tab', 'bulanan') === 'akumulasi' ? 'akumulasi' : 'bulanan';
        $total_baru = SuratMasuk::where('status', 'baru')->count();

        $this->ensureRenaksiSyncForPeriod($tahun_aktif, $bulan_aktif);

        $data_bulanan = MonevBulanan::where('tahun', $tahun_aktif)
            ->where('bulan', $bulan_aktif)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $data_akumulasi = MonevAkumulasi::where('tahun', $tahun_aktif)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('admin.monev', compact(
            'tahun_list',
            'tahun_aktif',
            'bulan_list',
            'bulan_singkat',
            'bulan_aktif',
            'tab_aktif',
            'data_bulanan',
            'data_akumulasi',
            'total_baru'
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tahun' => ['nullable', 'string', 'in:'.implode(',', self::TAHUN_LIST)],
            'bulan' => ['nullable', 'string', 'in:'.implode(',', self::BULAN_LIST)],
            'tab' => ['nullable', 'string', 'in:bulanan,akumulasi'],
            'data' => ['nullable', 'array'],
            'file_sumber' => ['nullable', 'array'],
            'file_sumber.*' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:2048'],
        ], [
            'file_sumber.*.mimes' => 'File sumber data hanya boleh berformat Word (.doc, .docx), Excel (.xls, .xlsx), atau PDF (.pdf).',
            'file_sumber.*.max' => 'Ukuran setiap file sumber data maksimal 2 MB.',
        ]);

        $tahun_aktif = $validated['tahun'] ?? self::TAHUN_LIST[0];
        $bulan_aktif = $validated['bulan'] ?? self::BULAN_LIST[0];
        $tab_aktif = $validated['tab'] ?? 'bulanan';

        $submittedData = $request->input('data');
        $uploadedFiles = $request->file('file_sumber', []);

        if (is_array($submittedData)) {
            DB::transaction(function () use ($submittedData, $uploadedFiles, $tahun_aktif, $bulan_aktif): void {
                $syncAllYears = false;

                foreach ($submittedData as $rowKey => $row) {
                    if (! is_array($row)) {
                        continue;
                    }

                    $uploadedFile = $uploadedFiles[$rowKey] ?? null;

                    $target_ik = $this->parseIndoNumber($row['target_ik'] ?? '0');
                    $target_keu = $this->parseIndoNumber($row['target_keu'] ?? '0');
                    $realisasi_ik = $this->parseIndoNumber($row['realisasi_ik'] ?? '0');
                    $realisasi_keu = $this->parseIndoNumber($row['realisasi_keu'] ?? '0');

                    $sub_kegiatan = trim((string) ($row['sub_kegiatan'] ?? ''));
                    $indikator = trim((string) ($row['indikator'] ?? ''));
                    $sumber_data = trim((string) ($row['sumber_data'] ?? ''));
                    $faktor_penghambat = trim((string) ($row['faktor_penghambat'] ?? ''));
                    $faktor_pendukung = trim((string) ($row['faktor_pendukung'] ?? ''));

                    $capaian_ik = $target_ik > 0 ? round(($realisasi_ik / $target_ik) * 100, 2) : 0;
                    $capaian_keu = $target_keu > 0 ? round(($realisasi_keu / $target_keu) * 100, 2) : 0;

                    $existing = is_numeric($rowKey)
                        ? MonevBulanan::where('id', (int) $rowKey)
                            ->where('tahun', $tahun_aktif)
                            ->where('bulan', $bulan_aktif)
                            ->first()
                        : null;

                    if ($existing !== null) {
                        $effectiveSubKegiatan = $sub_kegiatan !== '' ? $sub_kegiatan : ($existing->sub_kegiatan ?: '-');

                        if ($existing->renaksi_item_id !== null) {
                            if ($sub_kegiatan !== '' && $sub_kegiatan !== '-' && $sub_kegiatan !== trim((string) $existing->sub_kegiatan)) {
                                MonevRenaksiItem::where('id', $existing->renaksi_item_id)
                                    ->update(['sub_kegiatan' => $sub_kegiatan]);

                                MonevBulanan::where('renaksi_item_id', $existing->renaksi_item_id)
                                    ->update(['sub_kegiatan' => $sub_kegiatan]);

                                $syncAllYears = true;
                            }
                        } elseif ($sub_kegiatan !== '' && $sub_kegiatan !== '-') {
                            $item = MonevRenaksiItem::where('sub_kegiatan', $sub_kegiatan)->first();
                            if ($item === null) {
                                $nextUrutan = ((int) (MonevRenaksiItem::max('urutan') ?? 0)) + 1;
                                $item = MonevRenaksiItem::create([
                                    'sub_kegiatan' => $sub_kegiatan,
                                    'urutan' => $nextUrutan,
                                ]);
                            }
                            $existing->renaksi_item_id = $item->id;
                            $existing->urutan = $item->urutan;
                            $this->populateMissingSlotsForItem($item, $tahun_aktif, $bulan_aktif);
                            $syncAllYears = true;
                        }

                        $fileSumber = $existing->file_sumber;
                        if ($uploadedFile instanceof UploadedFile) {
                            $stored = $this->storeMonevDocument($uploadedFile, $existing->id);
                            if ($stored !== null) {
                                $this->deletePhysicalMonevFile($existing->file_sumber);
                                $fileSumber = $stored;
                            }
                        }

                        $existing->update([
                            'renaksi_item_id' => $existing->renaksi_item_id,
                            'urutan' => $existing->urutan,
                            'sub_kegiatan' => $effectiveSubKegiatan,
                            'indikator' => $indikator,
                            'target_ik' => $target_ik,
                            'target_keu' => $target_keu,
                            'realisasi_ik' => $realisasi_ik,
                            'realisasi_keu' => $realisasi_keu,
                            'capaian_ik' => $capaian_ik,
                            'capaian_keu' => $capaian_keu,
                            'sumber_data' => $sumber_data,
                            'file_sumber' => $fileSumber,
                            'faktor_penghambat' => $faktor_penghambat,
                            'faktor_pendukung' => $faktor_pendukung,
                        ]);

                        continue;
                    }

                    // New row handling
                    if (
                        $target_ik == 0
                        && $target_keu == 0
                        && $realisasi_ik == 0
                        && $realisasi_keu == 0
                        && $sub_kegiatan === ''
                        && $indikator === ''
                        && $sumber_data === ''
                        && $faktor_penghambat === ''
                        && $faktor_pendukung === ''
                        && ! ($uploadedFile instanceof UploadedFile)
                    ) {
                        continue;
                    }

                    $storedNewFile = $uploadedFile instanceof UploadedFile
                        ? $this->storeMonevDocument($uploadedFile, $rowKey)
                        : null;

                    if ($sub_kegiatan !== '' && $sub_kegiatan !== '-') {
                        $nextUrutan = ((int) (MonevRenaksiItem::max('urutan') ?? 0)) + 1;
                        $item = MonevRenaksiItem::create([
                            'sub_kegiatan' => $sub_kegiatan,
                            'urutan' => $nextUrutan,
                        ]);

                        MonevBulanan::create([
                            'renaksi_item_id' => $item->id,
                            'urutan' => $nextUrutan,
                            'tahun' => $tahun_aktif,
                            'bulan' => $bulan_aktif,
                            'sub_kegiatan' => $sub_kegiatan,
                            'indikator' => $indikator,
                            'target_ik' => $target_ik,
                            'target_keu' => $target_keu,
                            'realisasi_ik' => $realisasi_ik,
                            'realisasi_keu' => $realisasi_keu,
                            'capaian_ik' => $capaian_ik,
                            'capaian_keu' => $capaian_keu,
                            'sumber_data' => $sumber_data,
                            'file_sumber' => $storedNewFile,
                            'faktor_penghambat' => $faktor_penghambat,
                            'faktor_pendukung' => $faktor_pendukung,
                        ]);

                        $this->populateMissingSlotsForItem($item, $tahun_aktif, $bulan_aktif);
                        $syncAllYears = true;
                    } else {
                        MonevBulanan::create([
                            'tahun' => $tahun_aktif,
                            'bulan' => $bulan_aktif,
                            'sub_kegiatan' => '-',
                            'indikator' => $indikator,
                            'target_ik' => $target_ik,
                            'target_keu' => $target_keu,
                            'realisasi_ik' => $realisasi_ik,
                            'realisasi_keu' => $realisasi_keu,
                            'capaian_ik' => $capaian_ik,
                            'capaian_keu' => $capaian_keu,
                            'sumber_data' => $sumber_data,
                            'file_sumber' => $storedNewFile,
                            'faktor_penghambat' => $faktor_penghambat,
                            'faktor_pendukung' => $faktor_pendukung,
                        ]);
                    }
                }

                if ($syncAllYears) {
                    foreach (self::TAHUN_LIST as $tahun) {
                        $this->updateAkumulasiOtomatis($tahun);
                    }
                } else {
                    $this->updateAkumulasiOtomatis($tahun_aktif);
                }
            });

            Cache::forget('dashboard_stats');
            Cache::forget('home_total_monev');

            return redirect()->route('admin.monev.index', [
                'tahun' => $tahun_aktif,
                'bulan' => $bulan_aktif,
                'tab' => $tab_aktif,
            ])->with('success', 'Data berhasil disimpan! - Akumulasi otomatis diperbarui');
        }

        return redirect()->route('admin.monev.index', [
            'tahun' => $tahun_aktif,
            'bulan' => $bulan_aktif,
            'tab' => $tab_aktif,
        ]);
    }

    public function deleteFile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer'],
            'tahun' => ['nullable', 'string', 'in:'.implode(',', self::TAHUN_LIST)],
            'bulan' => ['nullable', 'string', 'in:'.implode(',', self::BULAN_LIST)],
            'tab' => ['nullable', 'string', 'in:bulanan,akumulasi'],
        ]);

        $tahun_aktif = $validated['tahun'] ?? self::TAHUN_LIST[0];
        $bulan_aktif = $validated['bulan'] ?? self::BULAN_LIST[0];
        $tab_aktif = $validated['tab'] ?? 'bulanan';

        $row = MonevBulanan::where('id', (int) $validated['id'])
            ->where('tahun', $tahun_aktif)
            ->where('bulan', $bulan_aktif)
            ->firstOrFail();

        if ($row->file_sumber) {
            $this->deletePhysicalMonevFile($row->file_sumber);
            $row->update(['file_sumber' => null]);
        }

        return redirect()->route('admin.monev.index', [
            'tahun' => $tahun_aktif,
            'bulan' => $bulan_aktif,
            'tab' => $tab_aktif,
        ])->with('success', 'Dokumen sumber data berhasil dihapus!');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delete_id' => ['required', 'integer'],
            'tahun' => ['nullable', 'string', 'in:'.implode(',', self::TAHUN_LIST)],
            'bulan' => ['nullable', 'string', 'in:'.implode(',', self::BULAN_LIST)],
            'tab' => ['nullable', 'string', 'in:bulanan,akumulasi'],
        ]);

        $tahun_aktif = $validated['tahun'] ?? self::TAHUN_LIST[0];
        $bulan_aktif = $validated['bulan'] ?? self::BULAN_LIST[0];
        $tab_aktif = $validated['tab'] ?? 'bulanan';

        $row = MonevBulanan::findOrFail((int) $validated['delete_id']);

        DB::transaction(function () use ($row, $tahun_aktif): void {
            if ($row->renaksi_item_id !== null) {
                $itemId = $row->renaksi_item_id;
                $filesToDelete = MonevBulanan::where('renaksi_item_id', $itemId)
                    ->whereNotNull('file_sumber')
                    ->pluck('file_sumber');

                foreach ($filesToDelete as $fileName) {
                    $this->deletePhysicalMonevFile($fileName);
                }

                MonevBulanan::where('renaksi_item_id', $itemId)->delete();
                MonevAkumulasi::where('renaksi_item_id', $itemId)->delete();
                MonevRenaksiItem::where('id', $itemId)->delete();

                foreach (self::TAHUN_LIST as $tahun) {
                    $this->updateAkumulasiOtomatis($tahun);
                }
            } else {
                $this->deletePhysicalMonevFile($row->file_sumber);
                $row->delete();
                $this->updateAkumulasiOtomatis($tahun_aktif);
            }
        });

        Cache::forget('dashboard_stats');
        Cache::forget('home_total_monev');

        return redirect()->route('admin.monev.index', [
            'tahun' => $tahun_aktif,
            'bulan' => $bulan_aktif,
            'tab' => $tab_aktif,
        ])->with('success', 'Data berhasil dihapus! - Akumulasi otomatis diperbarui');
    }
}