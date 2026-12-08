<!DOCTYPE html>
<html lang="id" data-ds-app="perpustakaan" data-ds-palette="4">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Super Admin - Perpustakaan</title>
    @vite(['resources/css/app.css'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        html { font-size: 15px; }
        body { font-family: 'Inter', sans-serif; background: #0f172a; }
        .grid-pattern {
            background-image:
                linear-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, .05) 1px, transparent 1px);
            background-size: 34px 34px;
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
<body class="min-h-screen flex items-center justify-center p-4 relative overflow-hidden">

    <div class="absolute inset-0 grid-pattern"></div>
    <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-white/5"></div>
    <div class="absolute -bottom-28 -left-20 w-96 h-96 rounded-full bg-white/5"></div>

    <div class="w-full max-w-md relative z-10">
        <div class="auth-card rounded-[26px] overflow-hidden">
            <div class="px-6 sm:px-8 pt-7 pb-6 text-white" style="background: linear-gradient(150deg, #111827 0%, #1f2937 100%);">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-10 h-10 rounded-xl bg-white text-[#111827] grid place-items-center shadow-lg">
                            <i class="fa-solid fa-user-shield"></i>
                        </span>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-white/60">Pintu Khusus</p>
                            <p class="text-base font-extrabold tracking-tight">Super Admin</p>
                        </div>
                    </div>
                    <a href="{{ route('login') }}" class="text-[11px] font-semibold text-white/70 hover:text-white">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Masuk halaman umum
                    </a>
                </div>

                <p class="text-xs text-white/70 mt-5 leading-relaxed">
                    Halaman ini hanya untuk akun Super Admin. Staff dan siswa masuk lewat halaman login utama.
                </p>
            </div>

            <div class="p-6 sm:p-8">
                <form method="POST" action="{{ route('login.superadmin.store') }}" class="space-y-3.5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-gray-700 mb-1">Email Super Admin</label>
                        <div class="relative">
                            <i class="fa-regular fa-envelope absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-3 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#111827] focus:border-transparent transition"
                                   placeholder="superadmin@email.com">
                        </div>
                        @error('email')
                            <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-gray-700 mb-1">Password</label>
                        <div class="relative">
                            <i class="fa-solid fa-lock absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   class="w-full rounded-xl border border-gray-200 bg-gray-50 py-2.5 pl-10 pr-10 text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#111827] focus:border-transparent transition"
                                   placeholder="••••••••">
                            <button type="button" onclick="togglePassword()" aria-label="Tampilkan password"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i id="eye-icon" class="fa-regular fa-eye text-sm"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="text-red-500 text-[11px] mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <label class="inline-flex items-center gap-2 text-[11px] text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#111827] focus:ring-[#111827]">
                        Ingat saya
                    </label>

                    <button type="submit"
                            class="w-full bg-[#111827] hover:bg-[#1f2937] text-white font-bold py-2.5 rounded-xl shadow-lg text-sm transition-all">
                        <i class="fa-solid fa-shield-halved mr-1.5"></i> Masuk sebagai Super Admin
                    </button>
                </form>
            </div>
        </div>

        <p class="text-center text-[11px] text-white/40 mt-4">
            &copy; {{ date('Y') }} Sistem Perpustakaan.
        </p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.className = show ? 'fa-regular fa-eye-slash text-sm' : 'fa-regular fa-eye text-sm';
        }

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
                timerProgressBar: true
            });
        @endif
    </script>
</body>
</html>
