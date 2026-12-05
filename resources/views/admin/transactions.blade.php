
@extends('admin.layouts.admin')

@section('title', 'Transaksi')
@section('heading', 'Transaksi')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-800">Daftar Transaksi</h2>
            <p class="text-sm text-slate-500 mt-1">Monitoring seluruh transaksi API.</p>
        </div>

        <button type="button"
            onclick="window.location.reload()"
            class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
            Refresh Data
        </button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-200 flex justify-between items-center">
            <div>
                <h3 class="font-bold text-slate-800">Riwayat Transaksi</h3>
                <p class="text-xs text-slate-500 mt-1">20 data demo</p>
            </div>
            <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                Demo
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-4">#</th>
                        <th class="px-4 py-4">Resend</th>
                        <th class="px-4 py-4">NMID</th>
                        <th class="px-4 py-4">Kode Merchant</th>
                        <th class="px-4 py-4">Ref ID</th>
                        <th class="px-4 py-4">Trx ID</th>
                        <th class="px-4 py-4">Bank</th>
                        <th class="px-4 py-4 text-right">Amount</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4">Reseller Status</th>
                        <th class="px-4 py-4">Created</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse(($transactions ?? []) as $trx)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-4">{{ $loop->iteration }}</td>
                        <td class="px-4 py-4">
                            <button type="button"
                                class="px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold hover:bg-blue-100">
                                Resend
                            </button>
                        </td>
                        <td class="px-4 py-4 whitespace-nowrap">{{ $trx['nmid'] ?? '-' }}</td>
                        <td class="px-4 py-4 whitespace-nowrap">{{ $trx['merchant_code'] ?? '-' }}</td>
                        <td class="px-4 py-4 whitespace-nowrap">{{ $trx['ref_id'] ?? '-' }}</td>
                        <td class="px-4 py-4 whitespace-nowrap">{{ $trx['trx_id'] ?? '-' }}</td>
                        <td class="px-4 py-4 whitespace-nowrap">{{ $trx['bank'] ?? '-' }}</td>
                        <td class="px-4 py-4 text-right whitespace-nowrap">
                            Rp {{ number_format((float) ($trx['amount'] ?? 0), 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                {{ ($trx['status'] ?? '') === 'Completed' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $trx['status'] ?? 'Pending' }}
                            </span>
                        </td>
                        <td class="px-4 py-4">{{ $trx['reseller_status'] ?? '-' }}</td>
                        <td class="px-4 py-4 whitespace-nowrap">{{ $trx['created_at'] ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="px-4 py-12 text-center text-slate-400">
                            Belum ada data transaksi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
