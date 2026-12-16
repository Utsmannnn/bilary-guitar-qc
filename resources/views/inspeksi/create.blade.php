@extends('layouts.app')

@section('title', 'Form Survey Inspeksi QC — Bilary Guitar QC System')

@section('content')
@php
  $skalaCf = [
      '0'   => 'Tidak Ada',
      '0.2' => 'Ragu-Ragu',
      '0.4' => 'Sedikit Yakin',
      '0.6' => 'Cukup Yakin',
      '0.8' => 'Yakin',
      '1.0' => 'Sangat Yakin',
  ];
@endphp

<form id="qc-survey-form" action="{{ route('inspeksi.store') }}" method="POST" class="w-full max-w-5xl mx-auto flex flex-col gap-gutter-lg">
  @csrf

  <!-- Page Header -->
  <header class="flex flex-col gap-gutter-xs">
    <h1 class="font-headline text-headline-lg text-on-surface text-balance">Form Survey Inspeksi QC</h1>
    <p class="font-body text-body-md text-on-surface-muted text-pretty">
      Lengkapi identitas gitar terlebih dahulu, lalu pilih tingkat keyakinan untuk setiap kondisi fisik dan suara.
    </p>
  </header>

  @if($errors->any())
    <div class="px-gutter-lg py-gutter-md rounded-lg bg-error-container text-on-error-container font-body text-body-sm flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[20px]">error</span>
      <span>{{ $errors->first() }}</span>
    </div>
  @endif

  <!-- Card 1: 1. Identitas Gitar -->
  <section aria-labelledby="section-identitas-title" class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg sm:p-gutter-xl shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col gap-gutter-lg">
    <header class="flex flex-col gap-gutter-xs">
      <h2 id="section-identitas-title" class="font-headline text-headline-md text-on-surface-card">1. Identitas Gitar</h2>
      <p class="font-body text-body-sm text-on-surface-muted">Masukkan data instrumen yang sedang diperiksa dari label stiker bodi atau kartu produksi.</p>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
      <!-- Model Gitar -->
      <label class="w-full flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-on-surface-card">Model Gitar</span>
        <input type="text" name="model_gitar" value="{{ old('model_gitar') }}" placeholder="Contoh: Bilary Dreadnought Spruce" required
               class="w-full px-gutter-md py-3 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline placeholder:text-on-surface-muted focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors duration-state-change ease-state-change">
      </label>

      <!-- Nomor Seri -->
      <label class="w-full flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-on-surface-card">Nomor Seri</span>
        <input type="text" name="nomor_seri" value="{{ old('nomor_seri') }}" placeholder="Contoh: BG-AC-2612-085" required
               class="w-full px-gutter-md py-3 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline placeholder:text-on-surface-muted focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors duration-state-change ease-state-change">
      </label>

      <!-- Nama Supplier -->
      <label class="w-full flex flex-col gap-gutter-xs">
        <span class="font-label text-label-md text-on-surface-card">Nama Supplier</span>
        <input type="text" name="supplier" value="{{ old('supplier') }}" placeholder="Contoh: CV Kayu Harmoni" required
               class="w-full px-gutter-md py-3 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline placeholder:text-on-surface-muted focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors duration-state-change ease-state-change">
      </label>
    </div>
  </section>

  <!-- Card 2: 2. Pengecekan Kondisi Fisik & Suara -->
  <section aria-labelledby="section-kondisi-title" class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg sm:p-gutter-xl shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col gap-gutter-md">
    <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-xs pb-gutter-sm border-b border-outline-subtle">
      <div>
        <h2 id="section-kondisi-title" class="font-headline text-headline-md text-on-surface-card">2. Pengecekan Kondisi Fisik &amp; Suara</h2>
        <p class="font-body text-body-sm text-on-surface-muted">Pilih satu tombol jawaban pada setiap poin sesuai hasil pengamatan langsung pada gitar.</p>
      </div>
      <span class="px-3 py-1 rounded-full bg-surface text-on-surface-muted border border-outline-subtle font-label text-label-sm shrink-0 self-start sm:self-auto">
        Total {{ $gejala->count() }} Poin Pengecekan
      </span>
    </header>

    <div class="flex flex-col divide-y divide-outline-subtle">
      @foreach($gejala as $g)
        @php
          $selectedVal = (string) old('gejala.' . $g->kode, '0');
        @endphp

        <div class="py-gutter-lg first:pt-gutter-sm last:pb-gutter-xs flex flex-col gap-gutter-md" data-question="{{ $g->kode }}">
          <div class="flex items-start gap-gutter-sm">
            <span class="px-2.5 py-0.5 rounded-sm bg-amber-pill text-on-amber-pill font-mono text-mono-sm shrink-0">{{ $g->kode }}</span>
            <p class="font-title text-title-md text-on-surface-card text-pretty">{{ $g->nama }}</p>
          </div>

          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-gutter-xs p-1 rounded-md bg-surface border border-outline-subtle" role="group" aria-label="Pilihan keyakinan {{ $g->kode }}">
            @foreach($skalaCf as $val => $label)
              <label class="cursor-pointer">
                <input type="radio"
                       name="gejala[{{ $g->kode }}]"
                       value="{{ $val }}"
                       {{ $selectedVal === (string) $val ? 'checked' : '' }}
                       class="peer sr-only qc-radio">
                <div class="px-gutter-sm py-2.5 rounded-sm font-label text-label-sm text-on-surface-muted hover:text-on-surface hover:bg-surface-card
                            peer-checked:bg-wood-amber peer-checked:text-on-wood-amber peer-checked:shadow-sm
                            transition-colors duration-state-change ease-state-change text-center select-none">
                  {{ $label }}
                </div>
              </label>
            @endforeach
          </div>
        </div>
      @endforeach
    </div>
  </section>

  <!-- Sticky Bottom Action Bar -->
  <footer class="sticky bottom-gutter-md z-10 bg-surface-card border border-outline-subtle rounded-lg px-gutter-lg py-gutter-md shadow-[0_10px_30px_-10px_rgba(15,23,42,0.10)] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
    <div class="flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[20px] text-wood-amber" aria-hidden="true">check_circle</span>
      <span class="font-body text-body-sm text-on-surface-muted tabular-nums">
        <strong id="detected-count" class="text-on-surface">0</strong> gejala terdeteksi dari {{ $gejala->count() }} poin pengecekan
      </span>
    </div>

    <div class="flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-gutter-sm w-full sm:w-auto">
      <a href="{{ route('dashboard') }}"
         class="w-full sm:w-auto inline-flex items-center justify-center px-gutter-lg py-3 rounded-md bg-surface-card text-on-surface border border-outline hover:bg-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wood-amber transition-colors duration-state-change ease-state-change font-label text-label-lg">
        Batal
      </a>

      <button type="submit"
              class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-md bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wood-amber focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change cursor-pointer shadow-sm">
        <span class="font-label text-label-lg">Proses Hasil Diagnosa</span>
      </button>
    </div>
  </footer>

</form>

<script>
  (function () {
    const radios = document.querySelectorAll('.qc-radio');
    const countEl = document.getElementById('detected-count');

    function updateDetectedCount() {
      let count = 0;
      radios.forEach(function (radio) {
        if (radio.checked && parseFloat(radio.value) > 0) {
          count++;
        }
      });
      if (countEl) countEl.textContent = count;
    }

    radios.forEach(function (radio) {
      radio.addEventListener('change', updateDetectedCount);
    });

    updateDetectedCount();
  })();
</script>
@endsection