<?php

namespace App\Http\Controllers;

use App\Models\Aturan;
use App\Models\Gejala;
use App\Models\Inspeksi;
use App\Models\Kerusakan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InspeksiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Inspeksi::with(['user', 'kerusakanUtama'])->latest();

        // Karyawan QC hanya melihat riwayat survey yang ia isi sendiri
        if ($user->role === 'qc') {
            $query->where('user_id', $user->id);
        }

        // Filter status keputusan (berguna untuk Admin/Pakar melihat data final)
        if ($request->filled('status') && in_array($request->status, ['Lolos QC', 'Perbaikan Mandiri', 'Retur Supplier'])) {
            $query->where('status_keputusan', $request->status);
        }

        $riwayat = $query->paginate(10)->withQueryString();

        return view('inspeksi.index', compact('riwayat'));
    }

    public function create()
    {
        $gejala = Gejala::orderBy('kode')->get();
        return view('inspeksi.create', compact('gejala'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'model_gitar' => 'required|string|max:100',
            'nomor_seri'  => 'required|string|max:100',
            'supplier'    => 'required|string|max:100',
            'gejala'      => 'required|array',
        ]);

        $inputGejala = $request->input('gejala');
        $aturanList  = Aturan::with('kerusakan')->get();
        $gejalaMap   = Gejala::pluck('nama', 'kode');

        $cfCombine = [];
        $detailGejalaTerdeteksi = [];

        foreach ($inputGejala as $kodeG => $cfUserRaw) {
            $cfUser = (float) $cfUserRaw;

            if ($cfUser > 0) {
                $detailGejalaTerdeteksi[] = [
                    'kode'    => $kodeG,
                    'nama'    => $gejalaMap[$kodeG] ?? $kodeG,
                    'cf_user' => $cfUser,
                ];

                $rulesCocok = $aturanList->where('kode_gejala', $kodeG);

                foreach ($rulesCocok as $rule) {
                    $kodeP   = $rule->kode_kerusakan;
                    $cfPakar = (float) $rule->cf_pakar;
                    $cfHE    = $cfUser * $cfPakar;

                    if (!isset($cfCombine[$kodeP])) {
                        $cfCombine[$kodeP] = $cfHE;
                    } else {
                        $cfOld = $cfCombine[$kodeP];
                        $cfCombine[$kodeP] = $cfOld + $cfHE * (1 - $cfOld);
                    }
                }
            }
        }

        $semuaHasil = [];
        $kerusakanBerat = [];
        $kerusakanRingan = [];

        if (!empty($cfCombine)) {
            $kerusakanMap = Kerusakan::all()->keyBy('kode');

            foreach ($cfCombine as $kodeP => $nilaiCf) {
                $infoP = $kerusakanMap[$kodeP];
                $itemHasil = [
                    'kode'          => $kodeP,
                    'nama'          => $infoP->nama,
                    'kategori'      => $infoP->kategori,
                    'sop_perbaikan' => $infoP->sop_perbaikan,
                    'cf'            => round($nilaiCf, 4),
                    'persentase'    => round($nilaiCf * 100, 2),
                ];

                $semuaHasil[] = $itemHasil;

                if ($infoP->kategori === 'Retur Supplier') {
                    $kerusakanBerat[] = $itemHasil;
                } else {
                    $kerusakanRingan[] = $itemHasil;
                }
            }

            usort($semuaHasil, fn($a, $b) => $b['cf'] <=> $a['cf']);
            usort($kerusakanBerat, fn($a, $b) => $b['cf'] <=> $a['cf']);
            usort($kerusakanRingan, fn($a, $b) => $b['cf'] <=> $a['cf']);
        }

        if (!empty($kerusakanBerat)) {
            $utama = $kerusakanBerat[0];
            $kodeUtama = $utama['kode'];
            $cfAkhir = $utama['cf'];
            $statusKeputusan = 'Retur Supplier';
        } elseif (!empty($kerusakanRingan)) {
            $utama = $kerusakanRingan[0];
            $kodeUtama = $utama['kode'];
            $cfAkhir = $utama['cf'];
            $statusKeputusan = 'Perbaikan Mandiri';
        } else {
            $kodeUtama = null;
            $cfAkhir = 0;
            $statusKeputusan = 'Lolos QC';
        }

        $inspeksi = Inspeksi::create([
            'user_id'              => Auth::id(),
            'model_gitar'          => $request->model_gitar,
            'nomor_seri'           => $request->nomor_seri,
            'supplier'             => $request->supplier,
            'kode_kerusakan_utama' => $kodeUtama,
            'cf_akhir'             => $cfAkhir,
            'status_keputusan'     => $statusKeputusan,
            'detail_gejala'        => $detailGejalaTerdeteksi,
            'detail_hasil'         => $semuaHasil,
        ]);

        return redirect()->route('inspeksi.show', $inspeksi->id)
                         ->with('success', 'Survey QC selesai diproses. Berikut hasil diagnosa akhir instrumen.');
    }

    public function show($id)
    {
        $inspeksi = Inspeksi::with(['user', 'kerusakanUtama'])->findOrFail($id);

        // Karyawan QC tidak boleh mengintip hasil inspeksi milik karyawan lain
        if (Auth::user()->role === 'qc' && $inspeksi->user_id !== Auth::id()) {
            abort(403, 'Anda hanya dapat melihat hasil survey QC yang Anda isi sendiri.');
        }

        return view('inspeksi.show', compact('inspeksi'));
    }

    // Khusus Admin: Menghapus / mengurangi record data final inspeksi
    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya Admin yang berwenang menghapus data final inspeksi.');
        }

        $inspeksi = Inspeksi::findOrFail($id);
        $noSeri = $inspeksi->nomor_seri;
        $inspeksi->delete();

        return redirect()->route('inspeksi.index')
                         ->with('success', 'Data hasil inspeksi unit ' . $noSeri . ' berhasil dihapus.');
    }
}