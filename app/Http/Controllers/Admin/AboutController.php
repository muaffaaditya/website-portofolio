<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class AboutController extends Controller
{
    /**
     * Menampilkan halaman index manajemen About Me.
     */
    public function index()
    {
        $about = DB::table('abouts')->first();
        return view('admin.about.index', compact('about'));
    }

    /**
     * Memperbarui data "Tentang Saya" dan mengelola upload foto ke public/about/.
     */
    public function update(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'title'            => 'required|string|max:255',
            'subtitle'         => 'required|string|max:255',
            'description'      => 'required|string',
            'experience_years' => 'required|string',
            'projects_count'   => 'required|string',
            'awards_count'     => 'required|string',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
        ]);

        // 2. Siapkan data untuk database
        $data = [
            'title'            => $request->title,
            'subtitle'         => $request->subtitle,
            'description'      => $request->description,
            'experience_years' => $request->experience_years,
            'projects_count'   => $request->projects_count,
            'awards_count'     => $request->awards_count,
            'updated_at'       => now(),
        ];

        // 3. Logika Upload Foto ke public/about/
        if ($request->hasFile('image')) {
            $about = DB::table('abouts')->first();
            
            // Hapus foto lama jika ada di folder public/about/ agar tidak menumpuk
            if ($about && $about->image_path) {
                $oldPath = public_path('about/' . $about->image_path);
                if (File::exists($oldPath)) { 
                    File::delete($oldPath); 
                }
            }

            // Proses upload file baru
            $file = $request->file('image');
            $fileName = 'about-' . time() . '.' . $file->getClientOriginalExtension();
            
            // Pindahkan ke folder public/about/ sesuai instruksi Anda
            $file->move(public_path('about'), $fileName);
            
            $data['image_path'] = $fileName;
        }

        // 4. Update data berdasarkan ID 1, atau buat baru jika tabel kosong
        DB::table('abouts')->updateOrInsert(['id' => 1], $data);

        return redirect()->back()->with('success', 'Data "Tentang Saya" berhasil diperbarui!');
    }
}