<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\GoogleLogin;
use App\Services\Auth\GoogleLoginRejected;
use App\Services\Auth\GoogleProfile;
use App\Services\Auth\SupabaseAuth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;

/**
 * Login Google lewat Supabase Auth. Verifier PKCE disimpan di session, jadi hanya browser yang memulai
 * login yang bisa menyelesaikannya.
 */
class GoogleLoginController extends Controller
{
    private const VERIFIER_KEY = 'supabase_pkce_verifier';

    public function redirect(Request $request, SupabaseAuth $supabase): RedirectResponse
    {
        if (! config('services.supabase.url') || ! config('services.supabase.publishable_key')) {
            return $this->failed('Login Google belum dikonfigurasi.');
        }

        $verifier = Str::random(64);
        $request->session()->put(self::VERIFIER_KEY, $verifier);

        return redirect()->away($supabase->googleSignInUrl(route('google.callback'), $verifier));
    }

    public function callback(Request $request, SupabaseAuth $supabase, GoogleLogin $login): RedirectResponse
    {
        $verifier = $request->session()->pull(self::VERIFIER_KEY);

        if ($request->has('error')) {
            return $this->failed('Masuk dengan Google dibatalkan.');
        }

        if (! is_string($verifier) || ! $request->filled('code')) {
            return $this->failed('Sesi login sudah habis. Klik Masuk dengan Google sekali lagi.');
        }

        try {
            $profile = GoogleProfile::fromSupabaseUser($supabase->userForCode($request->string('code')->value(), $verifier));
            $user = $login->resolve($profile);
        } catch (GoogleLoginRejected $exception) {
            return $this->failed($exception->getMessage());
        } catch (Throwable $exception) {
            report($exception);

            return $this->failed('Gagal masuk dengan Google. Coba beberapa menit lagi.');
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();

        return redirect()->intended(route('akun'));
    }

    private function failed(string $message): RedirectResponse
    {
        return to_route('login')->withErrors(['google' => $message]);
    }
}
