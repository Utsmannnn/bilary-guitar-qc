<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Bilary Guitar QC System')</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'wood-amber': '#D97706',
            'on-wood-amber': '#2F1500',
            'wood-amber-hover': '#B56100',
            'wood-amber-tint': '#FFEDE3',
            'on-wood-amber-tint': '#4D2600',
            'amber-pill': '#FEF3C7',
            'on-amber-pill': '#B45309',
            'surface': '#F8F9FA',
            'on-surface': '#1E293B',
            'on-surface-muted': '#505F76',
            'surface-card': '#FFFFFF',
            'on-surface-card': '#1E293B',
            'surface-sidebar': '#FFFFFF',
            'on-surface-sidebar': '#1E293B',
            'surface-input': '#FFFFFF',
            'on-surface-input': '#1E293B',
            'outline': '#CBD5E1',
            'outline-subtle': '#E5E7EB',
            'success': '#15803D',
            'on-success': '#FFFFFF',
            'success-accent': '#16A34A',
            'success-container': '#DCFCE7',
            'on-success-container': '#166534',
            'danger-accent': '#DC2626',
            'danger-container': '#FEE2E2',
            'on-danger-container': '#B91C1C',
            'info-container': '#DBEAFE',
            'on-info-container': '#1E40AF',
            'purple-container': '#F3E8FF',
            'on-purple-container': '#6B21A8',
            'error': '#BA1A1A',
            'on-error': '#FFFFFF',
            'error-container': '#FFEDEA',
            'on-error-container': '#410002',
          },
          borderRadius: {
            'sm': '6px',
            'DEFAULT': '10px',
            'md': '10px',
            'lg': '16px',
            'xl': '20px',
            'full': '9999px',
          },
          spacing: {
            'gutter-xs': '4px',
            'gutter-sm': '8px',
            'gutter-md': '16px',
            'gutter-lg': '24px',
            'gutter-xl': '32px',
            'card-pad': '40px',
            'section': '48px',
            'page-margin': '24px',
          },
          fontFamily: {
            'metric': ['"Inter"', 'sans-serif'],
            'headline': ['"Inter"', 'sans-serif'],
            'title': ['"Inter"', 'sans-serif'],
            'body': ['"Inter"', 'sans-serif'],
            'label': ['"Inter"', 'sans-serif'],
            'mono': ['"Source Code Pro"', 'monospace'],
          },
          fontSize: {
            'metric-lg': ['32px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '700' }],
            'headline-lg': ['28px', { lineHeight: '34px', letterSpacing: '-0.4px', fontWeight: '700' }],
            'headline-md': ['22px', { lineHeight: '28px', letterSpacing: '-0.25px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'body-md': ['15px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['13px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['15px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'label-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
            'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '500' }],
            'mono-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
          },
          transitionDuration: {
            'state-change': '150ms',
            'surface-enter': '250ms',
          },
          transitionTimingFunction: {
            'state-change': 'ease-out',
            'surface-enter': 'cubic-bezier(0.2, 0, 0, 1)',
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    .material-symbols-outlined {
      display: inline-block;
      width: 1em;
      height: 1em;
      line-height: 1 !important;
      box-sizing: content-box;
      overflow: hidden;
      white-space: nowrap;
      direction: ltr;
      vertical-align: middle;
    }
    [hidden] { display: none !important; }
    @media print {
      .no-print { display: none !important; }
      body { background-color: #ffffff !important; color: #000000 !important; }
    }
  </style>
</head>
<body class="bg-surface text-on-surface font-body antialiased">

  @php
    $user = Auth::user();
    $role = $user->role;
    $inisial = collect(explode(' ', $user->name))
        ->filter()
        ->take(2)
        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
        ->implode('');
  @endphp

  <div class="min-h-screen bg-surface flex flex-col lg:flex-row">

    <!-- Left Sidebar Navigation -->
    <aside class="w-full lg:w-64 shrink-0 bg-surface-sidebar text-on-surface-sidebar border-b lg:border-b-0 lg:border-r border-outline-subtle p-gutter-lg flex flex-col justify-between gap-gutter-lg no-print lg:sticky lg:top-0 lg:h-screen lg:self-start">
      <div class="flex flex-col gap-gutter-xl lg:min-h-0 lg:overflow-y-auto">
        <!-- Brand Mark -->
        <div class="flex items-center gap-gutter-sm px-gutter-xs">
          <div class="w-10 h-10 rounded-md bg-wood-amber-tint text-on-wood-amber-tint border border-outline-subtle flex items-center justify-center shrink-0" aria-hidden="true">
            <svg class="w-6 h-6 text-wood-amber" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M16 3C10.4 3 5.5 6.2 5.5 11.4C5.5 18.2 11.2 25.4 16 29C20.8 25.4 26.5 18.2 26.5 11.4C26.5 6.2 21.6 3 16 3Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
              <path d="M12.2 15.2L14.8 17.8L20 12.2" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          <div class="flex flex-col">
            <span class="font-headline text-title-md text-on-surface-sidebar">Bilary Guitar</span>
            <span class="font-body text-label-sm text-on-surface-muted">Sistem Pakar QC</span>
          </div>
        </div>

        <!-- Navigation Menu Dinamis sesuai Role -->
        <nav aria-label="Menu Utama" class="flex flex-row lg:flex-col gap-gutter-xs overflow-x-auto">
          <!-- Dashboard -->
          <a href="{{ route('dashboard') }}"
             class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded-full font-label text-label-md transition-colors duration-state-change ease-state-change whitespace-nowrap {{ request()->routeIs('dashboard') ? 'bg-amber-pill text-on-amber-pill' : 'text-on-surface-muted hover:text-on-surface hover:bg-surface' }}">
            <span class="material-symbols-outlined text-[20px]" style="{{ request()->routeIs('dashboard') ? "font-variation-settings: 'FILL' 1;" : '' }}">dashboard</span>
            <span>{{ $role === 'qc' ? 'Dashboard Saya' : 'Dashboard & Analitik' }}</span>
          </a>

          <!-- Khusus Karyawan QC: Isi Survey -->
          @if($role === 'qc')
            <a href="{{ route('inspeksi.create') }}"
               class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded-full font-label text-label-md transition-colors duration-state-change ease-state-change whitespace-nowrap {{ request()->routeIs('inspeksi.create') ? 'bg-amber-pill text-on-amber-pill' : 'text-on-surface-muted hover:text-on-surface hover:bg-surface' }}">
              <span class="material-symbols-outlined text-[20px]" style="{{ request()->routeIs('inspeksi.create') ? "font-variation-settings: 'FILL' 1;" : '' }}">fact_check</span>
              <span>Isi Survey QC</span>
            </a>
          @endif

          <!-- Riwayat / Laporan Hasil QC -->
          <a href="{{ route('inspeksi.index') }}"
             class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded-full font-label text-label-md transition-colors duration-state-change ease-state-change whitespace-nowrap {{ request()->routeIs('inspeksi.index') || request()->routeIs('inspeksi.show') ? 'bg-amber-pill text-on-amber-pill' : 'text-on-surface-muted hover:text-on-surface hover:bg-surface' }}">
            <span class="material-symbols-outlined text-[20px]" style="{{ request()->routeIs('inspeksi.index') || request()->routeIs('inspeksi.show') ? "font-variation-settings: 'FILL' 1;" : '' }}">history</span>
            <span>{{ $role === 'qc' ? 'Riwayat Survey' : 'Laporan Hasil QC' }}</span>
          </a>

          <!-- Pakar (CRUD) & Admin (View Only) -->
          @if(in_array($role, ['pakar', 'admin']))
            <a href="{{ route('pakar.index') }}"
               class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded-full font-label text-label-md transition-colors duration-state-change ease-state-change whitespace-nowrap {{ request()->routeIs('pakar.*') ? 'bg-amber-pill text-on-amber-pill' : 'text-on-surface-muted hover:text-on-surface hover:bg-surface' }}">
              <span class="material-symbols-outlined text-[20px]" style="{{ request()->routeIs('pakar.*') ? "font-variation-settings: 'FILL' 1;" : '' }}">tune</span>
              <span>{{ $role === 'pakar' ? 'Kelola Survey & Pakar' : 'Referensi Survey' }}</span>
            </a>
          @endif

          <!-- Khusus Admin: Kelola Akun Pengguna -->
          @if($role === 'admin')
            <a href="{{ route('admin.users.index') }}"
               class="inline-flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded-full font-label text-label-md transition-colors duration-state-change ease-state-change whitespace-nowrap {{ request()->routeIs('admin.users.*') ? 'bg-amber-pill text-on-amber-pill' : 'text-on-surface-muted hover:text-on-surface hover:bg-surface' }}">
              <span class="material-symbols-outlined text-[20px]" style="{{ request()->routeIs('admin.users.*') ? "font-variation-settings: 'FILL' 1;" : '' }}">group</span>
              <span>Kelola Akun Pengguna</span>
            </a>
          @endif
        </nav>
      </div>

      <!-- Staff Profile & Logout Footer -->
      <div class="flex flex-col gap-gutter-sm pt-gutter-md border-t border-outline-subtle px-gutter-xs shrink-0">
        <div class="flex items-center gap-gutter-sm">
          <div class="w-9 h-9 rounded-full bg-amber-pill text-on-amber-pill flex items-center justify-center shrink-0 font-label text-label-sm">
            <span>{{ $inisial }}</span>
          </div>
          <div class="flex flex-col min-w-0">
            <span class="font-label text-label-md text-on-surface-sidebar truncate">{{ $user->name }}</span>
            <span class="font-body text-label-sm text-on-surface-muted truncate">
              {{ $role === 'qc' ? 'Karyawan QC' : ($role === 'pakar' ? 'Pakar Luthier' : 'Administrator') }}
            </span>
          </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit"
                  class="w-full inline-flex items-center gap-gutter-sm px-gutter-md py-2 rounded-full text-on-surface-muted hover:text-on-danger-container hover:bg-danger-container/60 font-label text-label-sm transition-colors duration-state-change ease-state-change cursor-pointer">
            <span class="material-symbols-outlined text-[18px]">logout</span>
            <span>Keluar dari Sistem</span>
          </button>
        </form>
      </div>
    </aside>

    <!-- Main Workspace -->
    <main class="flex-1 min-w-0 flex flex-col">
      <div class="w-full max-w-6xl mx-auto px-page-margin py-gutter-xl flex flex-col gap-gutter-xl">

        @if(session('success'))
          <div class="px-gutter-lg py-gutter-md rounded-lg bg-success-container text-on-success-container font-body text-body-sm flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-[20px]">check_circle</span>
            <span>{{ session('success') }}</span>
          </div>
        @endif

        @if(session('error'))
          <div class="px-gutter-lg py-gutter-md rounded-lg bg-danger-container text-on-danger-container font-body text-body-sm flex items-center gap-gutter-sm">
            <span class="material-symbols-outlined text-[20px]">error</span>
            <span>{{ session('error') }}</span>
          </div>
        @endif

        @yield('content')

      </div>
    </main>

  </div>

</body>
</html>