<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sekolahku - Sistem Absensi Digital</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        html {
            scroll-behavior: smooth; /* Efek smooth scroll bawaan browser */
        }
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; }
        
        /* Navbar Active Indicator */
        .nav-link.active { 
            color: #2563eb !important; 
            font-weight: 700; 
        }

        /* Hover Effect Buttons */
        .btn-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .btn-hover:hover { transform: translateY(-5px); box-shadow: 0 20px 25px -5px rgba(37, 99, 235, 0.2); }

        /* Back to Top Button */
        #backToTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            display: none; /* Sembunyi secara default */
            z-index: 99;
            transition: all 0.3s ease;
        }
        #backToTop:hover {
            transform: scale(1.1) translateY(-5px);
            background-color: #1e40af; /* Biru lebih gelap saat hover */
        }

        /* Mobile Menu */
        #mobile-menu { transition: max-height 0.3s ease-in-out; overflow: hidden; }
        .hidden-menu { max-height: 0; }
        .show-menu { max-height: 500px; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-white/90 backdrop-blur-md shadow-sm sticky top-0 z-[100] border-b border-slate-100">
        <div class="container mx-auto px-4 md:px-8 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-200">
                    <span class="text-white font-bold text-xl">S</span>
                </div>
                <span class="text-xl md:text-2xl font-bold text-blue-900 tracking-tight">Sekolahku</span>
            </div>
            
            <div class="hidden lg:flex space-x-8 font-medium text-slate-600 items-center">
                <a href="#" class="nav-link py-1 hover:text-blue-600 transition">Beranda</a>
                <a href="#fitur" class="nav-link py-1 hover:text-blue-600 transition">Keunggulan</a>
                <a href="#profil" class="nav-link py-1 hover:text-blue-600 transition">Profil</a>
                <a href="#kontak" class="nav-link py-1 hover:text-blue-600 transition">Kontak</a>
            </div>

            <div class="hidden lg:flex items-center gap-4">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-hover bg-blue-600 text-white px-8 py-2.5 rounded-full font-semibold">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 font-semibold hover:text-blue-600 transition">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-hover bg-blue-600 text-white px-8 py-2.5 rounded-full font-semibold shadow-md shadow-blue-100">Daftar</a>
                @endauth
            </div>

            <button id="menu-toggle" class="lg:hidden text-slate-600 p-2 focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
            </button>
        </div>

        <div id="mobile-menu" class="hidden-menu lg:hidden bg-white border-t border-slate-50 px-6 py-4 flex flex-col space-y-4">
            <a href="#" class="font-bold text-blue-600">Beranda</a>
            <a href="#fitur" class="nav-link-mobile">Keunggulan</a>
            <a href="#profil" class="nav-link-mobile">Profil</a>
            <a href="#kontak" class="nav-link-mobile">Kontak</a>
            <hr>
            <a href="{{ route('login') }}" class="text-center font-bold">Masuk</a>
            <a href="{{ route('register') }}" class="bg-blue-600 text-white text-center py-3 rounded-xl font-bold">Daftar</a>
        </div>
    </nav>

    <button id="backToTop" title="Kembali ke atas" class="bg-blue-600 text-white p-4 rounded-2xl shadow-2xl flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18" />
        </svg>
    </button>

    <section class="relative min-h-[90vh] flex items-center pt-20 lg:pt-0">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&q=80" alt="Sekolah" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900 via-blue-900/80 to-transparent"></div>
        </div>

        <div class="container mx-auto px-4 md:px-8 relative z-10 text-white">
            <div class="max-w-4xl" data-aos="fade-right">
                <h2 class="text-blue-400 font-bold tracking-[0.3em] uppercase mb-4 text-sm">Sistem Absensi Masa Kini</h2>
                <h1 class="text-4xl md:text-6xl lg:text-8xl font-black mb-8 leading-tight">
                    SMA N 1 <span class="text-blue-400">Digital</span> Presence
                </h1>
                <p class="text-lg md:text-xl text-slate-200 mb-10 max-w-2xl leading-relaxed italic opacity-90">
                    "Menciptakan ekosistem pendidikan yang lebih disiplin, transparan, dan terintegrasi melalui satu platform cerdas."
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('login') }}" class="btn-hover bg-white text-blue-900 text-center px-10 py-5 rounded-2xl font-bold text-lg shadow-2xl">Mulai Absensi</a>
                    <a href="#fitur" class="btn-hover border-2 border-white/40 text-white text-center px-10 py-5 rounded-2xl font-bold text-lg backdrop-blur-md">Fitur Utama</a>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-24 md:py-32 bg-white">
        <div class="container mx-auto px-4 md:px-8 text-center mb-16" data-aos="fade-up">
            <span class="text-blue-600 font-bold tracking-widest uppercase text-xs">Benefits</span>
            <h3 class="text-3xl md:text-5xl font-extrabold text-blue-900 mt-2 tracking-tighter">Keunggulan Digital</h3>
            <div class="w-24 h-2 bg-blue-600 mx-auto mt-6 rounded-full"></div>
        </div>
        
        <div class="container mx-auto px-4 md:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-10 rounded-[2.5rem] bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-2xl transition-all duration-500" data-aos="zoom-in" data-aos-delay="100">
                <div class="bg-blue-600 w-16 h-16 rounded-2xl flex items-center justify-center text-3xl mb-8 shadow-xl shadow-blue-200 text-white">📷</div>
                <h4 class="text-2xl font-bold mb-4 text-blue-900">Anti-Fraud Camera</h4>
                <p class="text-slate-600 leading-relaxed italic">Verifikasi kehadiran menggunakan tangkapan kamera langsung (real-time) mencegah manipulasi data.</p>
            </div>
            <div class="p-10 rounded-[2.5rem] bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-2xl transition-all duration-500" data-aos="zoom-in" data-aos-delay="200">
                <div class="bg-blue-600 w-16 h-16 rounded-2xl flex items-center justify-center text-3xl mb-8 shadow-xl shadow-blue-200 text-white">⚡</div>
                <h4 class="text-2xl font-bold mb-4 text-blue-900">Sync Instant</h4>
                <p class="text-slate-600 leading-relaxed italic">Absensi yang Anda kirimkan langsung muncul pada dashboard monitoring guru dalam hitungan detik.</p>
            </div>
            <div class="p-10 rounded-[2.5rem] bg-slate-50 border border-slate-100 hover:bg-white hover:shadow-2xl transition-all duration-500" data-aos="zoom-in" data-aos-delay="300">
                <div class="bg-blue-600 w-16 h-16 rounded-2xl flex items-center justify-center text-3xl mb-8 shadow-xl shadow-blue-200 text-white">📱</div>
                <h4 class="text-2xl font-bold mb-4 text-blue-900">Responsive UX</h4>
                <p class="text-slate-600 leading-relaxed italic">Tampilan didesain khusus agar nyaman digunakan baik dari Smartphone, Tablet, maupun Laptop.</p>
            </div>
        </div>
    </section>

    <section id="profil" class="py-24 md:py-32 bg-slate-50">
        <div class="container mx-auto px-4 md:px-8 flex flex-col lg:flex-row items-center gap-16">
            <div class="lg:w-1/2" data-aos="fade-right">
                <img src="https://images.unsplash.com/photo-1544717305-27a734ef1904?auto=format&fit=crop&q=80" alt="Sekolah" class="rounded-[3rem] shadow-3xl border-8 border-white">
            </div>
            <div class="lg:w-1/2" data-aos="fade-left">
                <span class="text-blue-600 font-bold uppercase tracking-widest text-xs">Visi Kami</span>
                <h3 class="text-4xl md:text-5xl font-black text-blue-900 mt-4 mb-8 leading-tight tracking-tighter">MENGGIRING GENERASI <br>DI ERA DIGITAL</h3>
                <p class="text-slate-600 text-lg mb-8 leading-relaxed italic opacity-80">SMA N 1 berdedikasi menciptakan lulusan yang tidak hanya cerdas secara akademik, namun juga disiplin dalam beradaptasi dengan kemajuan teknologi digital masa kini.</p>
                <div class="grid grid-cols-2 gap-6">
                    <div class="p-4 bg-white rounded-2xl shadow-sm text-center">
                        <span class="block text-3xl font-black text-blue-600">99%</span>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Kepuasan Siswa</span>
                    </div>
                    <div class="p-4 bg-white rounded-2xl shadow-sm text-center">
                        <span class="block text-3xl font-black text-blue-600">100%</span>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Keamanan Data</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="kontak" class="py-24 md:py-32 bg-white">
        <div class="container mx-auto px-4 md:px-8" data-aos="zoom-out">
            <div class="max-w-6xl mx-auto bg-blue-900 rounded-[3rem] overflow-hidden shadow-2xl flex flex-col lg:flex-row shadow-blue-200">
                <div class="lg:w-1/2 p-12 text-white">
                    <h3 class="text-4xl font-black mb-8 uppercase tracking-tighter">Bantuan & Kontak</h3>
                    <p class="text-blue-200 mb-10 text-lg opacity-80 italic">Tim IT Support kami siap melayani Anda jika menemui kesulitan pada sistem presensi.</p>
                    <div class="space-y-8">
                        <div class="flex items-center gap-6">
                            <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center">📍</div>
                            <span class="font-bold">Bekasi, Jawa Barat, Indonesia</span>
                        </div>
                        <div class="flex items-center gap-6">
                            <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center">📞</div>
                            <span class="font-bold">+62 812-3456-7890</span>
                        </div>
                    </div>
                </div>
                <div class="lg:w-1/2 bg-white/5 backdrop-blur-sm p-12">
                    <form class="space-y-6">
                        <input type="text" placeholder="Nama Lengkap" class="w-full px-6 py-5 rounded-2xl bg-white border-none focus:ring-4 focus:ring-blue-500/20 text-slate-800 font-bold">
                        <input type="email" placeholder="Email" class="w-full px-6 py-5 rounded-2xl bg-white border-none focus:ring-4 focus:ring-blue-500/20 text-slate-800 font-bold">
                        <textarea placeholder="Ada yang bisa kami bantu?" rows="4" class="w-full px-6 py-5 rounded-2xl bg-white border-none focus:ring-4 focus:ring-blue-500/20 text-slate-800 font-bold"></textarea>
                        <button class="btn-hover w-full bg-blue-600 text-white py-5 rounded-2xl font-black uppercase tracking-widest">Kirim Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-900 text-slate-500 py-12 text-center">
        <div class="container mx-auto px-4 md:px-8">
            <p class="text-sm font-bold uppercase tracking-widest">&copy; {{ date('2026') }} Sekolahku Digital Presence. <br>Design for a better education.</p>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        // BACK TO TOP LOGIC
        const backToTopBtn = document.getElementById('backToTop');
        window.onscroll = function() {
            if (document.body.scrollTop > 500 || document.documentElement.scrollTop > 500) {
                backToTopBtn.style.display = "flex";
                backToTopBtn.style.animation = "fadeIn 0.3s forwards";
            } else {
                backToTopBtn.style.display = "none";
            }
        };

        backToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // NAVBAR LOGIC
        const toggleBtn = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        toggleBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden-menu');
            mobileMenu.classList.toggle('show-menu');
        });

        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.nav-link');
        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (pageYOffset >= sectionTop - 150) {
                    current = section.getAttribute('id');
                }
            });
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').includes(current)) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>