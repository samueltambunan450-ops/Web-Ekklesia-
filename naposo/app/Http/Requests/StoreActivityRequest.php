<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    protected function prepareForValidation(): void
    {
        $requiresRegistration = $this->boolean('requires_registration');

        $this->merge([
            'requires_registration' => $requiresRegistration,
            'max_participants' => $requiresRegistration ? $this->input('max_participants') : null,
            'registration_deadline' => $requiresRegistration ? $this->input('registration_deadline') : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'time' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:50',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'is_featured' => 'nullable|boolean',
            'requires_registration' => 'required|boolean',
            'max_participants' => 'nullable|integer|min:1',
            'registration_deadline' => 'nullable|date',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Nama kegiatan wajib diisi.',
            'date.required' => 'Tanggal kegiatan wajib diisi.',
            'location.required' => 'Lokasi wajib diisi.',
            'poster.image' => 'File harus berupa gambar.',
            'poster.mimes' => 'Format poster harus: jpg, jpeg, png, atau webp.',
            'poster.max' => 'Ukuran poster maksimal 3 MB.',
        ];
    }
}
