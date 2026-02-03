@extends('layouts.admin')
@section('title', 'Edit Project')

@section('admin_content')
<div class="max-w-4xl mx-auto">
    <div class="bg-slate-900 rounded-[3rem] p-10 text-white mb-10 relative overflow-hidden shadow-xl">
        <h2 class="text-3xl font-bold relative z-10">Edit Proyek</h2>
        <p class="text-slate-400 relative z-10 font-medium">Perbarui detail proyek "{{ $project->title }}" Anda.</p>
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-600/20 rounded-full blur-3xl"></div>
    </div>

    <div class="bg-white rounded-[3rem] p-10 md:p-14 shadow-sm border border-slate-100">
        <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Judul Proyek</label>
                    <input type="text" name="title" value="{{ old('title', $project->title) }}" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 outline-none font-bold" required>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Tags (Gunakan Koma)</label>
                    <input type="text" name="tags" value="{{ old('tags', $project->tags) }}" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 outline-none font-bold">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Deskripsi</label>
                <textarea name="description" rows="4" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-blue-500 outline-none font-medium">{{ old('description', $project->description) }}</textarea>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4">Foto Galeri Saat Ini</label>
                <div class="grid grid-cols-3 md:grid-cols-5 gap-4">
                    @foreach($images as $img)
                    <div class="relative group h-20 rounded-xl overflow-hidden shadow-sm">
                        <img src="{{ asset('galeri/' . $img->image_path) }}" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 text-blue-600">+ Tambah Foto Baru</label>
                <input type="file" name="images[]" multiple class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-dashed border-2 border-slate-200 outline-none font-bold text-xs">
            </div>

            <div class="flex gap-4">
                <a href="{{ route('admin.projects.index') }}" class="flex-1 py-5 bg-slate-100 text-slate-500 text-center rounded-2xl font-black uppercase tracking-widest hover:bg-slate-200 transition">Batal</a>
                <button type="submit" class="flex-[2] py-5 bg-blue-600 text-white rounded-2xl font-black uppercase tracking-widest hover:bg-blue-700 transition shadow-lg shadow-blue-200">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection