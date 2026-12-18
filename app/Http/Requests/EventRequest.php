<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    /** Hanya admin yang sampai ke sini (middleware `can:manage-registrations` di route). */
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:160'],
            'kategori_lari' => ['required', Rule::in(Event::KATEGORI)],
            'quota' => ['required', 'integer', 'min:1', 'max:100000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul acara wajib diisi.',
            'event_date.required' => 'Tanggal dan jam acara wajib diisi.',
            'event_date.date' => 'Format tanggal tidak valid.',
            'location.required' => 'Lokasi wajib diisi.',
            'kategori_lari.required' => 'Pilih kategori lari.',
            'kategori_lari.in' => 'Kategori lari tidak valid.',
            'quota.required' => 'Kuota wajib diisi.',
            'quota.integer' => 'Kuota harus berupa angka.',
            'quota.min' => 'Kuota minimal 1.',
        ];
    }
}
