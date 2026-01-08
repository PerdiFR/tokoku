<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProdukModel; // Pastikan ini sesuai nama model Anda

class LandingController extends Controller
{
    public function index()
    {
        // Ambil data dari database
        $data_produk = ProdukModel::latest()->paginate(8);

        // Debugging: Jika masih tidak muncul, hilangkan komentar dd() di bawah ini
        // dd($data_produk);

        // Kirim ke view dengan nama 'data_produk'
        return view('landing', compact('data_produk'));
    }
}
