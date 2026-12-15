<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $produkBaru = Produk::where('created_at', '>=', now()->subDays(7))->count();
        $totalKategori = Produk::distinct()->count('kategori');
        $rataHarga = (int) round((float) Produk::avg('harga'));

        $perKategori = Produk::select('kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get();

        $produkTerbaru = Produk::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'produkBaru',
            'totalKategori',
            'rataHarga',
            'perKategori',
            'produkTerbaru'
        ));
    }
}
