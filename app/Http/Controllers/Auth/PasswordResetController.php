<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetLinkMail;
use App\Models\PesertaMagang;
use App\Models\Petugas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Throwable;

class PasswordResetController extends Controller
{
    private const GENERIC_STATUS = 'Jika alamat email terdaftar, instruksi reset kata sandi akan dikirim. Periksa inbox atau folder spam.';

    private const INVALID_LINK = 'Tautan reset kata sandi tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.';

    public function create(Request $request)
    {
        $from = $request->query('from') === 'petugas' ? 'petugas' : 'peserta';

        return view('auth.forgot-password', [
            'from' => $from,
            'loginUrl' => route($this->loginRouteName($from)),
        ]);
    }

    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'from' => ['nullable', 'in:peserta,petugas'],
        ]);

        $email = $validated['email'];
        $from = $validated['from'] ?? 'peserta';
        $accountTypes = [];

        if (PesertaMagang::where('email', $email)->exists()) {
            $accountTypes[] = [
                'type' => 'peserta',
                'label' => 'Peserta Magang',
            ];
        }

        $petugas = Petugas::where('email', $email)->first();
        if ($petugas) {
            $accountTypes[] = [
                'type' => 'petugas',
                'label' => $petugas->role,
            ];
        }

        if ($accountTypes) {
            $expiresIn = (int) config('auth.passwords.users.expire', 60);
            $resetLinks = DB::transaction(function () use ($accountTypes, $email, $expiresIn) {
                $links = [];

                foreach ($accountTypes as $accountType) {
                    $account = $this->accountQuery($accountType['type'])
                        ->where('email', $email)
                        ->lockForUpdate()
                        ->first();

                    if (! $account) {
                        continue;
                    }

                    $token = Str::random(64);
                    $account->forceFill([
                        'reset_token' => $this->tokenHash(
                            $accountType['type'],
                            $account->getKey(),
                            $account->email,
                            $token
                        ),
                        'reset_token_expiry' => now()->addMinutes($expiresIn),
                    ])->save();

                    $links[] = [
                        'label' => $accountType['label'],
                        'name' => $account->nama,
                        'url' => route('password.reset', [
                            'accountType' => $accountType['type'],
                            'account' => $account->getKey(),
                            'token' => $token,
                        ]),
                    ];
                }

                return $links;
            });

            if ($resetLinks) {
                try {
                    Mail::mailer('smtp')
                        ->to($email)
                        ->send(new PasswordResetLinkMail(
                            $resetLinks,
                            $expiresIn
                        ));
                } catch (Throwable $exception) {
                    Log::error('Gagal mengirim email reset kata sandi.', [
                        'exception' => $exception,
                    ]);
                }
            }
        }

        return redirect()
            ->route('password.request', ['from' => $from])
            ->with('status', self::GENERIC_STATUS);
    }

    public function showResetForm(string $accountType, int $account, string $token)
    {
        $user = $this->accountQuery($accountType)
            ->whereKey($account)
            ->first();

        if (! $this->hasValidToken($user, $accountType, $token)) {
            return $this->invalidLinkRedirect($accountType);
        }

        return view('auth.reset-password', [
            'accountType' => $accountType,
            'account' => $user->getKey(),
            'accountEmail' => $user->email,
            'accountLabel' => $accountType === 'peserta'
                ? 'Peserta Magang'
                : $user->role,
            'token' => $token,
        ]);
    }

    public function reset(Request $request, string $accountType, int $account, string $token)
    {
        $validated = $request->validate([
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->rules([
                    'regex:/[A-Z]/',
                    'regex:/[a-z]/',
                    'regex:/[0-9]/',
                    'regex:/[\p{P}\p{S}]/u',
                ]),
            ],
        ]);

        $user = $this->accountQuery($accountType)
            ->whereKey($account)
            ->first();

        if (! $this->hasValidToken($user, $accountType, $token)) {
            return $this->invalidLinkRedirect($accountType);
        }

        $updated = $this->accountQuery($accountType)
            ->whereKey($account)
            ->where('email', $user->email)
            ->where('reset_token', $user->reset_token)
            ->where('reset_token_expiry', '>', now())
            ->update([
                'password' => Hash::make($validated['password']),
                'reset_token' => null,
                'reset_token_expiry' => null,
            ]);

        if (! $updated) {
            return $this->invalidLinkRedirect($accountType);
        }

        return redirect()
            ->route($this->loginRouteName($accountType))
            ->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk menggunakan kata sandi baru.');
    }

    private function accountQuery(string $accountType): Builder
    {
        return match ($accountType) {
            'peserta' => PesertaMagang::query(),
            'petugas' => Petugas::query(),
            default => abort(404),
        };
    }

    private function hasValidToken(?Model $user, string $accountType, string $token): bool
    {
        if (! $user || ! $user->reset_token || ! $user->reset_token_expiry?->isFuture()) {
            return false;
        }

        return hash_equals(
            $user->reset_token,
            $this->tokenHash($accountType, $user->getKey(), $user->email, $token)
        );
    }

    private function tokenHash(string $accountType, int|string $account, string $email, string $token): string
    {
        return hash('sha256', implode('|', [
            $accountType,
            $account,
            Str::lower($email),
            $token,
        ]));
    }

    private function invalidLinkRedirect(string $accountType)
    {
        return redirect()
            ->route('password.request', ['from' => $accountType])
            ->withErrors(['email' => self::INVALID_LINK]);
    }

    private function loginRouteName(string $accountType): string
    {
        return $accountType === 'petugas' ? 'petugas.login' : 'login';
    }
}
