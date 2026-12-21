<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBoardMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'sort_order' => 'required|integer|min:0',
            'period' => 'required|string|max:50',
            'unit' => 'nullable|string|max:255',
            'favorite_quote' => 'nullable|string|max:500',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'vision' => 'nullable|string|max:1000',
            'mission' => 'nullable|string|max:5000',
            'programs' => 'nullable|string|max:5000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama pengurus wajib diisi.',
            'position.required' => 'Jabatan wajib diisi.',
            'sort_order.required' => 'Urutan wajib diisi.',
            'period.required' => 'Periode wajib diisi.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus: jpg, jpeg, png, atau webp.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}
