@extends('admin.layouts.admin')

@section('title', 'Dashboard - Hihu')
@section('heading', 'Dashboard Overview')

@section('content')

<div class="mb-7">
    <h2 class="text-2xl font-bold text-slate-900">
        Welcome, {{ session('admin_username') }}!
    </h2>
    <p class="text-sm text-slate-500 mt-1">
        Berikut ringkasan aktivitas Hihu API.
    </p>
</div>

{{-- Statistics --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

    <div class="bg-white rounded-2xl p-6 border border-slate-200">
        <p class="text-sm text-slate-500">Total Requests</p>
        <h3 class="text-3xl font-extrabold mt-3">
            {{ number_format($stats['total_requests']) }}
        </h3>
        <p class="text-xs text-slate-400 mt-2">Total API requests</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200">
        <p class="text-sm text-slate-500">Successful Requests</p>
        <h3 class="text-3xl font-extrabold text-green-600 mt-3">
            {{ number_format($stats['success']) }}
        </h3>
        <p class="text-xs text-slate-400 mt-2">HTTP success</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200">
        <p class="text-sm text-slate-500">Failed Requests</p>
        <h3 class="text-3xl font-extrabold text-red-500 mt-3">
            {{ number_format($stats['failed']) }}
        </h3>
        <p class="text-xs text-slate-400 mt-2">Failed API requests</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200">
        <p class="text-sm text-slate-500">Response Time</p>
        <h3 class="text-3xl font-extrabold text-blue-600 mt-3">
            {{ $stats['response_time'] }}
        </h3>
        <p class="text-xs text-slate-400 mt-2">Average response time</p>
    </div>

</div>

{{-- API Status --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-5 mt-7">

    <div class="xl:col-span-2 bg-white rounded-2xl border border-slate-200 p-6">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="font-bold text-lg">Latest API Activity</h3>
                <p class="text-xs text-slate-500 mt-1">
                    Recent API requests
                </p>
            </div>

            <span class="text-xs bg-blue-50 text-blue-600 px-3 py-2 rounded-lg">
                Monitoring
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-400 border-b">
                        <th class="pb-3">Endpoint</th>
                        <th class="pb-3">Method</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Time</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($activities as $activity)
                        <tr class="border-b border-slate-100">
                            <td class="py-4">
                                {{ $activity['endpoint'] }}
                            </td>
                            <td class="py-4">
                                {{ $activity['method'] }}
                            </td>
                            <td class="py-4">
                                {{ $activity['status'] }}
                            </td>
                            <td class="py-4">
                                {{ $activity['time'] }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400">
                                <div class="text-3xl mb-3">📡</div>
                                Belum ada aktivitas API.
                                <p class="text-xs mt-2">
                                    Data akan ditampilkan setelah integrasi API.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- System Status --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6">

        <h3 class="font-bold text-lg mb-5">System Status</h3>

        <div class="flex items-center justify-between py-4 border-b">
            <span class="text-sm text-slate-600">Hihu Application</span>
            <span class="text-xs text-green-600 font-semibold">Online</span>
        </div>

        <div class="flex items-center justify-between py-4 border-b">
            <span class="text-sm text-slate-600">Authentication</span>
            <span class="text-xs text-green-600 font-semibold">Active</span>
        </div>

        <div class="flex items-center justify-between py-4 border-b">
            <span class="text-sm text-slate-600">Database</span>
            <span class="text-xs text-slate-400 font-semibold">Not Used</span>
        </div>

        <div class="flex items-center justify-between py-4">
            <span class="text-sm text-slate-600">API Integration</span>
            <span class="text-xs text-amber-600 font-semibold">Pending</span>
        </div>

    </div>

</div>

@endsection