@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('admin_content')
    <div class="bg-slate-900 rounded-[3rem] p-10 md:p-12 text-white relative overflow-hidden mb-10 shadow-2xl shadow-blue-100" data-aos="fade-down">
        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div>
                <span class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-400 mb-4 block">Work Showcase</span>
                <h2 class="text-3xl md:text-4xl font-bold mb-4 tracking-tight">Galeri Proyek Anda</h2>
                <p class="text-slate-400 max-w-md text-sm font-medium leading-relaxed">
                    Kelola seluruh daftar proyek, mulai dari Sistem Informasi hingga Analisis Data yang telah Anda selesaikan.
                </p>
            </div>
            <a href="{{ route('admin.projects.create') }}" class="px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-lg shadow-blue-500/30 flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                Tambah Proyek
            </a>
        </div>
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-blue-600/20 rounded-full blur-3xl"></div>
    </div>

    <div class="bg-white rounded-[3rem] shadow-sm border border-slate-100 overflow-hidden" data-aos="fade-up">
        <div class="p-8 md:p-12">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-y-4">
                    <thead>
                        <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400">
                            <th class="px-6 py-4">Preview</th>
                            <th class="px-6 py-4">Informasi Proyek</th>
                            <th class="px-6 py-4">Tags</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                        <tr class="group hover:bg-slate-50 transition-colors duration-300">
                            <td class="px-6 py-4 first:rounded-l-[2rem]">
                                <div class="w-24 h-16 bg-slate-100 rounded-2xl overflow-hidden border border-slate-200">
                                    @if($project->image)
                                        <img src="{{ asset('galeri/' . $project->image->image_path) }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-[8px] font-bold text-slate-400 uppercase">No Img</div>
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <h4 class="font-bold text-slate-900 text-base mb-1">{{ $project->title }}</h4>
                                <p class="text-[11px] text-slate-500 font-medium truncate max-w-xs">{{ $project->description }}</p>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    @foreach(explode(',', $project->tags) as $tag)
                                    <span class="px-3 py-1 bg-blue-50 text-blue-600 text-[9px] font-black uppercase rounded-lg border border-blue-100">
                                        {{ trim($tag) }}
                                    </span>
                                    @endforeach
                                </div>
                            </td>

                            <td class="px-6 py-4 last:rounded-r-[2rem] text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.projects.edit', $project->id) }}" class="p-3 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="p-3 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition btn-delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-20 text-center text-slate-400 font-bold uppercase tracking-widest text-xs">Belum ada proyek terdaftar.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // 1. Notifikasi Sukses (Guna memberikan feedback instan setelah aksi)
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '<span class="text-xl font-black uppercase tracking-tight">Success!</span>',
                html: '<p class="text-sm font-medium text-slate-500">{{ session("success") }}</p>',
                showConfirmButton: false,
                timer: 2500,
                borderRadius: '3rem',
                customClass: { popup: 'shadow-2xl border border-slate-100' }
            });
        @endif

        // 2. Logika Konfirmasi Hapus Kustom
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                const form = this.closest('.delete-form');
                
                Swal.fire({
                    title: '<span class="text-xl font-black uppercase tracking-tight">Hapus Proyek?</span>',
                    html: '<p class="text-sm font-medium text-slate-500">Data proyek ini akan dihapus permanen dari sistem galeri Anda.</p>',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#2563eb', // Konsisten dengan Biru UNUSA
                    cancelButtonColor: '#f1f5f9', 
                    confirmButtonText: 'YA, HAPUS',
                    cancelButtonText: 'BATAL',
                    reverseButtons: true,
                    borderRadius: '2rem',
                    customClass: {
                        popup: 'rounded-[2rem] shadow-2xl border border-slate-100',
                        confirmButton: 'rounded-xl font-black text-xs px-6 py-3',
                        cancelButton: 'rounded-xl font-black text-xs px-6 py-3 text-slate-400'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection