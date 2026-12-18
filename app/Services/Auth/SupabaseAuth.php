<?php

namespace App\Services\Auth;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

/**
 * Login Google lewat Supabase Auth dengan alur PKCE yang dijalankan di server. Browser dikirim ke Supabase,
 * lalu ke Google, lalu kembali dengan kode sekali pakai. Laravel menukar kode itu, bersama verifier yang
 * disimpan di session, dengan data pengguna dari Supabase.
 */
class SupabaseAuth
{
    /**
     * Alamat Supabase yang memulai login Google dan kembali ke `$returnTo` membawa kode.
     */
    public function googleSignInUrl(string $returnTo, string $verifier): string
    {
        return $this->url('/auth/v1/authorize?'.http_build_query([
            'provider' => 'google',
            'redirect_to' => $returnTo,
            'code_challenge' => $this->challengeFor($verifier),
            'code_challenge_method' => 's256',
        ]));
    }

    /**
     * @return array{email?: string|null, user_metadata?: array<string, mixed>}
     *
     * @throws RequestException
     */
    public function userForCode(string $code, string $verifier): array
    {
        $response = Http::withHeaders(['apikey' => config('services.supabase.publishable_key')])
            ->timeout(10)
            ->post($this->url('/auth/v1/token?grant_type=pkce'), [
                'auth_code' => $code,
                'code_verifier' => $verifier,
            ])
            ->throw();

        return $response->json('user') ?? [];
    }

    private function challengeFor(string $verifier): string
    {
        return rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');
    }

    private function url(string $path): string
    {
        return rtrim((string) config('services.supabase.url'), '/').$path;
    }
}
