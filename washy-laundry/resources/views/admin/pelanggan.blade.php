<x-layout title="Data pelanggan" subtitle="Kelola informasi pelanggan Washy Laundry.">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <x-stat label="Total pelanggan" :value="$total" note="Terdaftar" />
        <x-stat label="Pelanggan aktif" :value="$aktif" note="Bulan ini" />
        <x-stat label="Pelanggan baru" :value="$baru" note="Bulan ini" />
        <x-stat label="Rata-rata order" :value="$rata" note="Per pelanggan" />
    </div>
    <h2 class="font-bold text-slate-800 mt-6 mb-2">Daftar pelanggan</h2>
    <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-400 text-xs">
                <tr><th class="p-3">Nama</th><th>Email</th><th>Telepon</th><th>Alamat</th><th>Jml pesanan</th></tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($users as $u)
                    <tr>
                        <td class="p-3 font-semibold">{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>{{ $u->no_telepon }}</td>
                        <td>{{ $u->alamat }}</td>
                        <td>{{ $u->pesanans_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
