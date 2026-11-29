@props(['status'])
@php
    $warna = match ($status) {
        'Selesai', 'Berhasil' => 'bg-green-50 text-green-700',
        'Sedang dicuci' => 'bg-mint text-brand',
        'Siap diambil' => 'bg-amber-100 text-amber-700',
        'Menunggu' => 'bg-yellow-100 text-yellow-700',
        default => 'bg-gray-100 text-gray-600',
    };
@endphp
<span class="px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap {{ $warna }}">{{ $status }}</span>
