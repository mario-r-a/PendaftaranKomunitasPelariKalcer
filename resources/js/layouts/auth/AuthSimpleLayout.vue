<script setup lang="ts">
import { ArrowLeft } from '@lucide/vue';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div
        class="relative flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10"
    >
        <!-- Landing adalah halaman Blade, jadi pakai <a> biasa (kunjungan halaman penuh), bukan <Link> Inertia -->
        <a
            :href="home().url"
            class="absolute top-6 left-6 inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-muted-foreground transition-colors hover:bg-accent hover:text-foreground md:top-8 md:left-10"
            data-test="back-to-home"
        >
            <ArrowLeft class="size-4" />
            Kembali ke beranda
        </a>

        <div class="w-full max-w-sm">
            <div class="flex flex-col gap-8">
                <div class="flex flex-col items-center gap-4">
                    <a
                        :href="home().url"
                        class="flex flex-col items-center gap-2 font-medium"
                    >
                        <span
                            class="flex items-center gap-2 text-xl font-bold tracking-tight"
                        >
                            <img src="/logo.svg" alt="" class="size-9" />
                            Pelari Kalcer
                        </span>
                        <span class="sr-only">{{ title }}</span>
                    </a>
                    <div class="space-y-2 text-center">
                        <h1 class="text-xl font-medium">{{ title }}</h1>
                        <p class="text-center text-sm text-muted-foreground">
                            {{ description }}
                        </p>
                    </div>
                </div>
                <slot />
            </div>
        </div>
    </div>
</template>
