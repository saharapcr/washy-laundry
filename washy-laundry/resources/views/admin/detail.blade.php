<x-layout title="Detail pesanan #{{ $pesanan->kode }}" subtitle="Periksa informasi dan perbarui status pesanan.">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat label="Pelanggan" :value="$pesanan->user->name" :note="$pesanan->user->no_telepon" />
        <x-stat label="Layanan" :value="$pesanan->detail?->layanan?->nama_layanan ?? '-'" :note="$pesanan->detail?->berat_kg . ' kg'" />
        <x-stat label="Total biaya" :value="'Rp ' . number_format($pesanan->total_harga, 0, ',', '.')"
                :note="$pesanan->pembayaran?->status_pembayaran === 'Berhasil' ? 'Sudah dibayar' : 'Belum dibayar'" />
        <x-stat label="Status" :value="$pesanan->status_pesanan" note="Perbarui status" />
    </div>

    <form method="POST" action="{{ route('admin.pesanan.status', $pesanan) }}"
          class="bg-white rounded-2xl p-5 shadow-sm mt-4 flex flex-wrap gap-3 items-end text-sm">
        @csrf
        @method('PUT')
        <label>Status pesanan
            <select name="status_pesanan" class="block border rounded-xl px-3 py-2">
                @foreach ($status as $s)
                    <option @selected($pesanan->status_pesanan === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </label>
        <label>Kurir
            <input name="kurir" value="{{ $pesanan->kurir }}" class="block border rounded-xl px-3 py-2">
        </label>
        <button class="bg-brand text-white rounded-xl px-5 py-2 font-semibold">Simpan</button>
    </form>

    <div class="bg-white rounded-2xl p-5 shadow-sm mt-4 text-sm space-y-1">
        <p><b>Alamat jemput:</b> {{ $pesanan->alamat_jemput }}</p>
        <p><b>Jadwal jemput:</b> {{ $pesanan->jadwal_jemput?->format('d M Y H:i') ?? '-' }}</p>
        <p><b>Catatan:</b> {{ $pesanan->catatan ?: '-' }}</p>
    </div>
    <x-recent :pesanans="$terbaru" :admin="true" />
</x-layout>
