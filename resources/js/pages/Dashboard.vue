<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { CalendarDays, Trash2, Trophy, Users, Zap } from '@lucide/vue';
import { computed } from 'vue';
import { destroy } from '@/actions/App/Http/Controllers/DashboardController';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useRegistrationFeed } from '@/composables/useRegistrationFeed';
import { dashboard } from '@/routes';

type Registration = {
    id: number;
    name: string;
    email: string;
    phone: string;
    kategori_lari: string;
    level_pengalaman: string;
    created_at: string;
};

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Dashboard', href: dashboard() }],
    },
});

const props = defineProps<{
    total: number;
    stats: {
        today: number;
        upcoming_events: number;
        by_kategori: Record<string, number>;
    };
    registrations: Registration[];
}>();

// Supabase Realtime: halaman ini dimuat ulang sendiri saat ada pendaftar baru atau yang dihapus.
useRegistrationFeed(() => {
    router.reload({ only: ['total', 'stats', 'registrations'] });
});

const topKategori = computed(() => {
    const [first] = Object.entries(props.stats.by_kategori);

    return first ? `${first[0]} (${first[1]})` : '-';
});

const cards = computed(() => [
    { label: 'Total pelari', value: props.total, icon: Users },
    { label: 'Mendaftar hari ini', value: props.stats.today, icon: Zap },
    {
        label: 'Event mendatang',
        value: props.stats.upcoming_events,
        icon: CalendarDays,
    },
    { label: 'Kategori terpopuler', value: topKategori.value, icon: Trophy },
]);

function remove(registration: Registration) {
    if (confirm(`Hapus pendaftar ${registration.name}?`)) {
        router.delete(destroy(registration.id).url, { preserveScroll: true });
    }
}

function formatDate(value: string) {
    return new Date(value).toLocaleString('id-ID', {
        dateStyle: 'medium',
        timeStyle: 'short',
    });
}
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">
                Pendaftar komunitas
            </h1>
            <p
                class="mt-1 flex items-center gap-2 text-sm text-muted-foreground"
            >
                <span class="relative flex size-2">
                    <span
                        class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-75"
                    />
                    <span
                        class="relative inline-flex size-2 rounded-full bg-emerald-500"
                    />
                </span>
                Diperbarui otomatis lewat Supabase Realtime
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div
                v-for="card in cards"
                :key="card.label"
                class="rounded-xl border bg-card p-5 shadow-xs"
            >
                <div class="flex items-center justify-between">
                    <p class="text-sm text-muted-foreground">
                        {{ card.label }}
                    </p>
                    <span
                        class="flex size-8 items-center justify-center rounded-lg bg-primary/10 text-primary"
                    >
                        <component :is="card.icon" class="size-4" />
                    </span>
                </div>
                <p
                    class="mt-3 text-3xl font-semibold tracking-tight tabular-nums"
                >
                    {{ card.value }}
                </p>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border bg-card shadow-xs">
            <div class="border-b px-5 py-4">
                <h2 class="font-semibold">Pendaftar terbaru</h2>
                <p class="text-sm text-muted-foreground">
                    Menampilkan maksimal 100 pendaftar terakhir.
                </p>
            </div>

            <div
                v-if="registrations.length === 0"
                class="px-5 py-16 text-center"
            >
                <Users class="mx-auto size-8 text-muted-foreground/60" />
                <p class="mt-3 font-medium">Belum ada pendaftar</p>
                <p class="text-sm text-muted-foreground">
                    Pendaftar baru dari landing page akan muncul di sini secara
                    langsung.
                </p>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/60 text-muted-foreground">
                        <tr>
                            <th class="px-5 py-3 font-medium">Nama</th>
                            <th class="px-5 py-3 font-medium">Kontak</th>
                            <th class="px-5 py-3 font-medium">Kategori</th>
                            <th class="px-5 py-3 font-medium">Level</th>
                            <th class="px-5 py-3 font-medium">Mendaftar</th>
                            <th class="px-5 py-3 text-right font-medium">
                                <span class="sr-only">Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr
                            v-for="registration in registrations"
                            :key="registration.id"
                            class="transition-colors hover:bg-muted/40"
                        >
                            <td class="px-5 py-3.5 font-medium">
                                {{ registration.name }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div>{{ registration.email }}</div>
                                <div class="text-muted-foreground">
                                    {{ registration.phone }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <Badge variant="secondary">
                                    {{ registration.kategori_lari }}
                                </Badge>
                            </td>
                            <td class="px-5 py-3.5">
                                {{ registration.level_pengalaman }}
                            </td>
                            <td
                                class="px-5 py-3.5 whitespace-nowrap text-muted-foreground"
                            >
                                {{ formatDate(registration.created_at) }}
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <Button
                                    variant="ghost"
                                    size="sm"
                                    class="text-destructive hover:bg-destructive/10 hover:text-destructive"
                                    @click="remove(registration)"
                                >
                                    <Trash2 />
                                    Hapus
                                </Button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
