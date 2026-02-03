<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portfolio | M. Mu\'affa Aditya')</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; letter-spacing: -0.02em; }
        .glass-nav { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(12px); border-bottom: 1px solid rgba(226, 232, 240, 0.8); }
        
        /* Underline Animation & Active State */
        .nav-link-custom { position: relative; padding-bottom: 4px; transition: color 0.3s ease; }
        .nav-link-custom::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: #2563eb;
            transition: width 0.3s ease;
        }

        /* Saat Hover atau Aktif, garis bawah muncul */
        .nav-link-custom:hover::after, 
        .nav-link-custom.active::after { 
            width: 100%; 
        }

        /* Warna Biru saat Aktif */
        .nav-link-custom.active {
            color: #2563eb !important;
        }
        
        .text-gradient { 
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%); 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent; 
        }

        /* Mobile Menu Transition */
        #mobile-menu {
            transition: all 0.3s ease-in-out;
            max-height: 0;
            overflow: hidden;
            opacity: 0;
        }
        #mobile-menu.active {
            max-height: 400px;
            opacity: 1;
            padding: 1.5rem 0;
        }
    </style>
</head>
<body class="bg-[#F8FAFC] text-[#0F172A] antialiased">

    <nav class="fixed top-0 w-full glass-nav z-[100]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center h-20">
                <a href="#home" class="text-xl font-extrabold tracking-tighter shrink-0 uppercase">
                    <span>PORTOFOLIO</span><span class="text-blue-600">.</span>
                </a>
                
                <div id="nav-menu" class="hidden md:flex space-x-10 font-bold text-sm uppercase tracking-widest text-slate-500">
                    <a href="#home" class="nav-link-custom transition">Beranda</a>
                    <a href="#about" class="nav-link-custom transition">Tentang</a>
                    <a href="#projects" class="nav-link-custom transition">Project & Sertifikat</a>
                    <a href="#services" class="nav-link-custom transition">Services</a>
                    <a href="#contact" class="nav-link-custom transition">Kontak</a>
                </div>

                <button id="menu-btn" class="md:hidden text-slate-600 focus:outline-none p-2" aria-label="Toggle Menu">
                    <svg id="menu-icon" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <div id="mobile-menu" class="md:hidden border-t border-slate-100">
                <div class="flex flex-col space-y-4 font-bold text-center uppercase tracking-widest text-sm text-slate-600">
                    <a href="#home" class="mobile-link py-2">Beranda</a>
                    <a href="#about" class="mobile-link py-2">Tentang</a>
                    <a href="#projects" class="mobile-link py-2">Project & Sertifikat</a>
                    <a href="#services" class="mobile-link py-2">Services</a>
                    <a href="#contact" class="mobile-link py-2">Kontak</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    @include('layouts.footer.index')

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // 1. Initialize AOS
        AOS.init({ duration: 1000, once: true, offset: 100 });

        // 2. Scroll Spy Logic (Highlight Active Link)
        const sections = document.querySelectorAll("section[id]");
        const navLinks = document.querySelectorAll(".nav-link-custom");
        const mobileLinks = document.querySelectorAll(".mobile-link");

        window.addEventListener("scroll", () => {
            let current = "";

            sections.forEach((section) => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                // Offset 100px agar perubahan terjadi sedikit sebelum section menyentuh paling atas
                if (pageYOffset >= sectionTop - 150) {
                    current = section.getAttribute("id");
                }
            });

            // Update Desktop Links
            navLinks.forEach((link) => {
                link.classList.remove("active");
                if (link.getAttribute("href") === `#${current}`) {
                    link.classList.add("active");
                }
            });

            // Update Mobile Links
            mobileLinks.forEach((link) => {
                link.classList.remove("text-blue-600");
                if (link.getAttribute("href") === `#${current}`) {
                    link.classList.add("text-blue-600");
                }
            });
        });

        // 3. Mobile Menu Logic
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        function toggleMenu() {
            mobileMenu.classList.toggle('active');
            if (mobileMenu.classList.contains('active')) {
                menuIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />`;
                menuIcon.classList.add('rotate-90');
            } else {
                menuIcon.innerHTML = `<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />`;
                menuIcon.classList.remove('rotate-90');
            }
        }

        menuBtn.addEventListener('click', toggleMenu);

        // Tutup menu otomatis saat link diklik
        [...navLinks, ...mobileLinks].forEach(link => {
            link.addEventListener('click', () => {
                if (mobileMenu.classList.contains('active')) toggleMenu();
            });
        });
    </script>
</body>
</html>