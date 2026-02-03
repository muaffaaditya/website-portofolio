<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | @yield('title', 'Dashboard')</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        
        /* Sidebar Active State */
        .sidebar-link { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .sidebar-link.active { 
            background-color: #2563eb; 
            color: white !important; 
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.25); 
        }
        .sidebar-link.active svg { opacity: 1; color: white; }
        
        /* Header Glassmorphism */
        .glass-header { 
            background: rgba(248, 250, 252, 0.8); 
            backdrop-filter: blur(12px); 
            border-bottom: 1px solid #e2e8f0; 
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 10px; }
    </style>
</head>
<body class="antialiased text-slate-900">

    <div class="flex min-h-screen">
        <aside class="w-72 bg-slate-900 text-white flex flex-col fixed h-full z-50 shadow-2xl">
            <div class="p-8 mb-4">
                <div class="flex items-center gap-3">
                    <div class="bg-blue-600 p-2 rounded-xl shadow-lg shadow-blue-500/20">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" /></svg>
                    </div>
                    <span class="text-xl font-extrabold tracking-tighter uppercase">PORTFOLIO<span class="text-blue-500">.</span></span>
                </div>
            </div>
            
            <nav class="flex-1 px-4 space-y-2 overflow-y-auto">
                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] mb-4 ml-4">System Management</p>
                
                <a href="{{ route('dashboard') }}" 
                   class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }} flex items-center gap-3 px-4 py-3.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-2xl text-sm font-bold transition">
                    <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                    Statistik Utama
                </a>

                <a href="{{ route('admin.identity.index') }}" 
                   class="sidebar-link {{ request()->is('admin/identity*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-2xl text-sm font-bold transition">
                    <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" /></svg>
                    Master Identity
                </a>

                <a href="{{ route('admin.about.index') }}" 
                   class="sidebar-link {{ request()->is('admin/about*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-2xl text-sm font-bold transition">
                    <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    Tentang Saya
                </a>

                <p class="text-[10px] font-black text-slate-500 uppercase tracking-[0.3em] mt-8 mb-4 ml-4">Content Assets</p>

                <a href="{{ route('admin.projects.index') }}" 
                   class="sidebar-link {{ request()->is('admin/projects*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-2xl text-sm font-bold transition">
                    <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    Galeri Proyek
                </a>

                <a href="{{ route('admin.services.index') }}" 
                   class="sidebar-link {{ request()->is('admin/services*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-2xl text-sm font-bold transition">
                    <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-7.714 2.143L11 21l-2.286-6.857L1 12l7.714-2.143L11 3z" /></svg>
                    Layanan Inti
                </a>

                <a href="{{ route('admin.messages.index') }}" 
                   class="sidebar-link {{ request()->is('admin/messages*') ? 'active' : '' }} flex items-center justify-between px-4 py-3.5 text-slate-400 hover:text-white hover:bg-white/5 rounded-2xl text-sm font-bold transition">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                        Pesan Masuk
                    </div>
                    
                    @php
                        $unreadCount = DB::table('contacts')->where('is_read', false)->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span class="bg-red-500 text-[10px] px-2 py-0.5 rounded-full text-white shadow-lg shadow-red-500/30">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>
            </nav>

            <div class="p-6 mt-auto border-t border-white/5 bg-slate-950/30">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="flex items-center gap-3 w-full px-4 py-3 text-red-400 hover:bg-red-400/10 rounded-2xl transition font-black text-[11px] uppercase tracking-widest">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        Keluar Sistem
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 ml-72 min-h-screen flex flex-col">
            
            <header class="h-20 glass-header fixed top-0 right-0 left-72 z-40 px-10 flex items-center justify-between">
                <div>
                    <nav class="text-xs font-bold text-slate-400 uppercase tracking-widest flex items-center gap-2">
                        <span>Admin</span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        <span class="text-blue-600">@yield('title', 'Dashboard')</span>
                    </nav>
                </div>
                
                <div class="flex items-center gap-6">
                    <div class="flex flex-col items-end">
                        <p class="text-sm font-black text-slate-900 leading-none mb-1">{{ Auth::user()->name }}</p>
                        <span class="px-2 py-0.5 bg-blue-50 text-blue-600 text-[9px] font-black uppercase tracking-widest rounded-md border border-blue-100">
                            Authorized Admin
                        </span>
                    </div>
                    
                    <div class="h-10 w-[1px] bg-slate-200"></div>

                    <div class="flex gap-2">
                        <a href="{{ route('admin.messages.index') }}" class="p-2.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition relative">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                            @if($unreadCount > 0)
                                <span class="absolute top-1 right-1 bg-red-500 text-white text-[9px] font-black w-5 h-5 flex items-center justify-center rounded-full border-2 border-white shadow-lg shadow-red-500/40">
                                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                                </span>
                            @endif
                        </a>

                        <div class="h-10 w-10 bg-slate-200 rounded-xl overflow-hidden border-2 border-white shadow-sm">
                            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=2563eb&color=fff" alt="Profile">
                        </div>
                    </div>
                </div>
            </header>

            <main class="pt-32 pb-12 px-10 max-w-7xl mx-auto flex-1 w-full">
                @yield('admin_content')
            </main>

            <footer class="px-10 py-8 border-t border-slate-200/60 bg-white/50 backdrop-blur-md">
                <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex flex-col md:flex-row items-center gap-4 text-center md:text-left">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">
                            &copy; 2026 — <span class="text-slate-900">M. MU'AFFA ADITYA</span>. SEMUA HAK DILINDUNGI.
                        </p>
                        <div class="hidden md:block h-4 w-[1px] bg-slate-200"></div>
                        <div class="flex items-center gap-2">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">System Operational</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-6">
                        <a href="{{ route('portfolio') }}" target="_blank" class="text-[10px] font-black text-blue-600 uppercase tracking-widest hover:text-blue-800 transition flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                            Lihat Portofolio
                        </a>
                        <div class="px-3 py-1 bg-slate-900 text-white rounded-lg shadow-sm">
                            <span class="text-[9px] font-black tracking-tighter uppercase">v2.1.0-Stable</span>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

</body>
</html>