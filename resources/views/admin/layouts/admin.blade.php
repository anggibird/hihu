<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hihu Admin')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom scrollbar sidebar */
        .sidebar-menu::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background: #020617;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">

<div class="min-h-screen">

    {{-- SIDEBAR FIXED --}}
    <aside class="fixed top-0 left-0 bottom-0 w-64 bg-slate-950 text-white hidden md:flex flex-col z-50">

        {{-- LOGO --}}
        <div class="p-6 border-b border-slate-800 shrink-0">
            <div class="text-2xl font-extrabold tracking-tight">
                HIHU<span class="text-blue-400">.</span>
            </div>
            <div class="text-xs text-slate-400 mt-1">
                API Management Platform
            </div>
        </div>

        {{-- MENU SCROLLABLE --}}
        <nav class="sidebar-menu flex-1 min-h-0 overflow-y-auto p-4 space-y-2">

            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-3 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800' }}">
                Dashboard
            </a>

            <div class="px-4 pt-5 pb-2 text-xs text-slate-500 uppercase">
                Payment Management
            </div>

            <a href="{{ route('admin.qris') }}"
               class="block px-4 py-3 rounded-xl {{ request()->routeIs('admin.qris') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800' }}">
                <span class="mr-2">▦</span> QRIS
            </a>

            <a href="{{ route('admin.transactions') }}"
               class="block px-4 py-3 rounded-xl {{ request()->routeIs('admin.transactions') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800' }}">
                <span class="mr-2">⇄</span> Transaksi
            </a>

            <a href="{{ route('admin.settlement') }}"
               class="block px-4 py-3 rounded-xl {{ request()->routeIs('admin.settlement') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800' }}">
                <span class="mr-2">▤</span> Settlement
            </a>

            <div class="px-4 pt-5 pb-2 text-xs text-slate-500 uppercase">
                System
            </div>

            <a href="{{ route('admin.settings') }}"
               class="block px-4 py-3 rounded-xl {{ request()->routeIs('admin.settings') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800' }}">
                <span class="mr-2">⚙</span> Pengaturan
            </a>

        </nav>

        {{-- LOGOUT SELALU DI BAWAH --}}
        <div class="p-4 border-t border-slate-800 shrink-0 bg-slate-950">

            <div class="text-sm font-semibold truncate">
                {{ session('admin_username') }}
            </div>

            <div class="text-xs text-slate-500">
                Administrator
            </div>

            <form action="{{ route('admin.logout') }}" method="POST" class="mt-4">
                @csrf
                <button type="submit"
                    class="w-full text-left text-sm text-red-400 hover:text-red-300 py-2">
                    Logout →
                </button>
            </form>

        </div>

    </aside>

    {{-- MAIN CONTENT --}}
    <main class="md:ml-64 min-h-screen">

        {{-- HEADER --}}
        <header class="bg-white border-b border-slate-200 px-6 py-5 flex justify-between items-center sticky top-0 z-40">

            <div>
                <h1 class="font-bold text-xl">
                    @yield('heading', 'Dashboard')
                </h1>

                <p class="text-xs text-slate-500 mt-1">
                    Hihu API Administration
                </p>
            </div>

            <div class="text-sm text-slate-500">
                <span class="inline-block w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                System Online
            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <div class="p-6">
            @yield('content')
        </div>

    </main>

</div>

</body>
</html>