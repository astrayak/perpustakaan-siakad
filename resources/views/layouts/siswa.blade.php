
<!DOCTYPE html>
<html lang="id" data-ds-app="perpustakaan" data-ds-palette="4">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Siswa - Perpustakaan')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome & SweetAlert2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Tailwind & Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Culling: kartu di luar layar tidak dirender sampai mendekati viewport. */
        .cull-card {
            content-visibility: auto;
            contain-intrinsic-size: 320px;
        }

        /* =====================================
           GLOBAL RESPONSIVE
        ===================================== */

        * {
            box-sizing: border-box;
        }

        html {
            width: 100%;
            min-height: 100%;
            font-size: 15px;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        body {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            overflow-x: hidden;
            background-color: var(--color-canvas);
            color: var(--color-heading);
            font-family: 'Inter', sans-serif;
        }

        img {
            max-width: 100%;
            height: auto;
        }

        button,
        input,
        select,
        textarea {
            max-width: 100%;
            font: inherit;
        }

        /* =====================================
           PENYESUAIAN WARNA TEMA
        ===================================== */

        .bg-\[\#111827\],
        .bg-gray-900,
        .bg-gray-900,
        [class*="from-\[\#111827\]"],
        [class*="from-indigo-"],
        [class*="from-purple-"] {
            background: var(--color-primary) !important;
            background-image: none !important;
            color: var(--color-on-primary) !important;
        }

        .hover\:bg-\[\#1f2937\]:hover,
        .hover\:bg-indigo-700:hover,
        .hover\:bg-purple-700:hover {
            background-color: color-mix(
                in srgb,
                var(--color-primary) 86%,
                #000000
            ) !important;
        }

        .text-\[\#111827\],
        .text-gray-900,
        .text-gray-900 {
            color: var(--color-primary) !important;
        }

        .bg-\[\#111827\]\/10,
        .bg-gray-100,
        .bg-indigo-100,
        .bg-gray-100,
        .bg-purple-100 {
            background-color: var(--color-accent-tint) !important;
            color: var(--color-primary) !important;
        }

        /* =====================================
           NAVBAR RESPONSIVE
        ===================================== */

        .siswa-navbar {
            position: sticky;
            top: 0;
            z-index: 30;
            width: 100%;
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            background: color-mix(
                in srgb,
                var(--color-base) 92%,
                transparent
            );
            border-bottom: 1.5px solid var(--color-border);
        }

        .siswa-navbar-container {
            width: 100%;
            max-width: 1280px;
            margin: 0 auto;
            padding: 10px 16px;
            display: grid;
            grid-template-columns: 1fr auto;
            grid-template-areas:
                "brand right"
                "nav nav";
            align-items: center;
            gap: 8px 12px;
        }

        .siswa-brand {
            grid-area: brand;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--color-heading);
            font-size: 18px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
        }

        .siswa-brand-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: var(--color-primary);
            color: var(--color-on-primary);
        }

        .siswa-nav {
            grid-area: nav;
            width: 100%;
            display: flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: 6px;
            overflow-x: auto;
            scrollbar-width: none;
        }

        .siswa-nav::-webkit-scrollbar {
            display: none;
        }

        .siswa-nav a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 9px 12px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .siswa-nav a:hover {
            background: var(--color-accent-tint);
            color: var(--color-primary) !important;
        }

        /* =====================================
           PROFIL & LOGOUT
        ===================================== */

        .siswa-navbar-right {
            grid-area: right;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
            min-width: 0;
            flex-wrap: wrap;
        }

        /* Pilihan bahasa: ID di kiri, EN di kanan */
        .lang-switch {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            padding: 3px;
            border-radius: 999px;
            background: var(--color-canvas);
            border: 1.5px solid var(--color-border);
            flex-shrink: 0;
        }

        .lang-switch a {
            min-width: 34px;
            padding: 4px 8px;
            border-radius: 999px;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: var(--color-muted);
            transition: background 160ms ease, color 160ms ease;
        }

        .lang-switch a.is-active {
            background: var(--color-primary);
            color: var(--color-on-primary);
        }

        .lang-switch .lang-sep {
            font-size: 10px;
            color: var(--color-border);
            user-select: none;
        }

        .siswa-navbar-right > .lang-switch {
            margin-right: 0;
        }

        /* Sembunyikan jam di HP agar bar atas ringkas; tampil di tablet ke atas. */
        @media (max-width: 639px) {
            .siswa-timebar {
                display: none;
            }
        }

        /* Jam WITA & hitung mundur jatuh tempo */
        .siswa-timebar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            color: var(--color-muted);
        }

        .siswa-timebar > span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 999px;
            background: var(--color-canvas);
            border: 1px solid var(--color-border);
            white-space: nowrap;
        }

        .siswa-timebar b {
            color: var(--color-heading);
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .siswa-profile {
            display: flex;
            align-items: center;
            gap: 9px;
            min-width: 0;
            padding: 6px 11px;
            border-radius: 30px;
            background: var(--color-canvas);
            border: 1.5px solid var(--color-border);
            margin-left: auto;
        }

        .siswa-avatar {
            width: 28px;
            height: 28px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 12px;
            font-weight: 700;
            background: var(--color-accent);
            color: var(--color-on-accent);
        }

        .siswa-profile-name {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            font-size: 13px;
            font-weight: 600;
            color: var(--color-heading);
        }

        .siswa-logout-form {
            margin: 0;
            flex-shrink: 0;
        }

        .siswa-logout-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 38px;
            padding: 9px 13px;
            border-radius: 11px;
            background: var(--color-canvas);
            border: 1.5px solid var(--color-border);
            color: var(--color-body);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .siswa-logout-button:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: white;
        }

        /* =====================================
           MAIN CONTENT
        ===================================== */

        .siswa-main {
            width: 100%;
            max-width: 1280px;
            min-width: 0;
            flex: 1;
            margin: 0 auto;
            padding: 20px 16px 28px;
        }

        .siswa-main > * {
            max-width: 100%;
        }

        /* =====================================
           FOOTER
        ===================================== */

        .siswa-footer {
            width: 100%;
            padding: 18px 16px;
            text-align: center;
            font-size: 12px;
            color: var(--color-muted);
            border-top: 1px solid var(--color-border);
        }

        /* Tabel data */
        .table-shell {
            background: #ffffff;
            border: 1px solid var(--color-border);
            border-radius: 12px;
            overflow: hidden;
        }

        .table-shell .table-scroll {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .data-table thead th {
            padding: 10px 14px;
            background: #fafafa;
            border-bottom: 1px solid var(--color-border);
            color: var(--color-muted);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            text-align: left;
            white-space: nowrap;
        }

        .data-table tbody td {
            padding: 11px 14px;
            border-bottom: 1px solid #f1f5f9;
            color: var(--color-body);
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .data-table tbody tr:hover {
            background: #fafafa;
        }

        .data-table .cell-no {
            width: 48px;
            color: var(--color-muted);
            font-variant-numeric: tabular-nums;
        }

        .data-table .cell-actions {
            text-align: right;
            white-space: nowrap;
        }

        .data-table .cell-empty {
            padding: 40px 14px;
            text-align: center;
            color: var(--color-muted);
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--color-muted);
            white-space: nowrap;
        }

        .status::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            flex-shrink: 0;
        }

        .status-green { color: #047857; }
        .status-amber { color: #b45309; }
        .status-red { color: #b91c1c; }
        .status-blue { color: #1d4ed8; }
        .status-gray { color: var(--color-muted); }

        /* Transisi halaman ringan */
        @view-transition {
            navigation: auto;
        }

        ::view-transition-old(root) {
            animation: halaman-keluar 120ms ease-out both;
        }

        ::view-transition-new(root) {
            animation: halaman-masuk 180ms ease-out both;
        }

        @keyframes halaman-keluar {
            to { opacity: 0; }
        }

        @keyframes halaman-masuk {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .siswa-main {
            animation: halaman-masuk 200ms ease-out both;
        }

        .app-toast {
            border-radius: 10px !important;
            box-shadow: 0 10px 30px rgba(17, 24, 39, 0.12) !important;
            font-family: 'Inter', sans-serif;
        }

        @media (prefers-reduced-motion: reduce) {
            .siswa-main { animation: none; }
            ::view-transition-old(root),
            ::view-transition-new(root) { animation: none; }
        }

        /* =====================================
           TABLET
        ===================================== */

        @media (min-width: 640px) {
            .siswa-navbar-container {
                display: flex;
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                padding: 10px 24px;
            }

            .siswa-nav {
                width: auto;
            }

            .siswa-navbar-right {
                width: auto;
                justify-content: flex-end;
                flex-wrap: nowrap;
            }

            .siswa-navbar-right > .lang-switch {
                margin-right: 0;
            }

            .siswa-main {
                padding: 26px 24px 32px;
            }
        }

        /* =====================================
           LAPTOP & DESKTOP
        ===================================== */

        @media (min-width: 1024px) {
            .siswa-navbar-container {
                padding-left: 32px;
                padding-right: 32px;
            }

            .siswa-main {
                padding: 28px 32px 36px;
            }
        }

        /* =====================================
           HP KECIL
        ===================================== */

        @media (max-width: 380px) {
            .siswa-navbar-container {
                padding-left: 12px;
                padding-right: 12px;
            }

            .siswa-brand {
                font-size: 16px;
            }

            .siswa-nav a {
                padding: 8px 10px;
                font-size: 12px;
            }

            .siswa-profile {
                padding: 5px 8px;
            }

            .siswa-profile-name {
                max-width: 125px;
                font-size: 12px;
            }

            .siswa-logout-button {
                padding: 8px 10px;
                font-size: 12px;
            }

            .siswa-main {
                padding: 16px 12px 24px;
            }
        }

        /* =====================================
           AKSESIBILITAS
        ===================================== */

        a:focus-visible,
        button:focus-visible,
        input:focus-visible {
            outline: 3px solid var(--color-primary);
            outline-offset: 3px;
        }
    </style>
</head>

<body class="min-h-screen flex flex-col overflow-x-hidden">

    @php
        // Tanggal jatuh tempo terdekat milik siswa yang sedang login.
        $siswaJatuhTempo = auth()->user()?->peminjamans()
            ->where('status', 'dipinjam')
            ->whereNotNull('tanggal_jatuh_tempo')
            ->min('tanggal_jatuh_tempo');
    @endphp

    <!-- =====================================
         TOP NAVBAR SISWA
    ====================================== -->

    <header class="siswa-navbar">

        <div class="siswa-navbar-container">

            <!-- BRAND -->

            <a href="{{ url('/siswa') }}" class="siswa-brand">

                <span class="siswa-brand-icon">
                    <i class="fa-solid fa-book-open text-sm"></i>
                </span>

                <span>Perpus.</span>

            </a>

            <!-- Navigasi -->

            <nav class="siswa-nav" aria-label="Navigasi Siswa">

                    <a href="{{ url('/siswa') }}"
                       style="{{ request()->is('siswa') || request()->is('siswa/berita*')
                            ? 'background: var(--color-primary); color: var(--color-on-primary);'
                            : 'color: var(--color-body);' }}">

                        <i class="fa-solid fa-house mr-2"></i>
                        {{ __('ui.home') }}

                    </a>

                    <a href="{{ url('/siswa/buku') }}"
                       style="{{ request()->is('siswa/buku*')
                            ? 'background: var(--color-primary); color: var(--color-on-primary);'
                            : 'color: var(--color-body);' }}">

                        <i class="fa-solid fa-book-open mr-2"></i>
                        {{ __('ui.catalog') }}

                    </a>

                    <a href="{{ url('/siswa/peminjaman') }}"
                       style="{{ request()->is('siswa/peminjaman*')
                            ? 'background: var(--color-primary); color: var(--color-on-primary);'
                            : 'color: var(--color-body);' }}">

                        <i class="fa-solid fa-clock-rotate-left mr-2"></i>
                        {{ __('ui.history') }}

                    </a>

                    <a href="{{ url('/siswa/bantuan') }}"
                       style="{{ request()->is('siswa/bantuan*')
                            ? 'background: var(--color-primary); color: var(--color-on-primary);'
                            : 'color: var(--color-body);' }}">

                        <i class="fa-solid fa-headset mr-2"></i>
                        {{ __('ui.help') }}

                    </a>

                </nav>

            <!-- PROFIL & LOGOUT -->

            <div class="siswa-navbar-right">

                <!-- Jam WITA & hitung mundur jatuh tempo -->
                <div class="siswa-timebar">
                    <span title="Waktu Indonesia Tengah">
                        <i class="fa-regular fa-clock"></i>
                        <b id="wita-clock">{{ __('ui.loading_time') }}</b>
                    </span>
                    <span title="Hitung mundur jatuh tempo peminjaman terdekat">
                        <i class="fa-solid fa-hourglass-half"></i>
                        Jatuh tempo
                        <b id="due-countdown" data-due="{{ $siswaJatuhTempo ?? '' }}">&mdash;</b>
                    </span>
                </div>

                <!-- Pilihan bahasa: ID di kiri, EN di kanan -->
                <div class="lang-switch" role="group" aria-label="{{ __('ui.language') }}">
                    <a href="{{ route('bahasa.ganti', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'is-active' : '' }}"
                       title="{{ __('ui.language_id') }}">ID</a>
                    <span class="lang-sep">-</span>
                    <a href="{{ route('bahasa.ganti', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'is-active' : '' }}"
                       title="{{ __('ui.language_en') }}">EN</a>
                </div>

                <!-- Profil -->

                <div class="siswa-profile">

                    <span class="siswa-avatar">

                        {{ strtoupper(substr(auth()->user()->name ?? 'S', 0, 1)) }}

                    </span>

                    <span class="siswa-profile-name">

                        {{ auth()->user()->name ?? 'Siswa' }}

                    </span>

                </div>

                <!-- Logout -->

                <form method="POST"
                      action="{{ route('logout') }}"
                      class="siswa-logout-form">

                    @csrf

                    <button type="submit" class="siswa-logout-button">

                        <i class="fa-solid fa-right-from-bracket"></i>

                        <span>{{ __('ui.logout') }}</span>

                    </button>

                </form>

            </div>

        </div>

    </header>


    <!-- =====================================
         KONTEN UTAMA SISWA
    ====================================== -->

    <main class="siswa-main">

        @yield('content')

    </main>


    <!-- =====================================
         FOOTER
    ====================================== -->

    <footer class="siswa-footer">

        &copy; {{ date('Y') }} Sistem Perpustakaan. {{ __('ui.footer_rights') }}

    </footer>


    <!-- =====================================
         JAM WITA & HITUNG MUNDUR
    ====================================== -->

    <script>
        (function () {
            function updateClock() {
                const el = document.getElementById('wita-clock');
                if (! el) return;

                el.innerText = new Date().toLocaleString('id-ID', {
                    timeZone: 'Asia/Makassar',
                    weekday: 'long',
                    day: 'numeric',
                    month: 'short',
                    year: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                }) + ' WITA';
            }

            function updateCountdown() {
                const el = document.getElementById('due-countdown');
                if (! el) return;

                const tanggal = el.dataset.due;
                if (! tanggal) {
                    el.innerText = 'Tidak ada';
                    return;
                }

                const sisa = new Date(tanggal + 'T23:59:59+08:00').getTime() - Date.now();

                if (sisa <= 0) {
                    el.innerText = 'Terlambat';
                    return;
                }

                const hari = Math.floor(sisa / 86400000);
                const jam = Math.floor(sisa / 3600000) % 24;
                const menit = Math.floor(sisa / 60000) % 60;
                const detik = Math.floor(sisa / 1000) % 60;
                const dua = (angka) => String(angka).padStart(2, '0');

                el.innerText = (hari > 0 ? hari + ' hari ' : '') + dua(jam) + ':' + dua(menit) + ':' + dua(detik);
            }

            updateClock();
            updateCountdown();
            setInterval(updateClock, 1000);
            setInterval(updateCountdown, 1000);
        })();
    </script>

    @stack('scripts')


    <!-- =====================================
         SWEETALERT2 GLOBAL
    ====================================== -->

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const primaryColor = getComputedStyle(document.documentElement)
                .getPropertyValue('--color-primary')
                .trim() || '#5c7057';


            // Notifikasi mengambang (tidak menempel di halaman)
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3200,
                timerProgressBar: true,
                customClass: { popup: 'app-toast' },
                didOpen: function (toast) {
                    toast.addEventListener('mouseenter', Swal.stopTimer);
                    toast.addEventListener('mouseleave', Swal.resumeTimer);
                }
            });

            @php
                $pesanSukses = session('success');
                $pesanSukses = $pesanSukses ? (\App\Support\Terjemahan::teks($pesanSukses) ?? $pesanSukses) : null;

                $pesanError = session('error');
                $pesanError = $pesanError ? (\App\Support\Terjemahan::teks($pesanError) ?? $pesanError) : null;

                $pesanStatus = match (session('status')) {
                    'profile-updated' => 'Profil berhasil diperbarui.',
                    'password-updated' => 'Password berhasil diperbarui.',
                    'verification-link-sent' => 'Tautan verifikasi baru sudah dikirim ke email Anda.',
                    default => session('status'),
                };
                $pesanStatus = $pesanStatus ? (\App\Support\Terjemahan::teks($pesanStatus) ?? $pesanStatus) : null;
            @endphp

            @if($pesanSukses)
                Toast.fire({ icon: 'success', title: @json($pesanSukses) });
            @endif

            @if($pesanError)
                Toast.fire({ icon: 'error', title: @json($pesanError), timer: 4600 });
            @endif

            @if($pesanStatus)
                Toast.fire({ icon: 'success', title: @json($pesanStatus) });
            @endif

            // Dialog konfirmasi bawaan browser ikut bahasa antarmuka.
            const kamusKonfirmasi = @json(app()->getLocale() === 'en' ? trans('konfirmasi') : []);
            const konfirmasiAsli = window.confirm;
            window.confirm = function (pesan) {
                const terjemah = kamusKonfirmasi[pesan]
                    || pesan.replace(/^Pasang pembaruan (.+) sekarang\?$/, 'Install update $1 now?');
                return konfirmasiAsli.call(window, terjemah);
            };

        });
    </script>

</body>
</html>
