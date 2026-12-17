<?php

use App\Models\DokumenAkip;
use App\Models\DokumenIki;
use App\Models\SuratMasuk;
use App\Models\User;

test('beranda tamu hanya menampilkan slider dan layanan publik profesional tanpa data privat maupun section kinerja dan footer 2027', function () {
    SuratMasuk::create([
        'nomor_surat' => '001/RAHASIA/2026',
        'tanggal_surat' => '2026-12-01',
        'asal_instansi' => 'Instansi Rahasia',
        'nama_pengirim' => 'Pengirim Rahasia',
        'no_hp' => '08123456789',
        'perihal' => 'Surat Privat Admin',
        'file_surat' => 'privat.pdf',
        'status' => 'baru',
        'tanggal_masuk' => now(),
    ]);

    DokumenAkip::create([
        'judul' => 'LKjIP Tahun 2026',
        'tipe_konten' => 'link',
        'link_url' => 'https://example.com/lkjip-2026',
        'tahun' => 2026,
        'urutan' => 1,
        'status' => 'aktif',
    ]);

    DokumenIki::create([
        'judul' => 'IKI Bidang Pemasaran 2026',
        'kategori' => 'Laporan',
        'divisi' => 'Pemasaran',
        'tipe_konten' => 'link',
        'link_url' => 'https://example.com/iki-2026',
        'tahun' => 2026,
        'urutan' => 1,
        'status' => 'aktif',
    ]);

    $response = $this->get(route('home'));

    $response->assertOk();
    $response->assertSee('id="homeSlider"', false);
    $response->assertSee('id="homeServices"', false);
    $response->assertSee('Layanan Publik &amp; Monitoring Kinerja', false);
    $response->assertSee('Persuratan Digital');
    $response->assertSee('href="/iku"', false);
    $response->assertSee('href="/kirim-surat"', false);
    $response->assertSee('href="/akip"', false);
    $response->assertSee('href="/iki"', false);
    $response->assertSee('href="/capaian"', false);
    $response->assertSee('href="/monev"', false);
    $response->assertSee('2027 CEKIDOT - Dinas Pariwisata Provinsi Sulawesi Tengah');

    $response->assertDontSee('Surat Masuk');
    $response->assertDontSee('Persuratan WFH');
    $response->assertDontSee('Work From Home');
    $response->assertDontSee('Tahun Data');
    $response->assertDontSee('Ikhtisar Kinerja Pariwisata');
    $response->assertDontSee('Kunjungan Wisatawan Sulawesi Tengah');
    $response->assertDontSee('5 Daerah Kunjungan Tertinggi');
    $response->assertDontSee('Dokumen Publik Terbaru');
    $response->assertDontSee('LKjIP Tahun 2026');
    $response->assertDontSee('IKI Bidang Pemasaran 2026');
    $response->assertDontSee('127.0.0.1');

    $html = $response->getContent();
    expect(preg_match('/<section[^>]*id="homeServices".*?<\/section>/s', $html, $matches))->toBe(1);
    expect($matches[0])->not->toContain('localhost');
    expect($matches[0])->not->toContain('127.0.0.1');
});

test('redirect akip dan iki admin mengikuti domain produksi dan tidak memaksa ke localhost', function () {
    $superAdmin = User::factory()->create([
        'role' => 'super_admin',
        'divisi' => 'Program',
        'is_active' => true,
    ]);

    $domain = 'https://www.cekidot.dispar.my.id';

    $getAkipEdit = $this->actingAs($superAdmin)->get("{$domain}/admin/akip/edit");
    $getAkipEdit->assertRedirect("{$domain}/admin/akip");
    expect($getAkipEdit->headers->get('Location'))->not->toContain('localhost');

    $getIkiEdit = $this->actingAs($superAdmin)->get("{$domain}/admin/iki/edit");
    $getIkiEdit->assertRedirect("{$domain}/admin/iki");
    expect($getIkiEdit->headers->get('Location'))->not->toContain('localhost');

    $postAkipStore = $this->actingAs($superAdmin)->post("{$domain}/admin/akip/upload", [
        'judul' => 'Dokumen Uji Redirect',
        'tahun' => 2026,
        'tipe_konten' => 'link',
        'link_url' => 'https://example.com/akip-uji',
    ]);
    $postAkipStore->assertRedirect("{$domain}/admin/akip?tahun=2026");
    expect($postAkipStore->headers->get('Location'))->not->toContain('localhost');
});
