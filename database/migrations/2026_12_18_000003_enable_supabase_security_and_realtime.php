<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Khusus Supabase (Postgres). Di SQLite, misalnya saat tes, migrasi ini tidak melakukan apa-apa.
 *
 * 1. Row-Level Security menyala di semua tabel schema public, jadi Data API Supabase tidak bisa membaca
 *    data pendaftar. Laravel terhubung sebagai owner role dan tidak terpengaruh.
 * 2. Hanya `registration_feed` yang boleh dibaca publik (policy SELECT), karena isinya tidak sensitif.
 * 3. `registration_feed` masuk ke publikasi `supabase_realtime`, sama dengan tombol "Enable Realtime"
 *    di Table Editor, sehingga perubahan bisa didengar lewat channel `postgres_changes`.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        foreach (Schema::getTables('public') as $table) {
            DB::statement(sprintf('ALTER TABLE "public"."%s" ENABLE ROW LEVEL SECURITY', $table['name']));
        }

        DB::statement('DROP POLICY IF EXISTS "Public can read registration feed" ON public.registration_feed');
        DB::statement(
            'CREATE POLICY "Public can read registration feed" ON public.registration_feed '
            .'FOR SELECT TO anon, authenticated USING (true)'
        );

        DB::unprepared(<<<'SQL'
            DO $$
            BEGIN
                IF EXISTS (SELECT 1 FROM pg_publication WHERE pubname = 'supabase_realtime')
                   AND NOT EXISTS (
                       SELECT 1 FROM pg_publication_tables
                       WHERE pubname = 'supabase_realtime' AND schemaname = 'public' AND tablename = 'registration_feed'
                   ) THEN
                    ALTER PUBLICATION supabase_realtime ADD TABLE public.registration_feed;
                END IF;
            END
            $$;
            SQL);
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::unprepared(<<<'SQL'
            DO $$
            BEGIN
                IF EXISTS (
                    SELECT 1 FROM pg_publication_tables
                    WHERE pubname = 'supabase_realtime' AND schemaname = 'public' AND tablename = 'registration_feed'
                ) THEN
                    ALTER PUBLICATION supabase_realtime DROP TABLE public.registration_feed;
                END IF;
            END
            $$;
            SQL);

        DB::statement('DROP POLICY IF EXISTS "Public can read registration feed" ON public.registration_feed');
    }
};
