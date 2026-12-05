
@extends('admin.layouts.admin')

@section('title', 'Settlement')
@section('heading', 'Settlement')

@section('content')
<div class="space-y-6">

    <div>
        <h2 class="text-lg font-bold text-slate-800">Settlement Management</h2>
        <p class="text-sm text-slate-500 mt-1">Monitoring proses pencairan dan settlement transaksi.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Settlement</p>
            <h3 class="text-2xl font-extrabold text-slate-800 mt-2">10</h3>
            <p class="text-xs text-slate-400 mt-1">Data demo</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-sm text-slate-500">Berhasil</p>
            <h3 class="text-2xl font-extrabold text-green-600 mt-2">7</h3>
            <p class="text-xs text-slate-400 mt-1">Data demo</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-sm text-slate-500">Pending</p>
            <h3 class="text-2xl font-extrabold text-amber-500 mt-2">3</h3>
            <p class="text-xs text-slate-400 mt-1">Data demo</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200">
            <h3 class="font-bold text-slate-800">Riwayat Settlement</h3>
            <p class="text-xs text-slate-500 mt-1">10 data demo</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-4">#</th>
                        <th class="px-5 py-4">Settlement ID</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Jumlah Transaksi</th>
                        <th class="px-5 py-4 text-right">Total Amount</th>
                        <th class="px-5 py-4 text-right">Biaya</th>
                        <th class="px-5 py-4 text-right">Net Amount</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse(($settlements ?? []) as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4">{{ $loop->iteration }}</td>
                        <td class="px-5 py-4 font-medium">{{ $item['settlement_id'] ?? '-' }}</td>
                        <td class="px-5 py-4 whitespace-nowrap">{{ $item['date'] ?? '-' }}</td>
                        <td class="px-5 py-4">{{ $item['transaction_count'] ?? 0 }}</td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            Rp {{ number_format((float) ($item['amount'] ?? 0), 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap">
                            Rp {{ number_format((float) ($item['fee'] ?? 0), 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-4 text-right whitespace-nowrap font-semibold">
                            Rp {{ number_format((float) ($item['net_amount'] ?? 0), 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ ($item['status'] ?? '') === 'Completed' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $item['status'] ?? 'Pending' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-5 py-12 text-center text-slate-400">
                            Belum ada data settlement.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
