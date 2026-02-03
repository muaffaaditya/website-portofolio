<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Portfolio System</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%232563eb' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .login-card {
            backdrop-filter: blur(12px);
            background: rgba(255, 255, 255, 0.98);
        }
    </style>
</head>
<body class="antialiased flex items-center justify-center min-h-screen p-6">

    <div class="w-full max-w-[420px] relative">
        
        <a href="{{ route('portfolio') }}" class="absolute -top-3 -right-3 w-9 h-9 bg-white shadow-xl rounded-full flex items-center justify-center text-slate-400 hover:text-red-500 transition-all z-10 border border-slate-100 group">
            <svg class="w-4 h-4 group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </a>

        <div class="login-card p-8 md:p-10 rounded-[3rem] shadow-2xl shadow-blue-900/10 border border-slate-100">
            
            <div class="text-center mb-10">
                <div class="inline-flex p-3 bg-blue-600 rounded-2xl shadow-lg shadow-blue-500/30 mb-5">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                    </svg>
                </div>
                <h1 class="text-xl font-black text-slate-900 tracking-tight uppercase mb-3">Admin Panel</h1>
                <p class="text-slate-500 text-xs font-medium leading-relaxed px-2">
                    Halo <span class="text-blue-600 font-bold">M.MU'AFFA ADITYA</span>, <br>
                    silahkan login admin panel website portofolio anda.
                </p>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 rounded-2xl border border-red-100 animate-pulse">
                    <p class="text-[9px] font-black text-red-600 uppercase tracking-widest text-center">Gagal: Kredensial Tidak Valid</p>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 mb-2.5 ml-2">Email Address</label>
                    <input type="email" name="email" placeholder="muaffa@example.com" required 
                        class="w-full px-6 py-4 bg-slate-50 rounded-2xl border-2 border-transparent focus:border-blue-500 focus:bg-white transition-all outline-none font-bold text-slate-700 shadow-sm text-sm placeholder:text-slate-300">
                </div>

                <div>
                    <label class="block text-[9px] font-black uppercase tracking-[0.2em] text-slate-400 mb-2.5 ml-2">Security Key</label>
                    <div class="relative">
                        <input type="password" id="passwordInput" name="password" placeholder="••••••••" required 
                            class="w-full px-6 py-4 pr-14 bg-slate-50 rounded-2xl border-2 border-transparent focus:border-blue-500 focus:bg-white transition-all outline-none font-bold text-slate-700 shadow-sm text-sm placeholder:text-slate-300">
                        
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-6 flex items-center text-slate-400 hover:text-blue-600 transition-colors">
                            <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path id="eyePath" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path id="eyePathOuter" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" 
                        class="w-full py-4 bg-blue-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] shadow-xl shadow-blue-500/25 hover:bg-blue-700 hover:-translate-y-0.5 transition-all active:scale-95">
                        Authorize Login
                    </button>
                </div>
            </form>

            <div class="mt-10 text-center">
                <p class="text-[8px] font-bold text-slate-300 uppercase tracking-[0.3em]">&copy; 2026 SEMUA HAK DILINDUNGI</p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('passwordInput');
            const eyePath = document.getElementById('eyePathOuter');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Change SVG path to eye-off (closed eye)
                eyePath.setAttribute('d', 'M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18');
            } else {
                passwordInput.type = 'password';
                // Reset SVG path to normal eye
                eyePath.setAttribute('d', 'M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z');
            }
        }
    </script>
</body>
</html>