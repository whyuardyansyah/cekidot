<?php

use App\Models\MonevAkumulasi;
use App\Models\MonevBulanan;
use App\Models\MonevRenaksiItem;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = User::create([
        'username' => 'superadmin_monev',
        'nama_admin' => 'Super Admin Monev',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($this->admin);
});

test('menambah sub kegiatan otomatis menyinkronkan semua bulan dan tahun sementara kolom lain tetap manual', function () {
    $response = $this->post(route('admin.monev.update'), [
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
        'data' => [
            'new' => [
                'sub_kegiatan' => 'Promosi Pariwisata Digital',
                'indikator' => 'Jumlah kampanye digital',
                'target_ik' => '100',
                'target_keu' => '50.000.000',
                'realisasi_ik' => '80',
                'realisasi_keu' => '40.000.000',
                'sumber_data' => 'https://example.com/laporan-januari',
                'faktor_penghambat' => 'Hambatan A',
                'faktor_pendukung' => 'Dukungan B',
            ],
        ],
    ]);

    $response->assertRedirect(route('admin.monev.index', [
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
    ]));

    expect(MonevRenaksiItem::count())->toBe(1);
    $item = MonevRenaksiItem::first();
    expect($item->sub_kegiatan)->toBe('Promosi Pariwisata Digital');

    // 6 tahun (2025..2030) x 12 bulan = 72 slot otomatis terbuat
    expect(MonevBulanan::where('renaksi_item_id', $item->id)->count())->toBe(72);

    // Januari 2025 menyimpan input manual lengkap
    $jan2025 = MonevBulanan::where('renaksi_item_id', $item->id)
        ->where('tahun', '2025')
        ->where('bulan', 'Januari')
        ->first();
    expect($jan2025->indikator)->toBe('Jumlah kampanye digital');
    expect((float) $jan2025->target_ik)->toBe(100.0);
    expect((float) $jan2025->target_keu)->toBe(50000000.0);
    expect((float) $jan2025->realisasi_ik)->toBe(80.0);
    expect((float) $jan2025->realisasi_keu)->toBe(40000000.0);
    expect((float) $jan2025->capaian_ik)->toBe(80.0);
    expect($jan2025->sumber_data)->toBe('https://example.com/laporan-januari');

    // Bulan/tahun lain (mis. Maret 2027) hanya menerima sub_kegiatan, kolom lain kosong/0
    $mar2027 = MonevBulanan::where('renaksi_item_id', $item->id)
        ->where('tahun', '2027')
        ->where('bulan', 'Maret')
        ->first();
    expect($mar2027)->not->toBeNull();
    expect($mar2027->sub_kegiatan)->toBe('Promosi Pariwisata Digital');
    expect($mar2027->indikator)->toBe('');
    expect((float) $mar2027->target_ik)->toBe(0.0);
    expect((float) $mar2027->target_keu)->toBe(0.0);
    expect((float) $mar2027->realisasi_ik)->toBe(0.0);
    expect((float) $mar2027->realisasi_keu)->toBe(0.0);
    expect($mar2027->sumber_data)->toBe('');

    // Membuka bulan & tahun lain langsung menampilkan sub kegiatan tersebut
    $this->get(route('admin.monev.index', ['tahun' => '2028', 'bulan' => 'Oktober']))
        ->assertOk()
        ->assertSee('Promosi Pariwisata Digital');
});

test('input manual pada bulan lain menghitung akumulasi tanpa memisahkan baris dan perubahan sub kegiatan ikut tersinkron', function () {
    $this->post(route('admin.monev.update'), [
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
        'data' => [
            'new' => [
                'sub_kegiatan' => 'Pelatihan SDM Wisata',
                'indikator' => 'Jumlah peserta',
                'target_ik' => '100',
                'target_keu' => '1000',
                'realisasi_ik' => '50',
                'realisasi_keu' => '500',
            ],
        ],
    ]);

    $feb2025 = MonevBulanan::where('tahun', '2025')->where('bulan', 'Februari')->first();

    // Isi realisasi bulan Februari 2025 dan ubah nama sub_kegiatan
    $this->post(route('admin.monev.update'), [
        'tahun' => '2025',
        'bulan' => 'Februari',
        'tab' => 'bulanan',
        'data' => [
            $feb2025->id => [
                'sub_kegiatan' => 'Pelatihan SDM Pariwisata Terpadu',
                'indikator' => 'Peserta tersertifikasi',
                'target_ik' => '100',
                'target_keu' => '1000',
                'realisasi_ik' => '50',
                'realisasi_keu' => '500',
            ],
        ],
    ])->assertRedirect();

    // Nama sub kegiatan tersinkron ke Desember 2030, tapi realisasi hanya terisi di Jan & Feb 2025
    $dec2030 = MonevBulanan::where('tahun', '2030')->where('bulan', 'Desember')->first();
    expect($dec2030->sub_kegiatan)->toBe('Pelatihan SDM Pariwisata Terpadu');
    expect((float) $dec2030->realisasi_ik)->toBe(0.0);

    // Akumulasi 2025 menggabungkan Jan + Feb = 100 realisasi / 100 target = 100%
    $akumulasi2025 = MonevAkumulasi::where('tahun', '2025')->get();
    expect($akumulasi2025)->toHaveCount(1);
    expect((float) $akumulasi2025->first()->realisasi_ik)->toBe(100.0);
    expect((float) $akumulasi2025->first()->capaian_ik)->toBe(100.0);
    expect($akumulasi2025->first()->predikat_ik)->toBe('BAIK');
    expect($akumulasi2025->first()->status)->toBe('Efisien');
});

test('hapus baris monev menghapus sub kegiatan sinkron di seluruh bulan dan tahun', function () {
    $this->post(route('admin.monev.update'), [
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
        'data' => [
            'new' => [
                'sub_kegiatan' => 'Sub Kegiatan Untuk Dihapus',
            ],
        ],
    ]);

    $row = MonevBulanan::where('tahun', '2025')->where('bulan', 'Januari')->first();
    expect(MonevBulanan::count())->toBe(72);

    $this->post(route('admin.monev.delete'), [
        'delete_id' => $row->id,
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
    ])->assertRedirect();

    expect(MonevRenaksiItem::count())->toBe(0);
    expect(MonevBulanan::count())->toBe(0);
    expect(MonevAkumulasi::count())->toBe(0);
});

test('tampilan publik monev menampilkan data bulanan dan akumulasi tanpa scroll horizontal dan menjaga rentang tahun 2025-2030', function () {
    $this->post(route('admin.monev.update'), [
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
        'data' => [
            'new' => [
                'sub_kegiatan' => 'Pengembangan Destinasi',
                'indikator' => 'Jumlah destinasi terkelola',
                'target_ik' => '10',
                'target_keu' => '200.000.000',
                'realisasi_ik' => '8',
                'realisasi_keu' => '150.000.000',
                'sumber_data' => 'https://example.com/monev',
                'faktor_penghambat' => 'Cuaca',
                'faktor_pendukung' => 'Tim lapangan',
            ],
        ],
    ]);

    auth()->logout();

    $bulananResponse = $this->get(route('monev.public', ['tahun' => '2025', 'bulan' => 'Januari', 'tab' => 'bulanan']));
    $bulananResponse->assertOk();
    $bulananResponse->assertSee('Pengembangan Destinasi');
    $bulananResponse->assertSee('2025');
    $bulananResponse->assertSee('2030');
    $bulananResponse->assertSee('Realisasi:');
    $bulananResponse->assertSee('Faktor Penghambat:');
    $bulananResponse->assertSee('Faktor Pendukung:');
    $bulananResponse->assertSee('monev-ledger', false);
    $bulananResponse->assertDontSee('min-width: 1200px', false);

    $akumulasiResponse = $this->get(route('monev.public', ['tahun' => '2025', 'tab' => 'akumulasi']));
    $akumulasiResponse->assertOk();
    $akumulasiResponse->assertSee('Pengembangan Destinasi');
    $akumulasiResponse->assertSee('Realisasi:');
    $akumulasiResponse->assertSee('BAIK');
    $akumulasiResponse->assertSee('Efisien');
});

test('tampilan publik monev tetap menampilkan kolom faktor penghambat dan pendukung meski kosong', function () {
    $this->post(route('admin.monev.update'), [
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
        'data' => [
            'new' => [
                'sub_kegiatan' => 'Sub Tanpa Faktor',
                'indikator' => '',
                'target_ik' => '0',
                'target_keu' => '0',
                'realisasi_ik' => '0',
                'realisasi_keu' => '0',
                'faktor_penghambat' => '',
                'faktor_pendukung' => '',
            ],
        ],
    ]);

    auth()->logout();

    $response = $this->get(route('monev.public', ['tahun' => '2025', 'bulan' => 'Januari', 'tab' => 'bulanan']));
    $response->assertOk();
    $response->assertSee('Sub Tanpa Faktor');
    $response->assertSee('Faktor Penghambat:');
    $response->assertSee('Faktor Pendukung:');
});

test('admin monev dapat mengunggah dokumen word excel pdf maksimal 2mb, mengganti, dan menghapusnya', function () {
    Storage::fake('public');

    $pdf = UploadedFile::fake()->create('laporan-kinerja.pdf', 1024, 'application/pdf');
    $docx = UploadedFile::fake()->create('uraian-renaksi.docx', 512, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    $xlsx = UploadedFile::fake()->create('rekap-keuangan.xlsx', 512, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

    // Unggah PDF pada baris baru
    $this->post(route('admin.monev.update'), [
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
        'data' => [
            'new' => [
                'sub_kegiatan' => 'Publikasi Pariwisata',
                'indikator' => 'Dokumen publikasi',
                'target_ik' => '10',
                'target_keu' => '1000000',
                'realisasi_ik' => '10',
                'realisasi_keu' => '1000000',
                'sumber_data' => 'https://example.com/sumber-1',
            ],
        ],
        'file_sumber' => [
            'new' => $pdf,
        ],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $row = MonevBulanan::where('tahun', '2025')->where('bulan', 'Januari')->firstOrFail();
    expect($row->file_sumber)->not->toBeNull();
    expect(str_ends_with($row->file_sumber, '.pdf'))->toBeTrue();
    Storage::disk('public')->assertExists('uploads/monev/'.$row->file_sumber);
    $firstPdf = $row->file_sumber;

    // Pastikan bulan lain (Februari) tidak ikut mewarisi file_sumber
    $febRow = MonevBulanan::where('tahun', '2025')->where('bulan', 'Februari')->firstOrFail();
    expect($febRow->file_sumber)->toBeNull();

    // Tampilan admin & publik menampilkan dokumen dan tautan sekaligus
    $this->get(route('admin.monev.index', ['tahun' => '2025', 'bulan' => 'Januari']))
        ->assertOk()
        ->assertSee($firstPdf);

    $this->get(route('monev.public', ['tahun' => '2025', 'bulan' => 'Januari']))
        ->assertOk()
        ->assertSee('example.com/sumber-1')
        ->assertSee($firstPdf);

    // Ganti dengan Word (.docx) harus menghapus file PDF lama dari storage
    $this->post(route('admin.monev.update'), [
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
        'data' => [
            $row->id => [
                'sub_kegiatan' => 'Publikasi Pariwisata',
                'indikator' => 'Dokumen publikasi',
                'target_ik' => '10',
                'target_keu' => '1000000',
                'realisasi_ik' => '10',
                'realisasi_keu' => '1000000',
                'sumber_data' => 'https://example.com/sumber-1',
            ],
        ],
        'file_sumber' => [
            $row->id => $docx,
        ],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $row->refresh();
    expect(str_ends_with((string) $row->file_sumber, '.docx'))->toBeTrue();
    Storage::disk('public')->assertMissing('uploads/monev/'.$firstPdf);
    Storage::disk('public')->assertExists('uploads/monev/'.$row->file_sumber);
    $secondDocx = $row->file_sumber;

    // Hapus file spesifik via tombol hapus dokumen tanpa menghapus baris
    $this->post(route('admin.monev.delete.file'), [
        'id' => $row->id,
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
    ])->assertRedirect()->assertSessionHas('success');

    $row->refresh();
    expect($row->file_sumber)->toBeNull();
    Storage::disk('public')->assertMissing('uploads/monev/'.$secondDocx);

    // Unggah Excel (.xlsx), lalu hapus seluruh baris harus membersihkan file fisiknya
    $this->post(route('admin.monev.update'), [
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
        'data' => [
            $row->id => [
                'sub_kegiatan' => 'Publikasi Pariwisata',
                'indikator' => 'Dokumen publikasi',
                'target_ik' => '10',
                'target_keu' => '1000000',
                'realisasi_ik' => '10',
                'realisasi_keu' => '1000000',
            ],
        ],
        'file_sumber' => [
            $row->id => $xlsx,
        ],
    ])->assertRedirect()->assertSessionHasNoErrors();

    $row->refresh();
    expect(str_ends_with((string) $row->file_sumber, '.xlsx'))->toBeTrue();
    $thirdXlsx = $row->file_sumber;
    Storage::disk('public')->assertExists('uploads/monev/'.$thirdXlsx);

    $this->post(route('admin.monev.delete'), [
        'delete_id' => $row->id,
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
    ])->assertRedirect();

    Storage::disk('public')->assertMissing('uploads/monev/'.$thirdXlsx);
});

test('admin monev menolak file selain word excel pdf dan file lebih dari 2mb', function () {
    Storage::fake('public');

    $oversizedPdf = UploadedFile::fake()->create('kebesaran.pdf', 2500, 'application/pdf');
    $this->post(route('admin.monev.update'), [
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
        'data' => [
            'new' => [
                'sub_kegiatan' => 'Tes Batas Ukuran',
            ],
        ],
        'file_sumber' => [
            'new' => $oversizedPdf,
        ],
    ])->assertSessionHasErrors('file_sumber.new');

    expect(MonevBulanan::count())->toBe(0);

    $badImage = UploadedFile::fake()->create('foto.jpg', 100, 'image/jpeg');
    $this->post(route('admin.monev.update'), [
        'tahun' => '2025',
        'bulan' => 'Januari',
        'tab' => 'bulanan',
        'data' => [
            'new' => [
                'sub_kegiatan' => 'Tes Format Terlarang',
            ],
        ],
        'file_sumber' => [
            'new' => $badImage,
        ],
    ])->assertSessionHasErrors('file_sumber.new');

    expect(MonevBulanan::count())->toBe(0);
});
