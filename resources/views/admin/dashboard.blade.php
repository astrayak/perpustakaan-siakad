@extends('layouts.admin')

@section('title', 'Dasbor')

@section('content')
    @php
        $jamWita = (int) now()->timezone('Asia/Makassar')->format('H');
        $sapaan = $jamWita < 11 ? __('ui.greeting_morning')
            : ($jamWita < 15 ? __('ui.greeting_afternoon')
            : ($jamWita < 18 ? __('ui.greeting_evening') : __('ui.greeting_night')));
    @endphp

    @php
        $stats = [
            ['label' => __('ui.stat_total_books'), 'value' => $totalBuku, 'note' => __('ui.note_registered_books'), 'icon' => 'fa-book', 'color' => '#111827', 'bg' => '#e8f2ff'],
            ['label' => __('ui.stat_total_students'), 'value' => $totalSiswa, 'note' => __('ui.note_active_students'), 'icon' => 'fa-user-graduate', 'color' => '#10b981', 'bg' => '#e6f8f1'],
            ['label' => __('ui.stat_borrowed'), 'value' => $sedangDipinjam, 'note' => __('ui.note_ongoing_loans'), 'icon' => 'fa-hand-holding-hand', 'color' => '#4b5563', 'bg' => '#e2f8fc'],
            ['label' => __('ui.stat_waiting'), 'value' => $menungguDiambil, 'note' => __('ui.note_pickup_queue'), 'icon' => 'fa-clock', 'color' => '#f59e0b', 'bg' => '#fff4e0'],
            ['label' => __('ui.stat_admins'), 'value' => $totalStaff, 'note' => __('ui.note_system_managers'), 'icon' => 'fa-user-shield', 'color' => '#4f46e5', 'bg' => '#ecebff'],
            ['label' => __('ui.stat_announcements'), 'value' => $totalPengumuman, 'note' => __('ui.note_published'), 'icon' => 'fa-bullhorn', 'color' => '#ec4899', 'bg' => '#fdebf4'],
        ];
    @endphp

    <!-- Sapaan -->
    <div class="flex flex-wrap items-end justify-between gap-3 mb-4">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400">
                {{ now()->translatedFormat('l, d F Y') }}
            </p>
            <h2 class="text-2xl font-extrabold text-gray-900 mt-0.5">{{ $sapaan }}, {{ auth()->user()->name }}</h2>
            <p class="text-sm text-gray-500 mt-0.5">{{ __('ui.dashboard_subtitle') }}</p>
        </div>
        <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-3 py-1.5 rounded-full"
              style="background: var(--color-primary-tint); color: var(--color-primary);">
            <i class="fa-solid fa-circle text-[6px]"></i>
            {{ auth()->user()->role_label }}
        </span>
    </div>

    <!-- Notifikasi permintaan reset password -->
    @if($passwordRequests->count() > 0)
        <div class="bg-orange-50 border border-orange-200 p-3.5 rounded-xl mb-4 flex items-start gap-3">
            <div class="bg-orange-500 text-white w-8 h-8 rounded-lg grid place-items-center shrink-0">
                <i class="fa-solid fa-bell text-sm"></i>
            </div>
            <div class="text-xs text-orange-800 flex-1">
                <p class="font-bold text-orange-900">{{ __('ui.password_requests') }}: {{ $passwordRequests->count() }}</p>
                <p class="text-[11px] text-orange-700 mt-0.5">{{ __('ui.password_requests_desc') }}</p>
                <ul class="mt-2 space-y-2">
                    @foreach($passwordRequests as $req)
                        <li class="bg-white border border-orange-100 rounded-lg px-3 py-2 flex flex-wrap items-center gap-2">
                            <span class="flex-1 min-w-0">
                                <b>{{ $req->nis }}</b>
                                <span class="text-[11px] text-gray-500">({{ $req->alasan ?? __('ui.no_reason') }})</span>
                            </span>
                            <form action="{{ route('admin.password.request.approve', $req->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-green-600 text-white text-[11px] px-3 py-1.5 rounded-md hover:bg-green-700 font-bold">{{ __('ui.approve') }}</button>
                            </form>
                            <form action="{{ route('admin.password.request.reject', $req->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-red-50 text-red-600 text-[11px] px-3 py-1.5 rounded-md hover:bg-red-100 font-bold">{{ __('ui.reject') }}</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Kartu statistik -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3 mb-4">
        @foreach($stats as $stat)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-3.5">
                <div class="flex items-center justify-between mb-2.5">
                    <span class="w-9 h-9 rounded-xl grid place-items-center text-sm" style="background: {{ $stat['bg'] }}; color: {{ $stat['color'] }};">
                        <i class="fa-solid {{ $stat['icon'] }}"></i>
                    </span>
                    <i class="fa-solid fa-chart-simple text-[10px] text-gray-300"></i>
                </div>
                <p class="text-[11px] font-semibold text-gray-500 truncate">{{ $stat['label'] }}</p>
                <p class="text-2xl font-extrabold text-gray-900 leading-tight">{{ number_format($stat['value'], 0, ',', '.') }}</p>
                <p class="text-[10px] text-gray-400 mt-0.5 truncate">{{ $stat['note'] }}</p>
            </div>
        @endforeach
    </div>

    <!-- Pengumuman untuk staff -->
    @if(auth()->user()->isStaff())
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 mb-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-gray-800">{{ __('ui.announcements_staff') }}</h3>
                    <p class="text-[11px] text-gray-400">{{ __('ui.announcements_staff_desc') }}</p>
                </div>
                <a href="{{ route('admin.pengumuman.index') }}" class="text-[11px] font-bold text-[#111827] hover:underline">
                    {{ __('ui.view_all') }} <i class="fa-solid fa-arrow-right ml-0.5"></i>
                </a>
            </div>

            @forelse($pengumumanStaff as $pengumuman)
                <div class="border-l-4 border-[#111827] bg-gray-50/70 rounded-r-xl px-3 py-2.5 mb-2 last:mb-0">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-bold text-gray-800">{{ $pengumuman->judul }}</p>
                        <span class="text-[10px] text-gray-400">{{ ($pengumuman->published_at ?? $pengumuman->created_at)->format('d M Y') }}</span>
                    </div>
                    <p class="text-[11px] text-gray-500 line-clamp-2 mt-0.5">{{ \Illuminate\Support\Str::limit($pengumuman->isi, 140) }}</p>
                </div>
            @empty
                <p class="text-xs text-gray-400 py-3 text-center">{{ __('ui.no_announcements_staff') }}</p>
            @endforelse
        </div>
    @endif

    <!-- Grafik login + status peminjaman -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4">
        <div class="lg:col-span-8 bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div>
                    <h3 class="text-sm font-bold text-gray-800">{{ __('ui.chart_login') }}</h3>
                    <p class="text-[11px] text-gray-400">{{ __('ui.chart_login_desc') }}</p>
                </div>
                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-gray-100 text-gray-900">
                    {{ $loginHariIni }} {{ __('ui.logins_today') }}
                </span>
            </div>
            <div class="relative h-56">
                <canvas id="chartLogin"></canvas>
            </div>
        </div>

        <div class="lg:col-span-4 bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <div class="mb-3">
                <h3 class="text-sm font-bold text-gray-800">{{ __('ui.chart_loan_status') }}</h3>
                <p class="text-[11px] text-gray-400">{{ __('ui.chart_loan_status_desc') }}</p>
            </div>
            <div class="relative h-40">
                <canvas id="chartStatus"></canvas>
            </div>
            <div class="grid grid-cols-3 gap-2 mt-3 text-center">
                <div>
                    <p class="text-sm font-extrabold text-amber-500">{{ $menungguDiambil }}</p>
                    <p class="text-[10px] text-gray-400">{{ __('ui.waiting') }}</p>
                </div>
                <div>
                    <p class="text-sm font-extrabold text-gray-700">{{ $sedangDipinjam }}</p>
                    <p class="text-[10px] text-gray-400">{{ __('ui.borrowed') }}</p>
                </div>
                <div>
                    <p class="text-sm font-extrabold text-emerald-500">{{ $totalDikembalikan }}</p>
                    <p class="text-[10px] text-gray-400">{{ __('ui.returned') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Buku populer + tren peminjaman -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 mb-4">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <div class="mb-3">
                <h3 class="text-sm font-bold text-gray-800">{{ __('ui.most_borrowed') }}</h3>
                <p class="text-[11px] text-gray-400">{{ __('ui.most_borrowed_desc') }}</p>
            </div>
            @if($topBuku->isEmpty())
                <div class="h-56 grid place-items-center text-center text-gray-400">
                    <div>
                        <i class="fa-solid fa-book-open text-3xl mb-2"></i>
                        <p class="text-xs">{{ __('ui.no_loan_data') }}</p>
                    </div>
                </div>
            @else
                <div class="relative h-56">
                    <canvas id="chartBuku"></canvas>
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
            <div class="mb-3">
                <h3 class="text-sm font-bold text-gray-800">{{ __('ui.loan_trend') }}</h3>
                <p class="text-[11px] text-gray-400">{{ __('ui.last_5_years') }}</p>
            </div>
            <div class="relative h-56">
                <canvas id="chartTahun"></canvas>
            </div>
        </div>
    </div>

    <!-- Log history: 10 aktivitas terakhir dalam bentuk kartu -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <div>
                <h3 class="text-sm font-bold text-gray-800">{{ __('ui.recent_login') }}</h3>
                <p class="text-[11px] text-gray-400">{{ __('ui.recent_login_desc') }}</p>
            </div>
            <a href="{{ route('admin.log.index') }}" class="text-[11px] font-bold text-[#111827] hover:underline">
                {{ __('ui.view_all') }} <i class="fa-solid fa-arrow-right ml-0.5"></i>
            </a>
        </div>

        @if($recentLogins->isEmpty())
            <div class="py-8 text-center text-xs text-gray-400">
                <i class="fa-solid fa-ghost text-2xl mb-2 block text-gray-300"></i>
                {{ __('ui.no_login_history') }}
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-3">
                @foreach($recentLogins as $log)
                    <x-login-log-card :log="$log" />
                @endforeach
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const root = getComputedStyle(document.documentElement);
        const token = (name, fallback) => (root.getPropertyValue(name) || '').trim() || fallback;

        const brand = token('--ds-chart-1', '#0d1c42');
        const accent = token('--ds-chart-2', '#22396f');
        const highlight = token('--ds-chart-3', '#c9a227');
        const muted = token('--ds-ink-muted', '#64748b');
        const ink = token('--ds-ink', '#0f172a');
        const grid = token('--ds-chart-grid', 'rgba(15, 23, 42, .08)');
        const alpha = (hex, value) => {
            const raw = String(hex).replace('#', '').trim();
            const full = raw.length === 3 ? raw.split('').map((c) => c + c).join('') : raw;
            const num = parseInt(full, 16);

            return `rgba(${(num >> 16) & 255}, ${(num >> 8) & 255}, ${num & 255}, ${value})`;
        };

        Chart.defaults.font.family = "'Inter', sans-serif";
        Chart.defaults.font.size = 11;
        Chart.defaults.color = muted;
        Chart.defaults.borderColor = grid;

        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        const baseOptions = {
            responsive: true,
            maintainAspectRatio: false,
            animation: reduceMotion ? false : { duration: 700, easing: 'easeOutQuart' },
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: ink,
                    titleColor: '#ffffff',
                    bodyColor: '#e2e8f0',
                    padding: 10,
                    cornerRadius: 10,
                    displayColors: false,
                    titleFont: { size: 11, weight: '700' },
                    bodyFont: { size: 11 }
                }
            }
        };

        const axis = {
            x: { grid: { display: false }, border: { display: false }, ticks: { maxRotation: 0, autoSkipPadding: 12 } },
            y: {
                beginAtZero: true,
                ticks: { precision: 0, maxTicksLimit: 4, padding: 6 },
                grid: { color: grid, drawTicks: false },
                border: { display: false }
            }
        };

        // Grafik login 7 hari
        const loginCanvas = document.getElementById('chartLogin');
        if (loginCanvas) {
            const ctx = loginCanvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 240);
            gradient.addColorStop(0, alpha(brand, 0.26));
            gradient.addColorStop(1, alpha(brand, 0.01));

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($loginLabels),
                    datasets: [{
                        label: 'Login',
                        data: @json($loginData),
                        borderColor: brand,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.42,
                        borderWidth: 2.5,
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: '#ffffff',
                        pointHoverBorderColor: brand,
                        pointHoverBorderWidth: 2
                    }]
                },
                options: {
                    ...baseOptions,
                    plugins: {
                        ...baseOptions.plugins,
                        tooltip: {
                            ...baseOptions.plugins.tooltip,
                            callbacks: { label: (item) => ` ${item.parsed.y} login` }
                        }
                    },
                    scales: axis
                }
            });
        }

        // Status peminjaman
        const statusCanvas = document.getElementById('chartStatus');
        if (statusCanvas) {
            new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: ['{{ __('ui.waiting') }}', '{{ __('ui.borrowed') }}', '{{ __('ui.returned') }}'],
                    datasets: [{
                        data: [{{ $menungguDiambil }}, {{ $sedangDipinjam }}, {{ $totalDikembalikan }}],
                        backgroundColor: [highlight, brand, '#2f9e6f'],
                        hoverBackgroundColor: [highlight, accent, '#27865e'],
                        borderWidth: 0,
                        hoverOffset: 4,
                        spacing: 2
                    }]
                },
                options: {
                    ...baseOptions,
                    cutout: '74%',
                    plugins: {
                        ...baseOptions.plugins,
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                boxWidth: 6,
                                boxHeight: 6,
                                padding: 12,
                                font: { size: 10.5 }
                            }
                        }
                    }
                }
            });
        }

        // Top 5 buku
        const bukuCanvas = document.getElementById('chartBuku');
        if (bukuCanvas) {
            new Chart(bukuCanvas, {
                type: 'bar',
                data: {
                    labels: @json($topBuku->map(fn ($row) => \Illuminate\Support\Str::limit($row->buku?->judul ?? 'Tanpa judul', 24))->values()),
                    datasets: [{
                        label: 'Dipinjam',
                        data: @json($topBuku->pluck('total')->values()),
                        backgroundColor: alpha(brand, 0.88),
                        hoverBackgroundColor: accent,
                        borderRadius: 7,
                        borderSkipped: false,
                        barThickness: 15
                    }]
                },
                options: {
                    ...baseOptions,
                    indexAxis: 'y',
                    plugins: {
                        ...baseOptions.plugins,
                        tooltip: {
                            ...baseOptions.plugins.tooltip,
                            callbacks: { label: (item) => ` ${item.parsed.x} kali dipinjam` }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: { precision: 0, maxTicksLimit: 5 },
                            grid: { color: grid, drawTicks: false },
                            border: { display: false }
                        },
                        y: { grid: { display: false }, border: { display: false }, ticks: { padding: 4 } }
                    }
                }
            });
        }

        // Tren peminjaman tahunan
        const tahunCanvas = document.getElementById('chartTahun');
        if (tahunCanvas) {
            const ctx = tahunCanvas.getContext('2d');
            const gradient = ctx.createLinearGradient(0, 0, 0, 240);
            gradient.addColorStop(0, alpha(highlight, 0.3));
            gradient.addColorStop(1, alpha(highlight, 0.01));

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($labelsTahun),
                    datasets: [{
                        label: 'Peminjaman',
                        data: @json($dataTahun),
                        borderColor: highlight,
                        backgroundColor: gradient,
                        fill: true,
                        tension: 0.42,
                        borderWidth: 2.5,
                        pointRadius: 0,
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: '#ffffff',
                        pointHoverBorderColor: highlight,
                        pointHoverBorderWidth: 2
                    }]
                },
                options: {
                    ...baseOptions,
                    plugins: {
                        ...baseOptions.plugins,
                        tooltip: {
                            ...baseOptions.plugins.tooltip,
                            callbacks: { label: (item) => ` ${item.parsed.y} peminjaman` }
                        }
                    },
                    scales: axis
                }
            });
        }
    });
</script>
@endpush
