<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Khusus Supabase (Postgres); di SQLite tidak melakukan apa-apa. Sama dengan yang dilakukan untuk
 * `registration_feed`: RLS menyala, `anon` dan `authenticated` boleh membaca (policy SELECT dan GRANT,
 * karena project dibuat tanpa grant otomatis), dan tabel masuk publikasi `supabase_realtime`.
 * Menulis tetap hanya lewat Laravel, jadi tidak ada policy atau grant untuk INSERT, UPDATE, DELETE.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('ALTER TABLE public.events ENABLE ROW LEVEL SECURITY');
        DB::statement('DROP POLICY IF EXISTS "Public can read events" ON public.events');
        DB::statement(
            'CREATE POLICY "Public can read events" ON public.events FOR SELECT TO anon, authenticated USING (true)'
        );
        DB::statement('GRANT SELECT ON public.events TO anon, authenticated');

        DB::unprepared(<<<'SQL'
            DO $$
            BEGIN
                IF EXISTS (SELECT 1 FROM pg_publication WHERE pubname = 'supabase_realtime')
                   AND NOT EXISTS (
                       SELECT 1 FROM pg_publication_tables
                       WHERE pubname = 'supabase_realtime' AND schemaname = 'public' AND tablename = 'events'
                   ) THEN
                    ALTER PUBLICATION supabase_realtime ADD TABLE public.events;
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
                    WHERE pubname = 'supabase_realtime' AND schemaname = 'public' AND tablename = 'events'
                ) THEN
                    ALTER PUBLICATION supabase_realtime DROP TABLE public.events;
                END IF;
            END
            $$;
            SQL);

        DB::statement('REVOKE SELECT ON public.events FROM anon, authenticated');
        DB::statement('DROP POLICY IF EXISTS "Public can read events" ON public.events');
    }
};
