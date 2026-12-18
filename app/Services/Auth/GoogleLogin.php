<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Str;

/**
 * Mengubah akun Google menjadi pengguna aplikasi. Hanya akun Google dengan email terverifikasi yang diterima,
 * jadi mencocokkan pengguna lama lewat email aman dilakukan. Pengguna baru selalu pengguna biasa: hak admin
 * hanya datang dari daftar ADMIN_EMAILS (lihat config/kalcer.php).
 */
class GoogleLogin
{
    /**
     * @throws GoogleLoginRejected
     */
    public function resolve(GoogleProfile $google): User
    {
        $email = $google->email;

        if (blank($email) || ! $google->emailVerified || $google->googleId === '') {
            throw new GoogleLoginRejected('Email akun Google-mu belum terverifikasi.');
        }

        $email = strtolower($email);

        return User::where('google_id', $google->googleId)->first()
            ?? $this->claimByEmail($google, $email)
            ?? $this->register($google, $email);
    }

    /**
     * Menghubungkan akun Google ke pengguna yang sudah memakai email ini, kecuali pengguna itu sudah
     * terhubung ke akun Google lain.
     */
    private function claimByEmail(GoogleProfile $google, string $email): ?User
    {
        $user = User::where('email', $email)->first();

        if ($user === null) {
            return null;
        }

        if ($user->google_id !== null) {
            throw new GoogleLoginRejected('Email ini sudah terhubung ke akun Google lain.');
        }

        $user->forceFill([
            'google_id' => $google->googleId,
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        return $user;
    }

    private function register(GoogleProfile $google, string $email): User
    {
        $user = new User;
        $user->forceFill([
            'name' => $google->name ?: $email,
            'email' => $email,
            'password' => Str::random(40),
            'google_id' => $google->googleId,
            'email_verified_at' => now(),
        ])->save();

        return $user;
    }
}
