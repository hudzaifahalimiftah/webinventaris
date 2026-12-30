<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreAsetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'nama_aset'          => 'required|string|max:150',
            'id_kategori'        => 'required|uuid|exists:kategori_aset,id_kategori',
            'id_ruangan'         => 'nullable|uuid|exists:ruangan,id_ruangan',
            'merk'               => 'nullable|string|max:100',
            'nomor_seri'         => 'nullable|string|max:100',
            'tanggal_perolehan'  => 'nullable|date',
            'harga_perolehan'    => 'nullable|numeric|min:0',
            'id_sumber_aset'     => 'nullable|uuid|exists:sumber_aset,id_sumber_aset',
            'masa_manfaat_tahun' => 'nullable|integer|min:1|max:50',
            'nilai_residu'       => 'nullable|numeric|min:0',
            'kondisi'            => 'required|in:baik,rusak_ringan,rusak_berat',
            'keterangan'         => 'nullable|string',
            'jumlah_unit'        => 'integer|min:1|max:100',
            'foto.*'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ];
    }

    public function messages(): array
    {
        return [
            'nama_aset.required'   => 'Nama aset wajib diisi.',
            'id_kategori.required' => 'Kategori aset wajib dipilih.',
            'kondisi.required'     => 'Kondisi aset wajib dipilih.',
            'kondisi.in'           => 'Kondisi tidak valid.',
            'foto.*.image'         => 'File foto harus berupa gambar.',
            'foto.*.max'           => 'Ukuran setiap foto maksimal 3MB.',
        ];
    }
}
