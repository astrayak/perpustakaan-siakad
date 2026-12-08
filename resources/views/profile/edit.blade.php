@php
    $layout = auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.siswa';
@endphp

@extends($layout)

@section('title', __('ui.profile'))

@section('content')
    <div class="max-w-6xl mx-auto">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">{{ __('ui.profile_settings') }}</h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- KOLOM KIRI: Form Informasi Profil -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                    <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                        <div class="w-16 h-16 bg-[#111827] rounded-2xl flex items-center justify-center text-white text-2xl font-bold">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">{{ $user->name }}</h3>
                            <p class="text-sm text-gray-500">{{ $user->role_label }} • {{ $user->email }}</p>
                        </div>
                    </div>

                    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
                        @csrf
                        @method('patch')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('ui.full_name') }}</label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827] bg-gray-50" required>
                                @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('ui.email') }}</label>
                                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827] bg-gray-50" required>
                                @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <!-- TAMPILKAN HANYA JIKA YANG LOGIN ADALAH SISWA -->
                        @if(auth()->user()->isSiswa())
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('ui.nis_label') }}</label>
                                    <input type="text" name="nis" value="{{ old('nis', $user->nis) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827] bg-gray-50" placeholder="Masukkan NIS">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('ui.class_label') }}</label>
                                    <input type="text" name="kelas" value="{{ old('kelas', $user->kelas) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827] bg-gray-50" placeholder="Contoh: XII IPA 1">
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('ui.phone_label') }}</label>
                                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827] bg-gray-50" placeholder="08123456789">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">{{ __('ui.address_label') }}</label>
                                <textarea name="alamat" rows="3" class="w-full border rounded-xl p-3 focus:outline-none focus:ring-2 focus:ring-[#111827] bg-gray-50">{{ old('alamat', $user->alamat) }}</textarea>
                            </div>
                        @endif

                        <div class="flex items-center gap-4 pt-4">
                            <button type="submit" class="bg-[#111827] hover:bg-[#1f2937] text-white px-8 py-3 rounded-xl font-semibold shadow-md transition-all">{{ __('ui.save_changes') }}</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- KOLOM KANAN: Ganti Password -->
            <div class="lg:col-span-1 space-y-6">

                <!-- Card Ganti Password -->
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    @include('profile.partials.update-password-form')
                </div>

            </div>
        </div>
    </div>
@endsection