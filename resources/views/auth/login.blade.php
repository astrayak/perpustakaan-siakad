<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-ds-app="perpustakaan" data-ds-palette="4">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('ui.login_title') }}</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        html { font-size: 15px; }
        body { font-family: 'Inter', sans-serif; }
        .login-bg {
            background-color: var(--ds-canvas);
            background-image: var(--ds-ambient);
        }
        .lang-switch {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            padding: 3px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 6px 18px rgba(17, 24, 39, .06);
        }
        .lang-switch a {
            min-width: 38px;
            padding: 5px 9px;
            border-radius: 999px;
            text-align: center;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            color: #6b7280;
            transition: background 160ms ease, color 160ms ease;
        }
        .lang-switch a.is-active {
            background: var(--ds-brand);
            color: var(--ds-ink-on-brand);
        }
        .lang-switch .lang-sep {
            font-size: 10px;
            color: #cbd5e1;
            user-select: none;
        }
        @view-transition { navigation: auto; }
        ::view-transition-old(root) { animation: halaman-keluar 120ms ease-out both; }
        ::view-transition-new(root) { animation: halaman-masuk 180ms ease-out both; }
        @keyframes halaman-keluar { to { opacity: 0; } }
        @keyframes halaman-masuk { from { opacity: 0; transform: translateY(4px); } to { opacity: 1; } }
        .app-toast {
            border-radius: 10px !important;
            box-shadow: 0 10px 30px rgba(17, 24, 39, .12) !important;
            font-family: 'Inter', sans-serif;
        }
        @media (prefers-reduced-motion: reduce) {
            ::view-transition-old(root), ::view-transition-new(root) { animation: none; }
        }
    </style>
</head>
<body class="login-bg min-h-screen relative overflow-hidden">

    {{-- Pilihan bahasa: ID di kiri, EN di kanan. --}}
    <div class="absolute top-4 right-4 z-20 lang-switch" role="group" aria-label="{{ __('ui.language') }}">
        <a href="{{ route('bahasa.ganti', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'is-active' : '' }}"
           title="{{ __('ui.language_id') }}">ID</a>
        <span class="lang-sep">-</span>
        <a href="{{ route('bahasa.ganti', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'is-active' : '' }}"
           title="{{ __('ui.language_en') }}">EN</a>
    </div>

    <div class="ds-auth-shell relative z-10">
        <div class="ds-auth-decor" aria-hidden="true">
            <span class="ds-auth-decor__item ds-auth-decor__item--solid" style="--x:2%;--y:17%;--s:66px;--r:-6deg;--delay:-0s;--dur:11s;"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
            <span class="ds-auth-decor__item" style="--x:4%;--y:49%;--s:46px;--r:8deg;--delay:-2.4s;--dur:9s;"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></span>
            <span class="ds-auth-decor__item ds-auth-decor__item--solid ds-auth-decor__item--right" style="--x:1.5%;--y:13%;--s:56px;--r:9deg;--delay:-4.2s;--dur:12s;"><i class="fa-solid fa-bookmark" aria-hidden="true"></i></span>
            <span class="ds-auth-decor__item ds-auth-decor__item--right" style="--x:2%;--y:45%;--s:64px;--r:-5deg;--delay:-1.5s;--dur:10.5s;"><i class="fa-solid fa-book" aria-hidden="true"></i></span>
            <span class="ds-auth-decor__item" style="--x:2.5%;--y:78%;--s:52px;--r:4deg;--delay:-3.4s;--dur:8.6s;"><i class="fa-solid fa-book-bookmark" aria-hidden="true"></i></span>
            <span class="ds-auth-decor__item ds-auth-decor__item--right" style="--x:1.5%;--y:76%;--s:48px;--r:-8deg;--delay:-5.6s;--dur:11.5s;"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i></span>
        </div>
        <div class="ds-auth-card">

            {{-- Form login --}}
            <div class="ds-auth-main">
                <div class="ds-auth-head">
                    <span class="ds-auth-mark"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
                    <div>
                        <p class="ds-auth-brand">Perpus.</p>
                        <p class="ds-auth-brand-sub">Sistem Informasi Perpustakaan</p>
                    </div>
                </div>

                <h1 class="ds-auth-title">{{ __('ui.login_heading') }}</h1>
                <p class="ds-auth-sub">{{ __('ui.login_subtitle') }}</p>

                @if ($errors->any())
                    <div class="ds-auth-alert" role="alert" style="margin-top:16px;">
                        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="ds-auth-form">
                    @csrf

                    <div class="ds-auth-field">
                        <label for="email" class="ds-auth-label">{{ __('ui.email') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="ds-input" placeholder="nama@email.com" aria-invalid="@error('email') true @else false @enderror">
                        @error('email')
                            <span class="ds-auth-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="ds-auth-field">
                        <label for="password" class="ds-auth-label">{{ __('ui.password') }}</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   class="ds-input" style="padding-right:46px;" placeholder="Masukkan password" aria-invalid="@error('password') true @else false @enderror">
                            <button type="button" onclick="togglePassword()" aria-label="Tampilkan password"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i id="eye-icon" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="ds-auth-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="ds-auth-row">
                        <label class="ds-auth-check">
                            <input type="checkbox" name="remember">
                            {{ __('ui.remember') }}
                        </label>
                        <button type="button" onclick="bukaLupa()" class="ds-auth-link" style="background:none;border:0;padding:0;cursor:pointer;">
                            {{ __('ui.forgot') }}
                        </button>
                    </div>

                    <button type="submit" class="ds-auth-submit">
                        <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> {{ __('ui.sign_in') }}
                    </button>
                </form>

                <p class="ds-auth-foot">
                    {{ __('ui.no_account') }}
                    <a href="{{ route('register') }}" class="ds-auth-link">{{ __('ui.register_student') }}</a>
                </p>
                <p class="ds-auth-meta">&copy; {{ date('Y') }} Sistem Perpustakaan. {{ __('ui.footer_rights') }}</p>
            </div>

            {{-- Panel identitas --}}
            <aside class="ds-auth-aside">
                <span class="ds-auth-aside-watermark" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
                <div class="ds-auth-aside-top">
                    <span class="ds-auth-aside-mark"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
                    <div>
                        <p class="ds-auth-aside-brand">Perpustakaan Sekolah</p>
                        <p class="ds-auth-aside-meta">Sistem Informasi Perpustakaan</p>
                    </div>
                </div>

                <div class="ds-auth-aside-body">
                    <h2 class="ds-auth-aside-title">Katalog, peminjaman, dan laporan dalam satu tempat.</h2>
                    <ul class="ds-auth-facts">
                        <li>Katalog buku digital dengan pencarian dan status stok.</li>
                        <li>Peminjaman memakai QR dan tercatat pada riwayat siswa.</li>
                        <li>Laporan dan log aktivitas untuk staff perpustakaan.</li>
                    </ul>
                </div>

                <p class="ds-auth-aside-foot">Tidak ada tombol masuk lewat Google atau jejaring sosial.</p>
            </aside>
        </div>
    </div>

    <!-- Popup lupa password: cek status, form password baru muncul langsung -->
    <div id="modalLupaPassword" class="fixed inset-0 bg-slate-900/50 hidden items-center justify-center z-50 p-4 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm p-6 relative max-h-[92vh] overflow-y-auto">
            <button type="button" onclick="tutupLupa()" aria-label="Tutup"
                    class="absolute top-3 right-4 text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>

            <!-- Langkah 1: cek NIS/email -->
            <div id="lupaStepCek">
                <h3 class="text-base font-bold text-gray-900">{{ __('ui.forgot_title') }}</h3>
                <p class="text-xs text-gray-500 mt-1 mb-4 leading-relaxed">
                    {{ __('ui.forgot_tip') }}
                </p>

                <form id="formCekLupa" class="space-y-3">
                    <div>
                        <label for="lupaNis" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('ui.nis_email') }}</label>
                        <input id="lupaNis" type="text" name="nis" value="{{ old('nis') }}" required placeholder="{{ __('ui.nis_email_placeholder') }}"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#111827]">
                        <p id="lupaPesan" class="text-[11px] text-red-500 mt-1 hidden"></p>
                        @error('nis')
                            <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" id="lupaTombolCek"
                            class="w-full bg-[#111827] hover:bg-[#1f2937] text-white font-bold py-2.5 rounded-xl text-sm transition-all">
                        <i class="fa-solid fa-magnifying-glass mr-1.5"></i> {{ __('ui.next') }}
                    </button>
                </form>

                <div id="lupaBelum" class="hidden mt-3 rounded-xl border border-gray-200 bg-gray-50 p-3">
                    <p class="text-[11px] text-gray-600 leading-relaxed">
                        {{ __('ui.no_request') }}
                    </p>
                    <form action="{{ route('password.request.submit') }}" method="POST" class="mt-2">
                        @csrf
                        <input type="hidden" name="nis" id="lupaBelumNis">
                        <button type="submit" class="w-full bg-[#111827] hover:bg-[#1f2937] text-white font-bold py-2 rounded-xl text-xs">
                            {{ __('ui.send_request') }}
                        </button>
                    </form>
                </div>

                <div id="lupaMenunggu" class="hidden mt-3 rounded-xl border border-orange-200 bg-orange-50 p-3">
                    <p class="text-[11px] font-bold text-orange-800"><i class="fa-solid fa-hourglass-half mr-1"></i> {{ __('ui.waiting_title') }}</p>
                    <p class="text-[11px] text-orange-700 mt-1 leading-relaxed">
                        {{ __('ui.waiting_tip') }}
                    </p>
                    <button type="button" onclick="jalankanCek()" class="mt-2 w-full border border-orange-300 text-orange-700 font-bold py-2 rounded-xl text-xs">
                        {{ __('ui.check_again') }}
                    </button>
                </div>

                <div id="lupaDitolak" class="hidden mt-3 rounded-xl border border-red-200 bg-red-50 p-3">
                    <p class="text-[11px] font-bold text-red-800"><i class="fa-solid fa-circle-xmark mr-1"></i> {{ __('ui.rejected_title') }}</p>
                    <p class="text-[11px] text-red-700 mt-1 leading-relaxed">
                        {{ __('ui.rejected_tip') }}
                    </p>
                </div>
            </div>

            <!-- Langkah 2: password baru, langsung setelah disetujui -->
            <div id="lupaStepPassword" class="hidden">
                <div class="flex items-center gap-2.5 mb-3">
                    <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 grid place-items-center">
                        <i class="fa-solid fa-unlock-keyhole text-sm"></i>
                    </span>
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">{{ __('ui.approved') }}</p>
                        <p class="text-sm font-extrabold text-gray-900">{{ __('ui.new_password') }}</p>
                    </div>
                </div>

                <p class="text-[11px] text-gray-500 mb-3 leading-relaxed">
                    {{ __('ui.new_password_tip') }}
                </p>

                <form method="POST" action="{{ route('password.siswa.update') }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="nis" id="lupaNisBaru" value="{{ old('nis') }}">
                    <input type="hidden" name="token" value="{{ old('token') }}">

                    <div class="rounded-xl border border-gray-200 bg-gray-50 px-3 py-2 text-[11px] text-gray-600 leading-relaxed">
                        {{ __('ui.password_rule') }}
                    </div>

                    <div>
                        <label for="lupaPassword" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('ui.new_password_label') }}</label>
                        <input id="lupaPassword" type="password" name="password" required autocomplete="new-password"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#111827]"
                               placeholder="Minimal 8 karakter, ada simbol">
                        @error('password')
                            <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="lupaPasswordKonfirmasi" class="block text-xs font-semibold text-gray-700 mb-1">{{ __('ui.repeat_password') }}</label>
                        <input id="lupaPasswordKonfirmasi" type="password" name="password_confirmation" required autocomplete="new-password"
                               class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 px-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#111827]"
                               placeholder="Ulangi password baru">
                    </div>

                    @error('token')
                        <span class="text-red-500 text-[11px] block">{{ $message }}</span>
                    @enderror

                    <button type="submit"
                            class="w-full bg-[#111827] hover:bg-[#1f2937] text-white font-bold py-2.5 rounded-xl text-sm transition-all">
                        <i class="fa-solid fa-floppy-disk mr-1.5"></i> {{ __('ui.save_password') }}
                    </button>
                </form>

                <button type="button" onclick="resetLupa()" class="mt-2 w-full text-[11px] font-semibold text-gray-500 hover:text-gray-700">
                    {{ __('ui.not_my_account') }}
                </button>
            </div>
        </div>
    </div>

    <script>
        const modalLupa = document.getElementById('modalLupaPassword');
        const stepCek = document.getElementById('lupaStepCek');
        const stepPassword = document.getElementById('lupaStepPassword');
        const formCekLupa = document.getElementById('formCekLupa');
        const inputNis = document.getElementById('lupaNis');
        const pesanLupa = document.getElementById('lupaPesan');
        const tombolCek = document.getElementById('lupaTombolCek');
        const urlStatus = "{{ route('password.request.status') }}";
        const csrfToken = "{{ csrf_token() }}";

        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'fa-regular fa-eye-slash text-sm' : 'fa-regular fa-eye text-sm';
        }

        function bukaLupa() {
            modalLupa.classList.remove('hidden');
            modalLupa.style.display = 'flex';
            setTimeout(function () { inputNis.focus(); }, 60);
        }

        function tutupLupa() {
            modalLupa.classList.add('hidden');
            modalLupa.style.display = 'none';
        }

        function sembunyikanInfo() {
            ['lupaBelum', 'lupaMenunggu', 'lupaDitolak'].forEach(function (id) {
                document.getElementById(id).classList.add('hidden');
            });
        }

        function resetLupa() {
            stepPassword.classList.add('hidden');
            stepCek.classList.remove('hidden');
            pesanLupa.classList.add('hidden');
            sembunyikanInfo();
        }

        function tampilkanPassword(nis, token) {
            document.getElementById('lupaNisBaru').value = nis;
            document.querySelector('#lupaStepPassword input[name="token"]').value = token;
            stepCek.classList.add('hidden');
            stepPassword.classList.remove('hidden');
            setTimeout(function () { document.getElementById('lupaPassword').focus(); }, 60);
        }

        async function cekStatusLupa(nis) {
            const body = new FormData();
            body.append('nis', nis);
            body.append('_token', csrfToken);

            const respons = await fetch(urlStatus, {
                method: 'POST',
                body: body,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });

            if (!respons.ok) {
                throw new Error('Gagal memeriksa status.');
            }

            return respons.json();
        }

        async function jalankanCek() {
            const nis = inputNis.value.trim();

            if (!nis) {
                pesanLupa.textContent = @json(__('Isi NIS atau email Anda terlebih dahulu.'));
                pesanLupa.classList.remove('hidden');
                return;
            }

            pesanLupa.classList.add('hidden');
            sembunyikanInfo();
            tombolCek.disabled = true;
            tombolCek.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1.5"></i> ' + @json(__('Memeriksa...'));

            try {
                const data = await cekStatusLupa(nis);

                if (data.status === 'disetujui' && data.token) {
                    // Gunakan identitas resmi dari server (NIS) agar cocok dengan
                    // baris permintaan walau tadi mengetik email.
                    tampilkanPassword(data.nis || nis, data.token);
                } else if (data.status === 'pending') {
                    document.getElementById('lupaMenunggu').classList.remove('hidden');
                } else if (data.status === 'ditolak') {
                    document.getElementById('lupaDitolak').classList.remove('hidden');
                } else {
                    document.getElementById('lupaBelumNis').value = nis;
                    document.getElementById('lupaBelum').classList.remove('hidden');
                }
            } catch (error) {
                pesanLupa.textContent = @json(__('Tidak bisa memeriksa status. Periksa koneksi lalu coba lagi.'));
                pesanLupa.classList.remove('hidden');
            } finally {
                tombolCek.disabled = false;
                tombolCek.innerHTML = '<i class="fa-solid fa-magnifying-glass mr-1.5"></i> ' + @json(__('Lanjut'));
            }
        }

        formCekLupa.addEventListener('submit', function (event) {
            event.preventDefault();
            jalankanCek();
        });

        // Buka popup otomatis saat kembali dari validasi password/token/NIS.
        @if($errors->has('token') || $errors->has('password') || $errors->has('nis'))
            bukaLupa();
        @endif

        @if(old('nis') && old('token'))
            tampilkanPassword(@json(old('nis')), @json(old('token')));
        @endif

        // Klik latar menutup popup.
        modalLupa.addEventListener('click', function (event) {
            if (event.target === modalLupa) tutupLupa();
        });

        // Notifikasi mengambang untuk pesan dari server.
        @php
            $pesanStatus = session('status');
            $pesanStatus = $pesanStatus ? (\App\Support\Terjemahan::teks($pesanStatus) ?? $pesanStatus) : null;
        @endphp
        @if($pesanStatus)
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: @json($pesanStatus),
                showConfirmButton: false,
                timer: 3600,
                timerProgressBar: true,
                customClass: { popup: 'app-toast' }
            });
        @endif
    </script>
</body>
</html>
