import { createClient } from '@supabase/supabase-js';

/**
 * Supabase Realtime untuk landing page, lewat channel `postgres_changes`:
 *  - `registration_feed`: pendaftar baru menaikkan counter dan memunculkan toast, pendaftar yang
 *    dihapus menurunkan counter. Tabel itu hanya berisi nama depan dan kategori, tanpa email atau telepon.
 *  - `events`: setiap tambah, ubah, atau hapus event membuat daftar "Event mendatang" dimuat ulang
 *    dari server (potongan HTML), jadi urutan dan filter "belum lewat" tetap diputuskan Laravel.
 */
const config = document.getElementById('realtime-config');
const counter = document.getElementById('member-count');
const toasts = document.getElementById('join-toasts');
const eventsBox = document.getElementById('upcoming-events');

type FeedRow = { display_name?: string; kategori_lari?: string };

const url = config?.dataset.url;
const key = config?.dataset.key;
const eventsUrl = config?.dataset.eventsUrl;

if (url && key) {
    const supabase = createClient(url, key, {
        auth: { persistSession: false },
        realtime: { params: { eventsPerSecond: 10 } },
    });

    const setCount = (delta: number) => {
        if (!counter) {
            return;
        }

        counter.textContent = String(
            Math.max(0, Number(counter.textContent ?? 0) + delta),
        );
    };

    const showToast = (row: FeedRow) => {
        if (!toasts) {
            return;
        }

        const toast = document.createElement('div');
        toast.className =
            'pointer-events-auto rounded-2xl bg-white px-4 py-3 text-sm font-semibold text-[#34200F] shadow-xl ring-1 ring-[#34200F]/10';
        toast.textContent = `${row.display_name ?? 'Seorang pelari'} baru saja bergabung (${row.kategori_lari ?? '-'})`;
        toasts.appendChild(toast);
        setTimeout(() => toast.remove(), 5000);
    };

    let reloadTimer: ReturnType<typeof setTimeout> | undefined;

    const reloadEvents = () => {
        if (!eventsBox || !eventsUrl) {
            return;
        }

        clearTimeout(reloadTimer);
        reloadTimer = setTimeout(async () => {
            try {
                const response = await fetch(eventsUrl, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });

                if (response.ok) {
                    eventsBox.innerHTML = await response.text();
                }
            } catch (error) {
                console.error('Gagal memuat ulang event:', error);
            }
        }, 300);
    };

    supabase
        .channel('realtime-landing')
        .on(
            'postgres_changes',
            { event: '*', schema: 'public', table: 'registration_feed' },
            (payload) => {
                console.log('Realtime registration_feed:', payload.eventType);

                if (payload.eventType === 'INSERT') {
                    setCount(1);
                    showToast(payload.new as FeedRow);
                } else if (payload.eventType === 'DELETE') {
                    setCount(-1);
                }
            },
        )
        .on(
            'postgres_changes',
            { event: '*', schema: 'public', table: 'events' },
            (payload) => {
                console.log('Realtime events:', payload.eventType);
                reloadEvents();
            },
        )
        .subscribe((status) => {
            console.log('Supabase channel status:', status);
        });
}
