
@extends('admin.layouts.admin')

@section('title', 'QRIS Management')
@section('heading', 'QRIS Management')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Daftar QRIS</h2>
            <p class="text-sm text-slate-500 mt-1">
                Kelola dan pantau data QRIS dari API
            </p>
        </div>

        <a href="{{ route('admin.qris') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold shadow-sm">
            ↻ Refresh Data
        </a>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Total QRIS</p>
            <h3 class="text-2xl font-bold mt-2">{{ count($qris) }}</h3>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Status API</p>
            <h3 class="text-lg font-bold text-green-600 mt-2">
                {{ $error ? 'Error' : 'Connected' }}
            </h3>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200">
            <p class="text-sm text-slate-500">Terakhir diperbarui</p>
            <h3 class="text-lg font-bold mt-2">
                {{ now()->format('H:i:s') }}
            </h3>
        </div>

    </div>

    {{-- Error --}}
    @if($error)
        <div class="bg-amber-50 border border-amber-200 text-amber-800 p-4 rounded-xl">
            {{ $error }}
        </div>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-200">
            <h3 class="font-bold text-slate-800">Data QRIS</h3>
            <p class="text-xs text-slate-500 mt-1">
                Informasi QRIS yang diterima dari API
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">No</th>
                        <th class="px-5 py-4">NMID</th>
                        <th class="px-5 py-4">Merchant</th>
                        <th class="px-5 py-4">Ref ID</th>
                        <th class="px-5 py-4">QRIS Content</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($qris as $item)

                    <tr class="hover:bg-slate-50">

                        <td class="px-5 py-4 text-slate-500">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-5 py-4 font-medium text-slate-800">
                            {{ $item['nmid'] ?? '-' }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $item['merchant_name'] ?? $item['merchant'] ?? '-' }}
                        </td>

                        <td class="px-5 py-4">
                            {{ $item['ref_id'] ?? $item['reference_id'] ?? '-' }}
                        </td>

                        <td class="px-5 py-4 max-w-xs truncate">
                            {{ $item['qr_string'] ?? $item['qr_content'] ?? '-' }}
                        </td>

                        <td class="px-5 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                {{ $item['status'] ?? 'Active' }}
                            </span>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="px-5 py-12 text-center">
                            <div class="text-slate-400 text-3xl mb-2">▦</div>
                            <p class="font-semibold text-slate-600">
                                Belum ada data QRIS
                            </p>
                            <p class="text-xs text-slate-400 mt-1">
                                Data akan muncul setelah API berhasil memberikan response.
                            </p>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="px-5 py-4 border-t border-slate-100 text-xs text-slate-500">
            Menampilkan {{ count($qris) }} data QRIS
        </div>

    </div>

</div>

@endsection
