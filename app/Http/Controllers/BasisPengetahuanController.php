<?php

namespace App\Http\Controllers;

use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Inspeksi;
use App\Models\Kerusakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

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

    // --- CRUD 1: INSTRUMEN PERTANYAAN SURVEY (GEJALA) ---
    public function storeGejala(Request $request)
    {
        $this->pastikanPakar();

        $request->merge([
            'kode' => strtoupper(trim($request->input('kode', ''))),
        ]);

        $validated = $request->validate([
            'kode' => 'required|string|max:10|unique:gejala,kode',
            'nama' => 'required|string',
        ]);

        Gejala::create($validated);
        return back()->with('success', 'Instrumen survey ' . $validated['kode'] . ' berhasil ditambahkan. Jangan lupa hubungkan ke aturan IF-THEN di Tab 2.');
    }

    public function updateGejala(Request $request, $kode)
    {
        $this->pastikanPakar();

        $gejala = Gejala::findOrFail($kode);
        $validated = $request->validate(['nama' => 'required|string']);
        $gejala->update($validated);

        return back()->with('success', 'Pertanyaan survey ' . $kode . ' berhasil diperbarui.');
    }

    public function destroyGejala($kode)
    {
        $this->pastikanPakar();

        $gejala = Gejala::findOrFail($kode);

        DB::transaction(function () use ($gejala, $kode) {
            Aturan::where('kode_gejala', $kode)->delete();
            $gejala->delete();
        });

        return back()->with('success', 'Instrumen survey ' . $kode . ' beserta aturan terkait berhasil dihapus.');
    }

    // --- CRUD 2: KATEGORI KERUSAKAN & SOP ---
    public function storeKerusakan(Request $request)
    {
        $this->pastikanPakar();

        $request->merge([
            'kode' => strtoupper(trim($request->input('kode', ''))),
        ]);

        $validated = $request->validate([
            'kode'          => 'required|string|max:10|unique:kerusakan,kode',
            'nama'          => 'required|string|max:255',
            'kategori'      => 'required|in:Perbaikan Mandiri,Retur Supplier',
            'sop_perbaikan' => 'required|string',
        ]);

        Kerusakan::create($validated);
        return back()->with('success', 'Kategori kerusakan ' . $validated['kode'] . ' berhasil ditambahkan. Hubungkan gejalanya pada Tab 2 (Aturan & Bobot Pakar).');
    }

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

    public function destroyKerusakan($kode)
    {
        $this->pastikanPakar();

        $kerusakan = Kerusakan::findOrFail($kode);

        if (Inspeksi::where('kode_kerusakan_utama', $kode)->exists()) {
            return back()->with(
                'error',
                'Kerusakan ' . $kode . ' tidak dapat dihapus karena sudah tercatat pada riwayat laporan inspeksi QC.'
            );
        }

        DB::transaction(function () use ($kerusakan, $kode) {
            Aturan::where('kode_kerusakan', $kode)->delete();
            $kerusakan->delete();
        });

        return back()->with('success', 'Kategori kerusakan ' . $kode . ' beserta aturan terkait berhasil dihapus.');
    }

    // --- CRUD 3: ATURAN LOGIKA (IF-THEN) & BOBOT CF ---
    public function storeAturan(Request $request)
    {
        $this->pastikanPakar();

        // Mode multi-baris IF untuk satu THEN Kerusakan
        if ($request->has('rules') && is_array($request->input('rules'))) {
            $normalized = collect($request->input('rules'))
                ->filter(fn ($row) => is_array($row))
                ->map(function ($row) {
                    $row['kode_rule'] = strtoupper(trim($row['kode_rule'] ?? ''));
                    return $row;
                })
                ->values()
                ->all();

            $request->merge(['rules' => $normalized]);

            $validated = $request->validate([
                'kode_kerusakan'      => 'required|exists:kerusakan,kode',
                'rules'               => 'required|array|min:1',
                'rules.*.kode_rule'   => 'required|string|max:10|distinct|unique:aturan,kode_rule',
                'rules.*.kode_gejala' => 'required|exists:gejala,kode|distinct',
                'rules.*.cf_pakar'    => 'required|numeric|min:0.1|max:1.0',
            ], [
                'rules.*.kode_rule.unique'     => 'Ada Kode Rule yang sudah digunakan pada aturan lain.',
                'rules.*.kode_rule.distinct'   => 'Ada Kode Rule yang kembar di formulir tambah aturan.',
                'rules.*.kode_gejala.distinct' => 'Ada gejala (IF) yang dipilih ganda untuk diagnosa THEN yang sama.',
            ]);

            foreach ($validated['rules'] as $row) {
                $duplikat = Aturan::where('kode_kerusakan', $validated['kode_kerusakan'])
                    ->where('kode_gejala', $row['kode_gejala'])
                    ->exists();

                if ($duplikat) {
                    return back()->withInput()->with(
                        'error',
                        "Aturan IF {$row['kode_gejala']} THEN {$validated['kode_kerusakan']} sudah ada. Silakan ubah langsung pada daftar aturan di bawah."
                    );
                }
            }

            DB::transaction(function () use ($validated) {
                foreach ($validated['rules'] as $row) {
                    Aturan::create([
                        'kode_rule'      => $row['kode_rule'],
                        'kode_kerusakan' => $validated['kode_kerusakan'],
                        'kode_gejala'    => $row['kode_gejala'],
                        'cf_pakar'       => $row['cf_pakar'],
                    ]);
                }
            });

            $jumlah = count($validated['rules']);
            return back()->with('success', "{$jumlah} aturan IF-THEN baru untuk {$validated['kode_kerusakan']} berhasil ditambahkan.");
        }

        // Fallback mode satu baris aturan
        $request->merge([
            'kode_rule' => strtoupper(trim($request->input('kode_rule', ''))),
        ]);

        $validated = $request->validate([
            'kode_rule'      => 'required|string|max:10|unique:aturan,kode_rule',
            'kode_kerusakan' => 'required|exists:kerusakan,kode',
            'kode_gejala'    => 'required|exists:gejala,kode',
            'cf_pakar'       => 'required|numeric|min:0.1|max:1.0',
        ]);

        if (Aturan::where('kode_kerusakan', $validated['kode_kerusakan'])->where('kode_gejala', $validated['kode_gejala'])->exists()) {
            return back()->withInput()->with(
                'error',
                "Aturan IF {$validated['kode_gejala']} THEN {$validated['kode_kerusakan']} sudah ada."
            );
        }

        Aturan::create($validated);
        return back()->with('success', 'Aturan ' . $validated['kode_rule'] . ' berhasil ditambahkan.');
    }

    public function updateAturan(Request $request, $id)
    {
        $this->pastikanPakar();

        $aturan = Aturan::findOrFail($id);

        $request->merge([
            'kode_rule' => strtoupper(trim($request->input('kode_rule', ''))),
        ]);

        $validated = $request->validate([
            'kode_rule'      => ['required', 'string', 'max:10', Rule::unique('aturan', 'kode_rule')->ignore($aturan->id)],
            'kode_kerusakan' => 'required|exists:kerusakan,kode',
            'kode_gejala'    => 'required|exists:gejala,kode',
            'cf_pakar'       => 'required|numeric|min:0.1|max:1.0',
        ]);

        $duplikat = Aturan::where('id', '!=', $aturan->id)
            ->where('kode_kerusakan', $validated['kode_kerusakan'])
            ->where('kode_gejala', $validated['kode_gejala'])
            ->exists();

        if ($duplikat) {
            return back()->withInput()->with(
                'error',
                "Pasangan aturan IF {$validated['kode_gejala']} THEN {$validated['kode_kerusakan']} sudah terdaftar pada rule lain."
            );
        }

        $aturan->update($validated);

        return back()->with(
            'success',
            "Aturan {$aturan->kode_rule} berhasil diperbarui (IF {$aturan->kode_gejala} → THEN {$aturan->kode_kerusakan}, CF " . number_format($aturan->cf_pakar, 2) . ').'
        );
    }

    public function destroyAturan($id)
    {
        $this->pastikanPakar();

        $aturan = Aturan::findOrFail($id);
        $kode = $aturan->kode_rule;
        $aturan->delete();

        return back()->with('success', 'Aturan ' . $kode . ' berhasil dihapus.');
    }
}