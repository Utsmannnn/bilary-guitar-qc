@extends('layouts.app')

@section('title', 'Laporan Hasil Inspeksi — ' . $inspeksi->nomor_seri)

@section('content')
@php
  $status = $inspeksi->status_keputusan;
  $isLolos = $status === 'Lolos QC';
  $isRetur = $status === 'Retur Supplier';
  $persen  = number_format($inspeksi->cf_akhir * 100, 2);

  // Pecah teks SOP per baris menjadi langkah bernomor rapi
  $langkahSop = [];
  if ($inspeksi->kerusakanUtama && !empty($inspeksi->kerusakanUtama->sop_perbaikan)) {
      $baris = preg_split('/\r\n|\r|\n/', trim($inspeksi->kerusakanUtama->sop_perbaikan));
      foreach ($baris as $b) {
          $bersih = trim(preg_replace('/^\d+[\.\)]\s*/', '', $b));
          if ($bersih !== '') {
              $langkahSop[] = $bersih;
          }
      }
  }
@endphp

<div class="w-full max-w-5xl mx-auto flex flex-col gap-gutter-lg">

  <!-- Top Header with Serial Badge, Model, Supplier, and Inspector Timestamp -->
  <header class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg sm:p-gutter-xl shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col gap-gutter-lg">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
      <div class="flex flex-col gap-gutter-xs">
        <h1 class="font-headline text-headline-lg text-on-surface-card text-balance">Laporan Hasil Inspeksi</h1>
        <p class="font-body text-body-sm text-on-surface-muted">
          Bilary Guitar QC — Evaluasi Sistem Pakar &amp; Rekomendasi Bengkel
        </p>
      </div>

      <!-- Guitar Serial Number Badge -->
      <div class="inline-flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded-full bg-amber-pill text-on-amber-pill border border-outline-subtle self-start sm:self-auto shrink-0">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">qr_code_2</span>
        <span class="font-mono text-mono-sm tabular-nums">{{ $inspeksi->nomor_seri }}</span>
      </div>
    </div>

    <!-- Metadata Row: Model, Supplier, Inspector Timestamp -->
    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md pt-gutter-md border-t border-outline-subtle">
      <div class="flex flex-col gap-gutter-xs">
        <dt class="font-label text-label-sm text-on-surface-muted">Model Gitar</dt>
        <dd class="font-title text-title-md text-on-surface-card">{{ $inspeksi->model_gitar }}</dd>
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <dt class="font-label text-label-sm text-on-surface-muted">Nama Supplier</dt>
        <dd class="font-title text-title-md text-on-surface-card">{{ $inspeksi->supplier }}</dd>
      </div>
      <div class="flex flex-col gap-gutter-xs">
        <dt class="font-label text-label-sm text-on-surface-muted">Inspektur &amp; Waktu</dt>
        <dd class="font-body text-body-md text-on-surface-card tabular-nums">
          {{ $inspeksi->user->name }} &bull; {{ $inspeksi->created_at->format('d M Y, H:i') }} WIB
        </dd>
      </div>
    </dl>
  </header>

  <!-- Centerpiece: Decision Hero Card -->
  <section aria-labelledby="decision-title" class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg sm:p-gutter-xl shadow-[0_10px_30px_-10px_rgba(15,23,42,0.08)] flex flex-col gap-gutter-lg">
    @if($isLolos)
      <!-- Banner Lolos QC -->
      <div class="px-gutter-lg py-gutter-md rounded-md bg-success-container text-on-success-container border border-success-accent/30 flex items-center gap-gutter-md">
        <span class="material-symbols-outlined text-[24px] shrink-0" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
        <span class="font-headline text-title-md tracking-wide">PRODUK LOLOS QC (PASSED)</span>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-on-surface-muted uppercase tracking-wide">Hasil Evaluasi Instrumen</span>
        <h2 id="decision-title" class="font-headline text-headline-lg text-on-surface-card text-balance">
          Tidak Ditemukan Cacat Fisik Maupun Akustik
        </h2>
        <p class="font-body text-body-md text-on-surface-muted mt-1 leading-relaxed">
          Seluruh indikator pemeriksaan berada dalam batas normal. Unit gitar dinyatakan layak dan siap masuk ke stok display penjualan.
        </p>
      </div>
    @else
      <!-- Status Banner (Retur Supplier vs Perbaikan Mandiri) -->
      @if($isRetur)
        <div class="px-gutter-lg py-gutter-md rounded-md bg-danger-container text-on-danger-container border border-danger-accent/30 flex items-center gap-gutter-md">
          <span class="material-symbols-outlined text-[24px] shrink-0" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">assignment_return</span>
          <span class="font-headline text-title-md tracking-wide">UNIT DITOLAK — RETUR KE SUPPLIER (KERUSAKAN BERAT)</span>
        </div>
      @else
        <div class="px-gutter-lg py-gutter-md rounded-md bg-amber-pill text-on-amber-pill border border-wood-amber/30 flex items-center gap-gutter-md">
          <span class="material-symbols-outlined text-[24px] shrink-0" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">build_circle</span>
          <span class="font-headline text-title-md tracking-wide">LAYAK DENGAN PERBAIKAN MANDIRI</span>
        </div>
      @endif

      <!-- Main Diagnosis Title -->
      <div class="flex flex-col gap-gutter-xs">
        <span class="font-label text-label-sm text-on-surface-muted uppercase tracking-wide">Hasil Diagnosa Utama</span>
        <h2 id="decision-title" class="font-headline text-headline-lg text-on-surface-card text-balance">
          {{ $inspeksi->kode_kerusakan_utama }} - {{ $inspeksi->kerusakanUtama->nama }}
        </h2>
      </div>

      <!-- Sleek Horizontal Confidence Progress Bar -->
      <div class="flex flex-col gap-gutter-sm pt-gutter-sm">
        <div class="flex items-center justify-between gap-gutter-sm">
          <span class="font-label text-label-md text-on-surface-card tabular-nums">
            Tingkat Kepastian Sistem: {{ $persen }}%
          </span>
          <span class="font-label text-label-sm px-gutter-sm py-0.5 rounded-full {{ $isRetur ? 'bg-danger-container text-on-danger-container' : 'bg-amber-pill text-on-amber-pill' }}">
            {{ $inspeksi->cf_akhir >= 0.8 ? 'Akurasi Tinggi' : ($inspeksi->cf_akhir >= 0.5 ? 'Akurasi Sedang' : 'Indikasi Awal') }}
          </span>
        </div>
        <div class="w-full h-3.5 rounded-full bg-surface border border-outline-subtle overflow-hidden" role="progressbar" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100">
          <div class="h-full rounded-full {{ $isRetur ? 'bg-danger-accent' : 'bg-wood-amber' }}"
               style="width: {{ min((float) $persen, 100) }}%"></div>
        </div>
      </div>
    @endif
  </section>

  <!-- SOP Bengkel / Prosedur Tindak Lanjut Card -->
  @if(!$isLolos && !empty($langkahSop))
    <section aria-labelledby="sop-title" class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg sm:p-gutter-xl shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col gap-gutter-lg">
      <header class="flex items-center gap-gutter-sm pb-gutter-md border-b border-outline-subtle">
        <span class="w-10 h-10 rounded-md {{ $isRetur ? 'bg-danger-container text-on-danger-container' : 'bg-wood-amber-tint text-on-wood-amber-tint' }} inline-flex items-center justify-center shrink-0" aria-hidden="true">
          <span class="material-symbols-outlined text-[22px]">{{ $isRetur ? 'report_problem' : 'handyman' }}</span>
        </span>
        <div class="flex flex-col gap-gutter-xs">
          <h2 id="sop-title" class="font-headline text-headline-md text-on-surface-card">
            {{ $isRetur ? 'Prosedur Penolakan & Klaim Retur Supplier' : 'Panduan Langkah Perbaikan (SOP Bengkel)' }}
          </h2>
          <p class="font-body text-body-sm text-on-surface-muted">
            {{ $isRetur
                ? 'Ikuti prosedur berikut untuk pengemasan ulang dan pengajuan klaim ke vendor/supplier.'
                : 'Ikuti urutan kerja berikut sebelum melakukan pemeriksaan ulang unit.' }}
          </p>
        </div>
      </header>

      <ol class="flex flex-col gap-gutter-md">
        @foreach($langkahSop as $index => $step)
          <li class="flex items-start gap-gutter-md">
            <span class="w-8 h-8 rounded-full {{ $isRetur ? 'bg-danger-container text-on-danger-container' : 'bg-amber-pill text-on-amber-pill' }} font-label text-label-md inline-flex items-center justify-center shrink-0 tabular-nums">
              {{ $index + 1 }}
            </span>
            <div class="flex flex-col gap-gutter-xs pt-1">
              <p class="font-body text-body-md text-on-surface-card leading-relaxed text-pretty">
                {{ $step }}
              </p>
            </div>
          </li>
        @endforeach
      </ol>
    </section>
  @endif

  <!-- Rincian Perhitungan Hipotesis & Gejala Terdeteksi -->
  @if(!empty($inspeksi->detail_hasil))
    <section aria-label="Rincian Perhitungan Sistem Pakar" class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
      <!-- Daftar Semua Hipotesis Kerusakan -->
      <article class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col gap-gutter-md">
        <header class="pb-gutter-sm border-b border-outline-subtle">
          <h3 class="font-headline text-title-md text-on-surface-card">Rincian Skor Seluruh Hipotesis</h3>
          <p class="font-body text-body-sm text-on-surface-muted">Urutan nilai Certainty Factor berdasarkan gejala yang dipilih</p>
        </header>

        <div class="flex flex-col gap-gutter-sm">
          @foreach($inspeksi->detail_hasil as $h)
            <div class="p-gutter-md rounded-md bg-surface border border-outline-subtle flex items-center justify-between gap-gutter-md">
              <div class="flex flex-col gap-gutter-xs min-w-0">
                <p class="font-label text-label-md text-on-surface-card truncate">
                  <strong class="font-mono text-mono-sm text-on-amber-pill">{{ $h['kode'] }}</strong> — {{ $h['nama'] }}
                </p>
                <span class="inline-flex self-start px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $h['kategori'] === 'Retur Supplier' ? 'bg-danger-container text-on-danger-container' : 'bg-amber-pill text-on-amber-pill' }}">
                  {{ $h['kategori'] }}
                </span>
              </div>
              <span class="font-mono text-title-md font-bold text-on-surface-card tabular-nums shrink-0">
                {{ number_format($h['persentase'], 2) }}%
              </span>
            </div>
          @endforeach
        </div>
      </article>

      <!-- Gejala Terdeteksi -->
      <article class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col gap-gutter-md">
        <header class="pb-gutter-sm border-b border-outline-subtle">
          <h3 class="font-headline text-title-md text-on-surface-card">Gejala Terdeteksi (Input QC)</h3>
          <p class="font-body text-body-sm text-on-surface-muted">Daftar indikator fisik &amp; akustik yang bernilai di atas 0</p>
        </header>

        <div class="flex flex-col gap-gutter-sm">
          @foreach($inspeksi->detail_gejala as $g)
            <div class="p-gutter-md rounded-md bg-surface border border-outline-subtle flex items-start justify-between gap-gutter-md">
              <p class="font-body text-body-sm text-on-surface-card leading-relaxed">
                <strong class="font-mono text-mono-sm text-on-amber-pill">{{ $g['kode'] }}</strong>: {{ $g['nama'] }}
              </p>
              <span class="px-2.5 py-0.5 rounded-sm bg-surface-card border border-outline-subtle font-mono text-mono-sm text-on-surface-muted shrink-0">
                CF: {{ number_format($g['cf_user'], 1) }}
              </span>
            </div>
          @endforeach
        </div>
      </article>
    </section>
  @endif

  <!-- Bottom Action Bar -->
  <footer class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-gutter-sm pt-gutter-sm no-print">
    <!-- Outlined Button: Cetak Laporan PDF -->
    <button type="button" onclick="window.print()"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-md bg-surface-card text-on-surface border border-outline hover:bg-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wood-amber transition-colors duration-state-change ease-state-change cursor-pointer font-label text-label-lg">
      <span class="material-symbols-outlined text-[20px]" aria-hidden="true">picture_as_pdf</span>
      <span>Cetak Laporan PDF</span>
    </button>

    <!-- Primary Button: Kembali ke Dashboard -->
    <a href="{{ route('dashboard') }}"
       class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-md bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wood-amber focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change shadow-sm font-label text-label-lg">
      <span>Kembali ke Dashboard</span>
    </a>
  </footer>

</div>
@endsection