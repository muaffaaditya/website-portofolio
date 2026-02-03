@extends('layouts.admin')
@section('title', 'Add New Project')

@section('admin_content')
<div class="max-w-4xl mx-auto">
    <div class="bg-slate-900 rounded-[3rem] p-10 text-white mb-10 relative overflow-hidden">
        <h2 class="text-3xl font-bold relative z-10">Tambah Proyek Baru</h2>
        <p class="text-slate-400 relative z-10">Unggah hasil karya terbaik Anda ke galeri portofolio.</p>
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-600/20 rounded-full blur-3xl"></div>
    </div>

    <div class="bg-white rounded-[3rem] p-10 shadow-sm border border-slate-100">
        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Judul Proyek</label>
                <input type="text" name="title" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 outline-none font-bold" required>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Tags (Pisahkan dengan koma)</label>
                <input type="text" name="tags" placeholder="Contoh: Laravel, MySQL, Tailwind" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 outline-none font-bold">
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Deskripsi Proyek</label>
                <textarea name="description" rows="4" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 outline-none font-medium"></textarea>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Upload Gambar (Bisa pilih banyak)</label>
                <input type="file" name="images[]" multiple class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 outline-none font-bold">
            </div>

            <button type="submit" class="w-full py-5 bg-blue-600 text-white rounded-2xl font-black uppercase tracking-widest hover:bg-blue-700 transition shadow-lg shadow-blue-200">Simpan Proyek</button>
        </form>
    </div>
</div>
@endsection