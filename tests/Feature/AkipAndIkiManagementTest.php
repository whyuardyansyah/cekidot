<?php

use App\Models\DokumenAkip;
use App\Models\DokumenIki;
use App\Models\User;
use Illuminate\Http\UploadedFile;

afterEach(function () {
    foreach (['akip', 'iki'] as $folder) {
        $dir = public_path('storage/uploads/'.$folder);
        if (! is_dir($dir)) {
            continue;
        }
        foreach (glob($dir.'/*_uji_*') ?: [] as $file) {
            @unlink($file);
        }
    }

    $tempRoot = storage_path('app/temp_uploads');
    if (is_dir($tempRoot)) {
        foreach (glob($tempRoot.'/*/*') ?: [] as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }
});

test('admin akip dapat upload, update file hingga 25mb, dan file lama terhapus', function () {
    $admin = User::create([
        'username' => 'akip_admin_test',
        'nama_admin' => 'Admin AKIP',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    $pdf1 = UploadedFile::fake()->createWithContent('uji_renstra_v1.pdf', "%PDF-1.4\n1 0 obj\n<<>>\nendobj\n");
    $this->post(route('admin.akip.store'), [
        'judul' => 'RENSTRA 2025-2029',
        'tahun' => 2026,
        'tipe_konten' => 'file',
        'file_dokumen' => $pdf1,
        'deskripsi' => 'Rencana Strategis',
    ])->assertRedirect(route('admin.akip.index', ['tahun' => 2026]))
        ->assertSessionHasNoErrors();

    $dok = DokumenAkip::firstOrFail();
    $oldFile = $dok->file_dokumen;
    expect($oldFile)->not->toBeEmpty();
    expect(is_file(public_path('storage/uploads/akip/'.$oldFile)))->toBeTrue();

    // Update judul & ganti file dengan file baru valid
    $pdf2 = UploadedFile::fake()->createWithContent('uji_renstra_v2.pdf', "%PDF-1.4\n%updated\n");
    $this->post(route('admin.akip.update'), [
        'edit_id' => $dok->id,
        'edit_judul' => 'RENSTRA 2025-2029 Revisi',
        'edit_tahun' => 2026,
        'edit_tipe_konten' => 'file',
        'edit_deskripsi' => 'Rencana Strategis Final',
        'edit_file' => $pdf2,
    ])->assertRedirect(route('admin.akip.index', ['tahun' => 2026]))
        ->assertSessionHasNoErrors();

    $dok->refresh();
    expect($dok->judul)->toBe('RENSTRA 2025-2029 Revisi');
    expect($dok->file_dokumen)->not->toBe($oldFile);
    expect(is_file(public_path('storage/uploads/akip/'.$oldFile)))->toBeFalse();
    expect(is_file(public_path('storage/uploads/akip/'.$dok->file_dokumen)))->toBeTrue();

    // Batas maksimal 25MB (25600 KB) diterima, >25MB (25601 KB) ditolak
    $exactly25Mb = UploadedFile::fake()->create('uji_25mb.pdf', 25600, 'application/pdf');
    $this->post(route('admin.akip.update'), [
        'edit_id' => $dok->id,
        'edit_judul' => 'RENSTRA 25MB',
        'edit_tahun' => 2026,
        'edit_tipe_konten' => 'file',
        'edit_file' => $exactly25Mb,
    ])->assertSessionHasNoErrors();

    $over25Mb = UploadedFile::fake()->create('uji_26mb.pdf', 25601, 'application/pdf');
    $this->post(route('admin.akip.update'), [
        'edit_id' => $dok->id,
        'edit_judul' => 'RENSTRA Terlalu Besar',
        'edit_tahun' => 2026,
        'edit_tipe_konten' => 'file',
        'edit_file' => $over25Mb,
    ])->assertSessionHasErrors('edit_file');

    // Hapus membersihkan file fisik dan mempertahankan tahun pada redirect
    $dok->refresh();
    $latestFile = $dok->file_dokumen;
    $this->post(route('admin.akip.destroy', ['id' => $dok->id, 'tahun' => 2026]))
        ->assertRedirect(route('admin.akip.index', ['tahun' => 2026]));
    expect(is_file(public_path('storage/uploads/akip/'.$latestFile)))->toBeFalse();
});

test('akip dan iki menolak file pdf palsu berisi tag skrip maupun ekstensi ganda berbahaya', function () {
    $admin = User::create([
        'username' => 'sec_akip_iki',
        'nama_admin' => 'Admin Sec AKIP IKI',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    $disguisedHtml = UploadedFile::fake()->createWithContent('uji_palsu.pdf', '<script>alert(1)</script>');
    $this->post(route('admin.akip.store'), [
        'judul' => 'PDF Palsu',
        'tahun' => 2026,
        'tipe_konten' => 'file',
        'file_dokumen' => $disguisedHtml,
    ])->assertSessionHasErrors('file_dokumen');

    $doubleExt = UploadedFile::fake()->createWithContent('uji_shell.php.pdf', "%PDF-1.4\n");
    $this->post(route('admin.iki.store'), [
        'judul' => 'Double Ext',
        'tahun' => 2026,
        'divisi' => 'Program',
        'tipe_konten' => 'file',
        'file_dokumen' => $doubleExt,
    ])->assertSessionHasErrors('file_dokumen');

    expect(DokumenAkip::count())->toBe(0);
    expect(DokumenIki::count())->toBe(0);
});

test('admin iki dapat update dokumen termasuk kategori, divisi, toggle tipe konten, dan validasi 25mb', function () {
    $superAdmin = User::create([
        'username' => 'iki_super_test',
        'nama_admin' => 'Super Admin IKI',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($superAdmin);

    $docx = UploadedFile::fake()->create('uji_laporan_iki.docx', 512, 'application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    $this->post(route('admin.iki.store'), [
        'judul' => 'IKI Program Awal',
        'kategori' => 'Laporan',
        'tahun' => 2027,
        'divisi' => 'Program',
        'tipe_konten' => 'file',
        'file_dokumen' => $docx,
    ])->assertRedirect(route('admin.iki.index', ['tahun' => 2027]))
        ->assertSessionHasNoErrors();

    $iki = DokumenIki::firstOrFail();
    $uploadedFile = $iki->file_dokumen;

    // Update menjadi Link dan ubah kategori + divisi
    $this->post(route('admin.iki.update'), [
        'edit_id' => $iki->id,
        'edit_judul' => 'IKI Ekraf Link',
        'edit_kategori' => 'SK',
        'edit_tahun' => 2027,
        'edit_divisi' => 'Ekraf',
        'edit_tipe_konten' => 'link',
        'edit_link_url' => 'https://drive.google.com/file/d/contoh/view',
        'edit_deskripsi' => 'Link terbaru',
    ])->assertRedirect(route('admin.iki.index', ['tahun' => 2027]))
        ->assertSessionHasNoErrors();

    $iki->refresh();
    expect($iki->kategori)->toBe('SK');
    expect($iki->divisi)->toBe('Ekraf');
    expect($iki->tipe_konten)->toBe('link');
    expect($iki->file_dokumen)->toBeNull();
    expect(is_file(public_path('storage/uploads/iki/'.$uploadedFile)))->toBeFalse();

    // Mengubah Link kembali ke File tanpa memilih file harus gagal validasi
    $this->post(route('admin.iki.update'), [
        'edit_id' => $iki->id,
        'edit_judul' => 'IKI Ekraf File',
        'edit_kategori' => 'SK',
        'edit_tahun' => 2027,
        'edit_divisi' => 'Ekraf',
        'edit_tipe_konten' => 'file',
    ])->assertSessionHasErrors('edit_file');

    // Toggle status mempertahankan parameter tahun
    $this->post(route('admin.iki.toggle', ['id' => $iki->id, 'tahun' => 2027]))
        ->assertRedirect(route('admin.iki.index', ['tahun' => 2027]));
    expect($iki->fresh()->status)->toBe('nonaktif');
});

test('tampilan admin akip dan iki memperbaiki layout modal, handler edit, batas 25mb, dan menghapus prefetch berat', function () {
    $admin = User::create([
        'username' => 'layout_checker',
        'nama_admin' => 'Layout Checker',
        'password' => 'secret123',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin);

    $akipRes = $this->get(route('admin.akip.index'));
    $akipRes->assertOk();
    $akipRes->assertSee('Maks 25MB');
    $akipRes->assertDontSee('Maks 50MB');
    $akipRes->assertSee('setEditTipeKonten', false);
    $akipRes->assertSee('editFileInput', false);
    $akipRes->assertSee('editBtnRemoveFile', false);
    $akipRes->assertSee('document.body.appendChild(modal)', false);
    $akipRes->assertDontSee('transform: translateY(6px)', false);
    $akipRes->assertSee('action="/admin/akip/upload"', false);
    $akipRes->assertSee('action="/admin/akip/edit"', false);
    $akipRes->assertSee('id="uploadProgressBox"', false);
    $akipRes->assertSee('id="editUploadProgressBox"', false);
    $akipRes->assertSee('id="tempUploadToken"', false);
    $akipRes->assertSee('id="editTempUploadToken"', false);
    $akipRes->assertSee('DokumenChunkUploader.init', false);
    $akipRes->assertDontSee("addEventListener('pointerenter'", false);

    $ikiRes = $this->get(route('admin.iki.index'));
    $ikiRes->assertOk();
    $ikiRes->assertSee('Maks 25MB');
    $ikiRes->assertDontSee('Maks 50MB');
    $ikiRes->assertSee('id="edit_kategori"', false);
    $ikiRes->assertSee('id="edit_divisi"', false);
    $ikiRes->assertSee('colspan="8"', false);
    $ikiRes->assertDontSee('colspan="7"', false);
    $ikiRes->assertSee('setEditTipeKonten', false);
    $ikiRes->assertSee('document.body.appendChild(modal)', false);
    $ikiRes->assertSee('action="/admin/iki/upload"', false);
    $ikiRes->assertSee('action="/admin/iki/edit"', false);
    $ikiRes->assertSee('id="uploadProgressBox"', false);
    $ikiRes->assertSee('id="editUploadProgressBox"', false);
    $ikiRes->assertSee('DokumenChunkUploader.init', false);

    // GET pada URL form edit/upload tidak memicu 405 dan diarahkan kembali ke halaman utama AKIP/IKI
    $this->get('/admin/akip/edit')->assertRedirect(route('admin.akip.index'));
    $this->get('/admin/akip/upload')->assertRedirect(route('admin.akip.index'));
    $this->get('/admin/iki/edit')->assertRedirect(route('admin.iki.index'));
    $this->get('/admin/iki/upload')->assertRedirect(route('admin.iki.index'));
    $this->get('/admin/akip/delete/1')->assertStatus(405);
    $this->get('/admin/iki/delete/1')->assertStatus(405);

    // Halaman publik AKIP dan IKI tetap merender jumlah dokumen yang tepat tanpa filter bulan/tanggal
    DokumenAkip::create([
        'judul' => 'AKIP Publik',
        'tipe_konten' => 'link',
        'link_url' => 'https://example.com/akip',
        'tahun' => 2026,
        'urutan' => 1,
        'status' => 'aktif',
    ]);
    $akipPublic = $this->get(route('akip.public', ['tahun' => 2026]));
    $akipPublic->assertOk()
        ->assertSee('AKIP Publik')
        ->assertDontSee('name="bulan"', false)
        ->assertDontSee('Semua Bulan')
        ->assertDontSee('name="tanggal"', false);

    $ikiPublic = $this->get(route('iki.public', ['tahun' => 2026]));
    $ikiPublic->assertOk()
        ->assertDontSee('name="bulan"', false)
        ->assertDontSee('Semua Bulan')
        ->assertDontSee('name="tanggal"', false);

    $this->get(route('akip.public', ['tahun' => 2026, 'search' => 'AKIP Publik']))
        ->assertOk()
        ->assertSee('AKIP Publik');
    $this->get(route('akip.public', ['tahun' => 2026, 'search' => 'TidakAda']))
        ->assertOk()
        ->assertDontSee('AKIP Publik');
});

test('chunked pre-upload menyimpan bertahap dengan token aman dan langsung aktif saat simpan atau update', function () {
    $adminA = User::create([
        'username' => 'chunk_admin_a',
        'nama_admin' => 'Chunk Admin A',
        'password' => 'secret123',
        'role' => 'super_admin',
        'divisi' => 'Program',
        'is_active' => true,
    ]);
    $adminB = User::create([
        'username' => 'chunk_admin_b',
        'nama_admin' => 'Chunk Admin B',
        'password' => 'secret123',
        'role' => 'admin_divisi',
        'divisi' => 'Program',
        'is_active' => true,
    ]);

    $this->actingAs($adminA);

    $part1 = "%PDF-1.4\n1 0 obj\n";
    $part2 = "<< /Type /Catalog >>\nendobj\n";
    $fullContent = $part1.$part2;
    $uploadId = 'uploadtestchunk0001';

    $res1 = $this->postJson(route('admin.dokumen.chunk'), [
        'upload_id' => $uploadId,
        'chunk_index' => 0,
        'total_chunks' => 2,
        'total_size' => strlen($fullContent),
        'original_name' => 'uji_chunk_akip.pdf',
        'chunk' => UploadedFile::fake()->createWithContent('chunk0.part', $part1),
    ]);
    $res1->assertOk()->assertJson([
        'completed' => false,
        'chunk_index' => 0,
        'received_chunks' => 1,
    ]);

    $res2 = $this->postJson(route('admin.dokumen.chunk'), [
        'upload_id' => $uploadId,
        'chunk_index' => 1,
        'total_chunks' => 2,
        'total_size' => strlen($fullContent),
        'original_name' => 'uji_chunk_akip.pdf',
        'chunk' => UploadedFile::fake()->createWithContent('chunk1.part', $part2),
    ]);
    $res2->assertOk()->assertJson([
        'completed' => true,
        'original_name' => 'uji_chunk_akip.pdf',
        'ext' => 'pdf',
        'size' => strlen($fullContent),
    ]);
    $token = (string) $res2->json('token');
    expect($token)->toMatch('/^[a-f0-9]{32}$/');

    // Admin lain tidak bisa memakai token milik Admin A
    $this->actingAs($adminB)
        ->post(route('admin.iki.store'), [
            'judul' => 'Coba Curi Token',
            'tahun' => 2026,
            'divisi' => 'Program',
            'tipe_konten' => 'file',
            'temp_upload_token' => $token,
        ])->assertSessionHasErrors('file_dokumen');

    // Admin A menyimpan AKIP menggunakan token tanpa mengirim ulang file
    $this->actingAs($adminA)
        ->post(route('admin.akip.store'), [
            'judul' => 'AKIP Chunked 2026',
            'tahun' => 2026,
            'tipe_konten' => 'file',
            'temp_upload_token' => $token,
        ])->assertRedirect(route('admin.akip.index', ['tahun' => 2026]))
        ->assertSessionHasNoErrors();

    $akip = DokumenAkip::where('judul', 'AKIP Chunked 2026')->firstOrFail();
    $savedPath = public_path('storage/uploads/akip/'.$akip->file_dokumen);
    expect(is_file($savedPath))->toBeTrue();
    expect(file_get_contents($savedPath))->toBe($fullContent);

    // Update file pada AKIP dengan chunked upload baru + cek file lama terhapus
    $newContent = "%PDF-1.4\n%revisi-chunk\n";
    $editChunk = $this->postJson(route('admin.dokumen.chunk'), [
        'upload_id' => 'uploadtestchunk0002',
        'chunk_index' => 0,
        'total_chunks' => 1,
        'total_size' => strlen($newContent),
        'original_name' => 'uji_chunk_revisi.pdf',
        'chunk' => UploadedFile::fake()->createWithContent('chunk0.part', $newContent),
    ])->assertOk();
    $editToken = (string) $editChunk->json('token');

    $oldFile = $akip->file_dokumen;
    $this->post(route('admin.akip.update'), [
        'edit_id' => $akip->id,
        'edit_judul' => 'AKIP Chunked 2026 Final',
        'edit_tahun' => 2026,
        'edit_tipe_konten' => 'file',
        'edit_temp_upload_token' => $editToken,
    ])->assertRedirect(route('admin.akip.index', ['tahun' => 2026]))
        ->assertSessionHasNoErrors();

    $akip->refresh();
    expect($akip->file_dokumen)->not->toBe($oldFile);
    expect(is_file(public_path('storage/uploads/akip/'.$oldFile)))->toBeFalse();
    expect(file_get_contents(public_path('storage/uploads/akip/'.$akip->file_dokumen)))->toBe($newContent);

    // Cancel token menghapus file sementara
    $cancelChunk = $this->postJson(route('admin.dokumen.chunk'), [
        'upload_id' => 'uploadtestchunk0003',
        'chunk_index' => 0,
        'total_chunks' => 1,
        'total_size' => strlen($newContent),
        'original_name' => 'uji_chunk_cancel.pdf',
        'chunk' => UploadedFile::fake()->createWithContent('chunk0.part', $newContent),
    ])->assertOk();
    $cancelToken = (string) $cancelChunk->json('token');
    expect(is_file(storage_path('app/temp_uploads/'.$adminA->id.'/'.$cancelToken.'.bin')))->toBeTrue();

    $this->postJson(route('admin.dokumen.chunk.cancel'), ['token' => $cancelToken])
        ->assertOk()
        ->assertJson(['ok' => true]);
    expect(is_file(storage_path('app/temp_uploads/'.$adminA->id.'/'.$cancelToken.'.bin')))->toBeFalse();

    // Chunked upload file palsu berisi skrip tetap ditolak sebelum menghasilkan token
    $badPayload = '<script>alert(1)</script>';
    $this->postJson(route('admin.dokumen.chunk'), [
        'upload_id' => 'uploadtestchunk0004',
        'chunk_index' => 0,
        'total_chunks' => 1,
        'total_size' => strlen($badPayload),
        'original_name' => 'uji_palsu_chunk.pdf',
        'chunk' => UploadedFile::fake()->createWithContent('chunk0.part', $badPayload),
    ])->assertStatus(422);
});
