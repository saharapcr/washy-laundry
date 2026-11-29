<x-layout title="Hitung biaya laundry" subtitle="Perkiraan harga sebelum membuat pesanan.">
    <form method="GET" class="bg-white rounded-2xl p-4 shadow-sm mb-4 flex flex-wrap gap-3 items-end">
        <div>
            <label class="text-xs text-gray-400">Jenis layanan</label>
            <select name="layanan_id" class="block border rounded-xl px-3 py-2">
                @foreach ($layanans as $l)
                    <option value="{{ $l->id }}" @selected($layanan && $layanan->id == $l->id)>
                        {{ $l->nama_layanan }} (Rp {{ number_format($l->harga_perkg, 0, ',', '.') }}/kg)
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs text-gray-400">Berat pakaian (kg)</label>
            <input type="number" step="0.1" min="0" name="berat" value="{{ $berat ?: '' }}" class="block border rounded-xl px-3 py-2">
        </div>
        <button class="bg-brand text-white rounded-xl px-5 py-2 font-semibold">Hitung</button>
    </form>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat label="Layanan" :value="$layanan?->nama_layanan ?? '-'"
                :note="'Rp ' . number_format($layanan?->harga_perkg ?? 0, 0, ',', '.') . ' / kg'" />
        <x-stat label="Berat pakaian" :value="$berat . ' kg'" note="Masukkan berat" />
        <x-stat label="Estimasi biaya" :value="'Rp ' . number_format($estimasi, 0, ',', '.')" note="Sebelum pertimbangan" />
        <x-stat label="Waktu selesai" :value="($layanan?->durasi_hari ?? 0) . ' hari'" note="Estimasi layanan" />
    </div>

    <div class="mt-4">
        <a href="{{ route('pesanan.buat') }}" class="inline-block bg-brand text-white rounded-xl px-5 py-2 font-semibold text-sm">Buat pesanan</a>
    </div>
    <x-recent :pesanans="$terbaru" title="Aktivitas terbaru" />
</x-layout>
