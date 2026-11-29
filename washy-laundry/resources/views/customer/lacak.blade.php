<x-layout title="Lacak pesananmu" subtitle="Pantau proses laundry secara real-time.">
    @if ($pesanan)
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat label="ID pesanan" :value="'#' . $pesanan->kode" :note="$pesanan->detail?->layanan?->nama_layanan" />
            <x-stat label="Status saat ini" :value="$pesanan->status_pesanan" :note="'Update terakhir ' . $pesanan->updated_at->format('H.i')" />
            <x-stat label="Estimasi selesai"
                    :value="$pesanan->estimasi_selesai ? $pesanan->estimasi_selesai->format('H.i') . ' WIB' : '-'"
                    :note="$pesanan->estimasi_selesai?->format('d M Y')" />
            <x-stat label="Kurir" :value="$pesanan->kurir ?? '-'" note="Dalam perjalanan" />
        </div>

        <h2 class="font-bold text-slate-800 mt-6 mb-2">Progres pesanan</h2>
        @php $posisi = array_search($pesanan->status_pesanan, $tahap); @endphp
        <div class="bg-white rounded-2xl p-5 shadow-sm flex justify-between">
            @foreach ($tahap as $i => $t)
                <div class="text-center flex-1">
                    <div class="mx-auto w-8 h-8 rounded-full flex items-center justify-center text-white text-sm
                        {{ $i <= $posisi ? 'bg-brand' : 'bg-gray-200' }}">{{ $i + 1 }}</div>
                    <p class="text-xs mt-1 {{ $i <= $posisi ? 'text-brand font-semibold' : 'text-gray-400' }}">{{ $t }}</p>
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-400">Belum ada pesanan. <a href="{{ route('pesanan.buat') }}" class="text-brand underline">Buat pesanan</a></p>
    @endif
    <x-recent :pesanans="$terbaru" title="Aktivitas terbaru" />
</x-layout>
