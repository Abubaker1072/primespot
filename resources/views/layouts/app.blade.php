<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title ?? 'PrimeSpot | Premium Subscriptions & Digital Services' }}</title>
    <meta name="description" content="{{ $metaDescription ?? 'Share and resell premium screens for Netflix, Prime Video, Canva Pro, ChatGPT Plus and more.' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        display: ['Space Grotesk', 'system-ui', 'sans-serif'],
                        body: ['DM Sans', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            DEFAULT: '#6366F1',
                            soft: '#4F46E5',
                            neon: '#A855F7',
                        }
                    },
                    backgroundImage: {
                        'mesh-gradient': 'radial-gradient(circle at 0% 0%, #22d3ee 0, transparent 55%), radial-gradient(circle at 100% 0%, #6366f1 0, transparent 55%), radial-gradient(circle at 0% 100%, #ec4899 0, transparent 55%), radial-gradient(circle at 100% 100%, #22c55e 0, transparent 55%)',
                    },
                    boxShadow: {
                        'glow': '0 0 40px rgba(129, 140, 248, 0.55)',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'DM Sans', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        @keyframes float-bounce { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
        @keyframes fade-in-up { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        .animate-float { animation: float-bounce 2.5s ease-in-out infinite; }
        .animate-fade-in-up { animation: fade-in-up 0.6s ease-out forwards; }
        .animate-fade-in { animation: fade-in 0.5s ease-out forwards; }
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity 0.5s ease, transform 0.5s ease; }
        .reveal.revealed { opacity: 1; transform: translateY(0); }
        /* Safe area for notched devices (iOS, Android) */
        .safe-top { padding-top: env(safe-area-inset-top, 0); }
        .safe-bottom { padding-bottom: env(safe-area-inset-bottom, 0); }
        .safe-left { padding-left: env(safe-area-inset-left, 0); }
        .safe-right { padding-right: env(safe-area-inset-right, 0); }
        .safe-inset-x { padding-left: env(safe-area-inset-left, 0); padding-right: env(safe-area-inset-right, 0); }
        /* Mobile nav */
        .nav-mobile { transform: translateX(100%); transition: transform 0.25s ease-out; }
        .nav-mobile.open { transform: translateX(0); }
        .nav-overlay { opacity: 0; pointer-events: none; transition: opacity 0.25s ease-out; }
        .nav-overlay.open { opacity: 1; pointer-events: auto; }
        body.nav-open { overflow: hidden; }
        #nav-toggle.open .nav-icon-line:nth-child(1) { transform: translateY(8px) rotate(45deg); }
        #nav-toggle.open .nav-icon-line:nth-child(2) { opacity: 0; }
        #nav-toggle.open .nav-icon-line:nth-child(3) { transform: translateY(-8px) rotate(-45deg); }
    </style>
</head>
<body class="bg-slate-950 text-slate-50 min-h-screen flex flex-col overflow-x-hidden" id="body-el">
    <div class="fixed inset-0 -z-10 opacity-60">
        <div class="w-full h-full bg-mesh-gradient blur-3xl"></div>
    </div>

    <header class="border-b border-white/5 backdrop-blur-xl bg-slate-950/70 sticky top-0 z-40 safe-top">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between min-h-[3.5rem] sm:min-h-16 py-2 safe-inset-x">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                @if(file_exists(public_path('images/prime-spot-logo.png')))
                    <img src="{{ asset('images/prime-spot-logo.png') }}" alt="PrimeSpot" class="h-10 w-auto max-w-[140px] object-contain" />
                @else
                    <div class="h-9 w-9 rounded-2xl bg-gradient-to-tr from-brand via-brand-neon to-emerald-400 shadow-glow flex items-center justify-center">
                        <span class="text-sm font-semibold tracking-tight">PS</span>
                    </div>
                @endif
                <div class="flex flex-col leading-tight hidden sm:block">
                    <span class="font-display font-semibold text-sm sm:text-base tracking-tight">PrimeSpot</span>
                    <span class="text-[11px] text-slate-400 uppercase tracking-[0.22em]">Premium Subscriptions & Digital Services</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-5 lg:gap-6 text-sm font-medium text-slate-200" aria-label="Main">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-white' : 'text-slate-300 hover:text-white' }}">Home</a>
                <a href="{{ route('services') }}" class="{{ request()->routeIs('services') ? 'text-white' : 'text-slate-300 hover:text-white' }}">Services</a>
                <a href="{{ route('pricing') }}" class="{{ request()->routeIs('pricing') ? 'text-white' : 'text-slate-300 hover:text-white' }}">Pricing</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-white' : 'text-slate-300 hover:text-white' }}">About</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-white' : 'text-slate-300 hover:text-white' }}">Contact</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('I want to order a premium service from Prime Spot') }}"
                   class="hidden sm:inline-flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-2 min-h-[2.25rem] text-sm font-semibold text-slate-950 shadow-lg shadow-emerald-500/40 hover:bg-emerald-400 transition touch-manipulation">
                    <span>Order on WhatsApp</span>
                </a>
                {{-- Mobile menu button --}}
                <button type="button"
                        id="nav-toggle"
                        class="md:hidden flex flex-col justify-center items-center w-11 h-11 min-w-[2.75rem] min-h-[2.75rem] rounded-xl border border-white/10 bg-white/5 text-slate-200 hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-emerald-400/50 touch-manipulation"
                        aria-label="Open menu"
                        aria-expanded="false"
                        aria-controls="nav-mobile">
                    <span class="nav-icon-line w-5 h-0.5 bg-current rounded block mb-1.5 transition-transform origin-center"></span>
                    <span class="nav-icon-line w-5 h-0.5 bg-current rounded block mb-1.5 transition-transform origin-center"></span>
                    <span class="nav-icon-line w-5 h-0.5 bg-current rounded block transition-transform origin-center"></span>
                </button>
            </div>
        </div>
    </header>

    {{-- Mobile nav overlay --}}
    <div id="nav-overlay" class="nav-overlay fixed inset-0 z-40 bg-black/60 backdrop-blur-sm md:hidden" aria-hidden="true" tabindex="-1"></div>

    {{-- Mobile nav panel --}}
    <nav id="nav-mobile" class="nav-mobile fixed top-0 right-0 z-50 w-full max-w-[min(20rem,85vw)] h-full safe-top safe-bottom safe-right bg-slate-950 border-l border-white/10 shadow-2xl md:hidden flex flex-col" aria-label="Mobile menu">
        <div class="flex items-center justify-between px-4 sm:px-5 min-h-[3.5rem] sm:min-h-16 border-b border-white/10">
            <span class="font-display font-semibold text-white">Menu</span>
            <button type="button" id="nav-close" class="flex items-center justify-center w-11 h-11 min-w-[2.75rem] min-h-[2.75rem] rounded-xl text-slate-300 hover:bg-white/10 hover:text-white focus:outline-none focus:ring-2 focus:ring-emerald-400/50 touch-manipulation" aria-label="Close menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto py-4 px-4 sm:px-5 safe-bottom">
            <ul class="space-y-0.5" role="list">
                <li><a href="{{ route('home') }}" class="nav-mobile-link flex items-center min-h-[3rem] px-4 rounded-xl text-slate-200 hover:bg-white/10 hover:text-white {{ request()->routeIs('home') ? 'bg-white/10 text-white font-medium' : '' }}">Home</a></li>
                <li><a href="{{ route('services') }}" class="nav-mobile-link flex items-center min-h-[3rem] px-4 rounded-xl text-slate-200 hover:bg-white/10 hover:text-white {{ request()->routeIs('services') ? 'bg-white/10 text-white font-medium' : '' }}">Services</a></li>
                <li><a href="{{ route('pricing') }}" class="nav-mobile-link flex items-center min-h-[3rem] px-4 rounded-xl text-slate-200 hover:bg-white/10 hover:text-white {{ request()->routeIs('pricing') ? 'bg-white/10 text-white font-medium' : '' }}">Pricing</a></li>
                <li><a href="{{ route('about') }}" class="nav-mobile-link flex items-center min-h-[3rem] px-4 rounded-xl text-slate-200 hover:bg-white/10 hover:text-white {{ request()->routeIs('about') ? 'bg-white/10 text-white font-medium' : '' }}">About</a></li>
                <li><a href="{{ route('contact') }}" class="nav-mobile-link flex items-center min-h-[3rem] px-4 rounded-xl text-slate-200 hover:bg-white/10 hover:text-white {{ request()->routeIs('contact') ? 'bg-white/10 text-white font-medium' : '' }}">Contact</a></li>
            </ul>
            <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('I want to order from PrimeSpot') }}"
               class="mt-6 flex items-center justify-center gap-2 rounded-xl bg-emerald-500 min-h-[3rem] px-4 text-sm font-semibold text-slate-950 hover:bg-emerald-400 active:scale-[0.98] transition touch-manipulation">
                Order on WhatsApp
            </a>
        </div>
    </nav>

    {{-- Floating WhatsApp (right side, scrolls with page) - safe area on mobile --}}
    <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('Hi, I want to order from Prime Spot') }}"
       target="_blank"
       rel="noopener"
       class="fixed z-50 flex h-14 w-14 min-w-[3.5rem] min-h-[3.5rem] items-center justify-center rounded-full bg-[#25D366] text-white shadow-lg shadow-emerald-500/50 hover:bg-[#20bd5a] active:scale-95 sm:hover:scale-110 transition-all duration-300 animate-float right-[max(1rem,env(safe-area-inset-right))] bottom-[max(1.5rem,env(safe-area-inset-bottom))]"
       aria-label="Chat on WhatsApp">
        <svg class="h-8 w-8" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
    </a>

    <main class="flex-1 safe-inset-x">
        @yield('content')
    </main>

    <footer class="border-t border-white/5 bg-slate-950/90 backdrop-blur-xl safe-bottom safe-inset-x">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6 text-xs text-slate-400">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-6">
                <div class="space-y-2">
                    @if(file_exists(public_path('images/prime-spot-logo.png')))
                        <img src="{{ asset('images/prime-spot-logo.png') }}" alt="PrimeSpot" class="h-8 w-auto max-w-[120px] object-contain opacity-90" />
                    @else
                        <p class="font-display text-sm text-white">PrimeSpot</p>
                    @endif
                    <p class="text-[11px] text-slate-400">
                        Shared premium access for streaming, music, AI tools and design — managed over WhatsApp so you
                        never fight with dashboards.
                    </p>
                </div>
                <div class="space-y-2">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-300">Navigate</p>
                    <ul class="space-y-1">
                        <li><a href="{{ route('home') }}" class="hover:text-slate-200">Home</a></li>
                        <li><a href="{{ route('services') }}" class="hover:text-slate-200">Services</a></li>
                        <li><a href="{{ route('pricing') }}" class="hover:text-slate-200">Pricing</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-slate-200">About</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-slate-200">Contact</a></li>
                    </ul>
                </div>
                <div class="space-y-2">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-300">Contact</p>
                    <ul class="space-y-1">
                        <li>
                            <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('Hi, I found Prime Spot and want to know more about your services.') }}"
                               class="hover:text-slate-200">
                                WhatsApp: {{ config('screensidea.whatsapp_number') }}
                            </a>
                        </li>
                        <li>
                            <a href="mailto:{{ config('screensidea.email') }}" class="hover:text-slate-200">
                                Email: {{ config('screensidea.email') }}
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="space-y-2">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-300">Note</p>
                    <p class="text-[11px] text-slate-400">
                        Prime Spot is a broker / reseller service and is not affiliated with Netflix, Prime Video,
                        Canva, OpenAI, Spotify, YouTube or any other brand mentioned. All trademarks belong to their
                        respective owners.
                    </p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2 border-t border-white/5">
                <p>© {{ date('Y') }} PrimeSpot. All rights reserved.</p>
                <p class="flex items-center gap-2">
                    <span class="h-1 w-1 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Secure & manually verified premium access.</span>
                </p>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var reveals = document.querySelectorAll('.reveal');
            function reveal() {
                reveals.forEach(function(el) {
                    var top = el.getBoundingClientRect().top;
                    var windowHeight = window.innerHeight;
                    if (top < windowHeight - 80) el.classList.add('revealed');
                });
            }
            window.addEventListener('scroll', reveal);
            reveal();

            // Mobile nav
            var bodyEl = document.getElementById('body-el');
            var toggle = document.getElementById('nav-toggle');
            var closeBtn = document.getElementById('nav-close');
            var overlay = document.getElementById('nav-overlay');
            var mobileNav = document.getElementById('nav-mobile');
            var mobileLinks = document.querySelectorAll('.nav-mobile-link');

            function openNav() {
                if (!mobileNav || !overlay || !bodyEl) return;
                mobileNav.classList.add('open');
                overlay.classList.add('open');
                bodyEl.classList.add('nav-open');
                if (toggle) { toggle.classList.add('open'); toggle.setAttribute('aria-expanded', 'true'); toggle.setAttribute('aria-label', 'Close menu'); }
                overlay.removeAttribute('aria-hidden');
            }
            function closeNav() {
                if (!mobileNav || !overlay || !bodyEl) return;
                mobileNav.classList.remove('open');
                overlay.classList.remove('open');
                bodyEl.classList.remove('nav-open');
                if (toggle) { toggle.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); toggle.setAttribute('aria-label', 'Open menu'); }
                overlay.setAttribute('aria-hidden', 'true');
            }

            if (toggle) toggle.addEventListener('click', function() {
                if (mobileNav.classList.contains('open')) closeNav(); else openNav();
            });
            if (closeBtn) closeBtn.addEventListener('click', closeNav);
            if (overlay) overlay.addEventListener('click', closeNav);
            mobileLinks.forEach(function(link) { link.addEventListener('click', closeNav); });

            window.addEventListener('resize', function() {
                if (window.innerWidth >= 768) closeNav();
            });
        });
    </script>
</body>
</html>

