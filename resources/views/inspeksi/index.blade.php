@extends('layouts.app')

@section('title', 'Data Hasil Inspeksi - Bilary Guitar')

@section('content')
<div class="max-w-6xl mx-auto">

    @php $role = Auth::user()->role; @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">
                {{ $role === 'qc' ? 'Riwayat Survey Inspeksi Saya' : 'Data Final Hasil Inspeksi QC' }}
            </h1>
            <p class="text-sm text-neutral-400 mt-1">
                {{ $role === 'qc'
                    ? 'Daftar pemeriksaan gitar yang telah Anda kirimkan.'
                    : 'Seluruh laporan akhir hasil diagnosa QC dari seluruh petugas pemeriksa.' }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            <!-- Filter Keputusan -->
            <form method="GET" action="{{ route('inspeksi.index') }}">
                <select name="status" onchange="this.form.submit()"
                        class="bg-[#161616] border border-neutral-700 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-amber-500">
                    <option value="">Semua Status Keputusan</option>
                    <option value="Retur Supplier" {{ request('status') === 'Retur Supplier' ? 'selected' : '' }}>Retur Supplier</option>
                    <option value="Perbaikan Mandiri" {{ request('status') === 'Perbaikan Mandiri' ? 'selected' : '' }}>Perbaikan Mandiri</option>
                    <option value="Lolos QC" {{ request('status') === 'Lolos QC' ? 'selected' : '' }}>Lolos QC</option>
                </select>
            </form>

            @if($role === 'qc')
                <a href="{{ route('inspeksi.create') }}" class="bg-amber-500 hover:bg-amber-600 text-black font-semibold px-4 py-2 rounded-lg text-xs">
                    + Survey Baru
                </a>
            @endif
        </div>
    </div>

    <div class="bg-[#161616] border border-neutral-800 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#121212] text-neutral-400 text-xs uppercase border-b border-neutral-800">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">No. Seri</th>
                        <th class="px-5 py-3.5">Model & Supplier</th>
                        @if($role !== 'qc')
                            <th class="px-5 py-3.5">Petugas QC</th>
                        @endif
                        <th class="px-5 py-3.5">Diagnosis Utama</th>
                        <th class="px-5 py-3.5">CF Akhir</th>
                        <th class="px-5 py-3.5">Keputusan</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-800">
                    @forelse($riwayat as $item)
                        <tr class="hover:bg-neutral-800/40 transition">
                            <td class="px-5 py-4 text-xs text-neutral-400">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4 font-mono text-xs text-amber-400 font-semibold">{{ $item->nomor_seri }}</td>
                            <td class="px-5 py-4">
                                <p class="text-white font-medium text-xs">{{ $item->model_gitar }}</p>
                                <p class="text-[11px] text-neutral-500">{{ $item->supplier }}</p>
                            </td>
                            @if($role !== 'qc')
                                <td class="px-5 py-4 text-xs text-neutral-300">{{ $item->user->name }}</td>
                            @endif
                            <td class="px-5 py-4 text-neutral-300 text-xs">
                                {{ $item->kerusakanUtama ? $item->kode_kerusakan_utama . ' - ' . $item->kerusakanUtama->nama : 'Lolos Tanpa Cacat' }}
                            </td>
                            <td class="px-5 py-4 font-mono font-semibold text-white text-xs">
                                {{ number_format($item->cf_akhir * 100, 2) }}%
                            </td>
                            <td class="px-5 py-4">
                                @if($item->status_keputusan === 'Retur Supplier')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-red-500/15 text-red-400 border border-red-500/30">Retur Supplier</span>
                                @elseif($item->status_keputusan === 'Perbaikan Mandiri')
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-500/15 text-amber-400 border border-amber-500/30">Perbaikan Mandiri</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">Lolos QC</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('inspeksi.show', $item->id) }}" class="text-xs font-semibold text-amber-500 hover:underline">
                                    Lihat Hasil
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-neutral-500 text-sm">
                                Tidak ada data inspeksi yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($riwayat->hasPages())
            <div class="px-6 py-4 border-t border-neutral-800">
                {{ $riwayat->links() }}
            </div>
        @endif
    </div>
</div>
@endsection