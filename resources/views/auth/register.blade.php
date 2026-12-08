<!DOCTYPE html>
<html lang="id" data-ds-app="perpustakaan" data-ds-palette="4">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Perpustakaan</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        html { font-size: 15px; }
        body { font-family: 'Inter', sans-serif; }
        .register-bg {
            background-color: var(--ds-canvas);
            background-image: var(--ds-ambient);
        }
    </style>
</head>
<body class="register-bg min-h-screen">

    <div class="ds-auth-shell">
        <div class="ds-auth-decor" aria-hidden="true">
            <span class="ds-auth-decor__item ds-auth-decor__item--solid" style="--x:2%;--y:17%;--s:66px;--r:-6deg;--delay:-0s;--dur:11s;"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
            <span class="ds-auth-decor__item" style="--x:4%;--y:49%;--s:46px;--r:8deg;--delay:-2.4s;--dur:9s;"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></span>
            <span class="ds-auth-decor__item ds-auth-decor__item--solid ds-auth-decor__item--right" style="--x:1.5%;--y:13%;--s:56px;--r:9deg;--delay:-4.2s;--dur:12s;"><i class="fa-solid fa-bookmark" aria-hidden="true"></i></span>
            <span class="ds-auth-decor__item ds-auth-decor__item--right" style="--x:2%;--y:45%;--s:64px;--r:-5deg;--delay:-1.5s;--dur:10.5s;"><i class="fa-solid fa-book" aria-hidden="true"></i></span>
            <span class="ds-auth-decor__item" style="--x:2.5%;--y:78%;--s:52px;--r:4deg;--delay:-3.4s;--dur:8.6s;"><i class="fa-solid fa-book-bookmark" aria-hidden="true"></i></span>
            <span class="ds-auth-decor__item ds-auth-decor__item--right" style="--x:1.5%;--y:76%;--s:48px;--r:-8deg;--delay:-5.6s;--dur:11.5s;"><i class="fa-solid fa-book-open-reader" aria-hidden="true"></i></span>
        </div>
        <div class="ds-auth-card">

            <div class="ds-auth-main">
                <div class="ds-auth-head">
                    <span class="ds-auth-mark"><i class="fa-solid fa-user-plus" aria-hidden="true"></i></span>
                    <div>
                        <p class="ds-auth-brand">Perpus.</p>
                        <p class="ds-auth-brand-sub">Pendaftaran siswa</p>
                    </div>
                </div>

                <h1 class="ds-auth-title">Buat akun siswa</h1>
                <p class="ds-auth-sub">Lengkapi data diri untuk mulai meminjam buku.</p>

                @if ($errors->any())
                    <div class="ds-auth-alert" role="alert" style="margin-top:16px;">
                        <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                        <div>
                            <strong style="display:block;margin-bottom:2px;">Periksa kembali data Anda:</strong>
                            <ul style="margin:0;padding-left:16px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="ds-auth-form">
                    @csrf

                    <div class="ds-auth-field">
                        <label for="name" class="ds-auth-label">Nama lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                               class="ds-input" placeholder="Nama lengkap siswa">
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                        <div class="ds-auth-field">
                            <label for="nis" class="ds-auth-label">NIS</label>
                            <input id="nis" type="text" name="nis" value="{{ old('nis') }}" required
                                   class="ds-input" placeholder="Nomor induk">
                        </div>
                        <div class="ds-auth-field">
                            <label for="kelas" class="ds-auth-label">Kelas</label>
                            <input id="kelas" type="text" name="kelas" value="{{ old('kelas') }}" required
                                   class="ds-input" placeholder="XII IPA 1">
                        </div>
                    </div>

                    <div class="ds-auth-field">
                        <label for="email" class="ds-auth-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                               class="ds-input" placeholder="nama@sekolah.com">
                    </div>

                    <div class="ds-auth-pair">
                        <div class="ds-auth-field">
                            <label for="password" class="ds-auth-label">Password</label>
                            <div class="relative">
                                <input id="password" type="password" name="password" required autocomplete="new-password"
                                       class="ds-input" style="padding-right:46px;" placeholder="Minimal 8 karakter, ada simbol">
                                <button type="button" onclick="togglePassword('password', 'eye-password')" aria-label="Tampilkan password"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i id="eye-password" class="fa-regular fa-eye text-sm"></i>
                                </button>
                            </div>
                        </div>

                        <div class="ds-auth-field">
                            <label for="password_confirmation" class="ds-auth-label">Ulangi password</label>
                            <div class="relative">
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                       class="ds-input" style="padding-right:46px;" placeholder="Ulangi password">
                                <button type="button" onclick="togglePassword('password_confirmation', 'eye-confirm')" aria-label="Tampilkan password"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                    <i id="eye-confirm" class="fa-regular fa-eye text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <p class="ds-hint" style="display:flex;gap:6px;align-items:flex-start;">
                        <i class="fa-solid fa-circle-info" style="margin-top:2px;" aria-hidden="true"></i>
                        Password minimal 8 karakter dan harus mengandung huruf, angka, serta simbol (contoh: Perpus#2026).
                    </p>

                    <button type="submit" class="ds-auth-submit">
                        <i class="fa-solid fa-user-plus" aria-hidden="true"></i> Daftar sekarang
                    </button>
                </form>

                <p class="ds-auth-foot">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="ds-auth-link">Masuk di sini</a>
                </p>
                <p class="ds-auth-meta">&copy; {{ date('Y') }} Sistem Perpustakaan.</p>
            </div>

            <aside class="ds-auth-aside">
                <span class="ds-auth-aside-watermark" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>
                <div class="ds-auth-aside-top">
                    <span class="ds-auth-aside-mark"><i class="fa-solid fa-book-open" aria-hidden="true"></i></span>
                    <div>
                        <p class="ds-auth-aside-brand">Perpustakaan Sekolah</p>
                        <p class="ds-auth-aside-meta">Akun siswa</p>
                    </div>
                </div>

                <div class="ds-auth-aside-body">
                    <h2 class="ds-auth-aside-title">Mulai pinjam buku tanpa antre di loket.</h2>
                    <ul class="ds-auth-facts">
                        <li>Cari katalog dan lihat stok sebelum mengajukan.</li>
                        <li>Ajukan peminjaman lalu pantau statusnya dari akun.</li>
                        <li>Riwayat pengembalian tersimpan pada profil siswa.</li>
                    </ul>
                </div>

                <p class="ds-auth-aside-foot">Tidak ada pendaftaran lewat Google atau jejaring sosial.</p>
            </aside>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'fa-regular fa-eye-slash text-sm' : 'fa-regular fa-eye text-sm';
        }
    </script>
</body>
</html>
