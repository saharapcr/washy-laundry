<x-layout title="Riwayat pesanan" subtitle="Semua transaksi laundry kamu tersimpan di sini.">
    <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-400 text-xs">
                <tr><th class="p-3">Kode</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Tanggal</th><th>Status</th></tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($pesanans as $p)
                    <tr>
                        <td class="p-3 font-semibold">#{{ $p->kode }}</td>
                        <td>{{ $p->detail?->layanan?->nama_layanan }}</td>
                        <td>{{ $p->detail?->berat_kg }} kg</td>
                        <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $p->tanggal_pesanan->format('d M Y') }}</td>
                        <td><x-badge :status="$p->status_pesanan" /></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-gray-400">Belum ada riwayat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>
