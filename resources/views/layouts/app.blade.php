<!DOCTYPE html>
<html lang="id" class="dark" x-data="appLayout()" :class="{ 'dark': isDark }">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    {{-- SEO Meta Tags --}}
    <title>@yield('title', config('app.name', 'BeritaAI') . ' — Portal Berita Real-Time AI')</title>
    <meta name="description" content="@yield('meta_description', 'Portal berita terkini, real-time, bertenaga kecerdasan buatan. Berita terpercaya dari berbagai sumber.')" />
    <meta name="keywords" content="@yield('meta_keywords', 'berita terkini, portal berita, berita AI, berita indonesia')" />
    <link rel="canonical" href="@yield('canonical', url()->current())" />

    {{-- Open Graph --}}
    <meta property="og:title"       content="@yield('og_title', config('app.name'))" />
    <meta property="og:description" content="@yield('og_description', '')" />
    <meta property="og:image"       content="@yield('og_image', asset('images/og-default.png'))" />
    <meta property="og:url"         content="{{ url()->current() }}" />
    <meta property="og:type"        content="@yield('og_type', 'website')" />
    <meta property="og:site_name"   content="{{ config('app.name') }}" />

    {{-- Twitter Card --}}
    <meta name="twitter:card"        content="summary_large_image" />
    <meta name="twitter:title"       content="@yield('og_title', config('app.name'))" />
    <meta name="twitter:description" content="@yield('og_description', '')" />
    <meta name="twitter:image"       content="@yield('og_image', asset('images/og-default.png'))" />

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@700;900&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet" />

    {{-- Vite Assets --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Livewire Styles --}}
    @livewireStyles

    {{-- JSON-LD Schema --}}
    @stack('schema')

    @stack('head')
</head>

<body class="bg-surface dark:bg-surface text-slate-100 dark:text-slate-100 font-sans antialiased min-h-screen transition-colors duration-300">

    {{-- ===========================
         NAVBAR
         =========================== --}}
    <nav
        class="fixed top-0 left-0 right-0 z-50 border-b border-white/[0.07] transition-all duration-300"
        :class="scrolled ? 'bg-surface/95 backdrop-blur-xl shadow-card' : 'bg-surface/80 backdrop-blur-md'"
        x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 20)"
        role="navigation"
        aria-label="Menu utama"
    >
        <div class="max-w-[1280px] mx-auto px-5">
            <div class="flex items-center gap-6 h-16">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-extrabold text-lg flex-shrink-0" aria-label="BeritaAI - Halaman Utama">
                    <div class="w-9 h-9 rounded-xl bg-gradient-brand flex items-center justify-center text-xl shadow-glow-blue">⚡</div>
                    <span class="bg-gradient-to-r from-white to-blue-300 bg-clip-text text-transparent hidden sm:block">
                        {{ config('app.name', 'BeritaAI') }}
                    </span>
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden md:flex items-center gap-1 flex-1" aria-label="Kategori berita">
                    <a href="{{ route('home') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->routeIs('home') ? 'text-blue-400 bg-blue-500/10' : 'text-slate-400 hover:text-white hover:bg-white/5' }}">
                        Beranda
                    </a>
                    @foreach(\App\Models\Category::active()->take(6)->get() as $cat)
                    <a href="{{ route('categories.show', $cat->slug) }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors duration-150 {{ request()->is('kategori/'.$cat->slug) ? 'text-blue-400 bg-blue-500/10' : 'text-slate-400 hover:text-white hover:bg-white/5' }} whitespace-nowrap">
                        {{ $cat->icon }} {{ $cat->name }}
                    </a>
                    @endforeach
                </nav>

                {{-- Actions --}}
                <div class="flex items-center gap-2 flex-shrink-0">

                    {{-- Search --}}
                    <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/[0.04] border border-white/[0.08] w-52 focus-within:w-72 focus-within:border-blue-500/50 focus-within:shadow-glow-blue transition-all duration-300"
                         role="search">
                        <span class="text-slate-500 text-sm">🔍</span>
                        <input type="search"
                               id="nav-search"
                               placeholder="Cari berita..."
                               class="bg-transparent border-none outline-none text-sm text-white placeholder:text-slate-500 w-full"
                               aria-label="Cari berita"
                               hx-get="{{ route('search') }}"
                               hx-trigger="keyup changed delay:300ms"
                               hx-target="#search-results"
                        />
                    </div>

                    {{-- Notification Bell (Livewire) --}}
                    @auth
                    <livewire:notification-bell />
                    @endauth

                    {{-- Theme Toggle --}}
                    <button
                        @click="toggleTheme()"
                        class="w-9 h-9 rounded-lg bg-white/[0.04] border border-white/[0.08] flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/[0.07] transition-all duration-150"
                        aria-label="Toggle tema"
                        title="Toggle tema gelap/terang"
                    >
                        <span x-show="isDark">🌙</span>
                        <span x-show="!isDark">☀️</span>
                    </button>

                    {{-- Auth Buttons --}}
                    @guest
                        <a href="{{ route('login') }}"
                           class="flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-blue-600 to-blue-500 text-white text-sm font-semibold hover:-translate-y-px shadow-glow-blue hover:shadow-[0_0_28px_rgba(59,130,246,0.45)] transition-all duration-200">
                            Masuk
                        </a>
                    @else
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open"
                                class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/[0.04] border border-white/[0.08] hover:bg-white/[0.07] transition-all duration-150">
                                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}"
                                     class="w-6 h-6 rounded-full object-cover" />
                                <span class="text-sm font-medium hidden sm:block">{{ Str::limit(auth()->user()->name, 15) }}</span>
                                <span class="text-xs text-slate-500">▾</span>
                            </button>
                            <div x-show="open" @click.outside="open = false"
                                 x-transition
                                 class="absolute right-0 top-12 w-52 bg-surface-100 border border-white/[0.08] rounded-xl shadow-card-hover p-2 z-50">
                                @if(auth()->user()->isAdmin())
                                <a href="/admin" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-slate-300 hover:bg-white/5 hover:text-white">
                                    ⚙️ Admin Panel
                                </a>
                                @endif
                                @if(auth()->user()->isJournalist() || auth()->user()->isAdmin())
                                <a href="{{ route('journalist.dashboard') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-slate-300 hover:bg-white/5 hover:text-white">
                                    ✍️ Dashboard Jurnalis
                                </a>
                                @endif
                                <hr class="border-white/[0.08] my-1" />
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-red-400 hover:bg-red-500/10 hover:text-red-300 text-left">
                                        🚪 Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest

                    {{-- Hamburger --}}
                    <button @click="menuOpen = !menuOpen"
                            class="md:hidden w-9 h-9 rounded-lg bg-white/[0.04] border border-white/[0.08] flex flex-col items-center justify-center gap-1.5 p-2"
                            aria-label="Toggle menu"
                            :aria-expanded="menuOpen">
                        <span class="block w-5 h-0.5 bg-white rounded transition-transform duration-300" :class="menuOpen ? 'rotate-45 translate-y-2' : ''"></span>
                        <span class="block w-5 h-0.5 bg-white rounded transition-opacity duration-300" :class="menuOpen ? 'opacity-0' : ''"></span>
                        <span class="block w-5 h-0.5 bg-white rounded transition-transform duration-300" :class="menuOpen ? '-rotate-45 -translate-y-2' : ''"></span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    {{-- Mobile Menu --}}
    <div x-show="menuOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="-translate-x-full opacity-0"
         x-transition:enter-end="translate-x-0 opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="translate-x-0 opacity-100"
         x-transition:leave-end="-translate-x-full opacity-0"
         class="fixed top-16 left-0 right-0 bottom-0 bg-surface/97 backdrop-blur-xl z-40 p-5 flex flex-col gap-2 overflow-y-auto md:hidden"
         role="dialog"
         aria-label="Menu navigasi mobile">
        <a href="{{ route('home') }}" class="px-4 py-3.5 rounded-xl border border-white/[0.08] text-white font-semibold">🏠 Beranda</a>
        @foreach(\App\Models\Category::active()->get() as $cat)
        <a href="{{ route('categories.show', $cat->slug) }}" class="px-4 py-3.5 rounded-xl border border-transparent text-slate-300 hover:border-white/[0.08] hover:text-white font-medium transition-all">
            {{ $cat->icon }} {{ $cat->name }}
        </a>
        @endforeach
        <div class="h-px bg-white/[0.08] my-2"></div>
        @guest
            <a href="{{ route('login') }}" class="px-4 py-3.5 rounded-xl bg-gradient-brand text-white font-semibold text-center">🔑 Masuk</a>
        @endguest
    </div>

    {{-- ===========================
         MAIN CONTENT
         =========================== --}}
    <main id="main-content" class="pt-16">
        @yield('content')
    </main>

    {{-- ===========================
         FOOTER
         =========================== --}}
    <footer class="bg-surface-100 border-t border-white/[0.07] mt-16" role="contentinfo">
        <div class="max-w-[1280px] mx-auto px-5 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                {{-- Brand --}}
                <div>
                    <div class="flex items-center gap-2.5 font-extrabold text-lg mb-4">
                        <div class="w-8 h-8 rounded-xl bg-gradient-brand flex items-center justify-center text-lg">⚡</div>
                        <span class="text-white">{{ config('app.name', 'BeritaAI') }}</span>
                    </div>
                    <p class="text-sm text-slate-500 leading-relaxed mb-5">
                        Portal berita real-time bertenaga kecerdasan buatan. Informasi terpercaya, cepat, dan relevan untuk Indonesia.
                    </p>
                    <div class="flex gap-2">
                        @foreach(['𝕏', '📷', '▶', '✈', '📡'] as $icon)
                        <a href="#" class="w-9 h-9 rounded-lg bg-white/[0.04] border border-white/[0.08] flex items-center justify-center text-slate-400 hover:bg-blue-500 hover:border-blue-500 hover:text-white transition-all duration-150">
                            {{ $icon }}
                        </a>
                        @endforeach
                    </div>
                </div>

                {{-- Categories --}}
                <div>
                    <div class="font-bold text-sm text-white mb-4">Kategori</div>
                    <div class="flex flex-col gap-2.5">
                        @foreach(\App\Models\Category::active()->get() as $cat)
                        <a href="{{ route('categories.show', $cat->slug) }}" class="text-sm text-slate-500 hover:text-blue-400 transition-colors">
                            {{ $cat->icon }} {{ $cat->name }}
                        </a>
                        @endforeach
                    </div>
                </div>

                {{-- Company --}}
                <div>
                    <div class="font-bold text-sm text-white mb-4">Perusahaan</div>
                    <div class="flex flex-col gap-2.5">
                        @foreach(['Tentang Kami', 'Redaksi', 'Karir', 'Advertise', 'Hubungi Kami'] as $link)
                        <a href="#" class="text-sm text-slate-500 hover:text-blue-400 transition-colors">{{ $link }}</a>
                        @endforeach
                    </div>
                </div>

                {{-- Newsletter --}}
                <div>
                    <div class="font-bold text-sm text-white mb-4">📧 Newsletter Harian</div>
                    <p class="text-sm text-slate-500 mb-4 leading-relaxed">Ringkasan AI dari 10 berita penting setiap pagi.</p>
                    <livewire:newsletter-subscribe />
                </div>
            </div>

            {{-- Bottom Bar --}}
            <div class="pt-6 border-t border-white/[0.07] flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-600">
                <span>© {{ date('Y') }} {{ config('app.name') }}. Hak cipta dilindungi undang-undang.</span>
                <div class="flex items-center gap-3">
                    <span class="px-2 py-1 rounded-md text-xs font-bold bg-purple-500/15 text-purple-400 border border-purple-500/25">🤖 AI Powered</span>
                    <span>Laravel {{ app()->version() }}</span>
                </div>
            </div>
        </div>
    </footer>

    {{-- Toast Notifications --}}
    <div id="toast-container"
         class="fixed top-20 right-5 z-[9999] flex flex-col gap-2.5 pointer-events-none"
         aria-live="polite">
    </div>

    {{-- Back to Top --}}
    <button id="back-to-top"
            class="fixed bottom-7 right-7 w-11 h-11 rounded-full bg-blue-600 text-white flex items-center justify-center shadow-glow-blue hover:-translate-y-1 transition-all duration-200 opacity-0 pointer-events-none z-40"
            aria-label="Kembali ke atas"
            title="Kembali ke atas">
        ↑
    </button>

    {{-- Livewire Scripts --}}
    @livewireScripts

    @stack('scripts')
</body>
</html>
