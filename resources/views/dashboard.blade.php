@extends('layouts.app')

@section('title', 'Dashboard — Bilary Guitar QC System')

@section('content')
@php
  $pctLolos   = $totalInspeksi > 0 ? ($lolosQc / $totalInspeksi) * 100 : 0;
  $pctMandiri = $totalInspeksi > 0 ? ($perbaikanMandiri / $totalInspeksi) * 100 : 0;
  $pctRetur   = $totalInspeksi > 0 ? ($returSupplier / $totalInspeksi) * 100 : 0;

  // Perhitungan keliling SVG Donut (r=64, circumference = 402.12)
  $circumference = 402.12;
  $activeSegments = ($lolosQc > 0 ? 1 : 0) + ($perbaikanMandiri > 0 ? 1 : 0) + ($returSupplier > 0 ? 1 : 0);
  $gap = $activeSegments > 1 ? 6 : 0;

  $rawLolos   = ($pctLolos / 100) * $circumference;
  $rawMandiri = ($pctMandiri / 100) * $circumference;
  $rawRetur   = ($pctRetur / 100) * $circumference;

  $dashLolos   = max(0, $rawLolos - $gap);
  $dashMandiri = max(0, $rawMandiri - $gap);
  $dashRetur   = max(0, $rawRetur - $gap);

  $offsetMandiri = -$rawLolos;
  $offsetRetur   = -($rawLolos + $rawMandiri);

  // Susun data grafik batang kerusakan dari yang terbanyak
  $namaKerusakanMap = \App\Models\Kerusakan::pluck('nama', 'kode');
  $daftarBarKerusakan = collect($chartKerusakanLabels)->map(function ($kode, $idx) use ($chartKerusakanData, $namaKerusakanMap) {
      return [
          'kode'  => $kode,
          'nama'  => $namaKerusakanMap[$kode] ?? $kode,
          'total' => $chartKerusakanData[$idx] ?? 0,
      ];
  })->sortByDesc('total')->take(5)->values();

  $maxKasus = max(1, $daftarBarKerusakan->max('total') ?? 1);
@endphp

<!-- Top Header -->
<header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
  <div class="flex flex-col gap-gutter-xs">
    <h1 class="font-headline text-headline-lg text-on-surface text-balance">
      Halo, {{ Auth::user()->name }}
    </h1>
    <p class="font-body text-body-md text-on-surface-muted text-pretty">
      {{ $isQc
          ? 'Pantau ringkasan pemeriksaan kualitas gitar akustik & elektrik Anda.'
          : 'Pantau rekapitulasi laporan akhir pemeriksaan kualitas gitar seluruh bengkel.' }}
    </p>
  </div>

  @if($isQc)
    <a href="{{ route('inspeksi.create') }}"
       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wood-amber focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change shadow-sm shrink-0 self-start sm:self-auto">
      <span class="font-label text-label-lg">+ Mulai Survey QC Baru</span>
    </a>
  @else
    <a href="{{ route('inspeksi.index') }}"
       class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-surface-card text-on-surface-card border border-outline hover:bg-surface transition-colors duration-state-change ease-state-change shadow-sm shrink-0 self-start sm:self-auto">
      <span class="font-label text-label-md">Lihat Semua Laporan</span>
      <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
    </a>
  @endif
</header>

<!-- 1) Four Summary Metric Cards -->
<section aria-label="Ringkasan Metrik QC" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-gutter-md items-stretch">
  <!-- Card 1: Total Gitar Diperiksa -->
  <article class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-gutter-md h-full">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-label text-label-md text-on-surface-muted">Total Gitar Diperiksa</span>
      <span class="w-10 h-10 rounded-md bg-surface text-on-surface border border-outline-subtle inline-flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[20px]">inventory_2</span>
      </span>
    </div>
    <div class="flex items-baseline justify-between gap-gutter-sm">
      <span class="font-metric text-metric-lg text-on-surface-card tabular-nums">{{ $totalInspeksi }}</span>
      <span class="font-body text-body-sm text-on-surface-muted">{{ $isQc ? 'Unit diperiksa' : 'Total unit' }}</span>
    </div>
  </article>

  <!-- Card 2: Lolos QC -->
  <article class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-gutter-md h-full">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-label text-label-md text-on-surface-muted">Lolos QC</span>
      <span class="w-10 h-10 rounded-md bg-success-container text-on-success-container inline-flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[20px]">check_circle</span>
      </span>
    </div>
    <div class="flex items-baseline justify-between gap-gutter-sm">
      <span class="font-metric text-metric-lg text-on-surface-card tabular-nums">{{ $lolosQc }}</span>
      <span class="px-gutter-sm py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm tabular-nums">
        {{ number_format($pctLolos, 1, ',', '.') }}%
      </span>
    </div>
  </article>

  <!-- Card 3: Perbaikan Mandiri -->
  <article class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-gutter-md h-full">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-label text-label-md text-on-surface-muted">Perbaikan Mandiri</span>
      <span class="w-10 h-10 rounded-md bg-amber-pill text-on-amber-pill inline-flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[20px]">build</span>
      </span>
    </div>
    <div class="flex items-baseline justify-between gap-gutter-sm">
      <span class="font-metric text-metric-lg text-on-surface-card tabular-nums">{{ $perbaikanMandiri }}</span>
      <span class="px-gutter-sm py-0.5 rounded-full bg-amber-pill text-on-amber-pill font-label text-label-sm tabular-nums">
        {{ number_format($pctMandiri, 1, ',', '.') }}%
      </span>
    </div>
  </article>

  <!-- Card 4: Retur Supplier -->
  <article class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-gutter-md h-full">
    <div class="flex items-center justify-between gap-gutter-sm">
      <span class="font-label text-label-md text-on-surface-muted">Retur Supplier</span>
      <span class="w-10 h-10 rounded-md bg-danger-container text-on-danger-container inline-flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[20px]">assignment_return</span>
      </span>
    </div>
    <div class="flex items-baseline justify-between gap-gutter-sm">
      <span class="font-metric text-metric-lg text-on-surface-card tabular-nums">{{ $returSupplier }}</span>
      <span class="px-gutter-sm py-0.5 rounded-full bg-danger-container text-on-danger-container font-label text-label-sm tabular-nums">
        {{ number_format($pctRetur, 1, ',', '.') }}%
      </span>
    </div>
  </article>
</section>

<!-- 2) Two Side-by-Side Clean Chart Cards -->
<section aria-label="Grafik Pemeriksaan QC" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
  <!-- Chart 1: Smooth SVG Donut Chart -->
  <article class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-gutter-lg h-full">
    <header class="flex flex-col gap-gutter-xs">
      <h2 class="font-headline text-headline-md text-on-surface-card">
        {{ $isQc ? 'Proporsi Hasil Pemeriksaan Saya' : 'Proporsi Keputusan Akhir QC' }}
      </h2>
      <p class="font-body text-body-sm text-on-surface-muted">
        Distribusi keputusan akhir dari {{ $totalInspeksi }} unit yang diperiksa
      </p>
    </header>

    <div class="flex flex-col sm:flex-row items-center gap-gutter-xl py-gutter-sm">
      <div class="relative w-44 h-44 shrink-0 flex items-center justify-center">
        <svg class="w-44 h-44 -rotate-90" viewBox="0 0 160 160" role="img">
          <circle cx="80" cy="80" r="64" fill="none" class="text-surface" stroke="currentColor" stroke-width="18"></circle>

          @if($lolosQc > 0)
            <circle cx="80" cy="80" r="64" fill="none" class="text-success-accent" stroke="currentColor" stroke-width="18" stroke-linecap="round"
                    stroke-dasharray="{{ number_format($dashLolos, 2, '.', '') }} {{ $circumference }}"
                    stroke-dashoffset="0"></circle>
          @endif

          @if($perbaikanMandiri > 0)
            <circle cx="80" cy="80" r="64" fill="none" class="text-wood-amber" stroke="currentColor" stroke-width="18" stroke-linecap="round"
                    stroke-dasharray="{{ number_format($dashMandiri, 2, '.', '') }} {{ $circumference }}"
                    stroke-dashoffset="{{ number_format($offsetMandiri, 2, '.', '') }}"></circle>
          @endif

          @if($returSupplier > 0)
            <circle cx="80" cy="80" r="64" fill="none" class="text-danger-accent" stroke="currentColor" stroke-width="18" stroke-linecap="round"
                    stroke-dasharray="{{ number_format($dashRetur, 2, '.', '') }} {{ $circumference }}"
                    stroke-dashoffset="{{ number_format($offsetRetur, 2, '.', '') }}"></circle>
          @endif
        </svg>

        <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
          <span class="font-metric text-metric-lg text-on-surface-card tabular-nums">{{ $totalInspeksi }}</span>
          <span class="font-body text-label-sm text-on-surface-muted">Total Gitar</span>
        </div>
      </div>

      <!-- Legend -->
      <ul class="w-full flex flex-col gap-gutter-md">
        <li class="flex items-center justify-between gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm">
            <span class="w-3 h-3 rounded-full bg-success-accent shrink-0"></span>
            <span class="font-body text-body-md text-on-surface-card">Lolos QC</span>
          </div>
          <span class="font-label text-label-md text-on-surface-card tabular-nums whitespace-nowrap shrink-0">
            {{ $lolosQc }} ({{ number_format($pctLolos, 1, ',', '.') }}%)
          </span>
        </li>
        <li class="flex items-center justify-between gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm">
            <span class="w-3 h-3 rounded-full bg-wood-amber shrink-0"></span>
            <span class="font-body text-body-md text-on-surface-card">Perbaikan Mandiri</span>
          </div>
          <span class="font-label text-label-md text-on-surface-card tabular-nums whitespace-nowrap shrink-0">
            {{ $perbaikanMandiri }} ({{ number_format($pctMandiri, 1, ',', '.') }}%)
          </span>
        </li>
        <li class="flex items-center justify-between gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm">
            <span class="w-3 h-3 rounded-full bg-danger-accent shrink-0"></span>
            <span class="font-body text-body-md text-on-surface-card">Retur Supplier</span>
          </div>
          <span class="font-label text-label-md text-on-surface-card tabular-nums whitespace-nowrap shrink-0">
            {{ $returSupplier }} ({{ number_format($pctRetur, 1, ',', '.') }}%)
          </span>
        </li>
      </ul>
    </div>
  </article>

  <!-- Chart 2: Rounded Horizontal Bar Chart -->
  <article class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col justify-between gap-gutter-lg h-full">
    <header class="flex flex-col gap-gutter-xs">
      <h2 class="font-headline text-headline-md text-on-surface-card">Temuan Kerusakan Terbanyak</h2>
      <p class="font-body text-body-sm text-on-surface-muted">Kategori kendala paling sering muncul pada inspeksi</p>
    </header>

    <ul class="flex flex-col gap-gutter-md">
      @foreach($daftarBarKerusakan as $bar)
        @php
          $barWidth = $bar['total'] > 0 ? round(($bar['total'] / $maxKasus) * 100) : 0;
        @endphp
        <li class="flex flex-col gap-gutter-xs">
          <div class="flex items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-md text-on-surface-card truncate">
              <strong class="font-mono text-mono-sm text-on-amber-pill">{{ $bar['kode'] }}</strong> — {{ $bar['nama'] }}
            </span>
            <span class="font-label text-label-sm text-on-surface-muted tabular-nums shrink-0">{{ $bar['total'] }} kasus</span>
          </div>
          <div class="w-full h-3 rounded-full bg-surface overflow-hidden">
            <div class="h-full rounded-full bg-wood-amber transition-all duration-300" style="width: {{ $barWidth }}%"></div>
          </div>
        </li>
      @endforeach
    </ul>
  </article>
</section>

<!-- 3) Recent Table Card -->
<section aria-label="Riwayat Survey Terakhir" class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] overflow-hidden">
  <header class="px-gutter-lg py-gutter-lg border-b border-outline-subtle flex items-center justify-between gap-gutter-md">
    <h2 class="font-headline text-headline-md text-on-surface-card">
      {{ $isQc ? 'Riwayat Survey Terakhir Anda' : 'Laporan Hasil Inspeksi Terbaru' }}
    </h2>
    <a href="{{ route('inspeksi.index') }}" class="font-label text-label-md text-on-amber-pill hover:underline">
      Lihat Semua &rarr;
    </a>
  </header>

  @if($inspeksiTerbaru->isEmpty())
    <div class="p-card-pad text-center flex flex-col items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[36px] text-on-surface-muted">inventory</span>
      <p class="font-body text-body-md text-on-surface-muted">Belum ada data pemeriksaan gitar yang tercatat.</p>
      @if($isQc)
        <a href="{{ route('inspeksi.create') }}" class="mt-2 font-label text-label-md text-on-amber-pill hover:underline">
          + Isi Survey QC Pertama Sekarang
        </a>
      @endif
    </div>
  @else
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-surface border-b border-outline-subtle">
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase tracking-wide">Nomor Seri</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase tracking-wide">Model Gitar</th>
            @if(!$isQc)
              <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase tracking-wide">Petugas QC</th>
            @endif
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase tracking-wide">Hasil Diagnosa</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase tracking-wide">Status</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase tracking-wide text-right">
              <span class="sr-only">Aksi</span>
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-subtle">
          @foreach($inspeksiTerbaru as $item)
            <tr class="hover:bg-surface transition-colors duration-state-change ease-state-change">
              <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm text-on-surface-card tabular-nums whitespace-nowrap">
                {{ $item->nomor_seri }}
              </td>
              <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-card">
                {{ $item->model_gitar }}
              </td>
              @if(!$isQc)
                <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-on-surface-muted">
                  {{ $item->user->name }}
                </td>
              @endif
              <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-muted">
                @if($item->kerusakanUtama)
                  {{ $item->kode_kerusakan_utama }} - {{ $item->kerusakanUtama->nama }}
                @else
                  Lolos standar luthier tanpa cacat
                @endif
              </td>
              <td class="px-gutter-lg py-gutter-md whitespace-nowrap">
                @if($item->status_keputusan === 'Retur Supplier')
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-danger-container text-on-danger-container font-label text-label-sm">
                    Retur Supplier
                  </span>
                @elseif($item->status_keputusan === 'Perbaikan Mandiri')
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-amber-pill text-on-amber-pill font-label text-label-sm">
                    Perbaikan Mandiri
                  </span>
                @else
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                    Lolos QC
                  </span>
                @endif
              </td>
              <td class="px-gutter-lg py-gutter-md text-right whitespace-nowrap">
                <a href="{{ route('inspeksi.show', $item->id) }}" class="font-label text-label-md text-on-amber-pill hover:underline">
                  Lihat Hasil
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</section>
@endsection