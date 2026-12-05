
@extends('admin.layouts.admin')

@section('title', 'Pengaturan')
@section('heading', 'Pengaturan')

@section('content')
<div class="space-y-6">

    <div>
        <h2 class="text-lg font-bold text-slate-800">Pengaturan Sistem</h2>
        <p class="text-sm text-slate-500 mt-1">Konfigurasi dasar platform HIHU.</p>
    </div>

    <form action="#" method="POST" onsubmit="event.preventDefault(); alert('Ini masih pengaturan demo. Belum tersimpan ke database.');">
        @csrf

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-200">
                <h3 class="font-bold text-slate-800">Konfigurasi Umum</h3>
                <p class="text-xs text-slate-500 mt-1">Pengaturan informasi aplikasi.</p>
            </div>

            <div class="p-5 space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Aplikasi</label>
                        <input type="text" name="app_name" value="HIHU"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Platform</label>
                        <input type="text" name="platform_name" value="API Management Platform"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Email Administrator</label>
                        <input type="email" name="admin_email" value="hihu@gmail.com"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Zona Waktu</label>
                        <select name="timezone"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="Asia/Jakarta" selected>Asia/Jakarta (WIB)</option>
                            <option value="Asia/Makassar">Asia/Makassar (WITA)</option>
                            <option value="Asia/Jayapura">Asia/Jayapura (WIT)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Mode Sistem</label>
                        <select name="system_mode"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="production">Production</option>
                            <option value="development" selected>Development</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Status Sistem</label>
                        <select name="system_status"
                            class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="online" selected>Online</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="px-5 py-4 bg-slate-50 border-t border-slate-200 flex justify-end">
                <button type="submit"
                    class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                    Simpan Pengaturan
                </button>
            </div>
        </div>
    </form>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
        <h3 class="font-bold text-slate-800">Informasi Sistem</h3>

        <div class="mt-4 divide-y divide-slate-100">
            <div class="py-3 flex justify-between gap-4 text-sm">
                <span class="text-slate-500">Platform</span>
                <span class="font-medium text-slate-800">HIHU API Management</span>
            </div>
            <div class="py-3 flex justify-between gap-4 text-sm">
                <span class="text-slate-500">Framework</span>
                <span class="font-medium text-slate-800">Laravel</span>
            </div>
            <div class="py-3 flex justify-between gap-4 text-sm">
                <span class="text-slate-500">Status</span>
                <span class="font-semibold text-green-600">Online</span>
            </div>
        </div>
    </div>

</div>
@endsection
