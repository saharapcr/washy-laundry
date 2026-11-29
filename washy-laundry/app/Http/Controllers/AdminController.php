<?php

namespace App\Http\Controllers;

use App\Models\LaundryOrder;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private const STATUS = ['Diterima', 'Sedang dicuci', 'Siap diambil', 'Selesai'];

    private function terbaru()
    {
        return LaundryOrder::with('user', 'detail.layanan')->latest()->take(4)->get();
    }

    private function hitung(string $status): int
    {
        return LaundryOrder::where('status_pesanan', $status)->count();
    }

    public function dashboard()
    {
        return view('admin.dashboard', [
            'hariIni' => LaundryOrder::whereDate('tanggal_pesanan', today())->count(),
            'diproses' => $this->hitung('Sedang dicuci'),
            'selesai' => $this->hitung('Selesai'),
            'pelanggan' => User::where('role', 'pelanggan')->count(),
            'terbaru' => $this->terbaru(),
        ]);
    }

    public function pesanan()
    {
        return view('admin.pesanan', [
            'masuk' => $this->hitung('Diterima'),
            'diproses' => $this->hitung('Sedang dicuci'),
            'siap' => $this->hitung('Siap diambil'),
            'selesai' => $this->hitung('Selesai'),
            'pesanans' => LaundryOrder::with('user', 'detail.layanan')->latest()->get(),
        ]);
    }

    public function detail(LaundryOrder $pesanan)
    {
        $pesanan->load('user', 'detail.layanan', 'pembayaran');

        return view('admin.detail', [
            'pesanan' => $pesanan,
            'status' => self::STATUS,
            'terbaru' => $this->terbaru(),
        ]);
    }

    public function updateStatus(Request $request, LaundryOrder $pesanan)
    {
        $data = $request->validate([
            'status_pesanan' => 'required|in:' . implode(',', self::STATUS),
            'kurir' => 'nullable|string|max:100',
        ]);

        $pesanan->update($data);

        return back()->with('ok', 'Status pesanan diperbarui.');
    }

    public function pembayaran()
    {
        return view('admin.pembayaran', [
            'hariIni' => Payment::where('status_pembayaran', 'Berhasil')
                ->whereDate('tanggal_pembayaran', today())->sum('jumlah_bayar'),
            'menunggu' => Payment::where('status_pembayaran', 'Menunggu')->count(),
            'berhasil' => Payment::where('status_pembayaran', 'Berhasil')->count(),
            'refund' => Payment::where('status_pembayaran', 'Refund')->count(),
            'pembayarans' => Payment::with('pesanan.user')->latest()->get(),
        ]);
    }

    public function konfirmasi(Payment $pembayaran)
    {
        $pembayaran->update([
            'status_pembayaran' => 'Berhasil',
            'tanggal_pembayaran' => today(),
        ]);

        return back()->with('ok', 'Pembayaran dikonfirmasi.');
    }

    public function pelanggan()
    {
        $users = User::where('role', 'pelanggan')->withCount('pesanans')->get();

        return view('admin.pelanggan', [
            'users' => $users,
            'total' => $users->count(),
            'aktif' => User::where('role', 'pelanggan')
                ->whereHas('pesanans', fn ($q) => $q->whereMonth('tanggal_pesanan', now()->month))
                ->count(),
            'baru' => User::where('role', 'pelanggan')->whereMonth('created_at', now()->month)->count(),
            'rata' => $users->count() ? round($users->sum('pesanans_count') / $users->count(), 1) : 0,
            'terbaru' => $this->terbaru(),
        ]);
    }
}
