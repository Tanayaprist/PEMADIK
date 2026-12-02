<?php

namespace Tests\Feature\Admin;

use App\Http\Controllers\Admin\AdminUptWawancaraController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Tests\TestCase;

class AdminUptWawancaraCandidateTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('jadwal_wawancara');
        Schema::dropIfExists('pengajuan');
        Schema::dropIfExists('peserta_magang');
        Schema::dropIfExists('periode_penerimaan');

        Schema::create('periode_penerimaan', function (Blueprint $table) {
            $table->increments('id_periode');
            $table->string('nama_periode');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
        });

        Schema::create('peserta_magang', function (Blueprint $table) {
            $table->increments('id_peserta');
            $table->string('nama');
            $table->string('jenjang_pendidikan')->nullable();
            $table->string('nama_instansi')->nullable();
        });

        Schema::create('pengajuan', function (Blueprint $table) {
            $table->increments('id_pengajuan');
            $table->unsignedInteger('id_peserta');
            $table->unsignedInteger('id_periode');
            $table->string('tujuan_magang');
            $table->string('status_pengajuan');
            $table->dateTime('tanggal_pengajuan');
        });

        Schema::create('jadwal_wawancara', function (Blueprint $table) {
            $table->increments('id_jadwal');
            $table->unsignedInteger('id_pengajuan');
            $table->string('status_pelaksanaan');
            $table->string('status_kehadiran')->nullable();
            $table->date('tanggal')->nullable();
            $table->time('waktu')->nullable();
        });

        $this->seedPeriodsAndCandidates();
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('jadwal_wawancara');
        Schema::dropIfExists('pengajuan');
        Schema::dropIfExists('peserta_magang');
        Schema::dropIfExists('periode_penerimaan');

        parent::tearDown();
    }

    public function test_default_candidate_list_includes_verified_candidates_across_periods(): void
    {
        $view = $this->queryCandidates(['status' => 'MENUNGGU_JADWAL']);
        $candidates = $view->getData()['daftarPeserta']->getCollection();

        $this->assertSame(
            [10, 13],
            $candidates->pluck('id_pengajuan')->sort()->values()->all()
        );
        $this->assertSame(
            ['Ahmad Fauzan Abdillah', 'Jackson'],
            $candidates->pluck('peserta.nama')->sort()->values()->all()
        );
        $this->assertNull($view->getData()['periodeId']);
    }

    public function test_admin_can_still_filter_candidates_by_a_specific_period(): void
    {
        $view = $this->queryCandidates([
            'periode' => '3',
            'status' => 'MENUNGGU_JADWAL',
        ]);
        $candidates = $view->getData()['daftarPeserta']->getCollection();

        $this->assertSame([13], $candidates->pluck('id_pengajuan')->all());
        $this->assertSame(['Jackson'], $candidates->pluck('peserta.nama')->all());
        $this->assertSame('3', (string) $view->getData()['periodeId']);
    }

    private function queryCandidates(array $query): View
    {
        $request = Request::create('/admin-upt/seleksi-wawancara', 'GET', $query);
        $this->app->instance('request', $request);

        return app(AdminUptWawancaraController::class)->index($request);
    }

    private function seedPeriodsAndCandidates(): void
    {
        DB::table('periode_penerimaan')->insert([
            [
                'id_periode' => 1,
                'nama_periode' => 'Januari–Juni 2027',
                'tanggal_mulai' => '2027-01-01',
                'tanggal_selesai' => '2027-06-30',
            ],
            [
                'id_periode' => 3,
                'nama_periode' => 'Juli–Desember 2026',
                'tanggal_mulai' => '2026-07-01',
                'tanggal_selesai' => '2026-12-31',
            ],
        ]);

        DB::table('peserta_magang')->insert([
            ['id_peserta' => 3, 'nama' => 'Ahmad Fauzan Abdillah', 'jenjang_pendidikan' => 'MAHASISWA'],
            ['id_peserta' => 6, 'nama' => 'Jackson', 'jenjang_pendidikan' => 'MAHASISWA'],
            ['id_peserta' => 8, 'nama' => 'Belum Terverifikasi', 'jenjang_pendidikan' => 'MAHASISWA'],
            ['id_peserta' => 9, 'nama' => 'Tujuan Lain', 'jenjang_pendidikan' => 'MAHASISWA'],
        ]);

        DB::table('pengajuan')->insert([
            [
                'id_pengajuan' => 10,
                'id_peserta' => 3,
                'id_periode' => 1,
                'tujuan_magang' => 'UPT TIKP',
                'status_pengajuan' => 'Terverifikasi',
                'tanggal_pengajuan' => '2026-12-01 02:13:35',
            ],
            [
                'id_pengajuan' => 13,
                'id_peserta' => 6,
                'id_periode' => 3,
                'tujuan_magang' => 'UPT TIKP',
                'status_pengajuan' => 'Terverifikasi',
                'tanggal_pengajuan' => '2026-12-02 17:01:53',
            ],
            [
                'id_pengajuan' => 15,
                'id_peserta' => 8,
                'id_periode' => 1,
                'tujuan_magang' => 'UPT TIKP',
                'status_pengajuan' => 'Diajukan',
                'tanggal_pengajuan' => '2026-12-02 17:01:53',
            ],
            [
                'id_pengajuan' => 16,
                'id_peserta' => 9,
                'id_periode' => 1,
                'tujuan_magang' => 'Dinas Pusat',
                'status_pengajuan' => 'Terverifikasi',
                'tanggal_pengajuan' => '2026-12-02 17:01:53',
            ],
        ]);
    }
}
