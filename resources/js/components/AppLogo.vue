<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';

const name = usePage().props.name;
</script>

<template>
    <img src="/logo.svg" alt="" class="size-8" />
    <div class="ml-1 grid flex-1 text-left text-sm">
        <span class="truncate leading-tight font-semibold tracking-tight">{{
            name
        }}</span>
        <span class="truncate text-xs text-muted-foreground">Panel admin</span>
    </div>
</template>
