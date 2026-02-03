<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class IdentityController extends Controller
{
    /**
     * Menampilkan halaman pengaturan identitas di Dashboard Admin.
     */
    public function index()
    {
        // Mengambil data identitas pertama (ID: 1) untuk ditampilkan di form
        $identity = DB::table('identities')->first();
        return view('admin.identity.index', compact('identity'));
    }

    /**
     * Memperbarui data identitas dan mengelola upload file resume.
     */
    public function update(Request $request)
    {
        // 1. Validasi Input: Memastikan data sesuai standar keamanan
        $request->validate([
            'badge'           => 'required|string|max:255',
            'title'           => 'required|string|max:255',
            'name'            => 'required|string|max:255',
            'description'     => 'required|string',
            'resume_filename' => 'nullable|mimes:pdf|max:2048', // Maksimal 2MB
        ]);

        // 2. Siapkan Data Dasar untuk Database
        $data = [
            'badge'       => $request->badge,
            'title'       => $request->title,
            'name'        => $request->name,
            'description' => $request->description,
            'updated_at'  => now(),
        ];

        // 3. Logika Upload File Resume (PDF)
        if ($request->hasFile('resume_filename')) {
            $identity = DB::table('identities')->first();
            
            // Hapus file fisik lama jika ada untuk menghemat ruang server
            if ($identity && $identity->resume_filename) {
                $oldPath = public_path('resume/' . $identity->resume_filename);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            // Sanitasi Nama File: Menghapus tanda petik (') dan mengganti spasi dengan (-)
            // Hal ini untuk mencegah error 404 "Not Found" saat file diunduh
            $file = $request->file('resume_filename');
            $cleanName = str_replace(["'", " "], ["", "-"], $request->name);
            $fileName = time() . '-' . strtoupper($cleanName) . '.pdf';
            
            // Pindahkan file ke folder public/resume
            $file->move(public_path('resume'), $fileName);
            
            // Masukkan nama file baru ke array data
            $data['resume_filename'] = $fileName;
        }

        // 4. Eksekusi ke Database (Update jika ID 1 ada, Insert jika masih kosong)
        // Menjamin fungsionalitas sistem informasi tetap berjalan tanpa error
        DB::table('identities')->updateOrInsert(
            ['id' => 1], 
            $data
        );

        // Kembali dengan pesan sukses yang akan memicu SweetAlert2 di View
        return redirect()->back()->with('success', 'Identitas dan Resume berhasil diperbarui!');
    }
}