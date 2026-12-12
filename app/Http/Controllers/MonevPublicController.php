<?php

namespace App\Http\Controllers;

use App\Models\MonevAkumulasi;
use App\Models\MonevBulanan;
use App\Models\MonevRenaksiItem; // Tambahkan model master
use App\Traits\HitungPredikat;
use Illuminate\View\View;

class MonevPublicController extends Controller
{
    use HitungPredikat;

    public function index(): View
    {
        $tahun_list = ['2025', '2026', '2027', '2028', '2029', '2030'];
        $tahun_aktif = in_array(request('tahun'), $tahun_list, true) ? (string) request('tahun') : $tahun_list[0];

        $bulan_list = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $bulan_singkat = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        $bulan_aktif = in_array(request('bulan'), $bulan_list, true) ? (string) request('bulan') : $bulan_list[0];
        $tab_aktif = request('tab', 'bulanan') === 'akumulasi' ? 'akumulasi' : 'bulanan';

        // =====================================================================
        // PERBAIKAN: Ambil data dari Master Sub Kegiatan (monev_renaksi_items)
        // Lalu gabungkan dengan data nilai bulanan (monev_bulanan)
        // =====================================================================
        
        $master_items = MonevRenaksiItem::orderBy('urutan')->orderBy('id')->get();
        
        // Ambil data nilai untuk bulan dan tahun yang dipilih
        $bulanan_existing = MonevBulanan::where('tahun', $tahun_aktif)
            ->where('bulan', $bulan_aktif)
            ->get()
            ->keyBy('renaksi_item_id'); // Kelompokkan berdasarkan ID master

        $data_bulanan = collect();

        foreach ($master_items as $item) {
            // Jika data untuk item ini sudah ada di database, gunakan data tersebut
            if (isset($bulanan_existing[$item->id])) {
                $data_bulanan->push($bulanan_existing[$item->id]);
            } else {
                // JIKA BELUM ADA (misal baru ditambah admin di bulan lain), buatkan objek dummy dengan nilai 0
                $data_bulanan->push((object) [
                    'id' => null,
                    'renaksi_item_id' => $item->id,
                    'urutan' => $item->urutan,
                    'tahun' => $tahun_aktif,
                    'bulan' => $bulan_aktif,
                    'sub_kegiatan' => $item->sub_kegiatan,
                    'indikator' => '-',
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
                ]);
            }
        }

        // Data Akumulasi tetap seperti biasa
        $data_akumulasi = MonevAkumulasi::where('tahun', $tahun_aktif)
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('public.monev', compact(
            'tahun_list', 'tahun_aktif',
            'bulan_list', 'bulan_singkat', 'bulan_aktif',
            'tab_aktif',
            'data_bulanan', 'data_akumulasi',
        ));
    }
}