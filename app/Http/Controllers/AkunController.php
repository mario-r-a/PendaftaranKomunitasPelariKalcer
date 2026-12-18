<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Halaman tujuan setelah masuk. Admin langsung diarahkan ke dashboard; pengguna biasa
 * melihat ringkasan akunnya, bukan galat 403.
 */
class AkunController extends Controller
{
    public function show(Request $request): Response|RedirectResponse
    {
        if (Gate::allows('manage-registrations')) {
            return redirect()->route('dashboard');
        }

        $user = $request->user();

        $registration = $user === null ? null : Registration::query()
            ->where('email', $user->email)
            ->latest()
            ->first(['kategori_lari', 'level_pengalaman', 'created_at']);

        return Inertia::render('auth/Akun', [
            'registration' => $registration === null ? null : [
                'kategori_lari' => $registration->kategori_lari,
                'level_pengalaman' => $registration->level_pengalaman,
                'created_at' => $registration->created_at?->translatedFormat('j F Y'),
            ],
        ]);
    }
}
