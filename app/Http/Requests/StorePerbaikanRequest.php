<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorePerbaikanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'id_aset'             => 'required|uuid|exists:aset,id_aset',
            'deskripsi_kerusakan' => 'required|string|min:10',
            'estimasi_biaya'      => 'nullable|numeric|min:0',
            'foto.*'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ];
    }

    public function messages(): array
    {
        return [
            'id_aset.required'             => 'Aset wajib dipilih.',
            'id_aset.exists'               => 'Aset tidak ditemukan.',
            'deskripsi_kerusakan.required' => 'Deskripsi kerusakan wajib diisi.',
            'deskripsi_kerusakan.min'      => 'Deskripsi kerusakan minimal 10 karakter.',
            'foto.*.image'                 => 'File foto harus berupa gambar.',
            'foto.*.max'                   => 'Ukuran setiap foto maksimal 3MB.',
        ];
    }
}
