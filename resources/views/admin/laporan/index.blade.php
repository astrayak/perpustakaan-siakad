@extends('layouts.admin')
@section('title', __('ui.reports'))
@section('content')
    <div class="mb-6">
        <h2 class="text-xl font-extrabold text-gray-900">{{ __('ui.reports') }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ __('ui.report_menu_sub') }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold mb-4">{{ __('ui.report_books') }}</h3>
            <a href="{{ route('admin.laporan.cetak', ['jenis' => 'buku']) }}" target="_blank" class="bg-[#111827] text-white px-4 py-2 rounded-lg">{{ __('ui.print_pdf') }}</a>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold mb-4">{{ __('ui.report_students') }}</h3>
            <a href="{{ route('admin.laporan.cetak', ['jenis' => 'siswa']) }}" target="_blank" class="bg-[#111827] text-white px-4 py-2 rounded-lg">{{ __('ui.print_pdf') }}</a>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold mb-4">{{ __('ui.report_loans') }}</h3>
            <a href="{{ route('admin.laporan.cetak', ['jenis' => 'peminjaman']) }}" target="_blank" class="bg-[#111827] text-white px-4 py-2 rounded-lg">{{ __('ui.print_pdf') }}</a>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold mb-4">{{ __('ui.report_income') }}</h3>
            <a href="{{ route('admin.laporan.cetak', ['jenis' => 'pendapatan']) }}" target="_blank" class="bg-green-600 text-white px-4 py-2 rounded-lg">{{ __('ui.print_pdf') }}</a>
        </div>
    </div>
@endsection
