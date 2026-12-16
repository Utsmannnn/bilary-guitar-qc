<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk — Bilary Guitar QC System</title>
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
  </style>
</head>
<body class="bg-surface-card text-on-surface font-body antialiased">

  <main class="min-h-screen bg-surface-card grid grid-cols-1 lg:grid-cols-2">

    <!-- Left Side: Clean Form Area -->
    <section class="bg-surface-card text-on-surface-card p-gutter-lg sm:p-card-pad lg:p-section flex flex-col justify-between gap-gutter-xl">

      <!-- Top-Left Brand Header -->
      <header class="flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
          <div class="w-10 h-10 rounded-md bg-wood-amber-tint text-on-wood-amber-tint border border-outline-subtle flex items-center justify-center shrink-0" aria-hidden="true">
            <svg class="w-6 h-6 text-wood-amber" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M16 3C10.4 3 5.5 6.2 5.5 11.4C5.5 18.2 11.2 25.4 16 29C20.8 25.4 26.5 18.2 26.5 11.4C26.5 6.2 21.6 3 16 3Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="2" stroke-linejoin="round"></path>
              <path d="M12.2 15.2L14.8 17.8L20 12.2" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </div>
          <div class="flex items-center gap-gutter-sm">
            <span class="font-headline text-title-md text-on-surface-card">Bilary Guitar</span>
            <span class="px-2.5 py-0.5 rounded-full bg-amber-pill text-on-amber-pill font-label text-label-sm tracking-wide">QC SYSTEM</span>
          </div>
        </div>
      </header>

      <!-- Centered Form Container -->
      <div class="w-full max-w-md mx-auto flex flex-col gap-gutter-xl my-auto py-gutter-lg">
        <div class="flex flex-col gap-gutter-sm">
          <h1 class="font-headline text-headline-lg text-on-surface-card text-balance">Selamat Datang Kembali</h1>
          <p class="font-body text-body-md text-on-surface-muted text-pretty">Silakan masuk untuk melakukan inspeksi kualitas atau memantau laporan bengkel.</p>
        </div>

        <form id="login-form" action="{{ route('login.post') }}" method="POST" class="flex flex-col gap-gutter-lg" novalidate>
          @csrf

          <div class="flex flex-col gap-gutter-md">
            <!-- Email Pengguna with Mail Icon -->
            <label class="w-full flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface-card">Email Pengguna</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-[20px] text-on-surface-muted absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
                <input id="email-input" name="email" type="email" value="{{ old('email') }}" autocomplete="username" inputmode="email" placeholder="nama@bilaryguitar.com" required class="w-full pl-11 pr-gutter-md py-3.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline placeholder:text-on-surface-muted focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors duration-state-change ease-state-change">
              </div>
            </label>

            <!-- Kata Sandi with Lock Icon & Show/Hide Eye Toggle -->
            <label class="w-full flex flex-col gap-gutter-xs">
              <span class="font-label text-label-md text-on-surface-card">Kata Sandi</span>
              <div class="relative flex items-center">
                <span class="material-symbols-outlined text-[20px] text-on-surface-muted absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
                <input id="password-input" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required class="w-full pl-11 pr-12 py-3.5 rounded-md bg-surface-input text-on-surface-input font-body text-body-md border border-outline placeholder:text-on-surface-muted focus:outline-none focus:border-wood-amber focus:ring-2 focus:ring-wood-amber/20 transition-colors duration-state-change ease-state-change">
                <button id="toggle-password-btn" type="button" aria-label="Tampilkan kata sandi" aria-pressed="false" class="absolute right-2 inline-flex items-center justify-center p-gutter-sm rounded-sm text-on-surface-muted hover:text-on-surface hover:bg-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wood-amber transition-colors duration-state-change ease-state-change cursor-pointer">
                  <span id="toggle-password-icon" class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                </button>
              </div>
            </label>
          </div>

          <!-- Inline Form Feedback (Terintegrasi dengan Validasi Laravel & Client-Side) -->
          <div id="form-feedback" role="alert" {{ $errors->any() ? '' : 'hidden' }} class="px-gutter-md py-gutter-sm rounded-md bg-error-container text-on-error-container font-body text-body-sm">
            <span id="form-feedback-text">{{ $errors->first() }}</span>
          </div>

          <!-- Primary Submit Button -->
          <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-full bg-wood-amber text-on-wood-amber hover:bg-wood-amber-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-wood-amber focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change cursor-pointer shadow-sm">
            <span class="font-label text-label-lg">Masuk ke Sistem</span>
          </button>
        </form>
      </div>

      <!-- Bottom Divider with 3 Subtle Role Indicator Pills (Klik untuk isi cepat akun demo) -->
      <footer class="w-full max-w-md mx-auto pt-gutter-lg border-t border-outline-subtle flex flex-wrap items-center justify-center gap-gutter-sm">
        <button type="button" onclick="quickFill('qc@bilaryguitar.com')" title="Isi akun Karyawan QC" class="px-3 py-1 rounded-full bg-surface text-on-surface-muted hover:border-wood-amber hover:text-on-surface border border-outline-subtle font-label text-label-sm transition-colors cursor-pointer">Karyawan QC</button>
        <button type="button" onclick="quickFill('pakar@bilaryguitar.com')" title="Isi akun Pakar Luthier" class="px-3 py-1 rounded-full bg-surface text-on-surface-muted hover:border-wood-amber hover:text-on-surface border border-outline-subtle font-label text-label-sm transition-colors cursor-pointer">Pakar Luthier</button>
        <button type="button" onclick="quickFill('admin@bilaryguitar.com')" title="Isi akun Administrator" class="px-3 py-1 rounded-full bg-surface text-on-surface-muted hover:border-wood-amber hover:text-on-surface border border-outline-subtle font-label text-label-sm transition-colors cursor-pointer">Administrator</button>
      </footer>
    </section>

    <!-- Right Side: Visual Brand Showcase -->
    <section class="hidden lg:flex p-gutter-lg bg-surface-card" aria-label="Bilary Guitar Craftsmanship">
      <div class="relative w-full rounded-xl overflow-hidden flex flex-col justify-between p-card-pad border border-outline-subtle shadow-[0_10px_30px_-10px_rgba(15,23,42,0.12)]">
        <!-- Editorial Guitar Craftsmanship Photo -->
        <img src="https://lh3.googleusercontent.com/aida/ALJJyrBiEjRgpEhHCrRYLkVgsL0v926TvvGGgqPeFj9qKz7iGJ8F9HqN08aRVrepa_2bDEqs5UZol-jAPpfmBqhTmiDN9XOZVJJp5lm7XKZGPSE6w7N6HeZINs9arfYW6jmIG040l97ffYP4beam_iYkORaM0_9XjY3vmXEydrDlHbmK8-HWqA_sAF3XT3lUEiC6hoZs1efphVWkWQ-dzbL8M5_SDVQDwplDXgwTW1inwqNFEMx8L3-fNyVE6V3kDrZv51DIogncAg"
             onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1510915361894-db8b60106cb1?auto=format&fit=crop&w=1200&q=80';"
             alt="Pengerjaan gitar akustik kayu spruce dan mahoni di bengkel Bilary Guitar"
             class="absolute inset-0 w-full h-full object-cover">

        <!-- Rich Dark-Espresso and Warm-Amber Gradient Overlay -->
        <div class="absolute inset-0 bg-gradient-to-tr from-on-wood-amber/95 via-on-wood-amber/65 to-wood-amber/35" aria-hidden="true"></div>

        <!-- Subtle Minimalist Acoustic Soundwave Line Graphics -->
        <div class="relative z-10 flex items-center justify-between text-on-error/40" aria-hidden="true">
          <svg class="w-40 h-10" viewBox="0 0 160 40" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2 20H18L24 10L32 30L40 6L48 34L56 14L64 26L72 18L80 22H158" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
          <span class="font-mono text-mono-sm text-amber-pill/80">440 Hz • A4</span>
        </div>

        <!-- Editorial Copy + Floating Frosted-Glass Badge Card -->
        <div class="relative z-10 flex flex-col gap-gutter-lg mt-auto">
          <div class="flex flex-col gap-gutter-sm max-w-md">
            <h2 class="font-headline text-headline-lg text-on-error text-balance">
              Presisi Kualitas di Setiap Instrumen
            </h2>
            <p class="font-body text-body-md text-amber-pill text-pretty">
              Sistem Pakar Kendali Mutu berbasis Certainty Factor.
            </p>
          </div>

          <!-- Floating Frosted-Glass Badge Card -->
          <div class="bg-surface-card/15 backdrop-blur-md border border-on-error/25 rounded-lg p-gutter-md flex items-center gap-gutter-md">
            <span class="w-9 h-9 rounded-full bg-success-container text-on-success-container inline-flex items-center justify-center shrink-0" aria-hidden="true">
              <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check_circle</span>
            </span>
            <span class="font-label text-label-md text-on-error">
              15 Standar Inspeksi Fisik &amp; Akustik Terverifikasi
            </span>
          </div>
        </div>
      </div>
    </section>

  </main>

  <script>
    function quickFill(email) {
      document.getElementById('email-input').value = email;
      document.getElementById('password-input').value = 'password123';
      document.getElementById('form-feedback').hidden = true;
    }

    (function () {
      var passwordInput = document.getElementById('password-input');
      var toggleBtn = document.getElementById('toggle-password-btn');
      var toggleIcon = document.getElementById('toggle-password-icon');
      var loginForm = document.getElementById('login-form');
      var emailInput = document.getElementById('email-input');
      var feedbackBox = document.getElementById('form-feedback');
      var feedbackText = document.getElementById('form-feedback-text');

      if (toggleBtn && passwordInput && toggleIcon) {
        toggleBtn.addEventListener('click', function () {
          var isHidden = passwordInput.type === 'password';
          passwordInput.type = isHidden ? 'text' : 'password';
          toggleIcon.textContent = isHidden ? 'visibility_off' : 'visibility';
          toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
          toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
      }

      if (loginForm) {
        loginForm.addEventListener('submit', function (event) {
          var emailVal = emailInput ? emailInput.value.trim() : '';
          var passVal = passwordInput ? passwordInput.value.trim() : '';

          if (!emailVal || !passVal) {
            event.preventDefault();
            if (feedbackBox && feedbackText) {
              feedbackText.textContent = 'Mohon isi Email Pengguna dan Kata Sandi terlebih dahulu.';
              feedbackBox.hidden = false;
            }
          }
        });
      }
    })();
  </script>

</body>
</html>