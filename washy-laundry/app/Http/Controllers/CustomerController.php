<?php

namespace App\Http\Controllers;

use App\Models\LaundryOrder;
use App\Models\OrderDetail;
use App\Models\Payment;
use App\Models\Service;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /** Query pesanan milik pelanggan yang sedang login. */
    private function pesananSaya()
    {
        return LaundryOrder::with('detail.layanan')->where('user_id', auth()->id());
    }

    private function terbaru()
    {
        return $this->pesananSaya()->latest()->take(4)->get();
    }

    public function beranda()
    {
        $total = $this->pesananSaya()->sum('total_harga');

        return view('customer.beranda', [
            'aktif' => $this->pesananSaya()->where('status_pesanan', '!=', 'Selesai')->count(),
            'selesai' => $this->pesananSaya()->where('status_pesanan', 'Selesai')
                ->whereMonth('tanggal_pesanan', now()->month)->count(),
            'poin' => intdiv($total, 1000),
            'total' => $total,
            'terbaru' => $this->terbaru(),
        ]);
    }

    public function kalkulator(Request $request)
    {
        $layanans = Service::where('status_layanan', true)->get();
        $layanan = $layanans->firstWhere('id', $request->layanan_id) ?? $layanans->first();
        $berat = max(0, (float) $request->berat);

        return view('customer.kalkulator', [
            'layanans' => $layanans,
            'layanan' => $layanan,
            'berat' => $berat,
            'estimasi' => $layanan ? (int) round($layanan->harga_perkg * $berat) : 0,
            'terbaru' => $this->terbaru(),
        ]);
    }

    public function buat()
    {
        return view('customer.pesanan', [
            'layanans' => Service::where('status_layanan', true)->get(),
        ]);
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'layanan_id' => 'required|exists:services,id',
            'berat_kg' => 'required|numeric|min:0.5',
            'jadwal_jemput' => 'required|date',
            'alamat_jemput' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $layanan = Service::findOrFail($data['layanan_id']);
        $total = (int) round($layanan->harga_perkg * $data['berat_kg']);

        $order = LaundryOrder::create([
            'user_id' => auth()->id(),
            'kode' => $this->buatKode(),
            'total_harga' => $total,
            'tanggal_pesanan' => now(),
            'estimasi_selesai' => now()->addDays($layanan->durasi_hari),
            'status_pesanan' => 'Diterima',
            'jadwal_jemput' => $data['jadwal_jemput'],
            'alamat_jemput' => $data['alamat_jemput'],
            'catatan' => $data['catatan'] ?? null,
        ]);

        OrderDetail::create([
            'laundry_order_id' => $order->id,
            'service_id' => $layanan->id,
            'berat_kg' => $data['berat_kg'],
            'harga_perkg' => $layanan->harga_perkg,
            'subtotal' => $total,
        ]);

        Payment::create([
            'laundry_order_id' => $order->id,
            'jumlah_bayar' => $total,
        ]);

        return redirect()->route('lacak', ['id' => $order->id])
            ->with('ok', 'Pesanan berhasil dibuat!');
    }

    public function lacak(Request $request)
    {
        $pesanan = $request->id
            ? $this->pesananSaya()->find($request->id)
            : ($this->pesananSaya()->where('status_pesanan', '!=', 'Selesai')->latest()->first()
                ?? $this->pesananSaya()->latest()->first());

        return view('customer.lacak', [
            'pesanan' => $pesanan,
            'tahap' => ['Diterima', 'Sedang dicuci', 'Siap diambil', 'Selesai'],
            'terbaru' => $this->terbaru(),
        ]);
    }

    public function riwayat()
    {
        return view('customer.riwayat', [
            'pesanans' => $this->pesananSaya()->latest()->get(),
        ]);
    }

    public function profil()
    {
        return view('customer.profil', ['terbaru' => $this->terbaru()]);
    }

    public function updateProfil(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
        ]);

        auth()->user()->update($data);

        return back()->with('ok', 'Profil berhasil diperbarui.');
    }

    /** Kode berurutan: WSH-0249, WSH-0250, dst (data contoh berhenti di WSH-0248). */
    private function buatKode(): string
    {
        $nomor = (LaundryOrder::max('id') ?? 0) + 245;

        return 'WSH-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);
    }
}
