<?php

namespace Tests\Feature\Auth;

use App\Models\PesertaMagang;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegisterInputValidationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('peserta_magang');
        Schema::create('peserta_magang', function (Blueprint $table) {
            $table->increments('id_peserta');
            $table->string('nama');
            $table->string('nik')->unique();
            $table->string('no_telepon');
            $table->string('provinsi')->nullable();
            $table->string('kabupaten_kota')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kelurahan')->nullable();
            $table->text('alamat')->nullable();
            $table->string('jenjang_pendidikan')->nullable();
            $table->string('nama_instansi')->nullable();
            $table->string('jurusan')->nullable();
            $table->string('nomor_induk')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('status_akun');
            $table->dateTime('created_at');
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('peserta_magang');

        parent::tearDown();
    }

    #[DataProvider('invalidNiks')]
    public function test_registration_rejects_invalid_nik(string $nik): void
    {
        $this->from(route('register'))
            ->post(route('register.store'), $this->validPayload(['nik' => $nik]))
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('nik');
    }

    public static function invalidNiks(): array
    {
        return [
            'too short' => ['012345678901234'],
            'too long' => ['01234567890123456'],
            'contains letters' => ['01234567890123a5'],
            'contains punctuation' => ['0123456789012-45'],
        ];
    }

    #[DataProvider('invalidPhoneNumbers')]
    public function test_registration_rejects_invalid_phone_number(string $phone): void
    {
        $this->from(route('register'))
            ->post(route('register.store'), $this->validPayload(['no_telepon' => $phone]))
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('no_telepon');
    }

    public static function invalidPhoneNumbers(): array
    {
        return [
            'too short' => ['081234567'],
            'too long' => ['08123456789012'],
            'contains letters' => ['081234567a'],
            'contains punctuation' => ['081234567-'],
        ];
    }

    public function test_registration_preserves_leading_zeroes_for_valid_identifiers(): void
    {
        $this->post(route('register.store'), $this->validPayload())
            ->assertRedirect(route('peserta.dashboard'));

        $peserta = PesertaMagang::where('email', 'peserta@example.test')->firstOrFail();

        $this->assertSame('0012345678901234', $peserta->nik);
        $this->assertSame('081234567890', $peserta->no_telepon);
    }

    public function test_registration_rejects_existing_email_without_changing_the_account(): void
    {
        DB::table('peserta_magang')->insert([
            'nama' => 'Akun Lama',
            'nik' => '1012345678901234',
            'no_telepon' => '081234567890',
            'email' => 'Peserta@Example.test',
            'password' => 'existing-hash',
            'status_akun' => 'Aktif',
            'created_at' => now(),
        ]);

        $this->from(route('register'))
            ->post(route('register.store'), $this->validPayload([
                'email' => 'peserta@EXAMPLE.test',
            ]))
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'email' => 'Email sudah terdaftar. Silakan masuk menggunakan akun Anda atau gunakan email lain.',
            ]);

        $this->assertDatabaseCount('peserta_magang', 1);
        $this->assertDatabaseHas('peserta_magang', [
            'email' => 'Peserta@Example.test',
            'password' => 'existing-hash',
            'nama' => 'Akun Lama',
        ]);
    }

    public function test_registration_reports_a_duplicate_created_after_validation(): void
    {
        $insertedDuringRegistration = false;

        PesertaMagang::creating(function () use (&$insertedDuringRegistration) {
            if ($insertedDuringRegistration) {
                return;
            }

            $insertedDuringRegistration = true;
            DB::table('peserta_magang')->insert([
                'nama' => 'Pendaftar Bersamaan',
                'nik' => '1012345678901234',
                'no_telepon' => '081234567890',
                'email' => 'peserta@example.test',
                'password' => 'existing-hash',
                'status_akun' => 'Aktif',
                'created_at' => now(),
            ]);
        });

        $this->from(route('register'))
            ->post(route('register.store'), $this->validPayload())
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'email' => 'Email sudah terdaftar. Silakan masuk menggunakan akun Anda atau gunakan email lain.',
            ]);

        $this->assertDatabaseCount('peserta_magang', 1);
        $this->assertDatabaseHas('peserta_magang', [
            'email' => 'peserta@example.test',
            'nama' => 'Pendaftar Bersamaan',
        ]);
    }

    public function test_registration_form_advertises_digit_and_length_constraints(): void
    {
        $this->withoutVite()
            ->get(route('register'))
            ->assertOk()
            ->assertSee('Masukkan 16 digit NIK')
            ->assertSee('minlength="16" maxlength="16"', false)
            ->assertSee('pattern="[0-9]{16}"', false)
            ->assertSee('minlength="10" maxlength="13"', false)
            ->assertSee('pattern="[0-9]{10,13}"', false);
    }

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'nama' => 'Peserta Uji',
            'nik' => '0012345678901234',
            'no_telepon' => '081234567890',
            'email' => 'peserta@example.test',
            'password' => 'ValidPass1!',
            'password_confirmation' => 'ValidPass1!',
        ], $overrides);
    }
}
