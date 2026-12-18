<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * CRUD acara lari untuk admin. Route-nya `Route::resource` seperti materi: index, store, update, destroy
 * (form tambah dan ubah berupa dialog di halaman index, jadi create dan edit tidak punya halaman sendiri).
 */
class EventController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('events/Index', [
            'events' => Event::query()
                ->orderByDesc('event_date')
                ->get()
                ->map(fn (Event $event): array => [
                    'id' => $event->id,
                    'title' => $event->title,
                    'description' => $event->description,
                    'location' => $event->location,
                    'kategori_lari' => $event->kategori_lari,
                    'quota' => $event->quota,
                    'event_date_label' => $event->formattedDate(),
                    // Nilai untuk <input type="datetime-local">, dalam zona waktu aplikasi.
                    'event_date_input' => $event->event_date->format('Y-m-d\TH:i'),
                    'is_past' => $event->event_date->isPast(),
                ]),
            'kategori' => Event::KATEGORI,
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        Event::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Event berhasil ditambahkan.']);

        return back();
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        $event->update($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Event berhasil diperbarui.']);

        return back();
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Event berhasil dihapus.']);

        return back();
    }
}
