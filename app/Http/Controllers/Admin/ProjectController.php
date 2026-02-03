<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ProjectController extends Controller
{
    /**
     * Menampilkan daftar semua proyek.
     */
    public function index() 
    {
        $projects = DB::table('projects')->get();
        
        // Ambil satu gambar utama untuk thumbnail di list admin
        foreach($projects as $p) {
            $p->image = DB::table('project_images')->where('project_id', $p->id)->first();
        }
        
        return view('admin.projects.index', compact('projects'));
    }

    /**
     * Menampilkan form untuk menambah proyek baru.
     */
    public function create() 
    {
        return view('admin.projects.create');
    }

    /**
     * Menyimpan proyek baru ke database.
     */
    public function store(Request $request) 
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $projectId = DB::table('projects')->insertGetId([
            'title' => $request->title,
            'description' => $request->description,
            'tags' => $request->tags,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Logika upload banyak gambar sekaligus ke folder public/galeri/
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('galeri'), $fileName);
                
                DB::table('project_images')->insert([
                    'project_id' => $projectId,
                    'image_path' => $fileName
                ]);
            }
        }

        return redirect()->route('admin.projects.index')->with('success', 'Proyek berhasil ditambahkan!');
    }

    /**
     * Menampilkan halaman edit proyek.
     */
    public function edit($id)
    {
        $project = DB::table('projects')->where('id', $id)->first();
        if (!$project) return abort(404);

        $images = DB::table('project_images')->where('project_id', $id)->get();

        return view('admin.projects.edit', compact('project', 'images'));
    }

    /**
     * Memperbarui data proyek di database.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // 1. Update data teks utama
        DB::table('projects')->where('id', $id)->update([
            'title' => $request->title,
            'description' => $request->description,
            'tags' => $request->tags,
            'updated_at' => now(),
        ]);

        // 2. Logika Tambah Foto Baru tanpa menghapus yang lama
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('galeri'), $fileName);
                
                DB::table('project_images')->insert([
                    'project_id' => $id,
                    'image_path' => $fileName
                ]);
            }
        }

        return redirect()->route('admin.projects.index')->with('success', 'Proyek berhasil diperbarui!');
    }

    /**
     * Menghapus proyek dan semua file gambar terkait.
     */
    public function destroy($id) 
    {
        // Ambil data gambar untuk menghapus file fisik di storage
        $images = DB::table('project_images')->where('project_id', $id)->get();
        foreach($images as $img) {
            $path = public_path('galeri/' . $img->image_path);
            if(File::exists($path)) {
                File::delete($path);
            }
        }

        // Hapus data dari database (otomatis menghapus project_images jika pakai cascade di SQL)
        DB::table('projects')->where('id', $id)->delete();
        
        return redirect()->back()->with('success', 'Proyek berhasil dihapus!');
    }
}