<x-layout title="Halo, {{ auth()->user()->name }}! 👋" subtitle="Pakaian bersih, hari yang lebih ringan.">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat label="Pesanan aktif" :value="$aktif" note="Sedang diproses" />
        <x-stat label="Selesai bulan ini" :value="$selesai" note="Pesanan selesai" />
        <x-stat label="Poin reward" :value="$poin" note="Bisa ditukar" />
        <x-stat label="Total transaksi" :value="'Rp ' . number_format($total, 0, ',', '.')" note="Riwayat laundry" />
    </div>
    <x-recent :pesanans="$terbaru" title="Aktivitas terbaru" />
</x-layout>
