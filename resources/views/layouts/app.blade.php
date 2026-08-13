<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'DRWebSolution | Premium Digital Solutions')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=3">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon.png') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=3">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400&family=Space+Grotesk:wght@300;400;500;600;700&family=Geist+Mono:wght@100..900&family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="{{ asset('lib/animate/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('lib/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <!-- Tailwind CSS Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html {
            scrollbar-width: none !important;
            -ms-overflow-style: none !important;
        }
        ::-webkit-scrollbar {
            display: none !important;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #121214 !important;
            color: #d4d4d8 !important;
        }
        /* Global Header & Navbar Consistency Overrides */
        header.fixed {
            top: 2.5rem !important; /* top-10 */
            padding-left: 1.5rem !important; /* px-6 */
            padding-right: 1.5rem !important;
        }
        @media (min-width: 768px) {
            header.fixed {
                padding-left: 3rem !important; /* px-12 */
                padding-right: 3rem !important;
            }
        }
        #navbar {
            padding-top: 10px !important;
            padding-bottom: 10px !important;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5) !important;
            background-color: rgba(9, 9, 11, 0.85) !important; /* bg-zinc-950/85 */
            border: 1px solid rgba(39, 39, 42, 0.6) !important; /* border-zinc-800/60 */
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
        }
        #navbar a, #navbar button {
            text-transform: uppercase !important;
            font-weight: 600 !important;
            font-size: 0.75rem !important; /* text-xs */
            letter-spacing: 0.05em !important; /* tracking-wider */
            transition: color 0.15s ease-in-out !important;
            text-decoration: none !important;
            line-height: 1 !important;
            padding: 0.25rem 0 !important;
            margin: 0 !important;
            background: none !important;
            border: none !important;
            display: inline-flex !important;
            align-items: center !important;
        }
        /* Mega Dropdown Dark Consistency Overrides */
        .tech-dropdown-card {
            border: 1px solid rgba(63, 63, 70, 0.4) !important; /* zinc-700/40 equivalent */
            background-color: rgba(9, 9, 11, 0.98) !important; /* opaque bg-zinc-950 */
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.8) !important;
        }
        .tech-dropdown-card .tech-item-box {
            border: 1px solid rgba(39, 39, 42, 0.7) !important; /* subtle dark border for inner items */
            background-color: rgba(9, 9, 11, 0.4) !important;
        }
        .navbar-contact-btn {
            background-color: #ffffff !important;
            color: #000000 !important;
            font-weight: 700 !important;
            font-size: 10px !important;
            padding: 10px 20px !important;
            border-radius: 9999px !important;
            text-transform: uppercase !important;
            letter-spacing: 0.1em !important;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06) !important;
            transition: all 0.2s ease-in-out !important;
            text-decoration: none !important;
            display: inline-block !important;
            line-height: 1 !important;
        }
        .navbar-contact-btn:hover {
            background-color: #e4e4e7 !important;
            color: #000000 !important;
        }
        .hover-letter {
            display: inline-block;
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            color: rgba(255, 255, 255, 0.12) !important;
            transition: color 0.25s ease, text-shadow 0.25s ease;
        }
        .hover-letter:hover {
            color: rgba(255, 255, 255, 0.85) !important;
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.25);
        }
        
        .font-heading {
            font-family: 'Space Grotesk', sans-serif;
        }
        .font-serif-display {
            font-family: 'Cormorant Garamond', serif;
        }
        
        /* Overrides for Bootstrap containers and components to adopt dark theme */
        .container, .container-fluid {
            background-color: transparent !important;
        }
        
        .bg-light, .bg-white, .bg-secondary, .bg-dark {
            background-color: transparent !important;
        }
        
        h1, h2, h3, h4, h5, h6, .display-1, .display-2, .display-3, .display-4, .text-dark, .text-slate-900 {
            color: #f9f9fb !important;
            font-family: 'Cormorant Garamond', serif !important;
        }
        
        p, span, li, a, label {
            color: #a1a1aa !important;
        }
        
        .text-primary, .text-indigo-600 {
            color: #818cf8 !important; /* soft violet/indigo */
        }
        
        .text-secondary {
            color: #a1a1aa !important;
        }
        
        /* Custom cards */
        .card, .team-item, .service-item, .project-item, .blog-item {
            background-[#09090b] !important;
            border: 1px solid rgba(255, 255, 255, 0.06) !important;
            color: #d4d4d8 !important;
        }
        
        /* Inputs and forms */
        .form-control, input, textarea, select {
            background-color: #09090b !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: #ffffff !important;
        }
        .form-control:focus, input:focus, textarea:focus {
            background-color: #09090b !important;
            border-color: rgba(255, 255, 255, 0.2) !important;
            box-shadow: none !important;
            color: #ffffff !important;
        }
        
        /* Buttons */
        .btn-primary, .btn-secondary {
            background-color: #ffffff !important;
            color: #000000 !important;
            border: none !important;
        }
        .btn-primary:hover, .btn-secondary:hover {
            background-color: #e4e4e7 !important;
            color: #000000 !important;
        }
        
        /* Breadcrumbs */
        .breadcrumb-item a {
            color: #a1a1aa !important;
        }
        .breadcrumb-item.active {
            color: #f9f9fb !important;
        }
    </style>
</head>

<body class="antialiased overflow-x-hidden selection:bg-zinc-800">

    <!-- Header Navigation Container -->
    <header class="fixed top-10 left-0 right-0 z-50 px-6 md:px-12 flex justify-between items-center pointer-events-none">
        <!-- Global Left: Logo -->
        <div class="pointer-events-auto ml-[3%] md:ml-[5%] transition-transform hover:scale-105 duration-300">
            <a href="{{ url('/') }}" class="flex items-center">
                <img src="{{ asset('AdminCss/img/logo/logo.svg') }}?v=3" alt="DnrCodex Logo" class="h-12 sm:h-14 md:h-16 w-auto object-contain drop-shadow-[0_2px_12px_rgba(56,189,248,0.3)]" onerror="this.onerror=null; this.src='{{ asset('AdminCss/img/logo/D&RCODEX.png') }}?v=3';">
            </a>
        </div>

        <!-- Global Center: Floating Navbar Pill -->
        <nav class="hidden md:flex bg-zinc-950/85 backdrop-blur-md border border-zinc-800/60 rounded-full py-3 px-8 shadow-[0_10px_25px_rgba(0,0,0,0.5)] items-center gap-8 pointer-events-auto" id="navbar">
            <a href="{{ url('/') }}" class="{{ Request::is('/') ? 'text-white' : 'text-zinc-400' }} hover:text-white font-semibold text-xs tracking-wider uppercase transition-colors">Home</a>
            <a href="{{ url('/about') }}" class="{{ Request::is('about') ? 'text-white' : 'text-zinc-400' }} hover:text-white font-semibold text-xs tracking-wider uppercase transition-colors">About</a>
            <a href="{{ url('/services') }}" class="{{ Request::is('services') || Request::is('servicesFront/*') || Request::is('services/*') || Request::is('sub-services/*') ? 'text-white' : 'text-zinc-400' }} hover:text-white font-semibold text-xs tracking-wider uppercase transition-colors">Services</a>
            <div class="relative group/tech">
                <button class="text-zinc-400 hover:text-white font-semibold text-xs tracking-wider uppercase transition-colors flex items-center gap-1 focus:outline-none">
                    Technologies <i class="fas fa-chevron-down text-[8px] transition-transform duration-300 group-hover/tech:rotate-180"></i>
                </button>
                <!-- Mega Dropdown Menu -->
                <div class="absolute left-1/2 -translate-x-1/2 top-full pt-4 hidden group-hover/tech:block z-50 w-[720px] pointer-events-auto">
                    <div class="tech-dropdown-card rounded-2xl p-6 grid grid-cols-2 gap-8 text-left normal-case">
                        <!-- 1. Frontend -->
                        <div>
                            <h4 class="text-white font-serif-display font-medium text-base mb-3 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                Frontend Systems
                            </h4>
                            <div class="grid grid-cols-2 gap-2 text-[11px] text-zinc-400 font-mono">
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fab fa-react text-sky-400"></i> React.js</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fab fa-js text-yellow-400"></i> Next.js</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fab fa-html5 text-orange-400"></i> Tailwind CSS</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fab fa-vuejs text-emerald-400"></i> Vue.js</div>
                            </div>
                        </div>

                        <!-- 2. Backend -->
                        <div>
                            <h4 class="text-white font-serif-display font-medium text-base mb-3 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                Backend Engineering
                            </h4>
                            <div class="grid grid-cols-2 gap-2 text-[11px] text-zinc-400 font-mono">
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fab fa-laravel text-red-500"></i> Laravel</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fab fa-node-js text-green-500"></i> Node.js</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fab fa-php text-blue-400"></i> PHP 8.5</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fab fa-python text-yellow-500"></i> Python API</div>
                            </div>
                        </div>

                        <!-- 3. Databases -->
                        <div>
                            <h4 class="text-white font-serif-display font-medium text-base mb-3 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Databases & Cache
                            </h4>
                            <div class="grid grid-cols-2 gap-2 text-[11px] text-zinc-400 font-mono">
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fas fa-database text-blue-500"></i> MySQL</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fas fa-database text-sky-500"></i> PostgreSQL</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fas fa-bolt text-red-500"></i> Redis Cache</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fas fa-leaf text-green-500"></i> MongoDB</div>
                            </div>
                        </div>

                        <!-- 4. Cloud & DevOps -->
                        <div>
                            <h4 class="text-white font-serif-display font-medium text-base mb-3 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-zinc-500"></span>
                                Cloud & DevOps
                            </h4>
                            <div class="grid grid-cols-2 gap-2 text-[11px] text-zinc-400 font-mono">
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fab fa-aws text-orange-500"></i> AWS Cloud</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fab fa-docker text-blue-400"></i> Docker</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fab fa-git-alt text-red-500"></i> Git Pipeline</div>
                                <div class="tech-item-box flex items-center gap-1.5 p-1.5 rounded"><i class="fas fa-cloud text-amber-500"></i> Cloudflare</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <a href="{{ url('/projects') }}" class="{{ Request::is('projects') ? 'text-white' : 'text-zinc-400' }} hover:text-white font-semibold text-xs tracking-wider uppercase transition-colors">Portfolio</a>
            <a href="{{ url('/insights') }}" class="{{ Request::is('insights') || Request::is('insights/*') ? 'text-white' : 'text-zinc-400' }} hover:text-white font-semibold text-xs tracking-wider uppercase transition-colors">Blogs</a>
            <a href="{{ url('/hiring') }}" class="{{ Request::is('hiring') ? 'text-white' : 'text-zinc-400' }} hover:text-white font-semibold text-xs tracking-wider uppercase transition-colors">Hiring</a>
        </nav>

        <!-- Global Right: Contact Us Button -->
        <div class="pointer-events-auto flex items-center gap-4">
            <!-- Mobile Menu Toggle -->
            <button class="md:hidden text-zinc-400 hover:text-white focus:outline-none mr-2" onclick="toggleMobileMenu()">
                <i class="fas fa-bars text-lg"></i>
            </button>
            <a href="{{ url('/contact') }}" class="navbar-contact-btn shadow-md">Contact Us</a>
        </div>
    </header>

    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="fixed inset-0 z-40 bg-zinc-950/95 backdrop-blur-md hidden flex-col justify-center items-center gap-8 text-xl font-bold uppercase tracking-widest text-zinc-400 pointer-events-auto">
        <button class="absolute top-8 right-8 text-zinc-400 hover:text-white focus:outline-none" onclick="toggleMobileMenu()">
            <i class="fas fa-times text-2xl"></i>
        </button>
        <a href="{{ url('/') }}" onclick="toggleMobileMenu()" class="hover:text-white transition-colors">Home</a>
        <a href="{{ url('/about') }}" onclick="toggleMobileMenu()" class="hover:text-white transition-colors">About</a>
        <a href="{{ url('/services') }}" onclick="toggleMobileMenu()" class="hover:text-white transition-colors">Services</a>
        <div class="flex flex-col items-center">
            <button onclick="toggleMobileTech()" class="hover:text-white transition-colors uppercase tracking-widest text-xl font-bold focus:outline-none flex items-center gap-2">
                Technologies <i class="fas fa-chevron-down text-sm transition-transform duration-300" id="mobile-tech-icon"></i>
            </button>
            <div id="mobile-tech-menu" class="hidden flex-col gap-4 text-center text-sm font-normal text-zinc-500 bg-zinc-950/60 border border-zinc-900/60 rounded-xl p-4 mt-2 w-64 normal-case">
                <div>
                    <span class="text-zinc-300 font-semibold text-xs tracking-wider uppercase block mb-1">Frontend</span>
                    <span class="block text-[10px] font-mono text-zinc-500">React.js, Next.js, Tailwind, Vue.js</span>
                </div>
                <div>
                    <span class="text-zinc-300 font-semibold text-xs tracking-wider uppercase block mb-1">Backend</span>
                    <span class="block text-[10px] font-mono text-zinc-500">Laravel, Node.js, PHP 8.5, Python API</span>
                </div>
                <div>
                    <span class="text-zinc-300 font-semibold text-xs tracking-wider uppercase block mb-1">Databases</span>
                    <span class="block text-[10px] font-mono text-zinc-500">MySQL, PostgreSQL, Redis, MongoDB</span>
                </div>
                <div>
                    <span class="text-zinc-300 font-semibold text-xs tracking-wider uppercase block mb-1">DevOps</span>
                    <span class="block text-[10px] font-mono text-zinc-500">AWS, Docker, Git, Cloudflare</span>
                </div>
            </div>
        </div>
        <a href="{{ url('/projects') }}" onclick="toggleMobileMenu()" class="hover:text-white transition-colors">Portfolio</a>
        <a href="{{ url('/insights') }}" onclick="toggleMobileMenu()" class="hover:text-white transition-colors">Blogs</a>
        <a href="{{ url('/hiring') }}" onclick="toggleMobileMenu()" class="hover:text-white transition-colors">Hiring</a>
    </div>

    <!-- Toggle Script -->
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                menu.classList.add('flex');
            } else {
                menu.classList.remove('flex');
                menu.classList.add('hidden');
            }
        }
        function toggleMobileTech() {
            const techMenu = document.getElementById('mobile-tech-menu');
            const icon = document.getElementById('mobile-tech-icon');
            if (techMenu.classList.contains('hidden')) {
                techMenu.classList.remove('hidden');
                techMenu.classList.add('flex');
                icon.classList.add('rotate-180');
            } else {
                techMenu.classList.remove('flex');
                techMenu.classList.add('hidden');
                icon.classList.remove('rotate-180');
            }
        }
    </script>

    <!-- Page Content Wrapper -->
    <div class="pt-28 pb-12">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-transparent text-white pt-20 pb-10 border-t border-zinc-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Giant Brand Logo (Illuminates letter-by-letter on hover) -->
            <div class="w-full flex justify-center items-center flex-nowrap whitespace-nowrap select-none pb-16 pt-8 text-[8vw] md:text-[7vw] leading-none uppercase tracking-[0.2em]">
                <span class="hover-letter cursor-pointer px-0.5 md:px-1">D</span>
                <span class="hover-letter cursor-pointer px-0.5 md:px-1">N</span>
                <span class="hover-letter cursor-pointer px-0.5 md:px-1">R</span>
                <span class="hover-letter cursor-pointer px-0.5 md:px-1">C</span>
                <span class="hover-letter cursor-pointer px-0.5 md:px-1">O</span>
                <span class="hover-letter cursor-pointer px-0.5 md:px-1">D</span>
                <span class="hover-letter cursor-pointer px-0.5 md:px-1">E</span>
                <span class="hover-letter cursor-pointer px-0.5 md:px-1">X</span>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
                <!-- Branding -->
                <div>
                    <a href="{{ url('/') }}" class="flex items-center mb-6">
                        <img src="{{ asset('AdminCss/img/logo/logo.svg') }}?v=3" alt="DnrCodex Logo" class="h-12 w-auto object-contain" onerror="this.onerror=null; this.src='{{ asset('AdminCss/img/logo/D&RCODEX.png') }}?v=3';">
                    </a>
                    <p class="text-zinc-500 leading-relaxed mb-6 text-sm">
                        Empowering businesses with cutting-edge digital solutions. We build experiences that drive growth and innovation.
                    </p>
                    <div class="flex space-x-3">
                        <a href="#" class="w-8 h-8 rounded-lg bg-zinc-950 flex items-center justify-center text-zinc-500 hover:bg-white hover:text-black transition-all"><i class="fab fa-facebook-f text-xs"></i></a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-zinc-950 flex items-center justify-center text-zinc-500 hover:bg-white hover:text-black transition-all"><i class="fab fa-twitter text-xs"></i></a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-zinc-950 flex items-center justify-center text-zinc-500 hover:bg-white hover:text-black transition-all"><i class="fab fa-linkedin-in text-xs"></i></a>
                        <a href="#" class="w-8 h-8 rounded-lg bg-zinc-950 flex items-center justify-center text-zinc-500 hover:bg-white hover:text-black transition-all"><i class="fab fa-instagram text-xs"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-sm font-bold text-zinc-300 uppercase tracking-widest mb-6">Quick Links</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="{{ url('/about') }}" class="text-zinc-500 hover:text-zinc-200 transition-colors">About Us</a></li>
                        <li><a href="{{ url('/services') }}" class="text-zinc-500 hover:text-zinc-200 transition-colors">Our Services</a></li>
                        <li><a href="{{ url('/projects') }}" class="text-zinc-500 hover:text-zinc-200 transition-colors">Portfolio</a></li>
                        <li><a href="{{ url('/blog') }}" class="text-zinc-500 hover:text-zinc-200 transition-colors">Detailed Blog</a></li>
                        <li><a href="{{ url('/contact') }}" class="text-zinc-500 hover:text-zinc-200 transition-colors">Contact Us</a></li>
                    </ul>
                </div>
 
                <!-- Services -->
                <div>
                    <h4 class="text-sm font-bold text-zinc-300 uppercase tracking-widest mb-6">Services</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#" class="text-zinc-500 hover:text-zinc-200 transition-colors">Web Development</a></li>
                        <li><a href="#" class="text-zinc-500 hover:text-zinc-200 transition-colors">Mobile Apps</a></li>
                        <li><a href="#" class="text-zinc-500 hover:text-zinc-200 transition-colors">UI/UX Design</a></li>
                        <li><a href="#" class="text-zinc-500 hover:text-zinc-200 transition-colors">Cloud Solutions</a></li>
                        <li><a href="#" class="text-zinc-500 hover:text-zinc-200 transition-colors">Digital Marketing</a></li>
                    </ul>
                </div>
 
                <!-- Contact -->
                <div>
                    <h4 class="text-sm font-bold text-zinc-300 uppercase tracking-widest mb-6">Contact Info</h4>
                    <ul class="space-y-4 text-sm text-zinc-500">
                        <li class="flex items-start gap-4">
                            <i class="fas fa-map-marker-alt mt-1.5 text-zinc-400"></i>
                            <span>123 Innovation Drive,<br>Tech City, TC 90210</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <i class="fas fa-phone-alt text-zinc-400"></i>
                            <span>+1 (555) 123-4567</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <i class="fas fa-envelope text-zinc-400"></i>
                            <span>hello@drweb.com</span>
                        </li>
                    </ul>
                </div>
            </div>
 
            <div class="border-t border-zinc-950 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-zinc-600">
                <p>&copy; {{ date('Y') }} DRWebSolution. All rights reserved.</p>
                <div class="flex space-x-6">
                    <a href="#" class="hover:text-zinc-300 transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-zinc-300 transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Scalelot-style Custom Magnetic Cursor -->
    @include('partials.cursor')

    <!-- Resend.com-style Interactive Spotlight & Glow -->
    @include('partials.spotlight')

    <!-- Template Javascript -->
    <script src="{{ asset('js/main.js') }}"></script>
</body>

</html>