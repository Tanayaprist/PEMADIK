<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\AdminUptSuratPenerimaanController;
use App\Models\Petugas;
use App\Models\PesertaMagang;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Mail\SuratPenerimaanDiterbitkan;
use Tests\TestCase;

class DocumentOriginalFilenameTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('surat_penerimaan');
        Schema::dropIfExists('hasil_seleksi');
        Schema::dropIfExists('jadwal_wawancara');
        Schema::dropIfExists('dokumen');
        Schema::dropIfExists('pengajuan');
        Schema::dropIfExists('peserta_magang');

        Schema::create('pengajuan', function (Blueprint $table) {
            $table->increments('id_pengajuan');
            $table->unsignedInteger('id_peserta')->nullable();
            $table->string('tujuan_magang')->nullable();
            $table->string('status_pengajuan')->nullable();
        });

        Schema::create('peserta_magang', function (Blueprint $table) {
            $table->increments('id_peserta');
            $table->string('nama');
            $table->string('email');
        });

        Schema::create('dokumen', function (Blueprint $table) {
            $table->increments('id_dokumen');
            $table->unsignedInteger('id_pengajuan');
            $table->string('jenis_dokumen');
            $table->string('file_path');
            $table->string('nama_berkas')->nullable();
            $table->dateTime('tanggal_unggah')->nullable();
        });

        Schema::create('surat_penerimaan', function (Blueprint $table) {
            $table->increments('id_surat');
            $table->unsignedInteger('id_pengajuan');
            $table->string('nomor_surat')->nullable();
            $table->date('tanggal_terbit')->nullable();
            $table->string('pejabat_penandatangan')->nullable();
            $table->unsignedInteger('id_petugas_unggah')->nullable();
            $table->string('file_path');
            $table->string('nama_berkas')->nullable();
            $table->dateTime('tanggal_unggah')->nullable();
        });

        Schema::create('hasil_seleksi', function (Blueprint $table) {
            $table->increments('id_hasil');
            $table->unsignedInteger('id_pengajuan')->unique();
            $table->unsignedInteger('id_petugas_input');
            $table->string('keputusan_pimpinan');
            $table->string('status');
            $table->date('tanggal_penetapan');
        });

        Schema::create('jadwal_wawancara', function (Blueprint $table) {
            $table->increments('id_jadwal');
            $table->unsignedInteger('id_pengajuan');
            $table->string('status_pelaksanaan');
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('surat_penerimaan');
        Schema::dropIfExists('hasil_seleksi');
        Schema::dropIfExists('jadwal_wawancara');
        Schema::dropIfExists('dokumen');
        Schema::dropIfExists('pengajuan');
        Schema::dropIfExists('peserta_magang');

        parent::tearDown();
    }

    public function test_uploaded_participant_document_keeps_its_original_download_name(): void
    {
        Storage::fake('private');
        DB::table('pengajuan')->insert([
            'id_pengajuan' => 11,
            'id_peserta' => 7,
            'tujuan_magang' => 'UPT TIKP',
        ]);

        $peserta = new PesertaMagang();
        $peserta->id_peserta = 7;
        $this->actingAs($peserta, 'peserta');

        $this->post(route('peserta.dokumen.store'), [
            'jenis_dokumen' => 'CV',
            'file' => UploadedFile::fake()->createWithContent(
                'CV Asli.pdf',
                "%PDF-1.4\n% Test PDF\n"
            ),
        ])->assertRedirect(route('peserta.dokumen.index'));

        $dokumen = DB::table('dokumen')->first();
        $this->assertSame('CV Asli.pdf', $dokumen->nama_berkas);
        $this->assertStringContainsString('dokumen-magang/11/', $dokumen->file_path);
        $this->assertNotSame('CV Asli.pdf', basename($dokumen->file_path));
        Storage::disk('private')->assertExists($dokumen->file_path);

        $response = $this->get(route('peserta.dokumen.lihat', $dokumen->id_dokumen));
        $response->assertOk();
        $this->assertStringContainsString(
            'CV Asli.pdf',
            $response->headers->get('Content-Disposition')
        );
    }

    public function test_admin_surat_preview_uses_original_name_and_old_records_fall_back_to_storage_name(): void
    {
        Storage::fake('public');
        DB::table('pengajuan')->insert([
            'id_pengajuan' => 21,
            'tujuan_magang' => 'UPT TIKP',
        ]);

        $path = 'surat-penerimaan/unique-file-name.pdf';
        Storage::disk('public')->put($path, "%PDF-1.4\n% Test PDF\n");
        DB::table('surat_penerimaan')->insert([
            'id_surat' => 4,
            'id_pengajuan' => 21,
            'file_path' => $path,
            'nama_berkas' => 'Surat Penerimaan Resmi.pdf',
        ]);

        $response = app(AdminUptSuratPenerimaanController::class)->lihatFile(4);
        $this->assertStringContainsString(
            'Surat Penerimaan Resmi.pdf',
            $response->headers->get('Content-Disposition')
        );

        DB::table('surat_penerimaan')->where('id_surat', 4)->update([
            'nama_berkas' => null,
        ]);
        $fallbackResponse = app(AdminUptSuratPenerimaanController::class)->lihatFile(4);

        $this->assertStringContainsString(
            'unique-file-name.pdf',
            $fallbackResponse->headers->get('Content-Disposition')
        );
    }

    public function test_publishing_surat_penerimaan_saves_the_uploaded_original_name(): void
    {
        Storage::fake('public');
        Mail::fake();

        DB::table('peserta_magang')->insert([
            'id_peserta' => 8,
            'nama' => 'Peserta Uji',
            'email' => 'peserta@example.test',
        ]);
        DB::table('pengajuan')->insert([
            'id_pengajuan' => 22,
            'id_peserta' => 8,
            'tujuan_magang' => 'UPT TIKP',
            'status_pengajuan' => 'Menunggu',
        ]);
        DB::table('jadwal_wawancara')->insert([
            'id_jadwal' => 2,
            'id_pengajuan' => 22,
            'status_pelaksanaan' => 'Dijadwalkan',
        ]);

        $admin = new Petugas();
        $admin->id_petugas = 9;
        $this->actingAs($admin, 'petugas');

        $request = Request::create('/admin-upt/surat-penerimaan/22/kelola', 'POST', [
            'kandidat_layak' => '1',
            'nomor_surat' => '001/UPT/2026',
            'tanggal_terbit' => '2026-12-03',
            'pejabat_penandatangan' => 'Kepala UPT',
            'kirim_notifikasi' => '1',
        ], [], [
            'file_surat' => UploadedFile::fake()->createWithContent(
                'Surat Penerimaan Resmi.pdf',
                "%PDF-1.4\n% Test PDF\n"
            ),
        ]);

        app(AdminUptSuratPenerimaanController::class)->store($request, 22);

        $surat = DB::table('surat_penerimaan')->first();
        $this->assertSame('Surat Penerimaan Resmi.pdf', $surat->nama_berkas);
        $this->assertStringContainsString('surat-penerimaan/', $surat->file_path);
        $this->assertNotSame('Surat Penerimaan Resmi.pdf', basename($surat->file_path));
        Storage::disk('public')->assertExists($surat->file_path);
        Mail::assertSent(SuratPenerimaanDiterbitkan::class);
    }
}
