<x-layout title="Manajemen pesanan" subtitle="Kelola pesanan masuk dan proses laundry.">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat label="Pesanan masuk" :value="$masuk" note="Perlu diproses" />
        <x-stat label="Diproses" :value="$diproses" note="Sedang berjalan" />
        <x-stat label="Siap diambil" :value="$siap" note="Menunggu pelanggan" />
        <x-stat label="Selesai" :value="$selesai" note="Total selesai" />
    </div>
    <h2 class="font-bold text-slate-800 mt-6 mb-2">Semua pesanan</h2>
    <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-400 text-xs">
                <tr><th class="p-3">Kode</th><th>Pelanggan</th><th>Layanan</th><th>Total</th><th>Tanggal</th><th>Status</th><th></th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($pesanans as $p)
                    <tr>
                        <td class="p-3 font-semibold">#{{ $p->kode }}</td>
                        <td>{{ $p->user->name }}</td>
                        <td>{{ $p->detail?->layanan?->nama_layanan }}</td>
                        <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $p->tanggal_pesanan->format('d M Y') }}</td>
                        <td><x-badge :status="$p->status_pesanan" /></td>
                        <td><a href="{{ route('admin.pesanan.detail', $p) }}" class="text-brand underline">Detail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
