<?php

namespace App\Http\Controllers\Departemen;

use App\Http\Controllers\Controller;
use App\Http\Traits\DepartemenHelper;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    use DepartemenHelper;

    /**
     * Halaman daftar semua notifikasi.
     * Tidak otomatis tandai dibaca — user harus klik per-notifikasi atau pakai tombol "Baca Semua".
     */
    public function index()
    {
        $notifikasi = Notifikasi::where('id_pengguna', Auth::id())
            ->orderByDesc('dibuat_pada')
            ->paginate(20);

        return view('departemen.notifikasi.index', compact('notifikasi'));
    }

    /**
     * Tandai satu notifikasi sebagai dibaca, lalu redirect ke tautan_terkait jika ada.
     * Diakses via GET (dari link notifikasi) maupun POST.
     */
    public function buka(string $id)
    {
        $notif = Notifikasi::where('id_notifikasi', $id)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        $notif->update(['sudah_dibaca' => true]);

        if ($notif->tautan_terkait) {
            return redirect($notif->tautan_terkait);
        }

        return redirect()->route('departemen.notifikasi.index');
    }

    /**
     * Tandai satu notifikasi sebagai dibaca (POST, untuk form/AJAX).
     */
    public function tandaiBaca(string $id)
    {
        Notifikasi::where('id_notifikasi', $id)
            ->where('id_pengguna', Auth::id())
            ->update(['sudah_dibaca' => true]);

        return back();
    }

    /**
     * Tandai semua notifikasi user sebagai dibaca.
     */
    public function bacaSemua()
    {
        Notifikasi::where('id_pengguna', Auth::id())
            ->where('sudah_dibaca', false)
            ->update(['sudah_dibaca' => true]);

        return back()->with('sukses', 'Semua notifikasi ditandai sebagai dibaca.');
    }

    /**
     * API JSON — jumlah notifikasi belum dibaca.
     * Dipanggil oleh polling JS di layout untuk update badge tanpa refresh halaman.
     */
    public function jumlahBelumDibaca()
    {
        $jumlah = Notifikasi::where('id_pengguna', Auth::id())
            ->where('sudah_dibaca', false)
            ->count();

        return response()->json(['jumlah' => $jumlah]);
    }
}
