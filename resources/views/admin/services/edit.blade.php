@extends('layouts.admin')
@section('title', 'Edit Service')

@section('admin_content')
<div class="max-w-4xl mx-auto">
    <div class="bg-slate-900 rounded-[3rem] p-10 text-white mb-10 relative overflow-hidden shadow-xl" data-aos="fade-down">
        <div class="relative z-10">
            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-400 mb-4 block">Update Service</span>
            <h2 class="text-3xl font-bold mb-2">Edit Detail Layanan</h2>
            <p class="text-slate-400 text-sm font-medium">Sesuaikan kembali informasi layanan Anda agar tetap relevan.</p>
        </div>
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-blue-600/20 rounded-full blur-3xl"></div>
    </div>

    <div class="bg-white rounded-[3rem] p-10 md:p-14 shadow-sm border border-slate-100" data-aos="fade-up">
        <form action="{{ route('admin.services.update', $service->id) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 ml-1">Nama Layanan</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" 
                    class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-2 border-transparent focus:border-blue-500 focus:bg-white transition-all outline-none font-bold text-slate-700" required>
            </div>

            <div>
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 ml-1">Deskripsi Layanan</label>
                <textarea name="description" rows="5" 
                    class="w-full px-6 py-4 bg-slate-50 rounded-[2rem] border-2 border-transparent focus:border-blue-500 focus:bg-white transition-all outline-none font-medium text-slate-700 leading-relaxed" required>{{ old('description', $service->description) }}</textarea>
            </div>

            <div class="flex flex-col md:flex-row gap-4 pt-4">
                <a href="{{ route('admin.services.index') }}" 
                    class="flex-1 py-5 bg-slate-100 text-slate-500 text-center rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-200 transition">
                    Kembali
                </a>
                <button type="submit" 
                    class="flex-[2] py-5 bg-blue-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                    Perbarui Layanan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection