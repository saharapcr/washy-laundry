<x-layout title="Profil saya" subtitle="Kelola informasi akun dan alamat penjemputan.">
    <form method="POST" action="{{ route('profil.update') }}" class="bg-white rounded-2xl p-5 shadow-sm space-y-3 text-sm max-w-xl">
        @csrf
        @method('PUT')
        <label class="block">Nama lengkap
            <input name="name" value="{{ old('name', auth()->user()->name) }}" class="mt-1 w-full border rounded-xl px-3 py-2" required>
        </label>
        <label class="block">Email
            <input value="{{ auth()->user()->email }}" class="mt-1 w-full border rounded-xl px-3 py-2 bg-gray-50" disabled>
        </label>
        <label class="block">Telepon
            <input name="no_telepon" value="{{ old('no_telepon', auth()->user()->no_telepon) }}" class="mt-1 w-full border rounded-xl px-3 py-2">
        </label>
        <label class="block">Alamat
            <textarea name="alamat" class="mt-1 w-full border rounded-xl px-3 py-2">{{ old('alamat', auth()->user()->alamat) }}</textarea>
        </label>
        <button class="bg-brand text-white rounded-xl px-5 py-2 font-semibold">Simpan</button>
    </form>
    <x-recent :pesanans="$terbaru" title="Aktivitas terbaru" />
</x-layout>
