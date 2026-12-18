<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { CalendarDays, Pencil, Plus, Trash2 } from '@lucide/vue';
import { ref } from 'vue';
import {
    destroy,
    index,
    store,
    update,
} from '@/actions/App/Http/Controllers/EventController';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type EventItem = {
    id: number;
    title: string;
    description: string | null;
    location: string;
    kategori_lari: string;
    quota: number;
    event_date_label: string;
    event_date_input: string;
    is_past: boolean;
};

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Event', href: index() }],
    },
});

const props = defineProps<{
    events: EventItem[];
    kategori: string[];
}>();

const fieldClass =
    'border-input bg-transparent focus-visible:border-ring focus-visible:ring-ring/50 w-full rounded-md border px-3 py-2 text-sm shadow-xs outline-none focus-visible:ring-[3px]';

const open = ref(false);
const editing = ref<EventItem | null>(null);

const form = useForm({
    title: '',
    description: '',
    event_date: '',
    location: '',
    kategori_lari: props.kategori[0] ?? '',
    quota: 100 as number | string,
});

function openCreate() {
    editing.value = null;
    form.reset();
    form.clearErrors();
    open.value = true;
}

function openEdit(event: EventItem) {
    editing.value = event;
    form.clearErrors();
    form.title = event.title;
    form.description = event.description ?? '';
    form.event_date = event.event_date_input;
    form.location = event.location;
    form.kategori_lari = event.kategori_lari;
    form.quota = event.quota;
    open.value = true;
}

function submit() {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            open.value = false;
        },
    };

    if (editing.value) {
        form.put(update(editing.value.id).url, options);
    } else {
        form.post(store().url, options);
    }
}

function remove(event: EventItem) {
    if (confirm(`Hapus event "${event.title}"?`)) {
        router.delete(destroy(event.id).url, { preserveScroll: true });
    }
}
</script>

<template>
    <Head title="Event" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Event</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Event yang belum lewat tampil di landing page dan berubah
                    langsung saat kamu menyimpan.
                </p>
            </div>
            <Button @click="openCreate"><Plus /> Tambah event</Button>
        </div>

        <div class="overflow-hidden rounded-xl border bg-card shadow-xs">
            <div v-if="events.length === 0" class="px-5 py-16 text-center">
                <CalendarDays class="mx-auto size-8 text-muted-foreground/60" />
                <p class="mt-3 font-medium">Belum ada event</p>
                <p class="mb-4 text-sm text-muted-foreground">
                    Tambahkan event pertama agar tampil di landing page.
                </p>
                <Button variant="outline" @click="openCreate">
                    <Plus /> Tambah event
                </Button>
            </div>

            <div v-else class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-muted/60 text-muted-foreground">
                        <tr>
                            <th class="px-5 py-3 font-medium">Event</th>
                            <th class="px-5 py-3 font-medium">Jadwal</th>
                            <th class="px-5 py-3 font-medium">Kategori</th>
                            <th class="px-5 py-3 font-medium">Kuota</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 text-right font-medium">
                                <span class="sr-only">Aksi</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <tr
                            v-for="event in events"
                            :key="event.id"
                            class="transition-colors hover:bg-muted/40"
                        >
                            <td class="px-5 py-3.5">
                                <div class="font-medium">{{ event.title }}</div>
                                <div class="text-muted-foreground">
                                    {{ event.location }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                {{ event.event_date_label }}
                            </td>
                            <td class="px-5 py-3.5">
                                <Badge variant="secondary">
                                    {{ event.kategori_lari }}
                                </Badge>
                            </td>
                            <td class="px-5 py-3.5 tabular-nums">
                                {{ event.quota }}
                            </td>
                            <td class="px-5 py-3.5">
                                <Badge
                                    :variant="
                                        event.is_past ? 'outline' : 'default'
                                    "
                                >
                                    {{
                                        event.is_past ? 'Selesai' : 'Mendatang'
                                    }}
                                </Badge>
                            </td>
                            <td
                                class="px-5 py-3.5 text-right whitespace-nowrap"
                            >
                                <Button
                                    variant="ghost"
                                    size="sm"
                                    @click="openEdit(event)"
                                >
                                    <Pencil /> Ubah
                                </Button>
                                <Button
                                    variant="ghost"
                                    size="sm"
                                    class="text-destructive hover:bg-destructive/10 hover:text-destructive"
                                    @click="remove(event)"
                                >
                                    <Trash2 /> Hapus
                                </Button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <Dialog v-model:open="open">
            <DialogContent class="sm:max-w-lg">
                <DialogHeader>
                    <DialogTitle>
                        {{ editing ? 'Ubah event' : 'Tambah event' }}
                    </DialogTitle>
                    <DialogDescription>
                        Data event bersifat publik dan tampil di landing page.
                    </DialogDescription>
                </DialogHeader>

                <form class="space-y-4" @submit.prevent="submit">
                    <div class="grid gap-2">
                        <Label for="title">Judul</Label>
                        <Input
                            id="title"
                            v-model="form.title"
                            placeholder="cth: Fun Run Akhir Tahun"
                            required
                        />
                        <InputError :message="form.errors.title" />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="grid gap-2">
                            <Label for="event_date">Tanggal dan jam</Label>
                            <Input
                                id="event_date"
                                v-model="form.event_date"
                                type="datetime-local"
                                required
                            />
                            <InputError :message="form.errors.event_date" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="kategori_lari">Kategori</Label>
                            <select
                                id="kategori_lari"
                                v-model="form.kategori_lari"
                                :class="fieldClass"
                            >
                                <option
                                    v-for="item in kategori"
                                    :key="item"
                                    :value="item"
                                >
                                    {{ item }}
                                </option>
                            </select>
                            <InputError :message="form.errors.kategori_lari" />
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-[1fr_8rem]">
                        <div class="grid gap-2">
                            <Label for="location">Lokasi</Label>
                            <Input
                                id="location"
                                v-model="form.location"
                                placeholder="cth: Taman Bungkul, Surabaya"
                                required
                            />
                            <InputError :message="form.errors.location" />
                        </div>
                        <div class="grid gap-2">
                            <Label for="quota">Kuota</Label>
                            <Input
                                id="quota"
                                v-model="form.quota"
                                type="number"
                                min="1"
                                required
                            />
                            <InputError :message="form.errors.quota" />
                        </div>
                    </div>

                    <div class="grid gap-2">
                        <Label for="description">Deskripsi (opsional)</Label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="3"
                            :class="fieldClass"
                        />
                        <InputError :message="form.errors.description" />
                    </div>

                    <DialogFooter>
                        <Button
                            type="button"
                            variant="outline"
                            @click="open = false"
                        >
                            Batal
                        </Button>
                        <Button type="submit" :disabled="form.processing">
                            {{ editing ? 'Simpan perubahan' : 'Tambah event' }}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    </div>
</template>
