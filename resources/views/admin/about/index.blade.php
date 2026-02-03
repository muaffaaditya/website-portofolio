@extends('layouts.admin')

@section('title', 'Manage About Me')

@section('admin_content')
    <div class="bg-slate-900 rounded-[3rem] p-10 md:p-12 text-white relative overflow-hidden mb-10 shadow-2xl shadow-blue-100" data-aos="fade-down">
        <div class="relative z-10">
            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-400 mb-4 block">Professional Biography</span>
            <h2 class="text-3xl md:text-4xl font-bold mb-4 tracking-tight">Kelola Profil Profesional</h2>
            <p class="text-slate-400 max-w-md text-sm md:text-base font-medium leading-relaxed">
                Ceritakan perjalanan akademik dan profesional Anda sebagai mahasiswa UNUSA melalui fitur ini.
            </p>
        </div>
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-blue-600/20 rounded-full blur-3xl"></div>
    </div>

    <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden" data-aos="fade-up">
        <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-14">
            @csrf
            @method('PUT')

            <div class="space-y-10">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                    <div class="md:col-span-1 space-y-4">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Foto Profil Utama</label>
                        </div>
                        <div class="relative group">
                            <div class="w-full h-80 bg-slate-100 rounded-[2.5rem] overflow-hidden border-2 border-slate-200">
                                @if($about && $about->image_path)
                                    <img src="{{ asset('about/' . $about->image_path) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="flex items-center justify-center h-full text-slate-400 font-bold text-xs uppercase italic">No Image</div>
                                @endif
                            </div>
                            <input type="file" name="image" class="mt-4 text-xs font-bold text-slate-500 file:bg-blue-600 file:text-white file:border-none file:px-4 file:py-2 file:rounded-lg cursor-pointer transition-all hover:opacity-80">
                            <p class="text-[9px] text-slate-400 mt-2 italic">*Upload foto terbaik Anda (Max 2MB)</p>
                        </div>
                    </div>

                    <div class="md:col-span-2 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 ml-1">Judul Utama</label>
                                <input type="text" name="title" value="{{ old('title', $about->title ?? '') }}" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-2 border-transparent focus:border-blue-500 focus:bg-white transition-all outline-none font-bold text-slate-700 shadow-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 ml-1">Sub Judul (Italic Blue)</label>
                                <input type="text" name="subtitle" value="{{ old('subtitle', $about->subtitle ?? '') }}" class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-2 border-transparent focus:border-blue-500 focus:bg-white transition-all outline-none font-bold text-slate-700 shadow-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 ml-1">Biografi Profesional</label>
                            <textarea name="description" rows="8" class="w-full px-6 py-4 bg-slate-50 rounded-[2rem] border-2 border-transparent focus:border-blue-500 focus:bg-white transition-all outline-none font-semibold text-slate-700 shadow-sm leading-relaxed">{{ old('description', $about->description ?? '') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="h-px bg-slate-100 w-full"></div>

                <div>
                    <div class="flex items-center gap-2 mb-6">
                        <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Statistik Konten (Counters)</label>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2 ml-4 italic">Tahun Pengalaman</label>
                            <input type="text" name="experience_years" value="{{ old('experience_years', $about->experience_years ?? '') }}" class="w-full px-8 py-4 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-blue-600 font-black text-blue-600 text-center text-xl transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2 ml-4 italic">Total Proyek</label>
                            <input type="text" name="projects_count" value="{{ old('projects_count', $about->projects_count ?? '') }}" class="w-full px-8 py-4 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-blue-600 font-black text-blue-600 text-center text-xl transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase tracking-widest text-slate-500 mb-2 ml-4 italic">Penghargaan</label>
                            <input type="text" name="awards_count" value="{{ old('awards_count', $about->awards_count ?? '') }}" class="w-full px-8 py-4 bg-slate-50 rounded-2xl border-none focus:ring-2 focus:ring-blue-600 font-black text-blue-600 text-center text-xl transition-all">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-6">
                    <button type="submit" class="w-full md:w-auto px-16 py-5 bg-slate-900 text-white rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] shadow-2xl hover:bg-blue-600 transition-all duration-500 flex items-center justify-center gap-4 active:scale-95">
                        <span>Perbarui Profil</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '<span class="text-xl font-black uppercase">Success</span>',
                html: '<p class="text-sm font-medium text-slate-500">{{ session("success") }}</p>',
                showConfirmButton: false,
                timer: 2500,
                borderRadius: '3rem',
                background: '#ffffff',
                customClass: {
                    popup: 'shadow-2xl border border-slate-100'
                }
            });
        @endif
    </script>
@endsection