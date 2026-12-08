<!DOCTYPE html>
<html lang="id" data-ds-app="perpustakaan" data-ds-palette="4">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - Perpustakaan</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        html { font-size: 15px; }
        body { font-family: 'Inter', sans-serif; background: #f2f7ff; }
        .login-bg {
            background:
                radial-gradient(circle at 8% 8%, rgba(17, 24, 39, .16), transparent 38%),
                radial-gradient(circle at 92% 92%, rgba(75, 85, 99, .14), transparent 40%),
                #f2f7ff;
        }
        /* Panel kaca dari design system */
        .auth-card {
            background-color: color-mix(in srgb, var(--ds-brand) 4%, rgb(255 255 255 / 0.78));
            background-image: var(--ds-glass-bg);
            border: 1px solid var(--ds-glass-border);
            box-shadow: var(--ds-glass-shadow);
            -webkit-backdrop-filter: blur(20px) saturate(160%);
            backdrop-filter: blur(20px) saturate(160%);
        }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <div class="auth-card rounded-[26px] overflow-hidden">
            <div class="px-6 sm:px-8 pt-7 pb-6 text-white" style="background: linear-gradient(150deg, #111827 0%, #1f2937 100%);">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-10 h-10 rounded-xl bg-white text-[#111827] grid place-items-center shadow-lg">
                            <i class="fa-solid fa-key"></i>
                        </span>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-white/60">Lupa Password</p>
                            <p class="text-base font-extrabold tracking-tight">Buat Password Baru</p>
                        </div>
                    </div>
                    <a href="{{ route('login') }}" class="text-[11px] font-semibold text-white/70 hover:text-white">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Login
                    </a>
                </div>

                <p class="text-xs text-white/70 mt-5 leading-relaxed">
                    Masukkan NIS/email Anda. Jika Staff/Super Admin sudah menyetujui, form password baru langsung terbuka di sini.
                </p>
            </div>

            <div class="p-6 sm:p-8">
                <!-- Langkah 1: cek status -->
                <div id="gantiStepCek">
                    <div class="mb-4 rounded-xl border border-gray-200 bg-gray-50 px-3 py-2.5 text-[11px] text-gray-600 leading-relaxed">
                        <p class="font-bold text-gray-700 mb-0.5"><i class="fa-solid fa-circle-info mr-1"></i> Aturan password</p>
                        Minimal 8 karakter serta mengandung huruf, angka, dan simbol (contoh: Perpus#2026).
                    </div>

                    <form id="formCekGanti" class="space-y-3.5">
                        <div>
                            <label for="gantiNis" class="block text-xs font-semibold text-gray-700 mb-1">NIS / Email</label>
                            <div class="relative">
                                <i class="fa-solid fa-id-card absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input id="gantiNis" type="text" name="nis" value="{{ old('nis') }}" required autofocus
                                       class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-3 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#111827] focus:border-transparent transition"
                                       placeholder="NIS atau email Anda">
                            </div>
                            <p id="gantiPesan" class="text-[11px] text-red-500 mt-1 hidden"></p>
                        </div>

                        <button type="submit" id="gantiTombolCek"
                                class="w-full bg-[#111827] hover:bg-[#1f2937] text-white font-bold py-2.5 rounded-xl text-sm transition-all">
                            <i class="fa-solid fa-magnifying-glass mr-1.5"></i> Cek status
                        </button>
                    </form>

                    <div id="gantiBelum" class="hidden mt-3 rounded-xl border border-orange-200 bg-orange-50 p-3">
                        <p class="text-[11px] text-orange-700 leading-relaxed">
                            Belum ada permintaan atas nama ini. Kirim permintaan lupa password dari halaman login, lalu tunggu persetujuan Staff/Super Admin.
                        </p>
                        <a href="{{ route('login') }}" class="mt-2 block text-center border border-orange-300 text-orange-700 font-bold py-2 rounded-xl text-xs">
                            Kembali ke login
                        </a>
                    </div>

                    <div id="gantiDitolak" class="hidden mt-3 rounded-xl border border-red-200 bg-red-50 p-3">
                        <p class="text-[11px] font-bold text-red-800"><i class="fa-solid fa-circle-xmark mr-1"></i> Permintaan ditolak</p>
                        <p class="text-[11px] text-red-700 mt-1 leading-relaxed">
                            Hubungi Staff Perpustakaan, lalu kirim permintaan baru dari halaman login.
                        </p>
                    </div>
                </div>

                <!-- Langkah 2: password baru -->
                <div id="gantiStepPassword" class="hidden">
                    <div class="flex items-center gap-2.5 mb-3">
                        <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 grid place-items-center">
                            <i class="fa-solid fa-unlock-keyhole text-sm"></i>
                        </span>
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-600">Disetujui</p>
                            <p class="text-sm font-extrabold text-gray-900">Buat Password Baru</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('password.siswa.update') }}" class="space-y-3.5">
                        @csrf
                        <input type="hidden" name="nis" id="gantiNisBaru" value="{{ old('nis') }}">
                        <input type="hidden" name="token" value="{{ old('token') }}">

                        <div>
                            <label for="gantiPassword" class="block text-xs font-semibold text-gray-700 mb-1">Password Baru</label>
                            <input id="gantiPassword" type="password" name="password" required autocomplete="new-password"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 px-3 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#111827] focus:border-transparent transition"
                                   placeholder="Minimal 8 karakter, ada simbol">
                            @error('password')
                                <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label for="gantiPasswordKonfirmasi" class="block text-xs font-semibold text-gray-700 mb-1">Ulangi Password Baru</label>
                            <input id="gantiPasswordKonfirmasi" type="password" name="password_confirmation" required autocomplete="new-password"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 px-3 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#111827] focus:border-transparent transition"
                                   placeholder="Ulangi password baru">
                        </div>

                        @error('token')
                            <span class="text-red-500 text-[11px] block">{{ $message }}</span>
                        @enderror

                        <button type="submit"
                                class="w-full bg-[#111827] hover:bg-[#1f2937] text-white font-bold py-2.5 rounded-xl text-sm transition-all">
                            <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Password Baru
                        </button>
                    </form>

                    <button type="button" onclick="resetGanti()" class="mt-2 w-full text-[11px] font-semibold text-gray-500 hover:text-gray-700">
                        Bukan akun saya? Ulangi
                    </button>
                </div>

                <p class="text-center text-[11px] text-gray-500 mt-4">
                    Belum mengirim permintaan?
                    <a href="{{ route('login') }}" class="font-bold text-[#111827] hover:underline">Login &amp; lupa password</a>.
                </p>
            </div>
        </div>
    </div>

    <script>
        const stepCek = document.getElementById('gantiStepCek');
        const stepPassword = document.getElementById('gantiStepPassword');
        const formCek = document.getElementById('formCekGanti');
        const inputNis = document.getElementById('gantiNis');
        const pesan = document.getElementById('gantiPesan');
        const tombolCek = document.getElementById('gantiTombolCek');
        const urlStatus = "{{ route('password.request.status') }}";
        const csrfToken = "{{ csrf_token() }}";

        function sembunyikanInfo() {
            ['gantiBelum', 'gantiDitolak'].forEach(function (id) {
                document.getElementById(id).classList.add('hidden');
            });
        }

        function tampilkanPassword(nis, token) {
            document.getElementById('gantiNisBaru').value = nis;
            document.querySelector('#gantiStepPassword input[name="token"]').value = token;
            stepCek.classList.add('hidden');
            stepPassword.classList.remove('hidden');
            setTimeout(function () { document.getElementById('gantiPassword').focus(); }, 60);
        }

        function resetGanti() {
            stepPassword.classList.add('hidden');
            stepCek.classList.remove('hidden');
            pesan.classList.add('hidden');
            sembunyikanInfo();
        }

        async function cekStatus(nis) {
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
                pesan.textContent = @json(__('Isi NIS atau email Anda terlebih dahulu.'));
                pesan.classList.remove('hidden');
                return;
            }

            pesan.classList.add('hidden');
            sembunyikanInfo();
            tombolCek.disabled = true;
            tombolCek.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1.5"></i> ' + @json(__('Memeriksa...'));

            try {
                const data = await cekStatus(nis);

                if (data.status === 'disetujui' && data.token) {
                    tampilkanPassword(data.nis || nis, data.token);
                } else if (data.status === 'ditolak') {
                    document.getElementById('gantiDitolak').classList.remove('hidden');
                } else {
                    document.getElementById('gantiBelum').classList.remove('hidden');
                }
            } catch (error) {
                pesan.textContent = @json(__('Tidak bisa memeriksa status. Periksa koneksi lalu coba lagi.'));
                pesan.classList.remove('hidden');
            } finally {
                tombolCek.disabled = false;
                tombolCek.innerHTML = '<i class="fa-solid fa-magnifying-glass mr-1.5"></i> ' + @json(__('Cek status'));
            }
        }

        formCek.addEventListener('submit', function (event) {
            event.preventDefault();
            jalankanCek();
        });

        @if($errors->has('token') || $errors->has('password'))
            @if(old('nis') && old('token'))
                tampilkanPassword(@json(old('nis')), @json(old('token')));
            @endif
        @endif
    </script>

</body>
</html>
