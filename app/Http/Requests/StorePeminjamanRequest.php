<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StorePeminjamanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'id_aset'                 => 'required|uuid|exists:aset,id_aset',
            'tanggal_pinjam'          => 'required|date|after_or_equal:today',
            'tanggal_rencana_kembali' => 'required|date|after:tanggal_pinjam',
            'catatan'                 => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'id_aset.required'                    => 'Aset yang akan dipinjam wajib dipilih.',
            'id_aset.exists'                      => 'Aset tidak ditemukan.',
            'tanggal_pinjam.required'             => 'Tanggal pinjam wajib diisi.',
            'tanggal_pinjam.after_or_equal'       => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'tanggal_rencana_kembali.required'    => 'Tanggal rencana kembali wajib diisi.',
            'tanggal_rencana_kembali.after'       => 'Tanggal rencana kembali harus setelah tanggal pinjam.',
        ];
    }
}
