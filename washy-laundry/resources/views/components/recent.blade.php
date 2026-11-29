@props(['pesanans', 'admin' => false, 'title' => 'Data terbaru'])
<h2 class="font-bold text-slate-800 mt-6 mb-2">{{ $title }}</h2>
<div class="bg-white rounded-2xl p-4 shadow-sm divide-y">
    @forelse ($pesanans as $p)
        <a href="{{ $admin ? route('admin.pesanan.detail', $p) : route('lacak', ['id' => $p->id]) }}"
           class="flex items-center justify-between gap-3 py-3 text-sm">
            <span class="font-semibold text-slate-800">
                #{{ $p->kode }}
                @if ($admin) {{ $p->user->name }} @endif
                · {{ $p->detail?->layanan?->nama_layanan }}
            </span>
            <span class="text-gray-400 hidden sm:inline">{{ $p->tanggal_pesanan->format('d M Y') }}</span>
            <x-badge :status="$p->status_pesanan" />
        </a>
    @empty
        <p class="text-sm text-gray-400 py-3">Belum ada data.</p>
    @endforelse
</div>
