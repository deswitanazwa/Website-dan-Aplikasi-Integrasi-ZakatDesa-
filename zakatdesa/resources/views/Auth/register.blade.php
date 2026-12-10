<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Sistem Pengelolaan Zakat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-[#f4f8f5] flex items-center justify-center p-4 text-[#12352e]">
    <div class="w-full max-w-md rounded-3xl border border-[#d9e6df] bg-white p-7 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-[.15em] text-[#126b55]">Sistem Pengelolaan Zakat</p>
        <h1 class="mt-1 text-2xl font-bold">Daftar Akun User</h1>
        <p class="mt-1 text-sm text-[#5e776e]">Buat akun untuk memantau informasi dan riwayat bantuan.</p>

        @if($errors->any())
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}" class="mt-5 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                    class="mt-1 w-full rounded-xl border border-[#cde0d6] px-3.5 py-2.5 text-sm focus:border-[#126b55] focus:outline-none">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    class="mt-1 w-full rounded-xl border border-[#cde0d6] px-3.5 py-2.5 text-sm focus:border-[#126b55] focus:outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold">Password</label>
                <input id="password" type="password" name="password" required
                    class="mt-1 w-full rounded-xl border border-[#cde0d6] px-3.5 py-2.5 text-sm focus:border-[#126b55] focus:outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-semibold">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    class="mt-1 w-full rounded-xl border border-[#cde0d6] px-3.5 py-2.5 text-sm focus:border-[#126b55] focus:outline-none">
            </div>

            <button type="submit"
                class="w-full rounded-xl bg-[#12352e] px-4 py-2.5 text-sm font-bold text-white hover:bg-[#1a4b41]">
                Daftar Akun
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-[#5e776e]">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-[#126b55] hover:underline">Masuk di sini</a>
        </p>
    </div>
</body>
</html>