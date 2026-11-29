<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Washy Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f1f9f3] min-h-screen flex items-center justify-center p-4">
    <form method="POST" action="{{ route('login') }}" class="bg-white p-8 rounded-3xl shadow w-full max-w-sm space-y-4">
        @csrf
        <h1 class="text-2xl font-bold text-slate-800">Washy Laundry 🧺</h1>
        <p class="text-sm text-gray-400">Masuk untuk melanjutkan.</p>
        @error('email') <p class="text-sm text-red-500">{{ $message }}</p> @enderror
        <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded-xl px-3 py-2" required>
        <input name="password" type="password" placeholder="Password" class="w-full border rounded-xl px-3 py-2" required>
        <button class="w-full bg-[#2f8f83] text-white rounded-xl py-2 font-semibold">Masuk</button>
        <p class="text-sm text-center">Belum punya akun? <a href="{{ route('register') }}" class="text-[#2f8f83] underline">Daftar</a></p>
        <p class="text-sm text-center"><a href="{{ route('home') }}" class="text-gray-400 underline">Kembali ke beranda</a></p>
    </form>
</body>
</html>
