<?php

use App\Models\FolderDokumen;
use App\Models\IkuPenilaian;
use App\Models\MonevBulanan;
use App\Models\UploadAnggota;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

test('respons membawa security headers standar', function () {
    $response = $this->get('/');

    $response->assertHeader('X-Content-Type-Options', 'nosniff');
    $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
    $response->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');
    expect((string) $response->headers->get('Content-Security-Policy'))->toContain("frame-ancestors 'self'");
});

test('endpoint storage memblokir path traversal, dotfiles, script php, ekstensi ganda berbahaya, dan file svg', function () {
    $this->get('/storage/..%2F.env')->assertStatus(403);
    $this->get('/storage/uploads/test.php')->assertStatus(403);
    $this->get('/storage/uploads/shell.php.pdf')->assertStatus(403);
    $this->get('/storage/uploads/test.svg')->assertStatus(403);
    $this->get('/storage/.htaccess')->assertStatus(403);
    $this->get('/storage/index.php')->assertStatus(403);
    $this->get('/storage/private/rahasia.pdf')->assertStatus(404);
});

test('akun nonaktif ditolak saat login maupun saat mengakses route terproteksi', function () {
    $inactive = User::create([
        'username' => 'user_nonaktif',
        'nama_admin' => 'User Nonaktif',
        'password' => Hash::make('secret123'),
        'role' => 'admin_divisi',
        'divisi' => 'Kepegawaian',
        'is_active' => false,
    ]);

    $this->post('/login', [
        'username' => 'user_nonaktif',
        'password' => 'secret123',
    ])->assertRedirect();

    $this->assertGuest();

    $this->actingAs($inactive)
        ->get(route('admin.dashboard'))
        ->assertRedirect(route('login'));
});

test('admin divisi tidak dapat menaikkan hak akses, mengubah user lain, atau mengakses fitur khusus super admin', function () {
    $superAdmin = User::create([
        'username' => 'root_super',
        'nama_admin' => 'Super Admin',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $adminKepegawaian = User::create([
        'username' => 'admin_kepeg',
        'nama_admin' => 'Admin Kepegawaian',
        'password' => 'secret123',
        'role' => 'admin_divisi',
        'divisi' => 'Kepegawaian',
        'is_active' => true,
    ]);

    $adminKeuangan = User::create([
        'username' => 'admin_keu',
        'nama_admin' => 'Admin Keuangan',
        'password' => 'secret123',
        'role' => 'admin_divisi',
        'divisi' => 'Keuangan',
        'is_active' => true,
    ]);

    $anggotaKeuangan = User::create([
        'username' => 'staf_keu',
        'nama_admin' => 'Staf Keuangan',
        'password' => 'secret123',
        'role' => 'anggota',
        'divisi' => 'Keuangan',
        'is_active' => true,
    ]);

    $folderKeuangan = FolderDokumen::create([
        'nama' => 'Folder Rahasia Keuangan',
        'divisi' => 'Keuangan',
        'status' => 'aktif',
        'created_by' => $adminKeuangan->id,
    ]);

    $uploadKeuangan = UploadAnggota::create([
        'user_id' => $anggotaKeuangan->id,
        'folder_id' => $folderKeuangan->id,
        'judul' => 'Laporan Anggaran',
        'file_name' => 'anggaran.pdf',
        'file_type' => 'pdf',
        'file_size' => 1024,
        'tahun' => 2025,
        'bulan' => 1,
        'tanggal_upload' => now(),
    ]);

    $this->actingAs($adminKepegawaian);

    // Fitur khusus super_admin ditolak untuk admin_divisi
    $this->get(route('admin.slider.index'))->assertStatus(403);
    $this->get(route('admin.log.index'))->assertStatus(403);

    // Tidak bisa memodifikasi atau menghapus super_admin maupun user divisi lain
    $this->post(route('admin.users.update', $superAdmin->id), [
        'nama_admin' => 'Hacked',
        'username' => 'root_super',
        'password' => 'hacked123',
    ])->assertStatus(403);

    $this->post(route('admin.users.destroy', $anggotaKeuangan->id))->assertStatus(403);

    // Tidak bisa memodifikasi/menghapus folder atau upload divisi lain
    $this->post(route('admin.folder.update', $folderKeuangan->id), ['nama' => 'Hacked'])->assertStatus(403);
    $this->post(route('admin.folder.destroy', $folderKeuangan->id))->assertStatus(403);
    $this->post(route('admin.upload.destroy', $uploadKeuangan->id))->assertStatus(403);
    $this->get(route('admin.upload.download', $uploadKeuangan->id))->assertStatus(403);
});

test('upload dokumen akip dan iki menolak file script berbahaya serta iku deleteFile memblokir path traversal', function () {
    Storage::fake('public');

    $admin = User::create([
        'username' => 'admin_sec',
        'nama_admin' => 'Admin Sec',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    $phpPayload = UploadedFile::fake()->createWithContent('shell.php', '<?php system($_GET["c"]); ?>');

    $this->post(route('admin.akip.store'), [
        'judul' => 'Dokumen Palsu',
        'tahun' => 2025,
        'tipe_konten' => 'file',
        'file_dokumen' => $phpPayload,
    ])->assertSessionHasErrors('file_dokumen');

    $this->post(route('admin.iki.store'), [
        'judul' => 'IKI Palsu',
        'tahun' => 2025,
        'divisi' => 'Program',
        'tipe_konten' => 'file',
        'file_dokumen' => UploadedFile::fake()->createWithContent('exploit.php', '<?php phpinfo(); ?>'),
    ])->assertSessionHasErrors('file_dokumen');

    IkuPenilaian::create([
        'kategori' => 'Makan Minum',
        'tahun' => '2025',
        'nama_kriteria' => 'Sumber Data',
        'file_sumber' => 'aman.pdf',
    ]);

    $this->post(route('admin.iku.delete.file'), [
        'kategori' => 'Makan Minum',
        'filename' => '../../.env',
    ])->assertStatus(403);
});

test('aksi hapus, tandai dibaca, dan logout menolak metode get untuk mencegah csrf get attack', function () {
    $admin = User::create([
        'username' => 'admin_csrf',
        'nama_admin' => 'Admin CSRF',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    $this->get('/logout')->assertStatus(405);
    $this->get('/admin/akip/delete/1')->assertStatus(405);
    $this->get('/admin/iki/delete/1')->assertStatus(405);
    $this->get('/admin/iku/delete-infografis')->assertStatus(405);
    $this->get('/admin/surat-masuk/tandai/1')->assertStatus(405);
});

test('skema url berbahaya javascript dinetralisasi pada tampilan publik monev', function () {
    MonevBulanan::create([
        'tahun' => '2025',
        'bulan' => 'Januari',
        'sub_kegiatan' => 'Uji Keamanan',
        'indikator' => 'Indikator Uji',
        'target_ik' => 10,
        'target_keu' => 100,
        'realisasi_ik' => 5,
        'realisasi_keu' => 50,
        'capaian_ik' => 50,
        'capaian_keu' => 50,
        'sumber_data' => 'javascript:alert(1)',
    ]);

    $response = $this->get(route('monev.public', ['tahun' => '2025', 'bulan' => 'Januari']));

    $response->assertOk();
    $response->assertDontSee('href="javascript:alert(1)"', false);
    $response->assertSee('javascript:alert(1)');
});

test('arsip surat menolak divisi path traversal dan header dropdown tetap di atas konten halaman', function () {
    $superAdmin = User::create([
        'username' => 'arsip_sec_admin',
        'nama_admin' => 'Admin Arsip Sec',
        'password' => Hash::make('secret123'),
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($superAdmin);

    $pdf = UploadedFile::fake()->create('arsip.pdf', 50, 'application/pdf');
    $this->post(route('admin.arsip.store'), [
        'nomor_surat' => '001/TEST',
        'tanggal_surat' => now()->toDateString(),
        'perihal' => 'Uji Traversal',
        'jenis_surat' => 'masuk',
        'divisi' => '../../public',
        'file_surat' => $pdf,
    ])->assertSessionHasErrors('divisi');

    auth()->logout();

    $monev = $this->get(route('monev.public'));
    $monev->assertOk();
    $monev->assertSee('.site-header', false);
    $monev->assertSee('z-index: 1600;', false);

    $styleCss = file_get_contents(public_path('assets/css/style.css'));
    expect($styleCss)->not->toContain('header { position: relative; z-index: 1000; }');
});
