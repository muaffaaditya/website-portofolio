@extends('layouts.admin')

@section('title', 'Manage Identity')

@section('admin_content')
    <div class="bg-slate-900 rounded-[3rem] p-10 md:p-12 text-white relative overflow-hidden mb-10 shadow-2xl shadow-blue-100" data-aos="fade-down">
        <div class="relative z-10">
            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-400 mb-4 block">Identity Control Center</span>
            <h2 class="text-3xl md:text-4xl font-bold mb-4 tracking-tight">Konfigurasi Profil Utama</h2>
            <p class="text-slate-400 max-w-md text-sm md:text-base font-medium leading-relaxed">
                Sesuaikan teks sambutan, nama, dan berkas resume yang akan tampil pada bagian hero section portofolio publik Anda.
            </p>
        </div>
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-blue-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-20 w-32 h-32 bg-indigo-500/10 rounded-full blur-2xl"></div>
    </div>

    <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
        <form action="{{ route('admin.identity.update') }}" method="POST" enctype="multipart/form-data" class="p-8 md:p-14">
            @csrf
            @method('PUT')

            <div class="space-y-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Badge Text</label>
                        </div>
                        <input type="text" name="badge" value="{{ old('badge', $identity->badge ?? '') }}" 
                            placeholder="Contoh: Digital Architect"
                            class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none transition-all duration-300 font-semibold text-slate-700 shadow-sm">
                        <p class="text-[9px] text-slate-400 ml-1 font-bold italic uppercase">*Tampil di atas judul utama</p>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Update Resume (PDF)</label>
                        </div>
                        <div class="relative group">
                            <input type="file" name="resume_filename" 
                                class="w-full px-6 py-3.5 bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200 hover:border-blue-400 transition-colors outline-none text-xs text-slate-500 font-bold file:hidden cursor-pointer">
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                            </div>
                        </div>
                        <p class="text-[9px] text-blue-600 ml-1 font-black uppercase tracking-tighter">
                            Status: {{ $identity->resume_filename ? 'File Aktif: ' . $identity->resume_filename : 'Belum ada file diunggah' }}
                        </p>
                    </div>
                </div>

                <div class="h-px bg-slate-100 w-full"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
                    <div class="space-y-4">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Welcome Title</label>
                        </div>
                        <input type="text" name="title" value="{{ old('title', $identity->title ?? '') }}" 
                            placeholder="Contoh: Selamat Datang di Ruang Digital"
                            class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none transition-all duration-300 font-semibold text-slate-700 shadow-sm">
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Full Name</label>
                        </div>
                        <input type="text" name="name" value="{{ old('name', $identity->name ?? '') }}" 
                            placeholder="Masukkan Nama Lengkap Anda"
                            class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none transition-all duration-300 font-semibold text-slate-700 shadow-sm">
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-1.5 h-1.5 bg-blue-600 rounded-full"></div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Hero Description</label>
                    </div>
                    <textarea name="description" rows="5" 
                        placeholder="Tuliskan deskripsi diri Anda secara profesional..."
                        class="w-full px-6 py-4 bg-slate-50 rounded-[2rem] border-2 border-transparent focus:border-blue-500 focus:bg-white outline-none transition-all duration-300 font-semibold text-slate-700 shadow-sm leading-loose">{{ old('description', $identity->description ?? '') }}</textarea>
                </div>

                <div class="flex justify-end pt-6">
                    <button type="submit" class="w-full md:w-auto px-16 py-5 bg-slate-900 text-white rounded-[2rem] font-black text-xs uppercase tracking-[0.2em] shadow-2xl shadow-slate-200 hover:bg-blue-600 hover:shadow-blue-200 transition-all duration-500 active:scale-95 flex items-center justify-center gap-4">
                        <span>Simpan Konfigurasi</span>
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
                title: '<span class="text-2xl font-black uppercase tracking-tight">Berhasil!</span>',
                html: '<p class="text-sm font-medium text-slate-500">{{ session("success") }}</p>',
                showConfirmButton: false,
                timer: 2500,
                timerProgressBar: true,
                background: '#ffffff',
                borderRadius: '3rem',
                customClass: {
                    popup: 'shadow-2xl border border-slate-100',
                }
            });
        @endif
    </script>
@endsection