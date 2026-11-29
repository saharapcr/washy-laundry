<x-layout title="Layanan laundry" subtitle="Atur jenis layanan dan harga per kilogram.">
    <div class="grid md:grid-cols-2 gap-4">
        @foreach ($layanans as $l)
            <form method="POST" action="{{ route('admin.layanan.update', $l) }}" class="bg-white rounded-2xl p-4 shadow-sm space-y-2 text-sm">
                @csrf
                @method('PUT')
                <input name="nama_layanan" value="{{ $l->nama_layanan }}" class="w-full border rounded-xl px-3 py-2 font-semibold">
                <div class="flex gap-2">
                    <input name="harga_perkg" type="number" value="{{ $l->harga_perkg }}" class="w-full border rounded-xl px-3 py-2">
                    <select name="status_layanan" class="border rounded-xl px-3 py-2">
                        <option value="1" @selected($l->status_layanan)>Aktif</option>
                        <option value="0" @selected(! $l->status_layanan)>Nonaktif</option>
                    </select>
                </div>
                <button class="bg-brand text-white rounded-xl px-4 py-1.5">Simpan</button>
            </form>
        @endforeach
    </div>

    <h2 class="font-bold text-slate-800 mt-6 mb-2">Tambah layanan</h2>
    <form method="POST" action="{{ route('admin.layanan.simpan') }}" class="bg-white rounded-2xl p-4 shadow-sm flex flex-wrap gap-3 text-sm">
        @csrf
        <input name="nama_layanan" placeholder="Nama layanan" class="border rounded-xl px-3 py-2" required>
        <input name="harga_perkg" type="number" placeholder="Harga per kg" class="border rounded-xl px-3 py-2" required>
        <input name="durasi_hari" type="number" placeholder="Durasi (hari)" value="2" class="border rounded-xl px-3 py-2" required>
        <button class="bg-brand text-white rounded-xl px-5 py-2 font-semibold">Tambah</button>
    </form>
    <x-recent :pesanans="$terbaru" :admin="true" />
</x-layout>
