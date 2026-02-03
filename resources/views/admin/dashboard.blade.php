@extends('layouts.admin')

@section('title', 'Overview Dashboard')

@section('admin_content')
    <div class="bg-slate-900 rounded-[3rem] p-10 md:p-12 text-white relative overflow-hidden mb-10 shadow-2xl shadow-blue-900/20" data-aos="fade-down">
        <div class="relative z-10">
            <span class="text-[10px] font-black uppercase tracking-[0.3em] text-blue-400 mb-4 block">System Access Granted</span>
            <h2 class="text-3xl md:text-4xl font-bold mb-4 tracking-tight">Hello, {{ Auth::user()->name }}!</h2>
            <p class="text-slate-400 max-w-md text-sm md:text-base font-medium leading-relaxed">
                Selamat datang kembali. Anda memiliki <b>{{ $unreadMessages }} pesan baru</b> yang memerlukan perhatian hari ini.
            </p>
        </div>
        <div class="absolute -top-10 -right-10 w-64 h-64 bg-blue-600/20 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-20 w-32 h-32 bg-indigo-500/10 rounded-full blur-2xl"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-aos="fade-up" data-aos-delay="100">
        
        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 group hover:border-blue-500 transition-all duration-300">
            <div class="flex justify-between items-start mb-4">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Projects</p>
                <div class="p-2 bg-slate-50 group-hover:bg-blue-50 rounded-lg transition-colors">
                    <svg class="w-5 h-5 text-slate-400 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
            </div>
            <h3 class="text-4xl font-black text-slate-900 tracking-tighter">{{ str_pad($projectCount, 2, '0', STR_PAD_LEFT) }}</h3>
            <p class="text-[10px] font-bold text-slate-400 mt-2 uppercase tracking-wide">Telah dipublikasikan</p>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 group hover:border-blue-500 transition-all duration-300">
            <div class="flex justify-between items-start mb-4">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Unread Messages</p>
                <div class="p-2 bg-blue-50 rounded-lg">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                    </svg>
                </div>
            </div>
            <h3 class="text-4xl font-black text-blue-600 tracking-tighter">{{ str_pad($unreadMessages, 2, '0', STR_PAD_LEFT) }}</h3>
            <a href="{{ route('admin.messages.index') }}" class="text-[10px] font-black text-blue-600 mt-2 uppercase tracking-wide underline decoration-2 underline-offset-4 hover:text-blue-800 transition-all block">
                Buka Pesan Masuk
            </a>
        </div>

        <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-slate-100 group hover:border-blue-500 transition-all duration-300">
            <div class="flex justify-between items-start mb-4">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Active Services</p>
                <div class="p-2 bg-green-50 rounded-lg">
                    <div class="w-5 h-5 flex items-center justify-center">
                        <div class="w-2 h-2 bg-green-500 rounded-full animate-ping"></div>
                        <div class="w-2 h-2 bg-green-500 rounded-full absolute"></div>
                    </div>
                </div>
            </div>
            <h3 class="text-4xl font-black text-green-600 tracking-tighter">{{ str_pad($serviceCount, 2, '0', STR_PAD_LEFT) }}</h3>
            <p class="text-[10px] font-bold text-slate-400 mt-2 uppercase tracking-wide">Layanan Inti Aktif</p>
        </div>

    </div>
@endsection