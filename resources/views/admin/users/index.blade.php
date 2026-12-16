@extends('layouts.app')

@section('title', 'Kelola Akun Pengguna — Bilary Guitar QC System')

@section('content')
<div class="w-full max-w-6xl mx-auto flex flex-col gap-gutter-lg">

  <!-- Page Header -->
  <header class="flex flex-col gap-gutter-xs">
    <h1 class="font-headline text-headline-lg text-on-surface text-balance">Kelola Akun Pengguna</h1>
    <p class="font-body text-body-md text-on-surface-muted text-pretty">
      Tambahkan akun baru dan atur hak akses staf QC, Pakar Luthier, serta Administrator sistem.
    </p>
  </header>

  @if($errors->any())
    <div class="px-gutter-lg py-gutter-md rounded-lg bg-error-container text-on-error-container font-body text-body-sm flex items-center gap-gutter-sm">
      <span class="material-symbols-outlined text-[20px]">error</span>
      <span>{{ $errors->first() }}</span>
    </div>
  @endif

  <!-- Top Section: Tambah Akun Pengguna Baru -->
  <section aria-labelledby="add-user-title" class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg p-gutter-lg sm:p-gutter-xl shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] flex flex-col gap-gutter-lg">
    <header class="flex flex-col gap-gutter-xs">
      <h2 id="add-user-title" class="font-headline text-headline-md text-on-surface-card">Tambah Akun Pengguna Baru</h2>
      <p class="font-body text-body-sm text-on-surface-muted">Lengkapi data pengguna dan tentukan peran akses sebelum menyimpan akun.</p>
    </header>

    <form action="{{ route('admin.users.store') }}" method="POST" class="flex flex-col gap-gutter-lg">
      @csrf

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md">
        <!-- Nama Lengkap -->
        <label class="w-full flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-on-surface-card">Nama Lengkap</span>
          <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Andi Kusuma" required
                 class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline placeholder:text-on-surface-muted focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors duration-state-change ease-state-change">
        </label>

        <!-- Email -->
        <label class="w-full flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-on-surface-card">Email</span>
          <input type="email" name="email" value="{{ old('email') }}" inputmode="email" placeholder="nama@bilaryguitar.com" required
                 class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline placeholder:text-on-surface-muted focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors duration-state-change ease-state-change">
        </label>

        <!-- Role Dropdown -->
        <label class="w-full flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-on-surface-card">Peran Pengguna</span>
          <select name="role" required
                  class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors duration-state-change ease-state-change">
            <option value="qc" {{ old('role') === 'qc' ? 'selected' : '' }}>Karyawan QC</option>
            <option value="pakar" {{ old('role') === 'pakar' ? 'selected' : '' }}>Pakar / Luthier</option>
            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
          </select>
        </label>

        <!-- Kata Sandi -->
        <label class="w-full flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-on-surface-card">Kata Sandi</span>
          <input type="password" name="password" placeholder="Minimal 6 karakter" required
                 class="w-full px-gutter-md py-2.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline placeholder:text-on-surface-muted focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors duration-state-change ease-state-change">
        </label>
      </div>

      <div class="flex justify-end">
        <button type="submit"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-gutter-sm px-gutter-xl py-3 rounded-md bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wood-amber focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change cursor-pointer shadow-sm">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
          <span class="font-label text-label-lg">Simpan Akun</span>
        </button>
      </div>
    </form>
  </section>

  <!-- Bottom Section: User Directory Table -->
  <section aria-labelledby="directory-title" class="bg-surface-card text-on-surface-card border border-outline-subtle rounded-lg shadow-[0_10px_30px_-10px_rgba(15,23,42,0.06)] overflow-hidden">
    <header class="px-gutter-lg py-gutter-lg border-b border-outline-subtle flex items-center justify-between gap-gutter-md">
      <h2 id="directory-title" class="font-headline text-headline-md text-on-surface-card">Daftar Akun Pengguna</h2>
      <span class="font-label text-label-sm text-on-surface-muted tabular-nums">{{ $users->count() }} pengguna terdaftar</span>
    </header>

    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-surface border-b border-outline-subtle">
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase tracking-wide">Pengguna</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase tracking-wide">Email</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase tracking-wide">Peran</th>
            <th scope="col" class="px-gutter-lg py-gutter-md font-label text-label-sm text-on-surface-muted uppercase tracking-wide text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-subtle">
          @foreach($users as $u)
            @php
              $inisial = collect(explode(' ', $u->name))
                  ->filter()
                  ->take(2)
                  ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                  ->implode('');

              if ($u->role === 'admin') {
                  $badgeClasses = 'bg-purple-container text-on-purple-container';
                  $roleLabel = 'Administrator';
              } elseif ($u->role === 'pakar') {
                  $badgeClasses = 'bg-amber-pill text-on-amber-pill';
                  $roleLabel = 'Pakar / Luthier';
              } else {
                  $badgeClasses = 'bg-info-container text-on-info-container';
                  $roleLabel = 'Karyawan QC';
              }
            @endphp

            <tr class="hover:bg-surface transition-colors duration-state-change ease-state-change">
              <td class="px-gutter-lg py-gutter-md whitespace-nowrap">
                <div class="flex items-center gap-gutter-sm">
                  <span class="w-9 h-9 rounded-full {{ $badgeClasses }} inline-flex items-center justify-center shrink-0 font-label text-label-sm" aria-hidden="true">
                    {{ $inisial }}
                  </span>
                  <span class="font-title text-title-md text-on-surface-card">{{ $u->name }}</span>
                </div>
              </td>

              <td class="px-gutter-lg py-gutter-md font-body text-body-md text-on-surface-muted whitespace-nowrap">
                {{ $u->email }}
              </td>

              <td class="px-gutter-lg py-gutter-md whitespace-nowrap">
                <span class="inline-flex items-center px-3 py-1 rounded-full {{ $badgeClasses }} font-label text-label-sm">
                  {{ $roleLabel }}
                </span>
              </td>

              <td class="px-gutter-lg py-gutter-md text-right whitespace-nowrap">
                @if($u->id !== Auth::id())
                  <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="inline"
                        onsubmit="return confirm('Hapus permanen akun {{ $u->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" aria-label="Hapus akun {{ $u->name }}" title="Hapus akun"
                            class="inline-flex items-center justify-center p-gutter-sm rounded-md text-on-surface-muted hover:text-on-danger-container hover:bg-danger-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wood-amber transition-colors duration-state-change ease-state-change cursor-pointer">
                      <span class="material-symbols-outlined text-[20px]" aria-hidden="true">delete</span>
                    </button>
                  </form>
                @else
                  <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-surface text-on-surface-muted border border-outline-subtle font-label text-label-sm">
                    Akun Aktif
                  </span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

</div>
@endsection