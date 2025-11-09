<?php

namespace App\Http\Controllers;

use App\Models\Berita; // <-- JANGAN LUPA TAMBAHKAN INI
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    /**
     * Tampilkan halaman homepage (daftar berita).
     */
    public function index()
    {
        // 1. Ambil semua berita yang statusnya 'published'
        // 2. Urutkan dari yang paling baru
        // 3. Buat paginasi (10 berita per halaman)
        $beritas = Berita::where('status', 'published')
                         ->latest()
                         ->paginate(10);
        
        // 4. Kirim data 'beritas' ke file view 'home.blade.php'
        return view('home', ['beritas' => $beritas]);
    }

    /**
     * Tampilkan halaman detail satu berita.
     */
    public function show($slug) // <-- $slug ini didapat dari Rute
    {
        // 1. Cari satu berita berdasarkan 'slug'
        // 2. Pastikan statusnya 'published'
        // 3. Jika tidak ketemu, otomatis error 404
        $berita = Berita::where('slug', $slug)
                        ->where('status', 'published')
                        ->firstOrFail();
        
        // 4. Kirim data 'berita' itu ke file view 'show.blade.php'
        return view('show', ['berita' => $berita]);
    }
}