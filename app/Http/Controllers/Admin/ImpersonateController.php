<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ImpersonateController extends Controller
{
    /** Admin Support masuk ke tampilan departemen tertentu */
    public function start(string $idDepartemen)
    {
        $departemen = Departemen::with('entitas')->findOrFail($idDepartemen);

        // Simpan ID departemen di session
        session(['impersonate_dept_id' => $departemen->id_departemen]);

        return redirect()->route('departemen.dashboard')
            ->with('sukses', 'Anda sekarang melihat tampilan: ' . $departemen->nama_departemen);
    }

    /** Keluar dari mode impersonate */
    public function stop()
    {
        session()->forget('impersonate_dept_id');

        return redirect()->route('admin.dashboard')
            ->with('sukses', 'Kembali ke tampilan Admin Support.');
    }
}
