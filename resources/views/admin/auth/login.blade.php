<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hihu API</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-5">

<div class="w-full max-w-md">

    <div class="text-center mb-8">
        <h1 class="text-4xl font-extrabold text-white">
            HIHU<span class="text-blue-500">.</span>
        </h1>
        <p class="text-slate-400 text-sm mt-2">API Management Platform</p>
    </div>

    <div class="bg-white rounded-2xl p-8 shadow-2xl">

        <h2 class="text-2xl font-bold text-slate-900">Welcome back</h2>
        <p class="text-sm text-slate-500 mt-2 mb-7">
            Login untuk mengakses dashboard Hihu.
        </p>

        @if ($errors->any())
            <div class="bg-red-50 text-red-600 border border-red-200 rounded-xl p-3 text-sm mb-5">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.process') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-semibold mb-2">
                    Username
                </label>
                <input
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="Masukkan username"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold mb-2">
                    Password
                </label>
                <input
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password"
                    class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-xl transition">
                Sign In →
            </button>
        </form>

    </div>

    <p class="text-center text-xs text-slate-500 mt-7">
        © {{ date('Y') }} Hihu API. All rights reserved.
    </p>

</div>

</body>
</html>