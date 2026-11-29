@props(['title', 'subtitle' => ''])
@php
    $admin = auth()->user()->role === 'admin';
    $menu = $admin
        ? [['Dashboard', 'admin.dashboard'], ['Pesanan', 'admin.pesanan'], ['Layanan', 'admin.layanan'],
           ['Pembayaran', 'admin.pembayaran'], ['Pelanggan', 'admin.pelanggan']]
        : [['Beranda', 'beranda'], ['Kalkulator', 'kalkulator'], ['Pesanan', 'pesanan.buat'],
           ['Lacak Pesanan', 'lacak'], ['Riwayat', 'riwayat'], ['Profil', 'profil']];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Washy Laundry</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: {
            colors: { brand: '#2f8f83', mint: '#d9f0e6', page: '#f1f9f3' },
            fontFamily: { sans: ['DM Sans', 'sans-serif'] } } } }
    </script>
</head>
<body class="bg-page font-sans text-slate-700">
<div class="flex min-h-screen">

    {{-- SIDEBAR --}}
    <aside class="w-60 bg-white p-4 hidden md:flex flex-col justify-between shrink-0">
        <div>
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 rounded-xl bg-brand text-white font-bold flex items-center justify-center">W</div>
                <div>
                    <p class="font-bold text-slate-800 leading-none">Washy Laundry</p>
                    <p class="text-[10px] text-gray-400">fresh clothes, happy you.</p>
                </div>
            </div>
            <p class="text-[10px] font-bold tracking-widest text-gray-400 mb-2">{{ $admin ? 'WORKSPACE' : 'MENU' }}</p>
            @foreach ($menu as [$label, $route])
                <a href="{{ route($route) }}"
                   class="block px-3 py-2 mb-1 rounded-xl text-sm font-medium
                   {{ request()->routeIs($route . '*') ? 'bg-mint text-brand' : 'text-gray-500 hover:bg-gray-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <div class="bg-amber-200 rounded-2xl p-3 text-xs">
            <p class="font-bold text-slate-800">Laundry jadi mudah!</p>
            <p class="text-slate-600">Pesan, pantau, dan bayar dalam satu aplikasi.</p>
        </div>
    </aside>

    {{-- KONTEN --}}
    <main class="flex-1 p-6 md:p-8 min-w-0">
        <div class="flex justify-between items-center text-xs text-gray-400">
            <span>{{ $admin ? 'Admin' : 'Customer' }} / Washy Laundry</span>
            <form method="POST" action="{{ route('logout') }}" class="flex items-center gap-3">
                @csrf
                <span class="text-sm text-slate-700">{{ auth()->user()->name }}</span>
                <span class="w-9 h-9 rounded-full bg-rose-100 text-rose-500 font-bold flex items-center justify-center">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
                <button class="text-brand underline">Keluar</button>
            </form>
        </div>

        {{-- menu untuk layar kecil --}}
        <nav class="md:hidden flex gap-2 overflow-x-auto py-3 text-xs">
            @foreach ($menu as [$label, $route])
                <a href="{{ route($route) }}"
                   class="whitespace-nowrap px-3 py-1.5 rounded-full {{ request()->routeIs($route . '*') ? 'bg-brand text-white' : 'bg-white text-gray-500' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        <h1 class="text-3xl font-bold text-slate-800 mt-2">{{ $title }}</h1>
        <p class="text-sm text-gray-400 mb-5">{{ $subtitle }}</p>

        @if (session('ok'))
            <div class="mb-4 rounded-xl bg-green-100 text-green-700 px-4 py-2 text-sm">{{ session('ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded-xl bg-red-100 text-red-700 px-4 py-2 text-sm">{{ $errors->first() }}</div>
        @endif

        {{-- BANNER --}}
        <div class="rounded-3xl p-6 mb-5 flex items-center justify-between {{ $admin ? 'bg-indigo-100' : 'bg-mint' }}">
            <div>
                <p class="text-[11px] font-bold tracking-wider text-brand">{{ $admin ? 'WASHY ADMIN' : 'WASHY CARE' }}</p>
                <h2 class="text-2xl font-bold text-slate-800">{{ $admin ? 'Operasional lebih mudah!' : 'Fresh clothes, happy days ✨' }}</h2>
                <p class="text-sm text-gray-500">{{ $admin ? 'Kelola aktivitas laundry dari satu tempat.' : 'Atur laundry-mu tanpa repot, semua jadi lebih praktis.' }}</p>
            </div>
            <div class="text-6xl">🧺</div>
        </div>

        {{ $slot }}

        <p class="text-xs text-gray-400 mt-8">Washy Laundry • Sistem pemantauan laundry berbasis web</p>
    </main>
</div>
</body>
</html>
