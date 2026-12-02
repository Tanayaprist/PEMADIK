<?php

namespace Tests\Feature\Auth;

use App\Mail\PasswordResetLinkMail;
use App\Models\PesertaMagang;
use App\Models\Petugas;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('peserta_magang');
        Schema::dropIfExists('petugas');

        Schema::create('peserta_magang', function (Blueprint $table) {
            $table->increments('id_peserta');
            $table->string('nama');
            $table->string('nik')->unique();
            $table->string('no_telepon');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('reset_token')->nullable();
            $table->dateTime('reset_token_expiry')->nullable();
            $table->string('status_akun')->default('Aktif');
            $table->dateTime('created_at');
        });

        Schema::create('petugas', function (Blueprint $table) {
            $table->increments('id_petugas');
            $table->string('role');
            $table->string('unit_kerja');
            $table->string('nama');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('reset_token')->nullable();
            $table->dateTime('reset_token_expiry')->nullable();
            $table->string('status_akun')->default('Aktif');
        });
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('peserta_magang');
        Schema::dropIfExists('petugas');

        parent::tearDown();
    }

    public function test_duplicate_email_links_reset_only_the_selected_account(): void
    {
        $this->withoutVite();
        Mail::fake();

        $email = 'shared@example.test';
        $peserta = $this->createPeserta($email);
        $petugas = $this->createPetugas($email, 'Admin Pusat');

        $this->post(route('password.email'), [
            'email' => $email,
            'from' => 'peserta',
        ])->assertRedirect(route('password.request', ['from' => 'peserta']))
            ->assertSessionHas('status', 'Jika alamat email terdaftar, instruksi reset kata sandi akan dikirim. Periksa inbox atau folder spam.');

        $sentMail = null;
        Mail::assertSent(PasswordResetLinkMail::class, function ($mail) use (&$sentMail, $email) {
            $sentMail = $mail;

            return $mail->hasTo($email);
        });

        $this->assertCount(2, $sentMail->resetLinks);
        $this->assertStringContainsString('Reset Kata Sandi', $sentMail->render());
        $this->assertStringContainsString('60 menit', $sentMail->render());

        $links = collect($sentMail->resetLinks)->keyBy(function (array $link) {
            return str_contains($link['url'], '/reset-password/peserta/')
                ? 'peserta'
                : 'petugas';
        });

        $participantLink = $links['peserta'];
        $participantRoute = $this->resetRouteParameters($participantLink['url']);
        $this->assertNotSame($participantRoute['token'], $peserta->fresh()->reset_token);
        $this->assertNotSame($links['petugas']['url'], $participantLink['url']);

        $this->get(parse_url($participantLink['url'], PHP_URL_PATH))
            ->assertOk()
            ->assertSee($email)
            ->assertSee('Atur Ulang Kata Sandi');

        foreach (['lowercase1!', 'UPPERCASE1!', 'UpperLower!!', 'UpperLower1'] as $index => $invalidPassword) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.'.($index + 1)])
                ->post(route('password.update', $participantRoute), [
                    'password' => $invalidPassword,
                    'password_confirmation' => $invalidPassword,
                ])->assertSessionHasErrors('password');
        }

        $mismatchedConfirmation = $this->from(route('password.reset', $participantRoute))
            ->post(route('password.update', $participantRoute), [
                'password' => 'PesertaBaru1!',
                'password_confirmation' => 'TidakSama1!',
            ]);
        $mismatchedConfirmation->assertSessionHasErrors('password');

        $this->post(route('password.update', $participantRoute), [
            'password' => 'PesertaBaru1!',
            'password_confirmation' => 'PesertaBaru1!',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('PesertaBaru1!', $peserta->fresh()->password));
        $this->assertNotNull($petugas->fresh()->reset_token);

        $this->post(route('password.update', $participantRoute), [
            'password' => 'PesertaBaru2!',
            'password_confirmation' => 'PesertaBaru2!',
        ])->assertRedirect(route('password.request', ['from' => 'peserta']))
            ->assertSessionHasErrors('email');

        $this->post(route('login.process'), [
            'email' => $email,
            'password' => 'OldPassword1!',
        ])->assertSessionHasErrors('email');

        $this->post(route('login.process'), [
            'email' => $email,
            'password' => 'PesertaBaru1!',
        ])->assertRedirect(route('peserta.dashboard'));

        $petugasLink = $links['petugas'];
        $petugasRoute = $this->resetRouteParameters($petugasLink['url']);

        $this->post(route('password.update', $petugasRoute), [
            'password' => 'PetugasBaru1!',
            'password_confirmation' => 'PetugasBaru1!',
        ])->assertRedirect(route('petugas.login'));

        $this->assertTrue(Hash::check('PetugasBaru1!', $petugas->fresh()->password));
        $this->assertNull($petugas->fresh()->reset_token);
        $this->assertTrue(Hash::check('PesertaBaru1!', $peserta->fresh()->password));
    }

    #[DataProvider('petugasRoles')]
    public function test_each_petugas_role_can_reset_and_login_with_the_new_password(
        string $role,
        string $dashboardRoute
    ): void {
        $this->withoutVite();
        Mail::fake();

        $email = 'petugas-'.crc32($role).'@example.test';
        $petugas = $this->createPetugas($email, $role);

        $this->post(route('password.email'), [
            'email' => $email,
            'from' => 'petugas',
        ])->assertRedirect(route('password.request', ['from' => 'petugas']));

        $sentMail = null;
        Mail::assertSent(PasswordResetLinkMail::class, function ($mail) use (&$sentMail, $email) {
            $sentMail = $mail;

            return $mail->hasTo($email);
        });

        $resetRoute = $this->resetRouteParameters($sentMail->resetLinks[0]['url']);

        $this->post(route('password.update', $resetRoute), [
            'password' => 'NewPetugas1!',
            'password_confirmation' => 'NewPetugas1!',
        ])->assertRedirect(route('petugas.login'));

        $this->assertTrue(Hash::check('NewPetugas1!', $petugas->fresh()->password));
        $this->assertNull($petugas->fresh()->reset_token);

        $this->post(route('petugas.login.process'), [
            'email' => $email,
            'password' => 'OldPassword1!',
        ])->assertSessionHasErrors('email');

        $this->post(route('petugas.login.process'), [
            'email' => $email,
            'password' => 'NewPetugas1!',
        ])->assertRedirect(route($dashboardRoute));
    }

    public static function petugasRoles(): array
    {
        return [
            'Admin Pusat' => ['Admin Pusat', 'admin-pusat.dashboard'],
            'Admin UPT TIKP' => ['Admin UPT TIKP', 'admin-upt.dashboard'],
            'Kepala Dinas' => ['Kepala Dinas', 'kepala-dinas.dashboard'],
        ];
    }

    public function test_nonexistent_email_gets_the_same_generic_response_without_sending_email(): void
    {
        Mail::fake();

        $this->post(route('password.email'), [
            'email' => 'unknown@example.test',
        ])->assertRedirect(route('password.request', ['from' => 'peserta']))
            ->assertSessionHas('status', 'Jika alamat email terdaftar, instruksi reset kata sandi akan dikirim. Periksa inbox atau folder spam.');

        Mail::assertNothingSent();
    }

    public function test_forgot_password_is_available_from_both_login_pages(): void
    {
        $this->withoutVite();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Lupa kata sandi?')
            ->assertSee(route('password.request', ['from' => 'peserta']), false);

        $this->get(route('petugas.login'))
            ->assertOk()
            ->assertSee('Lupa kata sandi?')
            ->assertSee(route('password.request', ['from' => 'petugas']), false);

        $this->get(route('password.request', ['from' => 'peserta']))
            ->assertOk()
            ->assertSee('Lupa Kata Sandi?')
            ->assertSee('Kembali ke Login');

        $this->get(route('password.request', ['from' => 'petugas']))
            ->assertOk()
            ->assertSee(route('petugas.login'), false);
    }

    public function test_expired_reset_link_cannot_be_used(): void
    {
        $this->withoutVite();
        Mail::fake();

        $email = 'expired@example.test';
        $peserta = $this->createPeserta($email);

        $this->post(route('password.email'), ['email' => $email]);

        $sentMail = null;
        Mail::assertSent(PasswordResetLinkMail::class, function ($mail) use (&$sentMail) {
            $sentMail = $mail;

            return true;
        });

        $resetRoute = $this->resetRouteParameters($sentMail->resetLinks[0]['url']);
        $peserta->forceFill(['reset_token_expiry' => now()->subMinute()])->save();

        $this->get(parse_url($sentMail->resetLinks[0]['url'], PHP_URL_PATH))
            ->assertRedirect(route('password.request', ['from' => 'peserta']))
            ->assertSessionHasErrors('email');

        $this->post(route('password.update', $resetRoute), [
            'password' => 'NewPassword1!',
            'password_confirmation' => 'NewPassword1!',
        ])->assertRedirect(route('password.request', ['from' => 'peserta']))
            ->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('OldPassword1!', $peserta->fresh()->password));
    }

    private function createPeserta(string $email): PesertaMagang
    {
        return PesertaMagang::create([
            'nama' => 'Peserta Contoh',
            'nik' => (string) random_int(1000000000000000, 9999999999999999),
            'no_telepon' => '081234567890',
            'email' => $email,
            'password' => 'OldPassword1!',
            'status_akun' => 'Aktif',
            'created_at' => now(),
        ]);
    }

    private function createPetugas(string $email, string $role): Petugas
    {
        return Petugas::create([
            'role' => $role,
            'unit_kerja' => 'Dinas Pendidikan',
            'nama' => 'Petugas Contoh',
            'email' => $email,
            'password' => 'OldPassword1!',
            'status_akun' => 'Aktif',
        ]);
    }

    private function resetRouteParameters(string $url): array
    {
        preg_match(
            '~/reset-password/(peserta|petugas)/(\d+)/([^/?]+)~',
            $url,
            $matches
        );

        $this->assertCount(4, $matches);

        return [
            'accountType' => $matches[1],
            'account' => (int) $matches[2],
            'token' => $matches[3],
        ];
    }
}
