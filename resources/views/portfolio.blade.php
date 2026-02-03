@extends('layouts.app')

@section('content')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<section id="home" class="min-h-screen flex items-center justify-center bg-gradient-to-b from-white to-slate-50 pt-32 sm:pt-40 pb-20">
    <div class="max-w-5xl px-6 text-center" data-aos="fade-up">
        
        @if($identity && !empty($identity->badge))
        <span class="px-5 py-2 rounded-full bg-blue-50 text-blue-600 text-[11px] font-black uppercase tracking-[0.3em] border border-blue-100 mb-12 inline-block shadow-sm"
              data-aos="fade-down" data-aos-duration="800">
            {{ $identity->badge }}
        </span>
        @endif
        
        @if($identity && (!empty($identity->title) || !empty($identity->name)))
        <h1 class="text-3xl sm:text-5xl md:text-6xl font-extrabold mt-4 mb-10 leading-[1.4] tracking-normal text-slate-900"
            data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
            @if(!empty($identity->title))
                {{ $identity->title }} <br class="hidden sm:block"> 
            @endif
            @if(!empty($identity->name))
                <span class="text-gradient uppercase block mt-4 text-4xl sm:text-6xl md:text-7xl">
                    {{ $identity->name }}
                </span>
            @endif
        </h1>
        @endif
        
        @if($identity && !empty($identity->description))
        <div class="text-slate-500 text-sm md:text-base mb-14 max-w-3xl mx-auto leading-loose font-medium text-pretty text-center"
           data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
            {!! $identity->description !!}
        </div>
        @endif

        <div class="flex flex-col sm:flex-row justify-center items-center gap-8"
             data-aos="zoom-in" data-aos-delay="600" data-aos-duration="800">
            
            <a href="#projects" class="w-full sm:w-auto px-10 py-4 bg-blue-600 text-white rounded-full font-bold shadow-lg shadow-blue-100 hover:bg-blue-700 transition text-sm text-center">
                Lihat Karya
            </a>
            
            @if($identity && !empty($identity->resume_filename))
            <a href="{{ route('resume.download') }}" 
               class="w-full sm:w-auto px-10 py-4 bg-slate-900 text-white rounded-full font-bold shadow-xl flex items-center justify-center gap-2 hover:bg-black transition text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Unduh Resume
            </a>
            @endif

            <a href="#contact" class="w-full sm:w-auto px-10 py-4 bg-white border border-slate-200 text-slate-700 rounded-full font-bold hover:bg-slate-50 transition text-sm text-center">
                Hubungi Saya
            </a>
        </div>
    </div>
</section>

<section id="about" class="py-20 md:py-32 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-20 items-center">
            
            <div data-aos="fade-right" data-aos-duration="1000" class="order-2 md:order-1">
                <div class="relative">
                    <div class="w-full h-[350px] md:h-[500px] bg-slate-100 rounded-[2rem] md:rounded-[3rem] overflow-hidden shadow-2xl border border-slate-100">
                        @if($about && !empty($about->image_path))
                            <img src="{{ asset('about/' . $about->image_path) }}" 
                                 alt="{{ $identity->name ?? 'M. MU\'AFFA ADITYA' }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <img src="https://via.placeholder.com/600x800" alt="Placeholder" class="w-full h-full object-cover">
                        @endif
                    </div>
                    
                    <div class="absolute -bottom-6 -right-4 md:-bottom-10 md:-right-10 bg-slate-900 text-white p-6 md:p-10 rounded-2xl md:rounded-[2rem] shadow-2xl"
                         data-aos="zoom-in" data-aos-delay="500">
                        <p class="text-3xl md:text-5xl font-black mb-1">{{ $about->experience_years ?? '2+' }}</p>
                        <p class="text-[8px] md:text-[10px] font-bold opacity-50 uppercase tracking-widest text-center">Tahun <br> Pengalaman</p>
                    </div>
                </div>
            </div>
            
            <div data-aos="fade-left" data-aos-duration="1000" class="order-1 md:order-2 text-center md:text-left">
                <h2 class="text-3xl md:text-4xl font-extrabold mb-6 md:mb-8 leading-tight uppercase">
                    {{ $about->title ?? 'Membangun Solusi' }} <br class="hidden md:block">
                    <span class="text-blue-600 italic">{{ $about->subtitle ?? 'Berbasis Data' }}</span>.
                </h2>
                
                <p class="text-slate-600 text-base md:text-lg leading-relaxed mb-8">
                    @if($about && !empty($about->description))
                        {!! nl2br(e($about->description)) !!}
                    @else
                        Sebagai mahasiswa <strong>Sistem Informasi Universitas Nahdlatul Ulama Surabaya</strong>, saya fokus menciptakan sistem informasi yang fungsional dan responsif.
                    @endif
                </p>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 md:gap-6 mb-10">
                    <div class="space-y-4" data-aos="fade-up" data-aos-delay="200">
                        <div class="flex items-center justify-center md:justify-start gap-3 font-bold text-sm text-slate-700">
                            <span class="w-2 h-2 bg-blue-600 rounded-full shrink-0"></span> PHP & MySQL Expert
                        </div>
                        <div class="flex items-center justify-center md:justify-start gap-3 font-bold text-sm text-slate-700">
                            <span class="w-2 h-2 bg-blue-600 rounded-full shrink-0"></span> Project Management
                        </div>
                    </div>
                    <div class="space-y-4" data-aos="fade-up" data-aos-delay="400">
                        <div class="flex items-center justify-center md:justify-start gap-3 font-bold text-sm text-slate-700">
                            <span class="w-2 h-2 bg-blue-600 rounded-full shrink-0"></span> Leadership & Teamwork 
                        </div>
                        <div class="flex items-center justify-center md:justify-start gap-3 font-bold text-sm text-slate-700">
                            <span class="w-2 h-2 bg-blue-600 rounded-full shrink-0"></span> Problem Solving 
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 md:gap-6">
                    <div class="bg-slate-50 p-5 md:p-6 rounded-2xl border border-slate-100 text-center transition-hover hover:border-blue-200" 
                         data-aos="flip-up" data-aos-delay="600">
                        <div class="text-xl md:text-2xl font-black text-blue-600">{{ $about->projects_count ?? '12+' }}</div>
                        <div class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Proyek Selesai </div>
                    </div>
                    <div class="bg-slate-50 p-5 md:p-6 rounded-2xl border border-slate-100 text-center transition-hover hover:border-blue-200" 
                         data-aos="flip-up" data-aos-delay="800">
                        <div class="text-xl md:text-2xl font-black text-blue-600">{{ $about->awards_count ?? '3+' }}</div>
                        <div class="text-[9px] md:text-[10px] font-bold text-slate-400 uppercase tracking-widest text-center">Penghargaan Nasional </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<section id="projects" class="py-20 md:py-32 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-center mb-16" data-aos="fade-up">
            <div class="text-center md:text-left mb-6 md:mb-0">
                <h2 class="text-3xl md:text-5xl font-extrabold mb-4 tracking-tighter text-slate-900">Project & Sertifikat</h2>
                <div class="h-1.5 w-20 bg-blue-600 mx-auto md:mx-0 rounded-full"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @foreach($projects as $project)
            <div class="group bg-white rounded-[2.5rem] p-4 shadow-sm hover:shadow-2xl transition-all duration-500" data-aos="fade-up">
                <div class="swiper projectSwiper h-48 md:h-64 rounded-[2rem] mb-6 overflow-hidden">
                    <div class="swiper-wrapper">
                        @php 
                            $images = DB::table('project_images')->where('project_id', $project->id)->get();
                        @endphp
                        @foreach($images as $img)
                        <div class="swiper-slide">
                            <img src="{{ asset('galeri/'.$img->image_path) }}" class="w-full h-full object-cover">
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="px-4 pb-4">
                    <h3 class="text-lg md:text-xl font-bold mb-2 group-hover:text-blue-600 transition">{{ $project->title }}</h3>
                    <p class="text-slate-500 text-xs md:text-sm leading-relaxed mb-4 line-clamp-3">{{ $project->description }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $project->tags) as $tag)
                        <span class="text-[8px] font-black px-3 py-1 bg-slate-100 rounded-full uppercase">{{ trim($tag) }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section id="services" class="py-20 md:py-32 bg-slate-900 text-white overflow-hidden text-center md:text-left">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 md:gap-20 items-center">
            @php
                $serviceHeading = DB::table('service_headings')->first();
                $serviceList = DB::table('services')->get();
            @endphp
            <div data-aos="fade-right">
                <h2 class="text-3xl md:text-5xl font-extrabold mb-8 italic leading-tight">
                    "{{ $serviceHeading->quote_first ?? 'Great design is not just what it looks like,' }} <br class="hidden md:block">
                    <span class="text-blue-500">{{ $serviceHeading->quote_highlight ?? "it's how it works." }}</span>"
                </h2>
                <p class="text-slate-400 text-lg md:text-xl max-w-md mx-auto md:mx-0 leading-relaxed">
                    {{ $serviceHeading->description ?? 'Layanan saya berfokus pada pembangunan sistem informasi.' }}
                </p>
            </div>
            <div class="space-y-6 md:space-y-8" data-aos="fade-left">
                @foreach($serviceList as $item)
                <div class="p-8 md:p-10 bg-white/5 rounded-[2rem] md:rounded-[2.5rem] border border-white/10 hover:border-blue-500 transition-all group">
                    <h4 class="text-xl md:text-2xl font-bold mb-3 md:mb-4 group-hover:text-blue-500 transition">
                        {{ $item->title }}
                    </h4>
                    <p class="text-slate-400 text-xs md:text-sm italic leading-relaxed">
                        {{ $item->description }}
                    </p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section id="contact" class="py-20 bg-white">
    <div class="max-w-2xl mx-auto px-6">
        <div class="bg-slate-50 p-8 md:p-14 rounded-[2.5rem] shadow-xl" data-aos="fade-up">
            <div class="text-center mb-10">
                <h2 class="text-2xl font-black text-slate-900">Siap Berkolaborasi?</h2>
                <p class="text-slate-500 text-sm mt-2">Kirimkan pesan Anda dan mari diskusikan proyek luar biasa.</p>
            </div>
            
            <form action="{{ route('contact.send') }}" method="POST" id="contactForm" class="space-y-4">
                @csrf
                <input type="text" name="name" placeholder="Nama Lengkap" class="w-full px-6 py-4 rounded-xl bg-white border-none shadow-sm text-sm outline-none focus:ring-2 focus:ring-blue-600" required>
                <input type="email" name="email" placeholder="Email Aktif" class="w-full px-6 py-4 rounded-xl bg-white border-none shadow-sm text-sm outline-none focus:ring-2 focus:ring-blue-600" required>
                <textarea name="message" rows="4" placeholder="Apa yang ingin Anda bicarakan? (Brief)" class="w-full px-6 py-4 rounded-xl bg-white border-none shadow-sm text-sm outline-none focus:ring-2 focus:ring-blue-600" required></textarea>
                
                <div class="flex justify-center py-2">
                    <div class="g-recaptcha" data-sitekey="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI"></div>
                </div>

                <button type="submit" class="w-full py-4 bg-blue-600 text-white rounded-xl font-black text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-500/20">
                    Kirim Pesan Sekarang
                </button>
            </form>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. Initialize Swiper for Projects
    var swiper = new Swiper(".projectSwiper", {
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        effect: "fade",
        fadeEffect: { crossFade: true }
    });

    // 2. Contact Form Validation with SweetAlert2 & reCAPTCHA
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        var response = grecaptcha.getResponse();

        if (response.length == 0) {
            // Prevent submission if reCAPTCHA is not checked
            e.preventDefault();
            
            Swal.fire({
                icon: 'warning',
                title: '<span class="text-xl font-black uppercase tracking-tight text-slate-900">Verifikasi Gagal</span>',
                html: '<p class="text-sm font-medium text-slate-500 italic">Silakan centang <b>"Saya bukan robot"</b> terlebih dahulu untuk melanjutkan.</p>',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'MENGERTI',
                borderRadius: '2rem',
                customClass: {
                    popup: 'rounded-[2.5rem] shadow-2xl border border-slate-100',
                    confirmButton: 'rounded-xl font-black text-xs px-8 py-3 tracking-widest',
                }
            });
        }
    });

    // 3. Success Notification after submission
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: '<span class="text-xl font-black uppercase tracking-tight text-slate-900">Berhasil!</span>',
            html: '<p class="text-sm font-medium text-slate-500 italic">{{ session("success") }}</p>',
            showConfirmButton: false,
            timer: 4000,
            borderRadius: '2rem',
            customClass: {
                popup: 'rounded-[2.5rem] shadow-2xl border border-slate-100',
            }
        });
    @endif
</script>
@endsection