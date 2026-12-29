<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class R_UpdateUmkm extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'umkm_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::exists('kategori', 'name')],
            'location' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'contact_info' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'umkm_name.required' => 'Nama UMKM wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'category.exists' => 'Kategori yang dipilih tidak tersedia.',
            'location.required' => 'Lokasi wajib diisi.',
            'description.required' => 'Deskripsi wajib diisi.',
            'contact_info.required' => 'Kontak wajib diisi.',
            'status.required' => 'Status billboard wajib dipilih.',
            'status.in' => 'Status billboard tidak valid.',
            'image.image' => 'File harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ];
    }
}
