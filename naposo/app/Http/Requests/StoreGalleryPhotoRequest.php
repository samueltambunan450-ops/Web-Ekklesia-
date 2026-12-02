<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGalleryPhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'taken_at' => 'required|date',
            'activity_id' => 'nullable|exists:activities,id',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:3072', // 3MB max
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul foto wajib diisi.',
            'title.max' => 'Judul foto maksimal 255 karakter.',
            'taken_at.required' => 'Tanggal foto wajib diisi.',
            'taken_at.date' => 'Format tanggal tidak valid.',
            'activity_id.exists' => 'Kegiatan yang dipilih tidak ditemukan.',
            'image.required' => 'File foto wajib diupload.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus: jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran foto maksimal 3 MB.',
        ];
    }
}
