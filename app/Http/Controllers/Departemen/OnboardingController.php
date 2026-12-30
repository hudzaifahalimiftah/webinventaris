<?php

namespace App\Http\Controllers\Departemen;

use App\Http\Controllers\Controller;
use App\Http\Traits\DepartemenHelper;
use App\Models\Departemen;
use App\Models\Entitas;
use App\Models\Gedung;
use App\Models\Lantai;
use App\Models\Ruangan;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    use DepartemenHelper;

    // ─────────────────────────────────────────────
    // LANGKAH 1 — Gedung
    // ─────────────────────────────────────────────

    public function gedung(): View|RedirectResponse
    {
        $dept = $this->getDepartemen();

        if (! $dept->perluSetupLokasi()) {
            return redirect()->route('departemen.dashboard');
        }

        $entitas      = Entitas::aktif()->orderBy('nama_entitas')->get();
        $gedungAda    = Gedung::with('entitas')->orderBy('nama_gedung')->get();

        return view('onboarding.gedung', compact('dept', 'entitas', 'gedungAda'));
    }

    /** Tambah gedung baru dari wizard, lalu lanjut ke langkah lantai. */
    public function simpanGedung(Request $request): RedirectResponse
    {
        $request->validate([
            'id_entitas'  => 'required|exists:entitas,id_entitas',
            'nama_gedung' => 'required|string|max:100',
        ]);

        $gedung = Gedung::create([
            'id_entitas'  => $request->id_entitas,
            'nama_gedung' => $request->nama_gedung,
        ]);

        AuditService::catat('tambah', 'gedung', $gedung->id_gedung);

        return redirect()->route('onboarding.lantai', $gedung->id_gedung);
    }

    /** Pilih gedung yang sudah ada, lanjut ke langkah lantai. */
    public function pilihGedung(Request $request): RedirectResponse
    {
        $request->validate([
            'id_gedung' => 'required|exists:gedung,id_gedung',
        ]);

        return redirect()->route('onboarding.lantai', $request->id_gedung);
    }

    // ─────────────────────────────────────────────
    // LANGKAH 2 — Lantai
    // ─────────────────────────────────────────────

    public function lantai(string $idGedung): View|RedirectResponse
    {
        $dept = $this->getDepartemen();

        if (! $dept->perluSetupLokasi()) {
            return redirect()->route('departemen.dashboard');
        }

        $gedung      = Gedung::with('lantai')->findOrFail($idGedung);
        $lantaiAda   = $gedung->lantai;

        return view('onboarding.lantai', compact('dept', 'gedung', 'lantaiAda'));
    }

    /** Tambah lantai baru, tetap di langkah lantai (bisa tambah lebih dari 1). */
    public function simpanLantai(Request $request, string $idGedung): RedirectResponse
    {
        $request->validate([
            'nama_lantai' => 'required|string|max:50',
            'urutan'      => 'required|integer|min:1',
        ]);

        $gedung = Gedung::findOrFail($idGedung);

        $lantai = Lantai::create([
            'id_gedung'   => $gedung->id_gedung,
            'nama_lantai' => $request->nama_lantai,
            'urutan'      => $request->urutan,
        ]);

        AuditService::catat('tambah', 'lantai', $lantai->id_lantai);

        return redirect()->route('onboarding.lantai', $idGedung)
            ->with('sukses', "Lantai \"{$request->nama_lantai}\" ditambahkan.");
    }

    /** Lanjut dari langkah lantai ke langkah ruangan (pilih lantai pertama). */
    public function lanjutKeRuangan(Request $request, string $idGedung): RedirectResponse
    {
        $request->validate([
            'id_lantai' => 'required|exists:lantai,id_lantai',
        ]);

        return redirect()->route('onboarding.ruangan', $request->id_lantai);
    }

    // ─────────────────────────────────────────────
    // LANGKAH 3 — Ruangan
    // ─────────────────────────────────────────────

    public function ruangan(string $idLantai): View|RedirectResponse
    {
        $dept = $this->getDepartemen();

        if (! $dept->perluSetupLokasi()) {
            return redirect()->route('departemen.dashboard');
        }

        $lantai      = Lantai::with(['gedung', 'ruangan.departemen'])->findOrFail($idLantai);
        $ruanganAda  = $lantai->ruangan->where('id_departemen', $dept->id_departemen);

        return view('onboarding.ruangan', compact('dept', 'lantai', 'ruanganAda'));
    }

    /** Tambah ruangan baru untuk departemen ini di lantai ini. */
    public function simpanRuangan(Request $request, string $idLantai): RedirectResponse
    {
        $dept = $this->getDepartemen();

        $request->validate([
            'nama_ruangan' => 'required|string|max:100',
        ]);

        $lantai  = Lantai::findOrFail($idLantai);

        $ruangan = Ruangan::create([
            'id_lantai'     => $lantai->id_lantai,
            'id_departemen' => $dept->id_departemen,
            'nama_ruangan'  => $request->nama_ruangan,
        ]);

        AuditService::catat('tambah', 'ruangan', $ruangan->id_ruangan);

        return redirect()->route('onboarding.ruangan', $idLantai)
            ->with('sukses', "Ruangan \"{$request->nama_ruangan}\" ditambahkan.");
    }

    /** Selesaikan wizard — tandai departemen sudah setup lokasi. */
    public function selesai(): RedirectResponse
    {
        $dept = $this->getDepartemen();
        $dept->update(['setup_lokasi_selesai' => true]);

        return redirect()->route('onboarding.halaman-selesai');
    }

    public function halamanSelesai(): View|RedirectResponse
    {
        $dept = $this->getDepartemen();

        return view('onboarding.selesai', compact('dept'));
    }

    // ─────────────────────────────────────────────
    // LEWATI — tandai selesai langsung tanpa isi data
    // ─────────────────────────────────────────────

    public function lewati(): RedirectResponse
    {
        $dept = $this->getDepartemen();
        $dept->update(['setup_lokasi_selesai' => true]);

        return redirect()->route('departemen.dashboard')
            ->with('info', 'Setup lokasi dilewati. Anda bisa mengatur lokasi kapan saja melalui menu Gedung & Ruangan.');
    }

    // ─────────────────────────────────────────────
    // Helper
    // ─────────────────────────────────────────────

    private function getDepartemen(): Departemen
    {
        return Departemen::findOrFail($this->getDepartemenId());
    }
}
