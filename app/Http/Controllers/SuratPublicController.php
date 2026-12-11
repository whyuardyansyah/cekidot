<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;

class SuratPublicController extends Controller
{
    public function create()
    {
        $nowWita = now('Asia/Makassar');
        $bulanIndo = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $todayIso = $nowWita->toDateString();
        $todayDisplay = $nowWita->format('d').' '.$bulanIndo[(int) $nowWita->format('n')].' '.$nowWita->format('Y');

        return view('public.kirim-surat', compact('todayIso', 'todayDisplay'));
    }

    public function store(Request $request)
    {
        // Batasi 3x kirim surat per IP per 5 menit — cegah spam
        $key = 'kirim-surat:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $detik = RateLimiter::availableIn($key);

            return back()->with('error', "Terlalu banyak pengiriman. Coba lagi dalam {$detik} detik.")->withInput();
        }

        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:100',
            'asal' => 'required|string|max:255',
            'nama_pengirim' => 'required|string|max:255',
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{8,20}$/'],
            'perihal' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:2000',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,gif,webp|max:2048',
        ], [
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'asal.required' => 'Asal instansi atau pengirim wajib diisi.',
            'nama_pengirim.required' => 'Nama pengirim wajib diisi.',
            'no_hp.required' => 'Nomor HP / WhatsApp wajib diisi.',
            'no_hp.regex' => 'Format nomor HP / WhatsApp tidak valid (minimal 8 digit).',
            'perihal.required' => 'Perihal surat wajib diisi.',
            'file.required' => 'Lampiran dokumen surat wajib diunggah.',
            'file.mimes' => 'Format lampiran harus PDF, Word (.doc/.docx), Excel (.xls/.xlsx), atau gambar (JPG/PNG/GIF/WEBP).',
            'file.max' => 'Ukuran file lampiran maksimal 2 MB.',
        ]);

        $file = $request->file('file');
        $ext = strtolower((string) $file->getClientOriginalExtension());
        $stem = preg_replace('/[^a-zA-Z0-9_-]+/', '_', (string) pathinfo(basename((string) $file->getClientOriginalName()), PATHINFO_FILENAME));
        $stem = trim($stem ?? '', '_') ?: 'lampiran';
        $file_name = time().'_'.$stem.($ext !== '' ? '.'.$ext : '');
        $file->storeAs('uploads/surat', $file_name, 'public');

        // Pastikan juga tersedia di public/storage/uploads/surat untuk hosting tanpa symlink
        $publicDir = public_path('storage/uploads/surat');
        if (! file_exists($publicDir)) {
            @mkdir($publicDir, 0755, true);
        }
        $srcPath = storage_path('app/public/uploads/surat/'.$file_name);
        $dstPath = $publicDir.'/'.$file_name;
        if (file_exists($srcPath) && ! file_exists($dstPath)) {
            @copy($srcPath, $dstPath);
        }

        $nowWita = now('Asia/Makassar');

        SuratMasuk::create([
            'nomor_surat' => $validated['nomor_surat'],
            'tanggal_surat' => $nowWita->toDateString(),
            'asal_instansi' => $validated['asal'],
            'nama_pengirim' => $validated['nama_pengirim'],
            'no_hp' => $validated['no_hp'],
            'perihal' => $validated['perihal'],
            'keterangan' => $validated['keterangan'] ?? null,
            'file_surat' => $file_name,
            'ip_address' => $request->ip(),
            'dibaca' => false,
            'status' => 'baru',
            'tanggal_masuk' => $nowWita,
        ]);

        RateLimiter::hit($key, 300); // catat pengiriman, reset setelah 5 menit

        // Hapus cache dashboard agar notif surat baru langsung muncul
        Cache::forget('dashboard_stats');
        Cache::forget('dashboard_surat_terbaru');
        Cache::forget('dashboard_aktivitas');
        Cache::forget('home_page_data');

        return back()
            ->with('success', 'Surat berhasil dikirim!')
            ->with('nomor_surat', $validated['nomor_surat']);
    }
}
