<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Khusus Supabase (Postgres). Project dibuat dengan "Grant API access to new tables automatically" mati,
 * jadi role `anon` dan `authenticated` tidak otomatis boleh membaca tabel baru. Policy RLS saja tidak cukup:
 * hak SELECT harus diberikan eksplisit. Hanya `registration_feed` (tanpa data pribadi) yang dibuka;
 * `registrations` tetap tertutup untuk Data API dan Realtime.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('GRANT SELECT ON public.registration_feed TO anon, authenticated');
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('REVOKE SELECT ON public.registration_feed FROM anon, authenticated');
    }
};
