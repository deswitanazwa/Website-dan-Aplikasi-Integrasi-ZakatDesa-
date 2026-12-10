<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengelolaan Zakat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f4f8f5] flex items-center justify-center p-4 text-[#12352e]">
    <div class="w-full max-w-md rounded-3xl border border-[#d9e6df] bg-white p-7 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Sistem Pengelolaan Zakat</p>
        <h1 class="mt-1 text-2xl font-bold">Masuk ke Akun</h1>
        <p class="mt-1 text-sm text-[#5e776e]">Silakan masuk menggunakan email dan password Anda.</p>

        @if(session('error'))
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="mt-5 space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-semibold">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="mt-1 w-full rounded-xl border border-[#cde0d6] px-3.5 py-2.5 text-sm focus:border-[#126b55] focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold">Password</label>
                <input id="password" type="password" name="password" required
                    class="mt-1 w-full rounded-xl border border-[#cde0d6] px-3.5 py-2.5 text-sm focus:border-[#126b55] focus:outline-none">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-[#5e776e]">
                    <input type="checkbox" name="remember" class="rounded border-[#cde0d6]">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                class="w-full rounded-xl bg-[#12352e] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#1a4b41]">
                Masuk
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-[#5e776e]">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-[#126b55] hover:underline">Daftar di sini</a>
        </p>
    </div>
</body>
</html>