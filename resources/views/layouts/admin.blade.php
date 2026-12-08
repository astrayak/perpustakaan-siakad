<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-ds-app="perpustakaan" data-ds-palette="4">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Perpustakaan')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">

    <!-- Font Awesome & SweetAlert2 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* =====================================
           DIALOG MENGAMBANG (TANPA LIBRARY)
           ===================================== */
        .app-modal {
            position: fixed;
            inset: 0;
            z-index: 90;
            display: grid;
            place-items: center;
            padding: 12px;
        }

        .app-modal[hidden] {
            display: none;
        }

        .app-modal-backdrop {
            position: absolute;
            inset: 0;
            background: rgba(17, 24, 39, 0.5);
        }

        .app-modal-panel {
            position: relative;
            width: 100%;
            max-height: calc(100vh - 24px);
            max-height: calc(100dvh - 24px);
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-width: none;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            box-shadow: 0 24px 64px rgba(17, 24, 39, 0.24);
        }

        /* Dialog dibuat lebar agar isi muat tanpa terlihat scrollbar. */
        .app-modal-panel::-webkit-scrollbar {
            display: none;
        }

        .app-modal-head {
            position: sticky;
            top: 0;
            z-index: 1;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 22px;
            background: #ffffff;
            border-bottom: 1px solid #f3f4f6;
        }

        .app-modal-title {
            font-size: 16px;
            font-weight: 800;
            color: #111827;
        }

        .app-modal-desc {
            margin-top: 2px;
            font-size: 12px;
            color: #6b7280;
        }

        .app-modal-x {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            flex: none;
            border-radius: 8px;
            color: #4b5563;
            background: #f3f4f6;
            font-size: 20px;
            line-height: 1;
        }

        .app-modal-x:hover {
            background: #e5e7eb;
        }

        .app-modal-body {
            padding: 18px 22px;
        }

        @media (max-width: 640px) {
            .app-modal-head {
                padding: 14px 16px;
            }

            .app-modal-body {
                padding: 14px 16px 16px;
            }

            .app-modal-title {
                font-size: 15px;
            }
        }

        body.modal-open {
            overflow: hidden;
        }

        /* Skala tampilan dibuat sedikit lebih kecil agar isi layar lebih lapang */
        html {
            font-size: 15px;
        }

        /* =====================================
           SIDEBAR (WARNA DASAR / NETRAL)
        ===================================== */
        .sidebar {
            width: 264px;
            padding: 16px 12px 14px;
            border-radius: 0 24px 24px 0;
            background: #ffffff;
            border-right: 1px solid #e5e7eb;
            box-shadow: none;
            color: #111827;
            overflow: hidden;
            transition: width 240ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-head {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 0 4px;
            margin-bottom: 14px;
        }

        .brand-logo {
            flex: 1;
            min-width: 0;
            margin: 0;
            padding: 0;
            gap: 10px;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #111827;
        }

        .brand-icon-box {
            width: 40px;
            height: 40px;
            border-radius: 13px;
            background: #111827;
            color: #ffffff;
            font-size: 17px;
            box-shadow: none;
        }

        .brand-text-wrap {
            min-width: 0;
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .brand-text {
            display: block;
            white-space: nowrap;
            color: #111827;
        }

        .brand-sub {
            display: block;
            margin-top: 3px;
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #9ca3af;
            white-space: nowrap;
        }

        .sidebar-toggle {
            width: 34px;
            height: 34px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            background: #f9fafb;
            color: #374151;
            font-size: 13px;
            transition: background 180ms ease;
        }

        .sidebar-toggle:hover {
            background: #f3f4f6;
        }

        .sidebar-menu {
            flex: 1;
            min-height: 0;
            gap: 3px;
            padding-right: 2px;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: none;
        }

        .sidebar-menu::-webkit-scrollbar {
            display: none;
        }

        .menu-section {
            margin: 0;
            padding: 14px 11px 5px;
            font-size: 8.5px;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #9ca3af;
            white-space: nowrap;
        }

        .menu-section:first-child {
            padding-top: 2px;
        }

        .menu-item {
            height: 40px;
            padding: 0 11px;
            gap: 11px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 500;
            color: #4b5563;
            transition: background 180ms ease, color 180ms ease;
        }

        .menu-item svg,
        .menu-item i {
            width: 18px;
            font-size: 13.5px;
            color: #9ca3af;
            transition: color 180ms ease;
        }

        .menu-item:hover:not(.active) {
            background: #f3f4f6;
            color: #111827;
        }

        .menu-item:hover:not(.active) svg,
        .menu-item:hover:not(.active) i {
            color: #111827;
            transform: none;
        }

        .menu-item.active {
            background: #111827;
            color: #ffffff;
            font-weight: 700;
            box-shadow: none;
        }

        .menu-item.active svg,
        .menu-item.active i {
            color: #ffffff;
            transform: none;
        }

        .menu-badge {
            margin-left: auto;
            flex-shrink: 0;
            padding: 1px 7px;
            border-radius: 999px;
            background: #e5e7eb;
            color: #374151;
            font-size: 9.5px;
            font-weight: 700;
            line-height: 1.7;
        }

        .menu-item.active .menu-badge {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        /* Scan QR: kartu menonjol di tengah menu staff */
        .menu-item.scan-card {
            height: auto;
            margin: 10px 0 6px;
            padding: 11px;
            gap: 10px;
            border-radius: 14px;
            border: 1px dashed #111827;
            background: #ffffff;
            box-shadow: none;
            color: #111827;
        }

        .menu-item.scan-card:hover {
            background: #f9fafb;
            filter: none;
            transform: none;
        }

        .scan-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 11px;
            background: #111827;
            color: #ffffff;
            font-size: 16px;
        }

        .scan-copy {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.2;
        }

        .scan-title {
            font-size: 13px;
            font-weight: 800;
            color: #111827;
            white-space: nowrap;
        }

        .scan-sub {
            margin-top: 2px;
            font-size: 9.5px;
            font-weight: 600;
            color: #6b7280;
            white-space: nowrap;
        }

        .scan-arrow {
            margin-left: auto;
            width: auto;
            font-size: 11px;
            color: #111827;
        }

        .menu-item.scan-card.active {
            background: #111827;
            border-color: #111827;
            border-style: solid;
            color: #ffffff;
        }

        .menu-item.scan-card.active .scan-title {
            color: #ffffff;
        }

        .menu-item.scan-card.active .scan-sub {
            color: #d1d5db;
        }

        .menu-item.scan-card.active .scan-icon {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff;
        }

        .menu-item.scan-card.active .scan-arrow {
            color: #ffffff;
        }

        /* Footer sidebar */
        .sidebar-footer {
            flex-shrink: 0;
            margin-top: 6px;
            padding-top: 10px;
            border-top: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .sidebar-help {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 999px;
            border: 1px solid #e5e7eb;
            color: #374151;
            font-size: 12.5px;
            font-weight: 600;
            transition: background 180ms ease;
        }

        .sidebar-help:hover {
            background: #f3f4f6;
        }

        .sidebar-help.is-active {
            background: #111827;
            border-color: #111827;
            color: #ffffff;
        }

        .help-icon {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border: 1.5px solid #9ca3af;
            border-radius: 50%;
            font-size: 10px;
        }

        .sidebar-help.is-active .help-icon {
            border-color: #ffffff;
            color: #ffffff;
        }

        .sidebar-logout-form {
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .sidebar-logout {
            height: 34px;
            padding: 0 13px;
            gap: 10px;
            border-radius: 10px;
            background: transparent;
            color: #6b7280;
            font-size: 12px;
            font-weight: 600;
        }

        .sidebar-logout:hover {
            background: #fef2f2;
            color: #b91c1c;
            transform: none;
        }

        /* Pilihan bahasa: ID di kiri, EN di kanan */
        .lang-switch {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            padding: 3px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
        }

        .lang-switch a {
            min-width: 34px;
            padding: 4px 8px;
            border-radius: 999px;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #6b7280;
            transition: background 160ms ease, color 160ms ease;
        }

        .lang-switch a.is-active {
            background: #111827;
            color: #ffffff;
        }

        .lang-switch .lang-sep {
            font-size: 10px;
            color: #cbd5e1;
            user-select: none;
        }

        /* =====================================
           TABEL DATA (GARIS TIPIS, PADAT, NETRAL)
        ===================================== */
        .table-shell {
            background: #ffffff;
            border: 1px solid #e5e7eb;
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
            padding: 11px 14px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #e5e7eb;
            color: #111827;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            text-align: left;
            white-space: nowrap;
        }

        .data-table thead th:last-child {
            border-right: 0;
        }

        .data-table tbody td {
            padding: 11px 14px;
            border-bottom: 1px solid #e5e7eb;
            border-right: 1px solid #e9edf2;
            color: #374151;
            vertical-align: middle;
        }

        .data-table tbody td:last-child {
            border-right: 0;
        }

        .data-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .data-table tbody tr:hover {
            background: #fafafa;
        }

        /* Footer tabel: jumlah data dan navigasi halaman */
        .table-foot {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: -1px;
            padding: 10px 14px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-top: 0;
            border-radius: 0 0 12px 12px;
            font-size: 12px;
            color: #6b7280;
        }

        .table-foot b {
            color: #111827;
            font-weight: 600;
        }

        .table-pager {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .table-pager a,
        .table-pager span {
            display: inline-grid;
            place-items: center;
            min-width: 28px;
            height: 28px;
            padding: 0 8px;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background: #ffffff;
            color: #374151;
            font-size: 12px;
            font-weight: 600;
        }

        .table-pager a:hover {
            background: #f3f4f6;
        }

        .table-pager .is-current {
            background: #111827;
            border-color: #111827;
            color: #ffffff;
        }

        .table-pager .is-disabled {
            color: #cbd5e1;
            border-color: #f1f5f9;
        }

        .data-table .cell-no {
            width: 48px;
            color: #9ca3af;
            font-variant-numeric: tabular-nums;
        }

        .data-table .cell-actions {
            text-align: right;
            white-space: nowrap;
        }

        .data-table .cell-empty {
            padding: 40px 14px;
            text-align: center;
            color: #6b7280;
        }

        .data-table .edit-row > td {
            padding: 0;
            background: #fcfcfd;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #4b5563;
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
        .status-gray { color: #6b7280; }

        .icon-btn {
            display: inline-grid;
            place-items: center;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            color: #4b5563;
            font-size: 12px;
            transition: background 150ms ease, border-color 150ms ease, color 150ms ease;
        }

        .icon-btn:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .icon-btn.is-warn {
            border-color: #fde68a;
            background: #fffbeb;
            color: #b45309;
        }

        .icon-btn.is-warn:hover {
            background: #fef3c7;
        }

        .icon-btn.is-danger {
            border-color: #fecaca;
            background: #fef2f2;
            color: #b91c1c;
        }

        .icon-btn.is-danger:hover {
            background: #fee2e2;
        }

        /* =====================================
           TRANSISI HALAMAN (RINGAN, TANPA JS)
        ===================================== */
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
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: none; }
        }

        .content-body {
            animation: halaman-masuk 200ms ease-out both;
        }

        .app-toast {
            border-radius: 10px !important;
            box-shadow: 0 10px 30px rgba(17, 24, 39, 0.12) !important;
            font-family: 'Inter', sans-serif;
        }

        @media (prefers-reduced-motion: reduce) {
            .content-body { animation: none; }
            ::view-transition-old(root),
            ::view-transition-new(root) { animation: none; }
        }

        /* Sidebar diringkas (tombol hamburger) */
        .sidebar.is-collapsed {
            width: 84px;
            padding-left: 10px;
            padding-right: 10px;
        }

        .sidebar.is-collapsed .brand-logo,
        .sidebar.is-collapsed .brand-text-wrap,
        .sidebar.is-collapsed .menu-text,
        .sidebar.is-collapsed .menu-badge,
        .sidebar.is-collapsed .scan-copy,
        .sidebar.is-collapsed .scan-arrow,
        .sidebar.is-collapsed .sidebar-help-text {
            display: none;
        }

        .sidebar.is-collapsed .sidebar-head {
            justify-content: center;
        }

        .sidebar.is-collapsed .sidebar-toggle {
            width: 100%;
        }

        .sidebar.is-collapsed .menu-section {
            padding: 12px 0 5px;
            font-size: 0;
            border-top: 1px solid #e5e7eb;
            margin-top: 6px;
        }

        .sidebar.is-collapsed .menu-section:first-child {
            border-top: 0;
            margin-top: 0;
        }

        .sidebar.is-collapsed .menu-item,
        .sidebar.is-collapsed .sidebar-help,
        .sidebar.is-collapsed .sidebar-logout {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        .sidebar.is-collapsed .menu-item.scan-card {
            padding: 10px;
        }

        @media (max-width: 820px) {
            .sidebar {
                width: 72px;
                padding-left: 8px;
                padding-right: 8px;
            }

            .sidebar .brand-logo,
            .sidebar .brand-text-wrap,
            .sidebar .menu-text,
            .sidebar .menu-badge,
            .sidebar .scan-copy,
            .sidebar .scan-arrow,
            .sidebar .sidebar-help-text {
                display: none;
            }

            .sidebar .sidebar-head {
                justify-content: center;
            }

            .sidebar .sidebar-toggle {
                width: 100%;
            }

            .sidebar .menu-section {
                padding: 12px 0 5px;
                font-size: 0;
                border-top: 1px solid #e5e7eb;
                margin-top: 6px;
            }

            .sidebar .menu-section:first-child {
                border-top: 0;
                margin-top: 0;
            }

            .sidebar .menu-item,
            .sidebar .sidebar-help,
            .sidebar .sidebar-logout {
                justify-content: center;
                padding-left: 0;
                padding-right: 0;
            }

            .sidebar .menu-item.scan-card {
                padding: 10px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    @php
        $navUser = auth()->user();
        $navMenungguAmbil = \App\Models\Peminjaman::where('status', 'menunggu_diambil')->count();
        $navPengumuman = \App\Models\Pengumuman::published()
            ->when(! $navUser->isSuperAdmin(), fn ($q) => $q->untuk('staff'))
            ->count();
        $navBantuan = \App\Models\SupportConversation::query()
            ->where('status', \App\Models\SupportConversation::STATUS_MENUNGGU)
            ->when(! $navUser->isSuperAdmin(), fn ($q) => $q->where('role', 'siswa'))
            ->count();

    @endphp

    <div class="app-wrapper">
        <div class="app-shell">

            <!-- Latar gelap drawer sidebar (tablet & ponsel) -->
            <div class="ds-scrim" id="sidebar-scrim" hidden></div>

            <!-- SIDEBAR MENU -->
            <aside class="sidebar" id="app-sidebar" aria-label="Sidebar Admin">
                <div class="sidebar-head">
                    <a href="{{ route('admin.dashboard') }}" class="brand-logo">
                        <div class="brand-icon-box">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <span class="brand-text-wrap">
                            <span class="brand-text">Perpus.</span>
                            <span class="brand-sub">Perpustakaan Sekolah</span>
                        </span>
                    </a>

                    <button type="button" class="sidebar-toggle" id="sidebar-toggle" aria-label="Ringkas menu">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>

                <nav class="sidebar-menu" id="sidebar-menu">
                    <p class="menu-section">{{ __('ui.nav_main') }}</p>

                    <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-house"></i>
                        <span class="menu-text">{{ __('ui.dashboard') }}</span>
                    </a>

                    <p class="menu-section">{{ __('ui.nav_collection') }}</p>

                    <a href="{{ route('admin.buku.index') }}" class="menu-item {{ request()->routeIs('admin.buku.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-book"></i>
                        <span class="menu-text">{{ __('ui.books') }}</span>
                    </a>

                    <a href="{{ route('admin.kategori.index') }}" class="menu-item {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-layer-group"></i>
                        <span class="menu-text">{{ __('ui.category') }}</span>
                    </a>

                    <p class="menu-section">{{ __('ui.nav_services') }}</p>

                    <a href="{{ route('admin.peminjaman.index') }}" class="menu-item {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        <span class="menu-text">{{ __('ui.loans') }}</span>
                        @if($navMenungguAmbil > 0)
                            <span class="menu-badge">{{ $navMenungguAmbil }}</span>
                        @endif
                    </a>

                    <a href="{{ route('admin.siswa.index') }}" class="menu-item {{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-users"></i>
                        <span class="menu-text">{{ __('ui.students') }}</span>
                    </a>

                    <a href="{{ route('admin.laporan.index') }}" class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-invoice"></i>
                        <span class="menu-text">{{ __('ui.reports') }}</span>
                    </a>

                    @unless($navUser->isSuperAdmin())
                        {{-- Kartu Scan QR: paling menonjol, tepat di tengah menu staff --}}
                        <a href="{{ route('admin.scan.index') }}" class="menu-item scan-card {{ request()->routeIs('admin.scan.*') ? 'active' : '' }}">
                            <span class="scan-icon"><i class="fa-solid fa-qrcode"></i></span>
                            <span class="scan-copy">
                                <span class="scan-title">{{ __('ui.scan') }}</span>
                                <span class="scan-sub">{{ __('ui.scan_sub') }}</span>
                            </span>
                            <i class="fa-solid fa-arrow-right scan-arrow"></i>
                        </a>
                    @endunless

                    <p class="menu-section">{{ __('ui.nav_information') }}</p>

                    <a href="{{ route('admin.berita.index') }}" class="menu-item {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                        <i class="fa-regular fa-newspaper"></i>
                        <span class="menu-text">{{ __('ui.news') }}</span>
                    </a>

                    <a href="{{ route('admin.pengumuman.index') }}" class="menu-item {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-bullhorn"></i>
                        <span class="menu-text">{{ __('ui.announcements') }}</span>
                        @if($navPengumuman > 0)
                            <span class="menu-badge">{{ $navPengumuman }}</span>
                        @endif
                    </a>

                    @if($navUser->isSuperAdmin())
                        <p class="menu-section">{{ __('ui.nav_system') }}</p>

                        <a href="{{ route('admin.pengguna.index') }}" class="menu-item {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-user-shield"></i>
                            <span class="menu-text">{{ __('ui.users') }}</span>
                        </a>

                        <a href="{{ route('admin.updates.index') }}" class="menu-item {{ request()->routeIs('admin.updates.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-plus"></i>
                            <span class="menu-text">{{ __('ui.updates_manage') }}</span>
                        </a>

                        <a href="{{ route('admin.aktivitas.index') }}" class="menu-item {{ request()->routeIs('admin.aktivitas.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                            <span class="menu-text">{{ __('ui.activity_log') }}</span>
                        </a>
                    @endif

                    <a href="{{ route('admin.update.index') }}" class="menu-item {{ request()->routeIs('admin.update.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-arrows-rotate"></i>
                        <span class="menu-text">{{ __('ui.update_system') }}</span>
                    </a>

                    @unless($navUser->isSuperAdmin())
                        <a href="{{ route('admin.log.index') }}" class="menu-item {{ request()->routeIs('admin.log.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-list-ul"></i>
                            <span class="menu-text">{{ __('ui.login_history') }}</span>
                        </a>
                    @endunless

                    <p class="menu-section">{{ __('ui.nav_account') }}</p>

                    <a href="{{ route('profile.edit') }}" class="menu-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-user"></i>
                        <span class="menu-text">{{ __('ui.profile') }}</span>
                    </a>
                </nav>

                <div class="sidebar-footer">
                    <a href="{{ route('admin.bantuan.index') }}" class="sidebar-help {{ request()->routeIs('admin.bantuan.*') ? 'is-active' : '' }}">
                        <span class="help-icon"><i class="fa-solid fa-question"></i></span>
                        <span class="sidebar-help-text">{{ __('ui.help') }}</span>
                        @if($navBantuan > 0)
                            <span class="menu-badge">{{ $navBantuan }}</span>
                        @endif
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="sidebar-logout-form">
                        @csrf
                        <button type="submit" class="sidebar-logout">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span class="menu-text">{{ __('ui.logout') }}</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- MAIN CONTENT AREA -->
            <main class="main-workspace">

                <!-- Topbar (Jam WITA & Profil) -->
                <header class="flex flex-wrap justify-between items-center gap-4 shrink-0">
                    <button type="button" class="ds-menu-toggle" id="ds-menu-open" aria-label="Buka menu" aria-controls="app-sidebar" aria-expanded="false">
                        <i class="fa-solid fa-bars"></i>
                    </button>

                    <div class="flex items-center gap-3 ml-auto">
                        <!-- Pilihan bahasa: ID di kiri, EN di kanan -->
                        <div class="lang-switch" role="group" aria-label="{{ __('ui.language') }}">
                            <a href="{{ route('bahasa.ganti', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'is-active' : '' }}"
                               title="{{ __('ui.language_id') }}">ID</a>
                            <span class="lang-sep">-</span>
                            <a href="{{ route('bahasa.ganti', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'is-active' : '' }}"
                               title="{{ __('ui.language_en') }}">EN</a>
                        </div>

                        <!-- Jam WITA -->
                        <div class="px-4 py-2.5 rounded-xl flex items-center gap-2.5 text-xs md:text-sm font-medium"
                             style="background: #ffffff; border: 1px solid #e5e7eb; color: #374151;">
                            <i class="fa-regular fa-clock text-base" style="color: #6b7280;"></i>
                            <span id="wita-clock">{{ __('ui.loading_time') }}</span>
                        </div>

                        <!-- Profil Singkat -->
                        <div class="profile-pill">
                            <div class="profile-avatar" style="background:#111827;color:#fff;">
                                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <div class="hidden sm:block">
                                <p class="text-sm font-bold leading-tight text-gray-900">{{ auth()->user()->name ?? 'Admin' }}</p>
                                <p class="text-xs text-gray-500">{{ auth()->user()->role_label }}</p>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Content Body -->
                <div class="content-body flex-1 min-w-0">
                    @yield('content')
                </div>
            </main>

        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('app-sidebar');
            const toggle = document.getElementById('sidebar-toggle');
            if (!sidebar || !toggle) return;

            const scrim = document.getElementById('sidebar-scrim');
            const openBtn = document.getElementById('ds-menu-open');
            const layarKecil = window.matchMedia('(max-width: 1024px)');

            if (localStorage.getItem('sidebar_collapsed') === '1') {
                sidebar.classList.add('is-collapsed');
            }

            function bukaDrawer() {
                sidebar.classList.add('is-open');
                document.body.classList.add('ds-drawer-open');
                if (scrim) scrim.hidden = false;
                if (openBtn) openBtn.setAttribute('aria-expanded', 'true');
            }

            function tutupDrawer() {
                sidebar.classList.remove('is-open');
                document.body.classList.remove('ds-drawer-open');
                if (scrim) scrim.hidden = true;
                if (openBtn) openBtn.setAttribute('aria-expanded', 'false');
            }

            if (openBtn) {
                openBtn.addEventListener('click', function () {
                    if (sidebar.classList.contains('is-open')) {
                        tutupDrawer();
                    } else {
                        bukaDrawer();
                    }
                });
            }

            if (scrim) {
                scrim.addEventListener('click', tutupDrawer);
            }

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') tutupDrawer();
            });

            layarKecil.addEventListener('change', function (event) {
                if (!event.matches) tutupDrawer();
            });

            toggle.addEventListener('click', function () {
                // Di layar kecil tombol ini menutup drawer, bukan meringkas panel.
                if (layarKecil.matches) {
                    tutupDrawer();
                    return;
                }

                sidebar.classList.toggle('is-collapsed');
                localStorage.setItem('sidebar_collapsed', sidebar.classList.contains('is-collapsed') ? '1' : '0');
            });
        })();
    </script>

    <script>
        (function () {
            // Teknik culling: hanya kartu di sekitar viewport yang dipantau/dianimasikan.
            const kartuLog = document.querySelectorAll('[data-log-card]');

            if (!('IntersectionObserver' in window) || kartuLog.length === 0) {
                return;
            }

            const pengamat = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    entry.target.classList.toggle('is-inview', entry.isIntersecting);
                });
            }, { rootMargin: '180px 0px' });

            kartuLog.forEach(function (kartu) {
                pengamat.observe(kartu);
            });
        })();
    </script>

    <script>
        (function () {
            function bukaDialog(el) {
                if (!el) return;
                el.hidden = false;
                document.body.classList.add('modal-open');
                const fokus = el.querySelector('input:not([type="hidden"]):not([disabled]), select, textarea, button');
                if (fokus) setTimeout(function () { fokus.focus(); }, 30);
            }

            function tutupDialog(el) {
                if (!el) return;
                el.hidden = true;
                if (!document.querySelector('.app-modal:not([hidden])')) {
                    document.body.classList.remove('modal-open');
                }
            }

            document.addEventListener('click', function (event) {
                const pembuka = event.target.closest('[data-modal-open]');
                if (pembuka) {
                    event.preventDefault();
                    bukaDialog(document.getElementById(pembuka.dataset.modalOpen));
                    return;
                }

                const penutup = event.target.closest('[data-modal-close]');
                if (penutup) {
                    tutupDialog(penutup.closest('.app-modal'));
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    document.querySelectorAll('.app-modal:not([hidden])').forEach(tutupDialog);
                }
            });

            window.bukaModal = function (id) {
                bukaDialog(document.getElementById(id));
            };

            const modalAwal = @json(old('_modal'));
            if (modalAwal) bukaDialog(document.getElementById(modalAwal));

            const parameter = new URLSearchParams(window.location.search);
            const editSiswa = parameter.get('edit');
            if (editSiswa) bukaDialog(document.getElementById('modal-edit-siswa-' + editSiswa));
        })();
    </script>

    @stack('scripts')

    <!-- Script Jam WITA & SweetAlert2 Global -->
    <script>
        function updateClock() {
            const now = new Date();
            const options = {
                timeZone: 'Asia/Makassar',
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            const witaTime = now.toLocaleString('id-ID', options);
            const clockElement = document.getElementById('wita-clock');
            if (clockElement) {
                clockElement.innerText = witaTime + " WITA";
            }
        }
        setInterval(updateClock, 1000);
        updateClock();

        document.addEventListener('DOMContentLoaded', function() {
            const primaryColor = getComputedStyle(document.documentElement)
                .getPropertyValue('--color-primary').trim() || '#111827';

            // Notifikasi selalu berupa popup mengambang, tidak menempel di halaman.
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

            // Panel CRUD mengembang di halaman yang sama
            document.querySelectorAll('[data-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const target = document.getElementById(btn.dataset.toggle);
                    if (target) target.classList.toggle('hidden');
                });
            });

            window.toggleRow = function (id) {
                const el = document.getElementById(id);
                if (el) el.classList.toggle('hidden');
            };

            const formsWithConfirm = document.querySelectorAll('form[onsubmit*="confirm"]');
            formsWithConfirm.forEach(form => {
                form.removeAttribute('onsubmit');
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    Swal.fire({
                        title: @json(__('ui.confirm_title')),
                        text: @json(__('ui.confirm_text')),
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#9ca3af',
                        confirmButtonText: @json(__('ui.yes_continue')),
                        cancelButtonText: @json(__('ui.cancel')),
                        customClass: { popup: 'rounded-3xl' }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>
