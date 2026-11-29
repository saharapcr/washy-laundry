<x-layout title="Dashboard" subtitle="Ringkasan aktivitas Washy Laundry hari ini.">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat label="Pesanan hari ini" :value="$hariIni" note="Pesanan masuk" />
        <x-stat label="Sedang diproses" :value="$diproses" note="Dalam pengerjaan" />
        <x-stat label="Selesai" :value="$selesai" note="Total selesai" />
        <x-stat label="Pelanggan" :value="$pelanggan" note="Terdaftar" />
    </div>
    <x-recent :pesanans="$terbaru" :admin="true" />
</x-layout>
