<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class HomeController extends Controller
{
    private function dataProfil()
    {
        return [
            'nama' => 'Dzaky Rizky Ramadhan',
            'nim' => '251011700263',
            'prodi' => 'Sistem Informasi',
            'deskripsi' => 'Mahasiswa Sistem Informasi yang berminat dan antusias di bidang teknologi, Artificial Intelligence, Web Application, dan Video Content Social Media.',
            'minat' => [
                'Teknologi',
                'Artificial Intelligence',
                'Web Application',
                'Video Content Social Media'
            ],
            'email' => 'dzakyr1610@gmail.com',
            'instagram' => 'kyyno.sec',
            'tiktok' => 'kyy.journey',
        ];
    }

    // ================= HOME =================
    public function index()
    {
        $profil = $this->dataProfil();

        $produks = Produk::latest()->take(6)->get();
        $totalProduk = Produk::count();

        return view('home.index', compact(
            'profil',
            'produks',
            'totalProduk'
        ));
    }

    // ================= ABOUT =================
    public function about()
    {
        $profil = $this->dataProfil();

        return view('home.about', compact('profil'));
    }

    // ================= CONTACT =================
    public function contact()
    {
        $profil = $this->dataProfil();

        return view('home.contact', compact('profil'));
    }

    // ================= PROJECTS / DATA PRODUK =================
    public function projects()
    {
        $profil = $this->dataProfil();

        $produks = Produk::latest()->get();
        $totalProduk = Produk::count();

        return view('home.project', compact(
            'profil',
            'produks',
            'totalProduk'
        ));
    }
}
