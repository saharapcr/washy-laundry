<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Washy Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f1f9f3] min-h-screen flex items-center justify-center p-4">
    <form method="POST" action="{{ route('register') }}" class="bg-white p-8 rounded-3xl shadow w-full max-w-sm space-y-3">
        @csrf
        <h1 class="text-2xl font-bold text-slate-800">Daftar Akun</h1>
        @if ($errors->any()) <p class="text-sm text-red-500">{{ $errors->first() }}</p> @endif
        <input name="name" value="{{ old('name') }}" placeholder="Nama lengkap" class="w-full border rounded-xl px-3 py-2" required>
        <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" class="w-full border rounded-xl px-3 py-2" required>
        <input name="no_telepon" value="{{ old('no_telepon') }}" placeholder="No. telepon" class="w-full border rounded-xl px-3 py-2">
        <textarea name="alamat" placeholder="Alamat penjemputan" class="w-full border rounded-xl px-3 py-2">{{ old('alamat') }}</textarea>
        <input name="password" type="password" placeholder="Password (min. 6)" class="w-full border rounded-xl px-3 py-2" required>
        <input name="password_confirmation" type="password" placeholder="Ulangi password" class="w-full border rounded-xl px-3 py-2" required>
        <button class="w-full bg-[#2f8f83] text-white rounded-xl py-2 font-semibold">Daftar</button>
        <p class="text-sm text-center"><a href="{{ route('login') }}" class="text-[#2f8f83] underline">Sudah punya akun?</a></p>
    </form>
</body>
</html>
