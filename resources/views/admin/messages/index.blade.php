@extends('layouts.admin')
@section('title', 'Inbox Pesan Masuk')

@section('admin_content')
    <div class="bg-slate-900 rounded-[3rem] p-10 md:p-12 text-white relative overflow-hidden mb-10 shadow-2xl shadow-blue-900/20" data-aos="fade-down">
        <div class="relative z-10">
            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-400 mb-4 block">Communication Center</span>
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Pesan Masuk</h2>
            <p class="text-slate-400 max-w-md text-sm font-medium leading-relaxed">
                Tanggapi potensi kolaborasi dan pesan dari pengunjung portofolio Anda secara efisien.
            </p>
        </div>
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-blue-600/20 rounded-full blur-3xl"></div>
    </div>

    <div class="space-y-4">
        @forelse($messages as $msg)
        <div class="bg-white p-6 md:p-8 rounded-[2rem] border border-slate-100 shadow-sm transition-all hover:shadow-md {{ $msg->is_read ? 'opacity-75' : 'border-l-4 border-l-blue-600' }}" data-aos="fade-up">
            <div class="flex flex-col md:flex-row justify-between gap-6">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-3">
                        <h4 class="font-bold text-slate-900 text-lg">{{ $msg->name }}</h4>
                        <span class="text-[10px] bg-slate-100 px-3 py-1 rounded-full text-slate-500 font-black uppercase tracking-tight">{{ $msg->email }}</span>
                        @if(!$msg->is_read)
                            <span class="flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-blue-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600"></span>
                            </span>
                        @endif
                    </div>
                    <p class="text-slate-600 text-sm leading-relaxed mb-4 font-medium italic">"{{ $msg->message }}"</p>
                    <div class="flex items-center gap-2 text-[10px] text-slate-400 font-black uppercase tracking-widest">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ \Carbon\Carbon::parse($msg->created_at)->diffForHumans() }}
                    </div>
                </div>
                
                <div class="flex md:flex-col items-center justify-center gap-3 shrink-0">
                    @if(!$msg->is_read)
                    <form action="{{ route('admin.messages.read', $msg->id) }}" method="POST" class="m-0">
                        @csrf @method('PUT')
                        <button class="p-4 text-blue-600 bg-blue-50 rounded-2xl hover:bg-blue-600 hover:text-white transition-all shadow-sm group" title="Tandai Sudah Dibaca">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </button>
                    </form>
                    @endif

                    <form action="{{ route('admin.messages.destroy', $msg->id) }}" method="POST" class="delete-form m-0">
                        @csrf @method('DELETE')
                        <button type="button" class="p-4 text-red-400 bg-red-50 rounded-2xl hover:bg-red-500 hover:text-white transition-all shadow-sm btn-delete" title="Hapus Pesan">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="py-24 text-center bg-white rounded-[3rem] border-2 border-dashed border-slate-100" data-aos="zoom-in">
            <div class="bg-slate-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
            </div>
            <p class="text-slate-400 font-black uppercase tracking-[0.2em] text-xs">Belum ada pesan yang masuk</p>
        </div>
        @endforelse
    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Logika Hapus SweetAlert2
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('.delete-form');
                Swal.fire({
                    title: '<span class="text-xl font-black uppercase">Hapus Pesan?</span>',
                    html: '<p class="text-sm font-medium text-slate-500">Pesan kolaborasi ini akan dihapus permanen.</p>',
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
                }).then((result) => { if (result.isConfirmed) form.submit(); });
            });
        });

        @if(session('success'))
            Swal.fire({ 
                icon: 'success', 
                title: '<span class="text-xl font-black uppercase">Success</span>',
                html: '<p class="text-sm font-medium text-slate-500">{{ session("success") }}</p>',
                showConfirmButton: false,
                timer: 2500,
                borderRadius: '2rem'
            });
        @endif
    </script>
@endsection