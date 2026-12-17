<?php

namespace App\Http\Controllers;

use App\Models\DokumenIki;
use App\Models\FolderDokumen;

class IkiPublicController extends Controller
{
    public function index()
    {
        $tahun_list = range(2025, 2030);
        $tahun_aktif = (int) request('tahun', date('Y'));
        if (! in_array($tahun_aktif, $tahun_list)) {
            $tahun_aktif = 2025;
        }

        $search = request('search');
        $bulan = request('bulan');
        $tgl = request('tanggal');

        $dokumen = DokumenIki::where('tahun', $tahun_aktif)->where('status', 'aktif')->orderBy('urutan')->get();
        $year_counts = DokumenIki::where('status', 'aktif')
            ->selectRaw('tahun, COUNT(*) as total')
            ->groupBy('tahun')
            ->pluck('total', 'tahun')
            ->all();
        $total_dokumen = array_sum(array_map('intval', $year_counts));
        $folders_iki = FolderDokumen::where(fn ($q) => $q->where('nama', 'like', '%IKI%')->orWhere('nama', 'like', '%Kinerja Individu%'))->get();

        return view('public.iki', compact('dokumen', 'tahun_aktif', 'tahun_list', 'year_counts', 'total_dokumen', 'search', 'bulan', 'tgl', 'folders_iki'));
    }
}
