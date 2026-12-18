import { usePage } from '@inertiajs/vue3';
import { createClient } from '@supabase/supabase-js';
import type { SupabaseClient } from '@supabase/supabase-js';
import { onBeforeUnmount, onMounted } from 'vue';

/** Beberapa perubahan beruntun cukup memuat ulang satu kali. */
const REFRESH_DELAY_MS = 400;

let client: SupabaseClient | null = null;

function supabaseClient(url: string, publishableKey: string): SupabaseClient {
    client ??= createClient(url, publishableKey, {
        auth: { persistSession: false },
        realtime: { params: { eventsPerSecond: 10 } },
    });

    return client;
}

/**
 * Supabase Realtime untuk dashboard: memanggil `onChange` setiap ada pendaftar baru atau yang dihapus.
 * Yang didengar adalah tabel `registration_feed` (aman untuk publik); data lengkap pendaftar tetap
 * diambil dari Laravel, bukan dari browser.
 */
export function useRegistrationFeed(onChange: () => void) {
    const page = usePage();
    let timer: ReturnType<typeof setTimeout> | undefined;
    let teardown: (() => void) | undefined;

    onMounted(() => {
        const supabase = page.props.supabase;

        if (!supabase) {
            return;
        }

        const realtime = supabaseClient(supabase.url, supabase.publishableKey);

        const channel = realtime
            .channel('dashboard-registration-feed')
            .on(
                'postgres_changes',
                { event: '*', schema: 'public', table: 'registration_feed' },
                (payload) => {
                    console.log('Realtime event:', payload.eventType, payload);
                    clearTimeout(timer);
                    timer = setTimeout(onChange, REFRESH_DELAY_MS);
                },
            )
            .subscribe((status) => {
                console.log('Supabase channel status:', status);
            });

        teardown = () => {
            void realtime.removeChannel(channel);
        };
    });

    onBeforeUnmount(() => {
        clearTimeout(timer);
        teardown?.();
    });
}
