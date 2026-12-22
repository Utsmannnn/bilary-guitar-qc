@extends('layouts.app')

@section('title', 'Kelola Survey & Pakar — Bilary Guitar QC System')

@section('content')
@php
  $isPakar = Auth::user()->role === 'pakar';
  $aturanByGejala    = $aturan->groupBy('kode_gejala');
  $aturanByKerusakan = $aturan->groupBy('kode_kerusakan');

  // Saran otomatis kode rule berikutnya (R01, R02, ..., R16, ...)
  $existingRuleNums = $aturan->map(function ($r) {
      return (int) preg_replace('/\D/', '', $r->kode_rule);
  })->filter();
  $nextRuleNum  = ($existingRuleNums->max() ?? 0) + 1;
  $nextRuleCode = 'R' . str_pad($nextRuleNum, 2, '0', STR_PAD_LEFT);

  // Saran kode gejala & kerusakan berikutnya
  $maxGejalaNum = $gejala->map(fn($g) => (int) preg_replace('/\D/', '', $g->kode))->filter()->max() ?? 0;
  $nextGejalaCode = 'G' . str_pad($maxGejalaNum + 1, 2, '0', STR_PAD_LEFT);

  $maxKerusakanNum = $kerusakan->map(fn($p) => (int) preg_replace('/\D/', '', $p->kode))->filter()->max() ?? 0;
  $nextKerusakanCode = 'P' . str_pad($maxKerusakanNum + 1, 2, '0', STR_PAD_LEFT);

  // Data gejala aman untuk script JS (dynamic tambah baris IF)
  $gejalaJson = $gejala->map(fn($g) => [
      'kode' => $g->kode,
      'nama' => $g->nama,
  ])->values();
@endphp

<div class="w-full max-w-6xl mx-auto flex flex-col gap-gutter-lg">

  <!-- Page Header -->
  <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-headline text-headline-lg text-on-surface text-balance">
        {{ $isPakar ? 'Kelola Survey & Basis Pengetahuan Pakar' : 'Referensi Instrumen Survey & Aturan Pakar' }}
      </h1>
      <p class="font-body text-body-md text-on-surface-muted text-pretty">
        {{ $isPakar
            ? 'Atur pertanyaan survey karyawan QC, relasi logika IF–THEN, bobot Certainty Factor (CF), serta kategori kerusakan & SOP langsung dari sistem.'
            : 'Mode pantau (Read-Only). Seluruh perubahan instrumen survey dan aturan logika dikelola oleh Pakar.' }}
      </p>
    </div>

    @if(!$isPakar)
      <span class="inline-flex items-center gap-gutter-xs px-3.5 py-1.5 rounded-full bg-surface-card border border-outline text-on-surface-muted font-label text-label-sm shrink-0 self-start sm:self-auto">
        <span class="material-symbols-outlined text-[16px]">visibility</span>
        <span>Mode Lihat Saja (Admin)</span>
      </span>
    @endif
  </header>

  @if($errors->any())
    <div class="px-gutter-lg py-gutter-md rounded-lg bg-error-container text-on-error-container font-body text-body-sm flex items-start gap-gutter-sm">
      <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5">error</span>
      <ul class="list-disc list-inside space-y-0.5">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- Tabbed Navigation -->
  <div class="border-b border-outline-subtle overflow-x-auto">
    <div role="tablist" aria-label="Pengaturan Basis Pengetahuan" class="flex items-center gap-gutter-lg min-w-max">
      <button id="tab-gejala" role="tab" type="button" aria-selected="true" aria-controls="panel-gejala"
              class="pb-gutter-md border-b-2 border-wood-amber text-on-amber-pill font-label text-label-md transition-colors duration-state-change ease-state-change cursor-pointer whitespace-nowrap">
        1. Pertanyaan Survey (IF / Gejala)
      </button>

      <button id="tab-aturan" role="tab" type="button" aria-selected="false" aria-controls="panel-aturan"
              class="pb-gutter-md border-b-2 border-transparent text-on-surface-muted hover:text-on-surface font-label text-label-md transition-colors duration-state-change ease-state-change cursor-pointer whitespace-nowrap">
        2. Aturan IF–THEN &amp; Bobot CF
      </button>

      <button id="tab-kategori" role="tab" type="button" aria-selected="false" aria-controls="panel-kategori"
              class="pb-gutter-md border-b-2 border-transparent text-on-surface-muted hover:text-on-surface font-label text-label-md transition-colors duration-state-change ease-state-change cursor-pointer whitespace-nowrap">
        3. Kategori Kerusakan (THEN) &amp; SOP
      </button>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- TAB PANEL 1: 1. PERTANYAAN SURVEY (GEJALA / IF)                       -->
  <!-- ===================================================================== -->
  <section id="panel-gejala" role="tabpanel" aria-labelledby="tab-gejala" class="flex flex-col gap-gutter-lg">

    @if($isPakar)
      <form action="{{ route('pakar.gejala.store') }}" method="POST"
            class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col gap-gutter-md">
        @csrf
        <div class="flex items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-[20px] text-wood-amber" aria-hidden="true">add_circle</span>
          <h2 class="font-headline text-title-md text-on-surface-card">Tambah Pertanyaan Survey Baru</h2>
        </div>

        <div class="flex flex-col md:flex-row items-stretch md:items-end gap-gutter-md">
          <label class="w-full md:w-32 shrink-0 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">Kode</span>
            <input type="text" name="kode" value="{{ old('kode', $nextGejalaCode) }}" placeholder="{{ $nextGejalaCode }}" required
                   class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline placeholder:text-on-surface-muted focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors">
          </label>

          <label class="flex-1 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">Pertanyaan / Indikator Pemeriksaan (akan tampil di form Karyawan QC)</span>
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Tuning machine terasa longgar atau senar cepat fals" required
                   class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline placeholder:text-on-surface-muted focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors">
          </label>

          <button type="submit"
                  class="w-full md:w-auto inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-md bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wood-amber focus-visible:ring-offset-2 transition-colors cursor-pointer shadow-sm shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span class="font-label text-label-lg">Tambah</span>
          </button>
        </div>
      </form>
    @endif

    <div class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] overflow-hidden">
      <header class="px-gutter-lg py-gutter-md border-b border-outline-subtle bg-surface flex items-center justify-between gap-gutter-md">
        <span class="font-label text-label-md text-on-surface-card">Daftar Pertanyaan Survey Aktif</span>
        <span class="font-label text-label-sm text-on-surface-muted tabular-nums">{{ $gejala->count() }} item gejala</span>
      </header>

      <ul class="divide-y divide-outline-subtle">
        @foreach($gejala as $g)
          @php $linkedRules = $aturanByGejala->get($g->kode, collect()); @endphp
          <li class="px-gutter-lg py-gutter-md flex flex-col gap-gutter-sm hover:bg-surface transition-colors">
            <div class="flex flex-col sm:flex-row sm:items-center gap-gutter-md">
              <span class="px-2.5 py-1 rounded-sm bg-amber-pill text-on-amber-pill font-mono text-mono-sm shrink-0 self-start sm:self-auto">
                {{ $g->kode }}
              </span>

              @if($isPakar)
                <form action="{{ route('pakar.gejala.update', $g->kode) }}" method="POST" class="flex-1 flex flex-col sm:flex-row sm:items-center gap-gutter-sm min-w-0">
                  @csrf
                  @method('PUT')
                  <input type="text" name="nama" value="{{ $g->nama }}" required aria-label="Pertanyaan {{ $g->kode }}"
                         class="flex-1 min-w-0 px-gutter-md py-2 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline-subtle focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors">
                  <button type="submit" title="Simpan"
                          class="inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-2 rounded-md text-on-surface-muted hover:text-on-amber-pill hover:bg-amber-pill transition-colors cursor-pointer shrink-0">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                    <span class="font-label text-label-sm">Simpan</span>
                  </button>
                </form>

                <form action="{{ route('pakar.gejala.destroy', $g->kode) }}" method="POST"
                      onsubmit="return confirm('Hapus pertanyaan survey {{ $g->kode }}? Aturan IF-THEN yang memakai gejala ini juga akan terhapus.')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" title="Hapus"
                          class="inline-flex items-center justify-center gap-gutter-xs px-gutter-sm py-2 rounded-md text-on-surface-muted hover:text-on-danger-container hover:bg-danger-container transition-colors cursor-pointer shrink-0">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                    <span class="font-label text-label-sm">Hapus</span>
                  </button>
                </form>
              @else
                <p class="flex-1 font-body text-body-md text-on-surface-card">{{ $g->nama }}</p>
              @endif
            </div>

            <!-- Status Keterhubungan ke Aturan IF-THEN -->
            <div class="sm:pl-14 flex flex-wrap items-center gap-gutter-xs">
              @if($linkedRules->isEmpty())
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-error-container text-on-error-container font-label text-label-sm">
                  <span class="material-symbols-outlined text-[14px]">warning</span>
                  Belum terhubung ke aturan THEN (atur di Tab 2)
                </span>
              @else
                @foreach($linkedRules as $lr)
                  <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-info-container text-on-info-container font-mono text-[11px]">
                    {{ $lr->kode_rule }}: IF {{ $lr->kode_gejala }} &rarr; THEN {{ $lr->kode_kerusakan }} (CF {{ number_format($lr->cf_pakar, 2) }})
                  </span>
                @endforeach
              @endif
            </div>
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- TAB PANEL 2: 2. ATURAN IF-THEN & BOBOT CF (FULL ADJUSTABLE)           -->
  <!-- ===================================================================== -->
  <section id="panel-aturan" role="tabpanel" aria-labelledby="tab-aturan" hidden class="flex flex-col gap-gutter-lg">

    @if($isPakar)
      <!-- CARD 1: TAMBAH ATURAN BARU (BISA MULTI-BARIS IF UNTUK 1 THEN) -->
      <form id="form-tambah-aturan" action="{{ route('pakar.aturan.store') }}" method="POST"
            class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col gap-gutter-md">
        @csrf

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
          <div class="flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-[20px] text-wood-amber" aria-hidden="true">add_circle</span>
            <div>
              <h2 class="font-headline text-title-md text-on-surface-card">Tambah Aturan Logika (IF–THEN) Baru</h2>
              <p class="font-body text-body-sm text-on-surface-muted">Pilih diagnosa tujuan (THEN), lalu tambahkan satu atau beberapa gejala pemicu (IF) beserta bobot CF Pakar.</p>
            </div>
          </div>
        </div>

        @if($gejala->isEmpty() || $kerusakan->isEmpty())
          <div class="px-gutter-md py-gutter-sm rounded-md bg-amber-pill text-on-amber-pill font-body text-body-sm">
            Tambahkan minimal satu pertanyaan survey (Tab 1) dan satu kategori kerusakan (Tab 3) terlebih dahulu sebelum membuat aturan IF–THEN.
          </div>
        @else
          <!-- Pilih Target THEN (Kerusakan) -->
          <div class="p-gutter-md rounded-md bg-surface border border-outline-subtle flex flex-col gap-gutter-xs">
            <label class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm font-semibold text-on-amber-pill uppercase tracking-wide">THEN — Hasil Diagnosa Kerusakan Tujuan</span>
              <select name="kode_kerusakan" required
                      class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
                @foreach($kerusakan as $p)
                  <option value="{{ $p->kode }}" {{ old('kode_kerusakan') === $p->kode ? 'selected' : '' }}>
                    {{ $p->kode }} — {{ $p->nama }} ({{ $p->kategori }})
                  </option>
                @endforeach
              </select>
            </label>
          </div>

          <!-- Daftar Baris IF (Dinamis: bisa ditambah / dikurangi) -->
          <div class="flex flex-col gap-gutter-sm">
            <div class="flex items-center justify-between gap-gutter-sm">
              <span class="font-label text-label-sm font-semibold text-on-surface-card uppercase tracking-wide">IF — Kondisi Gejala &amp; Bobot CF Pakar</span>
              <button type="button" id="btn-add-if-row"
                      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-amber-pill text-on-amber-pill hover:bg-wood-amber hover:text-on-wood-amber font-label text-label-sm transition-colors cursor-pointer">
                <span class="material-symbols-outlined text-[16px]">add</span>
                <span>Tambah Baris IF</span>
              </button>
            </div>

            <div id="if-rows-container" class="flex flex-col gap-gutter-sm">
              <!-- Baris default pertama -->
              <div class="if-row grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-end p-gutter-md rounded-md bg-surface border border-outline-subtle">
                <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-sm text-on-surface-muted">Kode Rule</span>
                  <input type="text" name="rules[0][kode_rule]" value="{{ $nextRuleCode }}" placeholder="{{ $nextRuleCode }}" required
                         class="rule-code-input w-full px-gutter-md py-2 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
                </label>

                <label class="md:col-span-7 flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-sm text-on-surface-muted">IF Pertanyaan Survey (Gejala)</span>
                  <select name="rules[0][kode_gejala]" required
                          class="w-full px-gutter-md py-2 rounded-md bg-surface-input text-on-surface-input font-body text-body-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
                    @foreach($gejala as $g)
                      <option value="{{ $g->kode }}">{{ $g->kode }} — {{ $g->nama }}</option>
                    @endforeach
                  </select>
                </label>

                <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-sm text-on-surface-muted">CF Pakar (0.1–1)</span>
                  <input type="number" name="rules[0][cf_pakar]" step="0.01" min="0.1" max="1.0" value="0.80" required
                         class="w-full px-2.5 py-2 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
                </label>

                <div class="md:col-span-1 flex justify-end">
                  <button type="button" title="Hapus baris IF"
                          class="btn-remove-if-row inline-flex items-center justify-center w-full md:w-10 h-10 rounded-md text-on-surface-muted hover:text-on-danger-container hover:bg-danger-container transition-colors cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed"
                          disabled>
                    <span class="material-symbols-outlined text-[18px]">remove_circle</span>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm pt-gutter-xs">
            <p class="font-body text-body-sm text-on-surface-muted">
              Tips: Beberapa gejala IF yang mengarah ke kerusakan THEN yang sama akan digabung otomatis dengan rumus <span class="font-mono text-mono-sm">CF combine</span>.
            </p>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-md bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover transition-colors cursor-pointer shadow-sm font-label text-label-lg shrink-0">
              <span class="material-symbols-outlined text-[18px]">save</span>
              <span>Simpan Aturan Baru</span>
            </button>
          </div>
        @endif
      </form>
    @endif

    <!-- CARD 2: EDITOR PENUH ATURAN IF-THEN YANG SUDAH ADA -->
    <div class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] overflow-hidden">
      <header class="px-gutter-lg py-gutter-md border-b border-outline-subtle bg-surface flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
        <div>
          <span class="font-label text-label-md text-on-surface-card">Editor Matriks Aturan (IF–THEN) &amp; Bobot Pakar</span>
          <p class="font-body text-body-sm text-on-surface-muted">
            {{ $isPakar ? 'Ubah Kode Rule, gejala IF, target THEN, maupun nilai CF langsung pada baris yang ingin disesuaikan lalu klik Simpan.' : 'Seluruh aturan aktif saat ini.' }}
          </p>
        </div>

        <div class="flex items-center gap-gutter-sm shrink-0">
          <select id="filter-rule-kerusakan" aria-label="Filter berdasarkan kerusakan"
                  class="px-3 py-1.5 rounded-full bg-surface-card text-on-surface-card border border-outline font-label text-label-sm focus:outline-none focus:border-wood-amber">
            <option value="">Semua Kerusakan ({{ $aturan->count() }})</option>
            @foreach($kerusakan as $p)
              <option value="{{ $p->kode }}">{{ $p->kode }} — {{ \Illuminate\Support\Str::limit($p->nama, 26) }} ({{ ($aturanByKerusakan->get($p->kode, collect()))->count() }})</option>
            @endforeach
          </select>
        </div>
      </header>

      @if($aturan->isEmpty())
        <div class="p-card-pad text-center font-body text-body-md text-on-surface-muted">
          Belum ada aturan IF–THEN yang terdaftar. Tambahkan aturan pertama pada formulir di atas.
        </div>
      @else
        <div id="rules-list" class="divide-y divide-outline-subtle">
          @foreach($aturan as $r)
            <div class="p-gutter-lg flex flex-col gap-gutter-md rule-card hover:bg-surface/40 transition-colors"
                 data-kerusakan="{{ $r->kode_kerusakan }}">

              @if($isPakar)
                <!-- Form Edit Aturan (Kode Rule + IF + THEN + CF Pakar) -->
                <form id="update-rule-{{ $r->id }}" action="{{ route('pakar.aturan.update', $r->id) }}" method="POST"
                      class="grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-end rule-edit-form">
                  @csrf
                  @method('PUT')
                  <button type="submit" hidden aria-hidden="true"></button>

                  <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-on-surface-muted">Kode Rule</span>
                    <input type="text" name="kode_rule" value="{{ $r->kode_rule }}" required
                           class="rule-field-kode w-full px-gutter-md py-2 rounded-md bg-amber-pill/60 text-on-amber-pill font-mono text-mono-sm font-bold border border-outline focus:bg-surface-input focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
                  </label>

                  <label class="md:col-span-4 flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-on-surface-muted">IF — Gejala / Pertanyaan Survey</span>
                    <select name="kode_gejala" required
                            class="rule-field-if w-full px-gutter-md py-2 rounded-md bg-surface-input text-on-surface-input font-body text-body-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
                      @foreach($gejala as $g)
                        <option value="{{ $g->kode }}" {{ $r->kode_gejala === $g->kode ? 'selected' : '' }}>
                          {{ $g->kode }} — {{ $g->nama }}
                        </option>
                      @endforeach
                    </select>
                  </label>

                  <label class="md:col-span-4 flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-on-surface-muted">THEN — Hasil Diagnosa Kerusakan</span>
                    <select name="kode_kerusakan" required
                            class="rule-field-then w-full px-gutter-md py-2 rounded-md bg-surface-input text-on-surface-input font-body text-body-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
                      @foreach($kerusakan as $p)
                        <option value="{{ $p->kode }}" {{ $r->kode_kerusakan === $p->kode ? 'selected' : '' }}>
                          {{ $p->kode }} — {{ $p->nama }} ({{ $p->kategori }})
                        </option>
                      @endforeach
                    </select>
                  </label>

                  <label class="md:col-span-2 flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-on-surface-muted">CF Pakar</span>
                    <input type="number" name="cf_pakar" step="0.01" min="0.1" max="1.0" value="{{ number_format($r->cf_pakar, 2, '.', '') }}" required
                           class="rule-field-cf w-full px-gutter-md py-2 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm font-bold border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
                  </label>
                </form>

                <!-- Baris Pratinjau Logika & Tombol Simpan / Hapus (Sibling, tanpa nested form) -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm pt-gutter-sm border-t border-outline-subtle/70">
                  <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="rule-preview inline-flex items-center gap-1.5 font-mono text-mono-sm text-on-surface-muted">
                      <strong>{{ $r->kode_rule }}:</strong> IF {{ $r->kode_gejala }} &rarr; THEN {{ $r->kode_kerusakan }} (CF = {{ number_format($r->cf_pakar, 2, '.', '') }})
                    </span>

                    @if($r->kerusakan)
                      <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $r->kerusakan->kategori === 'Retur Supplier' ? 'bg-danger-container text-on-danger-container' : 'bg-amber-pill text-on-amber-pill' }}">
                        {{ $r->kerusakan->kategori }}
                      </span>
                    @endif

                    <span class="rule-dirty-badge hidden px-2.5 py-0.5 rounded-full bg-info-container text-on-info-container font-label text-label-sm">
                      Perubahan belum disimpan
                    </span>
                  </div>

                  <div class="flex items-center justify-end gap-gutter-xs shrink-0">
                    <button type="submit" form="update-rule-{{ $r->id }}"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover font-label text-label-sm transition-colors cursor-pointer">
                      <span class="material-symbols-outlined text-[16px]">save</span>
                      <span>Simpan</span>
                    </button>

                    <form action="{{ route('pakar.aturan.destroy', $r->id) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus aturan {{ $r->kode_rule }} (IF {{ $r->kode_gejala }} → THEN {{ $r->kode_kerusakan }})?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit"
                              class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-on-surface-muted hover:text-on-danger-container hover:bg-danger-container font-label text-label-sm transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">delete</span>
                        <span>Hapus</span>
                      </button>
                    </form>
                  </div>
                </div>
              @else
                <!-- Mode Pantau Admin (Read-Only) -->
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-gutter-sm">
                  <div class="flex flex-wrap items-center gap-gutter-sm">
                    <span class="px-2.5 py-1 rounded-sm bg-amber-pill text-on-amber-pill font-mono text-mono-sm font-bold">{{ $r->kode_rule }}</span>
                    <span class="font-body text-body-sm text-on-surface-card">
                      <strong class="font-mono">IF {{ $r->kode_gejala }}</strong> ({{ $r->gejala->nama ?? '-' }})
                      <span class="mx-1 text-on-surface-muted">&rarr;</span>
                      <strong class="font-mono text-on-amber-pill">THEN {{ $r->kode_kerusakan }}</strong> ({{ $r->kerusakan->nama ?? '-' }})
                    </span>
                  </div>
                  <div class="flex items-center gap-gutter-sm shrink-0">
                    @if($r->kerusakan)
                      <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $r->kerusakan->kategori === 'Retur Supplier' ? 'bg-danger-container text-on-danger-container' : 'bg-amber-pill text-on-amber-pill' }}">
                        {{ $r->kerusakan->kategori }}
                      </span>
                    @endif
                    <span class="px-2.5 py-1 rounded-sm bg-surface border border-outline-subtle font-mono text-mono-sm font-bold text-on-surface-card">
                      CF: {{ number_format($r->cf_pakar, 2) }}
                    </span>
                  </div>
                </div>
              @endif
            </div>
          @endforeach
        </div>
      @endif
    </div>

    <!-- CARD 3: RINGKASAN ALUR LOGIKA KAIDAH PRODUKSI (AUTO-GROUPED PER KERUSAKAN) -->
    <div class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] overflow-hidden">
      <header class="px-gutter-lg py-gutter-md border-b border-outline-subtle bg-surface">
        <h3 class="font-headline text-title-md text-on-surface-card">Ringkasan Alur Logika Kaidah Produksi (Aktif di Mesin Diagnosa)</h3>
        <p class="font-body text-body-sm text-on-surface-muted">Otomatis berubah mengikuti penambahan, pengeditan, atau penghapusan aturan di atas.</p>
      </header>

      <div class="divide-y divide-outline-subtle">
        @foreach($kerusakan as $p)
          @php $groupRules = $aturanByKerusakan->get($p->kode, collect()); @endphp
          <div class="p-gutter-lg flex flex-col gap-gutter-xs">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
              <span class="font-title text-title-md text-on-surface-card">
                <strong class="font-mono text-on-amber-pill">{{ $p->kode }}</strong> — {{ $p->nama }}
              </span>
              <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $p->kategori === 'Retur Supplier' ? 'bg-danger-container text-on-danger-container' : 'bg-amber-pill text-on-amber-pill' }}">
                {{ $p->kategori }}
              </span>
            </div>

            @if($groupRules->isEmpty())
              <p class="font-body text-body-sm text-on-error-container">
                Belum memiliki kondisi IF — tambahkan minimal satu gejala untuk mengaktifkan diagnosa {{ $p->kode }}.
              </p>
            @else
              <p class="font-mono text-mono-sm text-on-surface-muted leading-relaxed">
                <strong class="text-on-surface-card">IF</strong>
                @foreach($groupRules as $idx => $gr)
                  <span class="inline-flex items-center px-2 py-0.5 rounded bg-surface border border-outline-subtle text-on-surface-card my-0.5">
                    {{ $gr->kode_gejala }} (CF {{ number_format($gr->cf_pakar, 2) }})
                  </span>
                  @if($idx < $groupRules->count() - 1)
                    <span class="text-on-amber-pill font-bold mx-1">ATAU</span>
                  @endif
                @endforeach
                <strong class="text-on-amber-pill ml-1">THEN {{ $p->kode }}</strong>
              </p>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- TAB PANEL 3: 3. KATEGORI KERUSAKAN (THEN) & SOP                       -->
  <!-- ===================================================================== -->
  <section id="panel-kategori" role="tabpanel" aria-labelledby="tab-kategori" hidden class="flex flex-col gap-gutter-lg">

    @if($isPakar)
      <form action="{{ route('pakar.kerusakan.store') }}" method="POST"
            class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col gap-gutter-md">
        @csrf
        <div class="flex items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-[20px] text-wood-amber" aria-hidden="true">add_circle</span>
          <h2 class="font-headline text-title-md text-on-surface-card">Tambah Kategori Kerusakan &amp; SOP Baru</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md">
          <label class="md:col-span-2 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">Kode</span>
            <input type="text" name="kode" value="{{ old('kode', $nextKerusakanCode) }}" placeholder="{{ $nextKerusakanCode }}" required
                   class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline">
          </label>
          <label class="md:col-span-6 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">Nama Jenis Kerusakan</span>
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Kerusakan Elektronik / Preamp" required
                   class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline">
          </label>
          <label class="md:col-span-4 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">Kategori Keputusan</span>
            <select name="kategori" required
                    class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline">
              <option value="Perbaikan Mandiri">Perbaikan Mandiri</option>
              <option value="Retur Supplier">Retur Supplier (Otomatis Reject)</option>
            </select>
          </label>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-end gap-gutter-md">
          <label class="flex-1 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">Langkah SOP Penanganan (Pisahkan tiap langkah dengan baris baru)</span>
            <textarea name="sop_perbaikan" rows="2" placeholder="1. Langkah pertama...&#10;2. Langkah kedua..." required
                      class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-sm border border-outline">{{ old('sop_perbaikan') }}</textarea>
          </label>
          <button type="submit"
                  class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-md bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover transition-colors cursor-pointer shadow-sm font-label text-label-lg shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah</span>
          </button>
        </div>
      </form>
    @endif

    <div class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] overflow-hidden">
      <header class="px-gutter-lg py-gutter-md border-b border-outline-subtle bg-surface flex items-center justify-between gap-gutter-md">
        <span class="font-label text-label-md text-on-surface-card">Daftar Kategori Kerusakan &amp; Panduan SOP</span>
        <span class="font-label text-label-sm text-on-surface-muted tabular-nums">{{ $kerusakan->count() }} kategori</span>
      </header>

      <div class="divide-y divide-outline-subtle">
        @foreach($kerusakan as $p)
          <div class="p-gutter-lg flex flex-col gap-gutter-md">
            @if($isPakar)
              <form id="update-kerusakan-{{ $p->kode }}" action="{{ route('pakar.kerusakan.update', $p->kode) }}" method="POST" class="flex flex-col gap-gutter-md">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-center">
                  <div class="md:col-span-2 flex items-center gap-gutter-xs">
                    <span class="px-2.5 py-1 rounded-sm bg-amber-pill text-on-amber-pill font-mono text-mono-sm font-bold">{{ $p->kode }}</span>
                  </div>
                  <div class="md:col-span-6">
                    <input type="text" name="nama" value="{{ $p->nama }}" required
                           class="w-full px-gutter-md py-2 rounded-md bg-surface-input text-on-surface-input font-title text-title-md border border-outline-subtle focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
                  </div>
                  <div class="md:col-span-4">
                    <select name="kategori"
                            class="w-full px-gutter-md py-2 rounded-md bg-surface-input text-on-surface-input font-label text-label-md border border-outline-subtle focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
                      <option value="Perbaikan Mandiri" {{ $p->kategori === 'Perbaikan Mandiri' ? 'selected' : '' }}>Perbaikan Mandiri</option>
                      <option value="Retur Supplier" {{ $p->kategori === 'Retur Supplier' ? 'selected' : '' }}>Retur Supplier</option>
                    </select>
                  </div>
                </div>

                <textarea name="sop_perbaikan" rows="3" required
                          class="w-full px-gutter-md py-2.5 rounded-md bg-surface text-on-surface-card font-body text-body-sm border border-outline-subtle focus:bg-surface-input focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 leading-relaxed">{{ $p->sop_perbaikan }}</textarea>
              </form>

              <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <span class="font-body text-body-sm text-on-surface-muted">
                  Jumlah aturan IF terhubung: <strong class="text-on-surface-card">{{ ($aturanByKerusakan->get($p->kode, collect()))->count() }}</strong>
                </span>

                <div class="flex items-center gap-gutter-xs">
                  <button type="submit" form="update-kerusakan-{{ $p->kode }}"
                          class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded-md bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover font-label text-label-sm transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Simpan {{ $p->kode }}</span>
                  </button>

                  <form action="{{ route('pakar.kerusakan.destroy', $p->kode) }}" method="POST" class="inline"
                        onsubmit="return confirm('Hapus kategori kerusakan {{ $p->kode }} beserta seluruh aturan IF-THEN terkait?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded-md text-on-surface-muted hover:text-on-danger-container hover:bg-danger-container font-label text-label-sm transition-colors cursor-pointer">
                      <span class="material-symbols-outlined text-[18px]">delete</span>
                      <span>Hapus</span>
                    </button>
                  </form>
                </div>
              </div>
            @else
              <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <div class="flex items-center gap-gutter-sm">
                  <span class="px-2.5 py-1 rounded-sm bg-amber-pill text-on-amber-pill font-mono text-mono-sm">{{ $p->kode }}</span>
                  <h3 class="font-title text-title-md text-on-surface-card">{{ $p->nama }}</h3>
                </div>
                <span class="px-3 py-1 rounded-full font-label text-label-sm {{ $p->kategori === 'Retur Supplier' ? 'bg-danger-container text-on-danger-container' : 'bg-amber-pill text-on-amber-pill' }}">
                  {{ $p->kategori }}
                </span>
              </div>
              <p class="font-body text-body-sm text-on-surface-muted whitespace-pre-line leading-relaxed">{{ $p->sop_perbaikan }}</p>
            @endif
          </div>
        @endforeach
      </div>
    </div>
  </section>

</div>

<script>
  (function () {
    // 1. Navigasi Tab + Simpan Tab Aktif
    const tabs = document.querySelectorAll('[role="tab"]');
    const panels = document.querySelectorAll('[role="tabpanel"]');

    function activateTab(tabId) {
      const targetTab = document.getElementById(tabId);
      if (!targetTab) return;
      const targetPanelId = targetTab.getAttribute('aria-controls');

      tabs.forEach(function (t) {
        t.setAttribute('aria-selected', 'false');
        t.classList.remove('border-wood-amber', 'text-on-amber-pill');
        t.classList.add('border-transparent', 'text-on-surface-muted');
      });

      targetTab.setAttribute('aria-selected', 'true');
      targetTab.classList.remove('border-transparent', 'text-on-surface-muted');
      targetTab.classList.add('border-wood-amber', 'text-on-amber-pill');

      panels.forEach(function (p) {
        p.hidden = p.id !== targetPanelId;
      });

      localStorage.setItem('bilary_pakar_active_tab', tabId);
    }

    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        activateTab(tab.id);
      });
    });

    const savedTab = localStorage.getItem('bilary_pakar_active_tab');
    if (savedTab && document.getElementById(savedTab)) {
      activateTab(savedTab);
    }

    // 2. Tambah / Kurangi Baris IF Dinamis pada Form Tambah Aturan
    const gejalaList = @json($gejalaJson);
    const addBtn = document.getElementById('btn-add-if-row');
    const container = document.getElementById('if-rows-container');
    let rowIndex = 1;

    function getNextRuleCode() {
      let maxNum = 0;
      document.querySelectorAll('.rule-field-kode, .rule-code-input').forEach(function (el) {
        const num = parseInt((el.value || '').replace(/\D/g, ''), 10);
        if (!isNaN(num) && num > maxNum) maxNum = num;
      });
      const next = maxNum + 1;
      return 'R' + (next < 10 ? '0' + next : String(next));
    }

    function syncRemoveButtons() {
      if (!container) return;
      const rows = container.querySelectorAll('.if-row');
      rows.forEach(function (row) {
        const btn = row.querySelector('.btn-remove-if-row');
        if (btn) btn.disabled = rows.length <= 1;
      });
    }

    if (addBtn && container && gejalaList.length > 0) {
      addBtn.addEventListener('click', function () {
        const idx = rowIndex++;
        const row = document.createElement('div');
        row.className = 'if-row grid grid-cols-1 md:grid-cols-12 gap-gutter-sm items-end p-gutter-md rounded-md bg-surface border border-outline-subtle';

        // Input Kode Rule
        const lblCode = document.createElement('label');
        lblCode.className = 'md:col-span-2 flex flex-col gap-gutter-xs';
        lblCode.innerHTML = '<span class="font-label text-label-sm text-on-surface-muted">Kode Rule</span>';
        const inpCode = document.createElement('input');
        inpCode.type = 'text';
        inpCode.name = 'rules[' + idx + '][kode_rule]';
        inpCode.value = getNextRuleCode();
        inpCode.required = true;
        inpCode.className = 'rule-code-input w-full px-gutter-md py-2 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20';
        lblCode.appendChild(inpCode);

        // Select IF Gejala
        const lblIf = document.createElement('label');
        lblIf.className = 'md:col-span-7 flex flex-col gap-gutter-xs';
        lblIf.innerHTML = '<span class="font-label text-label-sm text-on-surface-muted">IF Pertanyaan Survey (Gejala)</span>';
        const selIf = document.createElement('select');
        selIf.name = 'rules[' + idx + '][kode_gejala]';
        selIf.required = true;
        selIf.className = 'w-full px-gutter-md py-2 rounded-md bg-surface-input text-on-surface-input font-body text-body-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20';
        gejalaList.forEach(function (g) {
          const opt = document.createElement('option');
          opt.value = g.kode;
          opt.textContent = g.kode + ' — ' + g.nama;
          selIf.appendChild(opt);
        });
        lblIf.appendChild(selIf);

        // Input CF Pakar
        const lblCf = document.createElement('label');
        lblCf.className = 'md:col-span-2 flex flex-col gap-gutter-xs';
        lblCf.innerHTML = '<span class="font-label text-label-sm text-on-surface-muted">CF Pakar (0.1–1)</span>';
        const inpCf = document.createElement('input');
        inpCf.type = 'number';
        inpCf.name = 'rules[' + idx + '][cf_pakar]';
        inpCf.step = '0.01';
        inpCf.min = '0.1';
        inpCf.max = '1.0';
        inpCf.value = '0.80';
        inpCf.required = true;
        inpCf.className = 'w-full px-2.5 py-2 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20';
        lblCf.appendChild(inpCf);

        // Tombol Hapus Baris IF
        const actWrap = document.createElement('div');
        actWrap.className = 'md:col-span-1 flex justify-end';
        const rmBtn = document.createElement('button');
        rmBtn.type = 'button';
        rmBtn.title = 'Hapus baris IF';
        rmBtn.className = 'btn-remove-if-row inline-flex items-center justify-center w-full md:w-10 h-10 rounded-md text-on-surface-muted hover:text-on-danger-container hover:bg-danger-container transition-colors cursor-pointer';
        rmBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">remove_circle</span>';
        actWrap.appendChild(rmBtn);

        row.appendChild(lblCode);
        row.appendChild(lblIf);
        row.appendChild(lblCf);
        row.appendChild(actWrap);
        container.appendChild(row);
        syncRemoveButtons();
      });

      container.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-remove-if-row');
        if (!btn || btn.disabled) return;
        const row = btn.closest('.if-row');
        if (row) {
          row.remove();
          syncRemoveButtons();
        }
      });
    }

    // 3. Pratinjau Langsung & Indikator "Perubahan belum disimpan" pada tiap aturan
    document.querySelectorAll('.rule-card').forEach(function (card) {
      const form = card.querySelector('.rule-edit-form');
      if (!form) return;

      const fKode = form.querySelector('.rule-field-kode');
      const fIf   = form.querySelector('.rule-field-if');
      const fThen = form.querySelector('.rule-field-then');
      const fCf   = form.querySelector('.rule-field-cf');
      const preview = card.querySelector('.rule-preview');
      const dirtyBadge = card.querySelector('.rule-dirty-badge');

      function updatePreview() {
        const k = (fKode.value || '').toUpperCase();
        const i = fIf.value || '';
        const t = fThen.value || '';
        const c = parseFloat(fCf.value || 0).toFixed(2);
        if (preview) {
          preview.textContent = '';
          const strong = document.createElement('strong');
          strong.textContent = k + ':';
          preview.appendChild(strong);
          preview.appendChild(document.createTextNode(' IF ' + i + ' → THEN ' + t + ' (CF = ' + c + ')'));
        }
        if (dirtyBadge) dirtyBadge.classList.remove('hidden');
        card.setAttribute('data-kerusakan', t);
      }

      [fKode, fIf, fThen, fCf].forEach(function (el) {
        if (el) {
          el.addEventListener('input', updatePreview);
          el.addEventListener('change', updatePreview);
        }
      });
    });

    // 4. Filter Daftar Aturan berdasarkan Kategori Kerusakan
    const filterSelect = document.getElementById('filter-rule-kerusakan');
    if (filterSelect) {
      filterSelect.addEventListener('change', function () {
        const val = filterSelect.value;
        document.querySelectorAll('.rule-card').forEach(function (card) {
          card.style.display = (!val || card.getAttribute('data-kerusakan') === val) ? '' : 'none';
        });
      });
    }
  })();
</script>
@endsection