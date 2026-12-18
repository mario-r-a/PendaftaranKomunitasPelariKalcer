<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';

defineOptions({
    layout: {
        title: 'Akunmu',
        description: 'Kamu berhasil masuk.',
    },
});

defineProps<{
    registration: {
        kategori_lari: string;
        level_pengalaman: string;
        created_at: string | null;
    } | null;
}>();

const page = usePage();
const user = computed(() => page.props.auth.user);

const keluar = () => router.post('/logout');
</script>

<template>
    <Head title="Akunmu" />

    <div class="space-y-6 text-center">
        <div class="rounded-lg border bg-card p-5 text-left">
            <p class="text-sm text-muted-foreground">Masuk sebagai</p>
            <p class="font-bold">{{ user.name }}</p>
            <p class="text-sm text-muted-foreground">{{ user.email }}</p>
        </div>

        <div
            v-if="registration"
            class="rounded-lg border bg-card p-5 text-left"
            data-test="registration-status"
        >
            <p class="text-sm text-muted-foreground">
                Pendaftaran lari dengan email ini
            </p>
            <p class="font-bold">
                {{ registration.kategori_lari }} ·
                {{ registration.level_pengalaman }}
            </p>
            <p class="text-sm text-muted-foreground">
                Terdaftar {{ registration.created_at }}
            </p>
        </div>
        <p v-else class="text-sm text-muted-foreground">
            Belum ada pendaftaran lari dengan email ini. Daftar lewat formulir
            di beranda.
        </p>

        <p class="text-xs text-muted-foreground">
            Dashboard pendaftar hanya untuk admin komunitas.
        </p>

        <div class="grid gap-2">
            <Button as-child>
                <a href="/">Ke beranda</a>
            </Button>
            <Button variant="outline" @click="keluar">Keluar</Button>
        </div>
    </div>
</template>
