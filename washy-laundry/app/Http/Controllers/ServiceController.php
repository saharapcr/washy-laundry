<?php

namespace App\Http\Controllers;

use App\Models\LaundryOrder;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return view('admin.layanan', [
            'layanans' => Service::all(),
            'terbaru' => LaundryOrder::with('user', 'detail.layanan')->latest()->take(4)->get(),
        ]);
    }

    public function store(Request $request)
    {
        Service::create($request->validate([
            'nama_layanan' => 'required|string|max:100',
            'harga_perkg' => 'required|integer|min:0',
            'durasi_hari' => 'required|integer|min:1',
        ]));

        return back()->with('ok', 'Layanan ditambahkan.');
    }

    public function update(Request $request, Service $layanan)
    {
        $layanan->update($request->validate([
            'nama_layanan' => 'required|string|max:100',
            'harga_perkg' => 'required|integer|min:0',
            'status_layanan' => 'required|boolean',
        ]));

        return back()->with('ok', 'Layanan diperbarui.');
    }
}
