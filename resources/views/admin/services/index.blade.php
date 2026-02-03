@extends('layouts.admin')
@section('title', 'Manage Core Services')

@section('admin_content')
    <div class="bg-slate-900 rounded-[3rem] p-10 md:p-12 text-white relative overflow-hidden mb-10 shadow-2xl shadow-blue-900/20" data-aos="fade-down">
        <form action="{{ route('admin.services.updateHeading') }}" method="POST" class="relative z-10">
            @csrf @method('PUT')
            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-400 mb-4 block">Section Branding</span>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <label class="block text-[9px] font-bold uppercase text-slate-500 mb-2">Quote Part 1</label>
                    <input type="text" name="quote_first" value="{{ $heading->quote_first ?? '' }}" class="w-full bg-white/5 border-none rounded-xl px-4 py-3 text-white text-sm focus:ring-2 focus:ring-blue-500 transition-all">
                    
                    <label class="block text-[9px] font-bold uppercase text-slate-500 mt-4 mb-2">Quote Highlight (Blue)</label>
                    <input type="text" name="quote_highlight" value="{{ $heading->quote_highlight ?? '' }}" class="w-full bg-white/5 border-none rounded-xl px-4 py-3 text-blue-400 text-sm focus:ring-2 focus:ring-blue-500 transition-all">
                </div>
                <div>
                    <label class="block text-[9px] font-bold uppercase text-slate-500 mb-2">Sub-Description</label>
                    <textarea name="description" rows="4" class="w-full bg-white/5 border-none rounded-xl px-4 py-3 text-slate-300 text-sm focus:ring-2 focus:ring-blue-500 transition-all">{{ $heading->description ?? '' }}</textarea>
                    <button type="submit" class="mt-4 px-6 py-3 bg-blue-600 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 transition shadow-lg shadow-blue-600/20">Simpan Perubahan Header</button>
                </div>
            </div>
        </form>
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-blue-600/10 rounded-full blur-3xl"></div>
    </div>

    <div class="flex justify-between items-center mb-8">
        <div>
            <h3 class="text-xl font-black text-slate-900 tracking-tight uppercase">Daftar Layanan Spesifik</h3>
            <p class="text-xs text-slate-400 font-medium">Kelola item layanan yang tampil di sisi kanan portofolio.</p>
        </div>
        <a href="{{ route('admin.services.create') }}" class="px-6 py-3 bg-slate-900 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 transition shadow-lg">Tambah Layanan</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($services as $s)
        <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm flex flex-col justify-between group hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-500" data-aos="fade-up">
            <div>
                <div class="flex justify-between items-start mb-4">
                    <h4 class="text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ $s->title }}</h4>
                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed mb-6 italic">"{{ $s->description }}"</p>
            </div>

            <div class="flex items-center gap-6 border-t border-slate-50 pt-6">
                <a href="{{ route('admin.services.edit', $s->id) }}" class="text-[10px] font-black uppercase text-blue-600 tracking-[0.2em] hover:text-blue-800 transition flex items-center">
                    Edit Detail
                </a>
                
                <form action="{{ route('admin.services.destroy', $s->id) }}" method="POST" class="delete-form m-0 p-0 flex items-center">
                    @csrf @method('DELETE')
                    <button type="button" class="text-[10px] font-black uppercase text-red-400 tracking-[0.2em] hover:text-red-600 transition btn-delete leading-none">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-2 py-20 text-center bg-slate-50 rounded-[3rem] border-2 border-dashed border-slate-200">
            <p class="text-slate-400 font-bold uppercase tracking-widest text-xs">Belum ada item layanan yang ditambahkan.</p>
        </div>
        @endforelse
    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // 1. Notifikasi Sukses
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '<span class="text-xl font-black uppercase">Success</span>',
                html: '<p class="text-sm font-medium text-slate-500">{{ session("success") }}</p>',
                showConfirmButton: false,
                timer: 2500,
                borderRadius: '3rem',
                customClass: { popup: 'shadow-2xl border border-slate-100' }
            });
        @endif

        // 2. Konfirmasi Hapus SweetAlert2
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                const form = this.closest('.delete-form');
                
                Swal.fire({
                    title: '<span class="text-xl font-black uppercase tracking-tight">Hapus Layanan?</span>',
                    html: '<p class="text-sm font-medium text-slate-500">Item layanan ini akan dihapus secara permanen dari portofolio Anda.</p>',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#2563eb',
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