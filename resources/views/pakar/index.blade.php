@extends('layouts.app')

@section('title', 'Kelola Survey & Pakar — Bilary Guitar QC System')

@section('content')
@php
  $isPakar = Auth::user()->role === 'pakar';
@endphp

<div class="w-full max-w-5xl mx-auto flex flex-col gap-gutter-lg">

  <!-- Page Header -->
  <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
      <h1 class="font-headline text-headline-lg text-on-surface text-balance">
        {{ $isPakar ? 'Kelola Survey & Basis Pengetahuan Pakar' : 'Referensi Instrumen Survey & Aturan Pakar' }}
      </h1>
      <p class="font-body text-body-md text-on-surface-muted text-pretty">
        {{ $isPakar
            ? 'Perbarui daftar gejala inspeksi, bobot keyakinan aturan pakar, serta panduan perbaikan bengkel.'
            : 'Mode pantau (Read-Only). Seluruh perubahan instrumen survey dan aturan dikelola oleh Pakar.' }}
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
    <div class="px-gutter-lg py-gutter-md rounded-lg bg-error-container text-on-error-container font-body text-body-sm flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[20px]">error</span>
      <span>{{ $errors->first() }}</span>
    </div>
  @endif

  <!-- Tabbed Navigation -->
  <div class="border-b border-outline-subtle overflow-x-auto">
    <div role="tablist" aria-label="Pengaturan Basis Pengetahuan" class="flex items-center gap-gutter-lg min-w-max">
      <button id="tab-gejala" role="tab" type="button" aria-selected="true" aria-controls="panel-gejala"
              class="pb-gutter-md border-b-2 border-wood-amber text-on-amber-pill font-label text-label-md transition-colors duration-state-change ease-state-change cursor-pointer whitespace-nowrap">
        1. Pertanyaan Survey (Gejala)
      </button>

      <button id="tab-aturan" role="tab" type="button" aria-selected="false" aria-controls="panel-aturan"
              class="pb-gutter-md border-b-2 border-transparent text-on-surface-muted hover:text-on-surface font-label text-label-md transition-colors duration-state-change ease-state-change cursor-pointer whitespace-nowrap">
        2. Aturan &amp; Bobot Pakar
      </button>

      <button id="tab-kategori" role="tab" type="button" aria-selected="false" aria-controls="panel-kategori"
              class="pb-gutter-md border-b-2 border-transparent text-on-surface-muted hover:text-on-surface font-label text-label-md transition-colors duration-state-change ease-state-change cursor-pointer whitespace-nowrap">
        3. Kategori Kerusakan &amp; SOP
      </button>
    </div>
  </div>

  <!-- ===================================================================== -->
  <!-- TAB PANEL 1: 1. PERTANYAAN SURVEY (GEJALA)                            -->
  <!-- ===================================================================== -->
  <section id="panel-gejala" role="tabpanel" aria-labelledby="tab-gejala" class="flex flex-col gap-gutter-lg">

    @if($isPakar)
      <!-- Inline "+ Tambah Pertanyaan Survey Baru" Bar -->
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
            <input type="text" name="kode" placeholder="G16" required
                   class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline placeholder:text-on-surface-muted focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors">
          </label>

          <label class="flex-1 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">Pertanyaan / Indikator Pemeriksaan</span>
            <input type="text" name="nama" placeholder="Contoh: Tuning machine terasa longgar atau senar cepat fals" required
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

    <!-- Daftar Pertanyaan Survey Aktif -->
    <div class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] overflow-hidden">
      <header class="px-gutter-lg py-gutter-md border-b border-outline-subtle bg-surface flex items-center justify-between gap-gutter-md">
        <span class="font-label text-label-md text-on-surface-card">Daftar Pertanyaan Survey Aktif</span>
        <span class="font-label text-label-sm text-on-surface-muted tabular-nums">{{ $gejala->count() }} item gejala</span>
      </header>

      <ul class="divide-y divide-outline-subtle">
        @foreach($gejala as $g)
          <li class="px-gutter-lg py-gutter-md flex flex-col sm:flex-row sm:items-center gap-gutter-md hover:bg-surface transition-colors">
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
                    onsubmit="return confirm('Hapus pertanyaan survey {{ $g->kode }}? Aturan terkait juga akan terhapus.')">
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
          </li>
        @endforeach
      </ul>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- TAB PANEL 2: 2. ATURAN & BOBOT PAKAR (IF-THEN & CF PAKAR)             -->
  <!-- ===================================================================== -->
  <section id="panel-aturan" role="tabpanel" aria-labelledby="tab-aturan" hidden class="flex flex-col gap-gutter-lg">

    @if($isPakar)
      <form action="{{ route('pakar.aturan.store') }}" method="POST"
            class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col gap-gutter-md">
        @csrf
        <div class="flex items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-[20px] text-wood-amber" aria-hidden="true">add_circle</span>
          <h2 class="font-headline text-title-md text-on-surface-card">Tambah Aturan Diagnosa (IF-THEN) Baru</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
          <label class="md:col-span-2 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">Kode Rule</span>
            <input type="text" name="kode_rule" placeholder="R16" required
                   class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
          </label>

          <label class="md:col-span-4 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">IF Pertanyaan Survey (Gejala)</span>
            <select name="kode_gejala" required
                    class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
              @foreach($gejala as $g)
                <option value="{{ $g->kode }}">{{ $g->kode }} — {{ \Illuminate\Support\Str::limit($g->nama, 42) }}</option>
              @endforeach
            </select>
          </label>

          <label class="md:col-span-3 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">THEN Hasil Kerusakan</span>
            <select name="kode_kerusakan" required
                    class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
              @foreach($kerusakan as $p)
                <option value="{{ $p->kode }}">{{ $p->kode }} — {{ $p->nama }}</option>
              @endforeach
            </select>
          </label>

          <label class="md:col-span-1 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">CF Pakar</span>
            <input type="number" name="cf_pakar" step="0.05" min="0.1" max="1.0" value="0.80" required
                   class="w-full px-2.5 py-2.5 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
          </label>

          <div class="md:col-span-2">
            <button type="submit"
                    class="w-full inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-md bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover transition-colors cursor-pointer shadow-sm font-label text-label-lg">
              <span class="material-symbols-outlined text-[18px]">add</span>
              <span>Tambah</span>
            </button>
          </div>
        </div>
      </form>
    @endif

    <!-- Daftar Matriks Aturan -->
    <div class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] overflow-hidden">
      <header class="px-gutter-lg py-gutter-md border-b border-outline-subtle bg-surface flex items-center justify-between gap-gutter-md">
        <span class="font-label text-label-md text-on-surface-card">Matriks Aturan Produksi (IF-THEN) &amp; Bobot Pakar</span>
        <span class="font-label text-label-sm text-on-surface-muted tabular-nums">{{ $aturan->count() }} aturan aktif</span>
      </header>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-surface border-b border-outline-subtle">
              <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase">Rule</th>
              <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase">Gejala (IF)</th>
              <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase">Kerusakan (THEN)</th>
              <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase">Bobot CF</th>
              @if($isPakar)
                <th class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase text-right">Aksi</th>
              @endif
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-subtle">
            @foreach($aturan as $r)
              <tr class="hover:bg-surface transition-colors">
                <td class="px-gutter-lg py-gutter-md whitespace-nowrap">
                  <span class="px-2.5 py-1 rounded-sm bg-amber-pill text-on-amber-pill font-mono text-mono-sm">{{ $r->kode_rule }}</span>
                </td>
                <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-on-surface-card">
                  <strong class="font-mono text-mono-sm">{{ $r->kode_gejala }}</strong> — {{ $r->gejala->nama }}
                </td>
                <td class="px-gutter-lg py-gutter-md">
                  <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-md text-on-surface-card">
                      <strong class="font-mono text-mono-sm text-on-amber-pill">{{ $r->kode_kerusakan }}</strong> — {{ $r->kerusakan->nama }}
                    </span>
                    <span class="inline-flex self-start px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $r->kerusakan->kategori === 'Retur Supplier' ? 'bg-danger-container text-on-danger-container' : 'bg-amber-pill text-on-amber-pill' }}">
                      {{ $r->kerusakan->kategori }}
                    </span>
                  </div>
                </td>

                @if($isPakar)
                  <td class="px-gutter-lg py-gutter-md whitespace-nowrap">
                    <form action="{{ route('pakar.aturan.update', $r->id) }}" method="POST" class="inline-flex items-center gap-gutter-xs">
                      @csrf
                      @method('PUT')
                      <input type="hidden" name="kode_kerusakan" value="{{ $r->kode_kerusakan }}">
                      <input type="hidden" name="kode_gejala" value="{{ $r->kode_gejala }}">
                      <input type="number" name="cf_pakar" step="0.05" min="0.1" max="1.0" value="{{ number_format($r->cf_pakar, 2) }}"
                             class="w-20 px-2.5 py-1.5 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20">
                      <button type="submit" title="Simpan Bobot"
                              class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md text-on-surface-muted hover:text-on-amber-pill hover:bg-amber-pill font-label text-label-sm transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span>Simpan</span>
                      </button>
                    </form>
                  </td>
                  <td class="px-gutter-lg py-gutter-md text-right whitespace-nowrap">
                    <form action="{{ route('pakar.aturan.destroy', $r->id) }}" method="POST" class="inline"
                          onsubmit="return confirm('Hapus aturan {{ $r->kode_rule }}?')">
                      @csrf
                      @method('DELETE')
                      <button type="submit" title="Hapus"
                              class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md text-on-surface-muted hover:text-on-danger-container hover:bg-danger-container font-label text-label-sm transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">delete</span>
                        <span>Hapus</span>
                      </button>
                    </form>
                  </td>
                @else
                  <td class="px-gutter-lg py-gutter-md font-mono text-mono-sm font-bold text-on-surface-card">
                    {{ number_format($r->cf_pakar, 2) }}
                  </td>
                @endif
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ===================================================================== -->
  <!-- TAB PANEL 3: 3. KATEGORI KERUSAKAN & SOP                              -->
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
            <input type="text" name="kode" placeholder="P09" required
                   class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-mono text-mono-sm border border-outline">
          </label>
          <label class="md:col-span-6 flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-on-surface-muted">Nama Jenis Kerusakan</span>
            <input type="text" name="nama" placeholder="Contoh: Kerusakan Elektronik / Preamp" required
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
                      class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-sm border border-outline"></textarea>
          </label>
          <button type="submit"
                  class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-md bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover transition-colors cursor-pointer shadow-sm font-label text-label-lg shrink-0">
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span>Tambah</span>
          </button>
        </div>
      </form>
    @endif

    <!-- Daftar Kategori Kerusakan & SOP -->
    <div class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] overflow-hidden">
      <header class="px-gutter-lg py-gutter-md border-b border-outline-subtle bg-surface flex items-center justify-between gap-gutter-md">
        <span class="font-label text-label-md text-on-surface-card">Daftar Kerusakan (P01–P08) &amp; Panduan SOP</span>
        <span class="font-label text-label-sm text-on-surface-muted tabular-nums">{{ $kerusakan->count() }} kategori</span>
      </header>

      <div class="divide-y divide-outline-subtle">
        @foreach($kerusakan as $p)
          <div class="p-gutter-lg flex flex-col gap-gutter-md">
            @if($isPakar)
              <form action="{{ route('pakar.kerusakan.update', $p->kode) }}" method="POST" class="flex flex-col gap-gutter-md">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-center">
                  <div class="md:col-span-2">
                    <span class="px-2.5 py-1 rounded-sm bg-amber-pill text-on-amber-pill font-mono text-mono-sm">{{ $p->kode }}</span>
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

                <div class="flex items-center justify-end gap-gutter-sm">
                  <button type="submit"
                          class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded-md bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover font-label text-label-sm transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    <span>Simpan Perubahan {{ $p->kode }}</span>
                  </button>
                </div>
              </form>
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

    // Pulihkan tab aktif terakhir setelah submit/reload
    const savedTab = localStorage.getItem('bilary_pakar_active_tab');
    if (savedTab && document.getElementById(savedTab)) {
      activateTab(savedTab);
    }
  })();
</script>
@endsection