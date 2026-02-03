<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortfolioController extends Controller
{
    /**
     * Menampilkan halaman utama portofolio.
     * Mengambil data terpadu dari 5 tabel berbeda untuk mengisi seluruh section.
     */
    public function index()
    {
        // 1. Data Identitas Utama (Badge, Nama, Judul Hero, & Link Sosial)
        $identity = DB::table('identities')->first();

        // 2. Data Profil (Biografi, Foto Profil, & Statistik Counter)
        $about = DB::table('abouts')->first();

        // 3. Data Proyek (Daftar Karya Terbaru untuk Galeri Proyek)
        // Foto akan dipanggil di Blade menggunakan query per project id
        $projects = DB::table('projects')->latest()->get();

        // 4. Data Layanan (Quote Branding & List Layanan Inti)
        $serviceHeading = DB::table('service_headings')->first();
        $serviceList = DB::table('services')->get();

        // Mengirimkan semua data ke view 'portfolio' dalam satu fungsi compact
        return view('portfolio', compact(
            'identity', 
            'about', 
            'projects', 
            'serviceHeading', 
            'serviceList'
        ));
    }

    /**
     * Mengelola proses unduhan file resume secara aman.
     * Menghindari Error 404 dengan pengecekan fisik file di storage server.
     */
    public function downloadResume()
    {
        // Ambil data identitas untuk mendapatkan nama file resume yang tersimpan
        $identity = DB::table('identities')->first();

        // 1. Validasi: Pastikan data ada di DB dan kolom filename tidak kosong
        if ($identity && !empty($identity->resume_filename)) {
            
            // 2. Tentukan jalur lengkap file di folder public/resume/
            $filePath = public_path('resume/' . $identity->resume_filename);

            // 3. Cek keberadaan file fisik di server sebelum memberikan respons
            if (file_exists($filePath)) {
                // Berikan respons download otomatis dengan nama asli file
                return response()->download($filePath, $identity->resume_filename);
            }
        }

        // 4. Jika file tidak ditemukan secara fisik, hentikan proses dengan pesan yang jelas
        return abort(404, 'Maaf, file resume tidak ditemukan di server. Harap unggah kembali melalui Admin Panel.');
    }
}