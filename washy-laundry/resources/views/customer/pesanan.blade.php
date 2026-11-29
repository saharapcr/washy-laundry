<x-layout title="Buat pesanan baru" subtitle="Isi detail pakaian yang ingin kamu laundry.">
    <form method="POST" action="{{ route('pesanan.simpan') }}" class="grid lg:grid-cols-3 gap-4">
        @csrf
        <div class="lg:col-span-2 bg-white rounded-2xl p-5 shadow-sm space-y-3 text-sm">
            <label class="block">Jenis layanan
                <select name="layanan_id" id="layanan" class="mt-1 w-full border rounded-xl px-3 py-2">
                    @foreach ($layanans as $l)
                        <option value="{{ $l->id }}" data-harga="{{ $l->harga_perkg }}">
                            {{ $l->nama_layanan }} - Rp {{ number_format($l->harga_perkg, 0, ',', '.') }}/kg
                        </option>
                    @endforeach
                </select>
            </label>
            <label class="block">Berat pakaian (kg)
                <input type="number" step="0.1" min="0.5" name="berat_kg" id="berat" value="{{ old('berat_kg') }}"
                       class="mt-1 w-full border rounded-xl px-3 py-2" required>
            </label>
            <label class="block">Catatan
                <textarea name="catatan" class="mt-1 w-full border rounded-xl px-3 py-2">{{ old('catatan') }}</textarea>
            </label>
            <label class="block">Jadwal penjemputan
                <input type="datetime-local" name="jadwal_jemput" value="{{ old('jadwal_jemput') }}"
                       class="mt-1 w-full border rounded-xl px-3 py-2" required>
            </label>
            <label class="block">Alamat penjemputan
                <textarea name="alamat_jemput" class="mt-1 w-full border rounded-xl px-3 py-2" required>{{ old('alamat_jemput', auth()->user()->alamat) }}</textarea>
            </label>
        </div>
        <div class="space-y-3">
            <div class="bg-white rounded-2xl p-5 shadow-sm">
                <p class="text-xs text-gray-400">Estimasi total</p>
                <p id="total" class="text-3xl font-bold text-slate-800 mt-1">Rp 0</p>
            </div>
            <button class="w-full bg-brand text-white rounded-xl py-3 font-semibold">Buat Pesanan</button>
        </div>
    </form>

    <script>
        const layanan = document.getElementById('layanan');
        const berat = document.getElementById('berat');
        const total = document.getElementById('total');

        function hitung() {
            const harga = layanan.selectedOptions[0]?.dataset.harga ?? 0;
            total.textContent = 'Rp ' + Math.round(harga * (berat.value || 0)).toLocaleString('id-ID');
        }

        layanan.addEventListener('change', hitung);
        berat.addEventListener('input', hitung);
        hitung();
    </script>
</x-layout>
