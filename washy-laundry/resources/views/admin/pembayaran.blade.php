<x-layout title="Pembayaran" subtitle="Pantau transaksi dan status pembayaran pelanggan.">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat label="Pembayaran hari ini" :value="'Rp ' . number_format($hariIni, 0, ',', '.')" note="Total masuk" />
        <x-stat label="Menunggu" :value="$menunggu . ' transaksi'" note="Perlu dicek" />
        <x-stat label="Berhasil" :value="$berhasil . ' transaksi'" note="Terverifikasi" />
        <x-stat label="Refund" :value="$refund . ' transaksi'" note="Tidak ada" />
    </div>
    <h2 class="font-bold text-slate-800 mt-6 mb-2">Data terbaru</h2>
    <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-400 text-xs">
                <tr><th class="p-3">Kode</th><th>Pelanggan</th><th>Jumlah</th><th>Metode</th><th>Status</th><th></th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($pembayarans as $b)
                    <tr>
                        <td class="p-3 font-semibold">#{{ $b->pesanan->kode }}</td>
                        <td>{{ $b->pesanan->user->name }}</td>
                        <td>Rp {{ number_format($b->jumlah_bayar, 0, ',', '.') }}</td>
                        <td>{{ $b->metode_pembayaran }}</td>
                        <td><x-badge :status="$b->status_pembayaran" /></td>
                        <td>
                            @if ($b->status_pembayaran === 'Menunggu')
                                <form method="POST" action="{{ route('admin.pembayaran.konfirmasi', $b) }}">
                                    @csrf
                                    @method('PUT')
                                    <button class="text-brand underline">Konfirmasi</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
