<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravel\Fortify\Contracts\LogoutResponse as LogoutResponseContract;
use Laravel\Fortify\Fortify;
use Symfony\Component\HttpFoundation\Response;

/**
 * Landing "/" adalah halaman Blade biasa, bukan halaman Inertia. Kalau logout dari
 * dashboard (permintaan Inertia) cuma di-redirect, Inertia menampilkannya di dalam modal
 * sehingga URL tetap /dashboard. Karena itu, untuk permintaan Inertia kita minta kunjungan
 * halaman penuh (409 + X-Inertia-Location).
 */
class LogoutResponse implements LogoutResponseContract
{
    /**
     * @param  Request  $request
     */
    public function toResponse($request): Response
    {
        if ($request->wantsJson() && ! $request->header('X-Inertia')) {
            return new JsonResponse('', 204);
        }

        $target = Fortify::redirects('logout', '/');

        if ($request->header('X-Inertia')) {
            return Inertia::location(url($target));
        }

        return redirect($target);
    }
}
