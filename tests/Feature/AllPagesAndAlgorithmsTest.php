<?php

use App\Models\CapaianProgram;
use App\Models\IkuInfografis;
use App\Models\IkuPdrb;
use App\Models\IkuPenilaian;
use App\Models\Slider;
use App\Models\SuratMasuk;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('beranda guest tetap menampilkan slider valid meskipun ada record slider orphan tanpa file', function () {
    Slider::create([
        'judul' => 'Orphan Missing File',
        'gambar' => 'file_yang_tidak_ada.png',
        'urutan' => 1,
        'status' => 'aktif',
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertSee('assets/img/slide-1.jpg', false);
    $response->assertDontSee('file_yang_tidak_ada.png', false);
});

test('seluruh halaman publik merender tanpa error', function () {
    $routes = [
        route('home'),
        route('monev.public'),
        route('monev.public', ['tahun' => '2026', 'bulan' => 'Februari', 'tab' => 'bulanan']),
        route('monev.public', ['tahun' => '2026', 'tab' => 'akumulasi']),
        route('iku.public', ['kategori' => 'Makan Minum', 'tahun' => '2025']),
        route('iku.public', ['kategori' => 'Wisatawan', 'tahun' => '2025', 'sub' => 'Akumulasi']),
        route('iku.public', ['kategori' => 'Ekraf', 'tahun' => '2025']),
        route('akip.public'),
        route('iki.public'),
        route('capaian.public'),
        route('surat.create'),
        route('login'),
    ];

    foreach ($routes as $url) {
        $this->get($url)->assertOk();
    }
});

test('header publik menampilkan dropdown dokumen dan data kinerja serta tombol login ikon saja', function () {
    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertSee('Dokumen');
    $response->assertSee('Data Kinerja');
    $response->assertSee(route('akip.public'), false);
    $response->assertSee(route('iki.public'), false);
    $response->assertSee(route('iku.public'), false);
    $response->assertSee(route('capaian.public'), false);
    $response->assertSee(route('monev.public'), false);
    $response->assertSee('class="btn-login-icon"', false);
    $response->assertDontSee('<span>Login</span>', false);
    $response->assertSee('type="speculationrules"', false);
    $response->assertSee('DISPAR PROV. SULTENG');
    $response->assertSee('navWitaClock');
    $response->assertSee('is-entering-next', false);
    $response->assertSee('.slider-section:hover .slider-btn', false);

    $loginResponse = $this->get(route('login'));
    $loginResponse->assertOk();
    $loginResponse->assertSee('id="loginForm"', false);
    $loginResponse->assertSee('class="focus-bar"', false);
});

test('seluruh halaman admin utama merender tanpa error untuk super admin', function () {
    $admin = User::create([
        'username' => 'audit_superadmin',
        'nama_admin' => 'Super Admin Audit',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    $adminRoutes = [
        route('admin.dashboard'),
        route('admin.slider.index'),
        route('admin.surat.index'),
        route('admin.akip.index'),
        route('admin.iki.index'),
        route('admin.capaian.index'),
        route('admin.monev.index'),
        route('admin.monev.index', ['tahun' => '2027', 'bulan' => 'Desember', 'tab' => 'akumulasi']),
        route('admin.iku.index', ['kategori' => 'Makan Minum', 'tahun' => '2025']),
        route('admin.iku.index', ['kategori' => 'Wisatawan', 'tahun' => '2025', 'sub' => 'Nusantara']),
        route('admin.iku.index', ['kategori' => 'Wisatawan', 'tahun' => '2025', 'sub' => 'Akumulasi']),
        route('admin.iku.index', ['kategori' => 'Ekraf', 'tahun' => '2025']),
        route('admin.users.index'),
        route('admin.folder.index'),
        route('admin.upload.index'),
        route('admin.arsip.index'),
        route('admin.log.index'),
        route('admin.anggota.index'),
    ];

    foreach ($adminRoutes as $url) {
        $this->get($url)->assertOk();
    }
});

test('perhitungan algoritma iku dan pembersihan cache publik bekerja konsisten', function () {
    $admin = User::create([
        'username' => 'iku_tester',
        'nama_admin' => 'IKU Tester',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    // Kunjungi admin IKU untuk inisialisasi baris default Makan Minum 2025
    $this->get(route('admin.iku.index', ['kategori' => 'Makan Minum', 'tahun' => '2025']))->assertOk();

    // Kunjungi halaman publik dulu untuk memicu cache
    $this->get(route('iku.public', ['kategori' => 'Makan Minum', 'tahun' => '2025']))->assertOk();

    $kriteriaRows = IkuPenilaian::where('kategori', 'Makan Minum')
        ->where('tahun', '2025')
        ->orderBy('id')
        ->get();

    expect($kriteriaRows)->toHaveCount(2);

    // Simpan perubahan: nilai1 = 150, nilai2 = 1000 => hasil = 15%, target = 20 => capaian = 75%
    $this->post(route('admin.iku.update'), [
        'kategori' => 'Makan Minum',
        'tahun' => '2025',
        'sub' => 'Nusantara',
        'nilai' => [
            $kriteriaRows[0]->id => '150',
            $kriteriaRows[1]->id => '1000',
        ],
        'target' => '20',
        'realitas' => '15',
    ])->assertRedirect();

    $pdrb = IkuPdrb::where('kategori', 'Makan Minum')->where('tahun', '2025')->first();
    expect((float) $pdrb->capaian)->toBe(75.0);

    // Pastikan cache IKU publik sudah dibersihkan dan langsung menampilkan nilai terbaru
    auth()->logout();
    $this->get(route('iku.public', ['kategori' => 'Makan Minum', 'tahun' => '2025']))
        ->assertOk()
        ->assertSee('75,00');
});

test('perhitungan capaian program terisolasi per tahun dan menghitung persentase dengan benar', function () {
    $admin = User::create([
        'username' => 'capaian_tester',
        'nama_admin' => 'Capaian Tester',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin);
    $this->get(route('admin.capaian.index', ['tahun' => '2025']))->assertOk();

    $item = CapaianProgram::where('tahun', '2025')->first();
    expect($item)->not->toBeNull();

    $this->post(route('admin.capaian.update'), [
        'tahun' => '2025',
        'data' => [
            $item->id => [
                'program' => $item->program,
                'sasaran' => $item->sasaran,
                'indikator' => $item->indikator,
                'target' => '200',
                'realisasi' => '180',
                'sumber_data' => 'https://example.com/capaian',
                'frekwensi' => 'Tahunan',
                'penanggung_jawab' => 'Dinas Pariwisata',
            ],
        ],
    ])->assertRedirect();

    $item->refresh();
    expect((float) $item->capaian)->toBe(90.0);
});

test('tampilan capaian program full width tanpa box pembungkus ganda dan bebas scroll horizontal', function () {
    $response = $this->get(route('capaian.public', ['tahun' => '2025']));

    $response->assertOk();
    $response->assertSee('capaian-shell', false);
    $response->assertSee('capaian-ledger', false);
    $response->assertSee('2025');
    $response->assertSee('2030');
    $response->assertDontSee('class="content-wrapper"', false);
    $response->assertDontSee('min-width: 1200px', false);
    $response->assertDontSee('assets/img/background.jpg', false);
});

test('upload dan tampil infografis iku menyimpan tahun dengan benar dan tampil di halaman publik', function () {
    $admin = User::create([
        'username' => 'infografis_tester',
        'nama_admin' => 'Infografis Tester',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    $fakeImage = UploadedFile::fake()->image('infografis-uji.png', 800, 450);

    try {
        $uploadRes = $this->post(route('admin.iku.upload.infografis'), [
            'kategori' => 'Makan Minum',
            'tahun' => '2026',
            'infografis' => $fakeImage,
        ]);

        $uploadRes->assertOk()->assertJson(['success' => true]);

        $record = IkuInfografis::where('kategori', 'Makan Minum')->where('tahun', '2026')->first();
        expect($record)->not->toBeNull();
        expect((string) $record->tahun)->toBe('2026');

        auth()->logout();

        $publicRes = $this->get(route('iku.public', ['kategori' => 'Makan Minum', 'tahun' => '2026']));
        $publicRes->assertOk();
        $publicRes->assertSee(rawurlencode('Makan Minum').'/'.$record->file_name, false);
        $publicRes->assertDontSee('assets/img/background.jpg', false);
    } finally {
        $this->actingAs($admin);
        $this->post(route('admin.iku.delete.infografis'), [
            'kategori' => 'Makan Minum',
            'tahun' => '2026',
            'sub' => 'Nusantara',
        ])->assertRedirect();
    }
});

test('kirim surat guest membatasi lampiran maksimal 2mb, mensterilkan nama file, dan mem-flash nomor surat', function () {
    Storage::fake('public');

    $expectedTodayIso = now('Asia/Makassar')->toDateString();

    $pageRes = $this->get(route('surat.create'));
    $pageRes->assertOk();
    $pageRes->assertSee('Kirim Surat Digital');
    $pageRes->assertSee('Maks. 2 MB');
    $pageRes->assertSee('Panduan Pengiriman');
    $pageRes->assertDontSee('Terhubung Langsung');
    $pageRes->assertDontSee('Maks. Lampiran 2 MB');
    $pageRes->assertSee('id="tanggalSurat"', false);
    $pageRes->assertSee('class="input-locked"', false);
    $pageRes->assertSee('value="'.$expectedTodayIso.'"', false);

    // Tolak file > 2 MB (2500 KB)
    $tooLarge = UploadedFile::fake()->create('lampiran-besar.pdf', 2500, 'application/pdf');
    $this->post(route('surat.store'), [
        'asal' => 'Dinas Pariwisata Donggala',
        'nama_pengirim' => 'Budi Santoso',
        'no_hp' => '081234567890',
        'nomor_surat' => '005/BIG/2026',
        'perihal' => 'Uji Batas Ukuran',
        'file' => $tooLarge,
    ])->assertSessionHasErrors('file');

    expect(SuratMasuk::count())->toBe(0);

    // Terima file valid <= 2 MB, sanitasi double-extension (.php.pdf -> _php.pdf), dan paksa tanggal_surat hari ini (WITA)
    $validFile = UploadedFile::fake()->create('surat-resmi.php.pdf', 512, 'application/pdf');
    $okRes = $this->post(route('surat.store'), [
        'asal' => 'Dinas Pariwisata Sigi',
        'nama_pengirim' => 'Siti Aminah',
        'no_hp' => '081345678901',
        'nomor_surat' => '012/DISPAR/XII/2026',
        'tanggal_surat' => '2001-01-01',
        'perihal' => 'Koordinasi Event Wisata',
        'file' => $validFile,
    ]);

    $okRes->assertRedirect();
    $okRes->assertSessionHas('success');
    $okRes->assertSessionHas('nomor_surat', '012/DISPAR/XII/2026');

    $surat = SuratMasuk::firstOrFail();
    expect($surat->tanggal_surat)->toBe($expectedTodayIso);
    expect($surat->file_surat)->not->toContain('.php.');
    expect(str_ends_with($surat->file_surat, '.pdf'))->toBeTrue();
    Storage::disk('public')->assertExists('uploads/surat/'.$surat->file_surat);

    $pubFile = public_path('storage/uploads/surat/'.$surat->file_surat);
    if (is_file($pubFile)) {
        @unlink($pubFile);
    }
});

test('footer publik menampilkan struktur elegan dengan seluruh tautan informasi layanan dan kontak tetap utuh', function () {
    foreach ([route('home'), route('monev.public')] as $url) {
        $res = $this->get($url);
        $res->assertOk();
        $res->assertSee('class="footer site-footer"', false);
        $res->assertSee('class="footer-ledger"', false);
        $res->assertSee('class="footer-rim"', false);
        $res->assertDontSee('border-top: 3px solid #eab308', false);

        // Informasi
        $res->assertSee('Informasi');
        $res->assertSee('Tentang');
        $res->assertSee('Hubungi Kami');
        $res->assertSee('Berita');
        $res->assertSee('PPID');

        // Layanan
        $res->assertSee('Layanan');
        $res->assertSee('Persuratan');
        $res->assertSee('Capaian Program');

        // Kontak & Sosial Media
        $res->assertSee('Kontak');
        $res->assertSee('Jl. Dewi Sartika No.45 Palu, Kode Pos 94121');
        $res->assertSee('(0451) 483942');
        $res->assertSee('dispar@sulteng.go.id');
        $res->assertSee('pariwisata.sultengprov.go.id');
        $res->assertSee('aria-label="Facebook"', false);
        $res->assertSee('aria-label="TikTok"', false);
        $res->assertSee('aria-label="Instagram"', false);
        $res->assertSee('aria-label="YouTube"', false);
    }
});
