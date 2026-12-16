<?php

namespace App\Http\Controllers;

use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Kerusakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BasisPengetahuanController extends Controller
{
    private function pastikanPakar()
    {
        if (Auth::user()->role !== 'pakar') {
            abort(403, 'Akses ditolak. Hanya Pakar (Master Luthier) yang dapat mengubah instrumen survey dan basis pengetahuan.');
        }
    }

    public function index()
    {
        $aturan    = Aturan::with(['kerusakan', 'gejala'])->orderBy('kode_rule')->get();
        $kerusakan = Kerusakan::orderBy('kode')->get();
        $gejala    = Gejala::orderBy('kode')->get();

        return view('pakar.index', compact('aturan', 'kerusakan', 'gejala'));
    }

    // --- CRUD ATURAN (RULE-BASE & CF PAKAR) ---
    public function storeAturan(Request $request)
    {
        $this->pastikanPakar();

        $validated = $request->validate([
            'kode_rule'      => 'required|string|max:10|unique:aturan,kode_rule',
            'kode_kerusakan' => 'required|exists:kerusakan,kode',
            'kode_gejala'    => 'required|exists:gejala,kode',
            'cf_pakar'       => 'required|numeric|min:0.1|max:1.0',
        ]);

        Aturan::create($validated);

        return back()->with('success', 'Aturan baru (' . $validated['kode_rule'] . ') berhasil ditambahkan ke basis pengetahuan.');
    }

    public function updateAturan(Request $request, $id)
    {
        $this->pastikanPakar();

        $aturan = Aturan::findOrFail($id);

        $validated = $request->validate([
            'kode_kerusakan' => 'required|exists:kerusakan,kode',
            'kode_gejala'    => 'required|exists:gejala,kode',
            'cf_pakar'       => 'required|numeric|min:0.1|max:1.0',
        ]);

        $aturan->update($validated);

        return back()->with('success', 'Bobot & relasi aturan ' . $aturan->kode_rule . ' berhasil diperbarui.');
    }

    public function destroyAturan($id)
    {
        $this->pastikanPakar();

        $aturan = Aturan::findOrFail($id);
        $kode = $aturan->kode_rule;
        $aturan->delete();

        return back()->with('success', 'Aturan ' . $kode . ' berhasil dihapus.');
    }

    // --- TAMBAH GEJALA BARU ---
    public function storeGejala(Request $request)
    {
        $this->pastikanPakar();

        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:gejala,kode',
            'nama' => 'required|string',
        ]);

        Gejala::create($validated);

        return back()->with('success', 'Indikator gejala ' . $validated['kode'] . ' berhasil ditambahkan.');
    }

    // --- UPDATE SOP & KATEGORI KERUSAKAN ---
    public function updateKerusakan(Request $request, $kode)
    {
        $this->pastikanPakar();

        $kerusakan = Kerusakan::findOrFail($kode);

        $validated = $request->validate([
            'nama'          => 'required|string|max:255',
            'kategori'      => 'required|in:Perbaikan Mandiri,Retur Supplier',
            'sop_perbaikan' => 'required|string',
        ]);

        $kerusakan->update($validated);

        return back()->with('success', 'Data kerusakan & SOP ' . $kode . ' berhasil diperbarui.');
    }
}