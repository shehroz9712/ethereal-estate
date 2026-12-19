@props([
'dark' => false,
'activePage' => '',
])

@php
$links = [
'properties' => ['route' => 'properties.index', 'label' => 'MLS Listings'],
'commercial' => ['route' => 'commercial', 'label' => 'Commercial'],
'pre-construction' => ['route' => 'pre-construction', 'label' => 'Pre-Construction'],
'about' => ['route' => 'about', 'label' => 'Who We Are'],
'contact' => ['route' => 'contact', 'label' => 'Contact Us'],
'rebate' => ['route' => 'rebate-calculator', 'label' => 'Calculate Your Rebate'],
];
@endphp

@if ($dark)
<!-- ═══════════ TRANSPARENT DARK NAVBAR (Hero video mode) ═══════════ -->
<header id="site-navbar" class="absolute inset-x-0 top-0 z-50 flex items-center justify-between pl-2 sm:pl-3 lg:pl-4 pr-4 sm:pr-6 lg:pr-8 py-2.5 sm:py-3 transition-all duration-300">
    <!-- Logo (Hidden on homepage because BADA LOGO is placed in screen center) -->
    @if ($activePage !== 'home')
    <a href="{{ route('home') }}" class="shrink-0 group block">
        <img src="{{ asset('assets/images/logo.png') }}"
            alt="Ethereal Estates"
            class="h-14 sm:h-16 md:h-20 lg:h-24 w-auto object-contain transition-opacity duration-300 group-hover:opacity-85" />
    </a>

    <!-- Center Horizontal Search Bar (Triggers Search Modal) -->
    <div class="hidden md:flex flex-1 max-w-md mx-6">
        <button type="button"
            @click="openSearchModal()"
            class="w-full h-10 px-4 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white/75 hover:text-white flex items-center justify-between gap-3 text-xs transition-all cursor-pointer backdrop-blur-md">
            <span class="flex items-center gap-2.5 truncate">
                <i class="fa-solid fa-magnifying-glass text-[#c5983e] text-xs shrink-0"></i>
                <span class="truncate">City, community, developer, etc.</span>
            </span>
            <span class="w-6 h-6 rounded-full bg-[#c5983e] text-white flex items-center justify-center shrink-0">
                <i class="fa-solid fa-arrow-up rotate-45 text-[9px]"></i>
            </span>
        </button>
    </div>
    @else
    <div class="w-10"></div>
    @endif

    <!-- Right Side Header Actions: Save, Sign In / Sign Up (or My Account), and 2-Line Hamburger Menu -->
    <div class="flex items-center gap-2 sm:gap-3">
        @if ($activePage !== 'home')
        <button type="button"
            @click="openSearchModal()"
            class="md:hidden flex items-center justify-center w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-[#c5983e] cursor-pointer transition-colors"
            title="Search">
            <i class="fa-solid fa-magnifying-glass text-xs"></i>
        </button>
        @endif

        <!-- Save / Saved Properties -->
        <button type="button"
            @click="savedDrawerOpen = true"
            class="relative inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white hover:text-[#c5983e] text-[11px] uppercase tracking-wider font-medium transition-colors cursor-pointer"
            title="Saved Properties">
            <i class="fa-solid fa-heart text-xs text-[#c5983e]"></i>
            <span class="hidden sm:inline">Saved</span>
            <span class="px-1.5 py-0.2 rounded-full bg-[#c5983e] text-[9.5px] text-white font-bold"
                x-text="savedItems.length">0</span>
        </button>

        @auth
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#c5983e]/20 hover:bg-[#c5983e]/30 border border-[#c5983e] text-[#c5983e] text-[11px] uppercase tracking-wider font-bold transition-colors">
            <span class="w-1.5 h-1.5 rounded-full bg-[#c5983e]"></span>
            <span class="hidden sm:inline">My Account</span>
        </a>
        @else
        <a href="{{ route('login') }}"
            class="inline-flex items-center px-3 py-1.5 rounded-full border border-white/25 hover:border-[#c5983e] text-white hover:text-[#c5983e] text-[11px] uppercase tracking-wider font-semibold transition-colors">
            Sign In
        </a>
        <a href="{{ route('register') }}"
            class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-[#c5983e] hover:bg-[#b08432] text-white text-[11px] uppercase tracking-wider font-semibold transition-colors shadow-sm">
            Sign Up
        </a>
        @endauth

        <!-- 2-Line Hamburger Menu -->
        <button type="button"
            @click="menuOpen = !menuOpen"
            class="flex items-center justify-center w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white hover:text-[#c5983e] focus:outline-none cursor-pointer transition-colors shadow-sm"
            aria-label="Toggle Navigation Menu">
            <span x-show="!menuOpen" class="flex flex-col items-center justify-center gap-[6px] w-5">
                <span class="block w-5 h-[1.5px] bg-current rounded-full"></span>
                <span class="block w-5 h-[1.5px] bg-current rounded-full"></span>
            </span>
            <i x-show="menuOpen" x-cloak class="fa-solid fa-xmark text-lg"></i>
        </button>
    </div>
</header>

@else
<!-- ═══════════ LIGHT / STICKY NAVBAR ═══════════ -->
<header id="site-navbar" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all duration-300">
    <div class="flex items-center justify-between pl-2 sm:pl-3 lg:pl-4 pr-4 sm:pr-6 lg:pr-8 py-2.5 sm:py-3">

        <!-- Left: Logo -->
        <div class="flex items-center shrink-0">
            <a href="{{ route('home') }}" class="shrink-0 group block">
                <img src="{{ asset('assets/images/logo-dark.png') }}"
                    onerror="this.src='{{ asset('assets/images/logo.png') }}'"
                    alt="Ethereal Estates"
                    class="h-14 sm:h-16 md:h-20 lg:h-24 w-auto object-contain transition-opacity duration-300 group-hover:opacity-85" />
            </a>
        </div>

        <!-- Center Horizontal Search Bar (Triggers Search Modal) -->
        <div class="hidden md:flex flex-1 max-w-md mx-6">
            <button type="button"
                @click="openSearchModal()"
                class="w-full h-10 px-4 rounded-full bg-gray-50 hover:bg-gray-100 border border-gray-200 hover:border-[#c5983e]/60 text-gray-500 hover:text-gray-800 flex items-center justify-between gap-3 text-xs transition-all cursor-pointer shadow-2xs">
                <span class="flex items-center gap-2.5 truncate">
                    <i class="fa-solid fa-magnifying-glass text-[#c5983e] text-xs shrink-0"></i>
                    <span class="truncate">City, community, developer, etc.</span>
                </span>
                <span class="w-6 h-6 rounded-full bg-[#0b2112] text-[#c5983e] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-arrow-up rotate-45 text-[9px]"></i>
                </span>
            </button>
        </div>

        <!-- Right Utility Actions: Mobile Search + Save + Sign In / Sign Up (or My Account) + 2-line Hamburger Menu -->
        <div class="flex items-center gap-2 sm:gap-3 shrink-0">
            <button type="button"
                @click="openSearchModal()"
                class="md:hidden flex items-center justify-center w-9 h-9 rounded-full bg-gray-50 hover:bg-gray-100 border border-gray-200 text-[#c5983e] cursor-pointer transition-colors"
                title="Search">
                <i class="fa-solid fa-magnifying-glass text-xs"></i>
            </button>

            <!-- Save / Saved Properties -->
            <button type="button"
                @click="savedDrawerOpen = true"
                class="relative inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-gray-50 hover:bg-gray-100 border border-gray-200 text-gray-800 hover:text-[#c5983e] text-[11px] uppercase tracking-wider font-medium transition-colors cursor-pointer"
                title="Saved Properties">
                <i class="fa-solid fa-heart text-xs text-[#c5983e]"></i>
                <span class="hidden sm:inline">Saved</span>
                <span class="px-1.5 py-0.2 rounded-full bg-[#c5983e] text-[9.5px] text-white font-bold"
                    x-text="savedItems.length">0</span>
            </button>

            @auth
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#fdfaf4] hover:bg-[#f6efe1] border border-[#c5983e] text-[#c5983e] text-[11px] uppercase tracking-wider font-bold transition-colors shadow-2xs">
                <span class="w-1.5 h-1.5 rounded-full bg-[#c5983e]"></span>
                <span class="hidden sm:inline">My Account</span>
            </a>
            @else
            <a href="{{ route('login') }}"
                class="inline-flex items-center px-3 py-1.5 rounded-full border border-gray-300 hover:border-[#c5983e] text-gray-800 hover:text-[#c5983e] text-[11px] uppercase tracking-wider font-semibold transition-colors">
                Sign In
            </a>
            <a href="{{ route('register') }}"
                class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-[#0b2112] hover:bg-[#1a3823] text-white text-[11px] uppercase tracking-wider font-semibold transition-colors shadow-sm">
                Sign Up
            </a>
            @endauth

            <!-- 2-Line Hamburger Menu -->
            <button type="button"
                @click="menuOpen = !menuOpen"
                class="flex items-center justify-center w-10 h-10 rounded-full hover:bg-gray-100 text-gray-900 hover:text-[#c5983e] focus:outline-none cursor-pointer transition-colors"
                aria-label="Toggle Navigation Menu">
                <span x-show="!menuOpen" class="flex flex-col items-center justify-center gap-[6px] w-5">
                    <span class="block w-5 h-[1.5px] bg-current rounded-full"></span>
                    <span class="block w-5 h-[1.5px] bg-current rounded-full"></span>
                </span>
                <i x-show="menuOpen" x-cloak class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
    </div>
</header>
@endif

<!-- ═══════════ LUXURY SLIDE-OVER SIDEBAR MENU (WITH TRANSPARENT BLACK OVERLAY) ═══════════ -->
<div x-show="menuOpen"
    x-cloak
    @keydown.escape.window="menuOpen = false"
    class="fixed inset-0 z-[100] flex justify-end">

    <!-- Black Transparent Overlay (page visible behind, interaction disconnected) -->
    <div x-show="menuOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="menuOpen = false"
        class="fixed inset-0 bg-black/65 backdrop-blur-[2px]"></div>

    <!-- Right Slide-Over Sidebar Panel -->
    <aside x-show="menuOpen"
        x-transition:enter="transition ease-out duration-300 transform"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200 transform"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="relative z-10 w-[85vw] max-w-[360px] h-full bg-[#06130d] text-white border-l border-[#c5983e]/25 shadow-2xl flex flex-col justify-between overflow-y-auto px-6 py-6">

        <!-- Sidebar Header -->
        <div class="flex items-center justify-between pb-5 border-b border-white/10 shrink-0">
            <a href="{{ route('home') }}" @click="menuOpen = false" class="block">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Ethereal Estates" class="h-9 sm:h-10 w-auto object-contain" />
            </a>
            <button type="button"
                @click="menuOpen = false"
                class="w-9 h-9 rounded-full bg-white/5 hover:bg-white/15 border border-white/10 text-white/80 hover:text-[#c5983e] flex items-center justify-center transition-colors cursor-pointer"
                aria-label="Close Menu">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <!-- All Navigation Links -->
        <nav class="flex-1 py-6 space-y-1">
            @foreach ($links as $key => $link)
            <a href="{{ route($link['route']) }}"
                @click="menuOpen = false"
                class="group flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-fragment uppercase tracking-[0.08em] transition-all {{ $activePage === $key ? 'bg-[#c5983e]/15 text-[#c5983e]' : 'text-white/90 hover:bg-white/5 hover:text-[#c5983e]' }}">
                <span>{{ $link['label'] }}</span>
                <i class="fa-solid fa-arrow-up rotate-45 text-[10px] text-[#c5983e]/70 group-hover:text-[#c5983e] group-hover:translate-x-0.5 transition-all"></i>
            </a>
            @endforeach

            <button type="button"
                @click="menuOpen = false; savedDrawerOpen = true;"
                class="w-full group flex items-center justify-between px-3 py-2.5 rounded-lg text-sm font-fragment uppercase tracking-[0.08em] text-white/90 hover:bg-white/5 hover:text-[#c5983e] transition-all text-left cursor-pointer">
                <span>Saved Properties</span>
                <i class="fa-solid fa-arrow-up rotate-45 text-[10px] text-[#c5983e]/70 group-hover:text-[#c5983e] transition-all"></i>
            </button>

            <div class="my-3 border-t border-white/10"></div>

            <!-- <a href="{{ route('our-story') }}"
                @click="menuOpen = false"
                class="group flex items-center justify-between px-3 py-2 rounded-lg text-xs uppercase tracking-[0.14em] text-white/75 hover:bg-white/5 hover:text-[#c5983e] transition-all">
                <span>Our Story</span>
                <i class="fa-solid fa-arrow-up rotate-45 text-[9px] text-[#c5983e]/60 group-hover:text-[#c5983e]"></i>
            </a> -->
            <a href="{{ route('news.index') }}"
                @click="menuOpen = false"
                class="group flex items-center justify-between px-3 py-2 rounded-lg text-xs uppercase tracking-[0.14em] text-white/75 hover:bg-white/5 hover:text-[#c5983e] transition-all">
                <span>Ethereal Edit</span>
                <i class="fa-solid fa-arrow-up rotate-45 text-[9px] text-[#c5983e]/60 group-hover:text-[#c5983e]"></i>
            </a>
            <a href="{{ route('join-ethereal') }}"
                @click="menuOpen = false"
                class="group flex items-center justify-between px-3 py-2 rounded-lg text-xs uppercase tracking-[0.14em] text-white/75 hover:bg-white/5 hover:text-[#c5983e] transition-all">
                <span>Join Ethereal</span>
                <i class="fa-solid fa-arrow-up rotate-45 text-[9px] text-[#c5983e]/60 group-hover:text-[#c5983e]"></i>
            </a>
        </nav>

        <!-- Sidebar Bottom: Auth + 2 Office Addresses -->
        <div class="pt-5 border-t border-white/10 space-y-4 shrink-0">
            <!-- Sign In / Sign Up -->
            <div class="flex items-center gap-2.5">
                @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                    @click="menuOpen = false"
                    class="flex-1 text-center py-2 rounded-full bg-[#c5983e] hover:bg-[#b08432] text-white text-[11px] uppercase tracking-wider font-semibold transition-colors">
                    {{ auth()->user()->isAdmin() ? 'Admin Panel' : 'My Account' }}
                </a>
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-full border border-white/20 hover:border-red-400 text-white/80 hover:text-red-400 text-[11px] uppercase tracking-wider transition-colors cursor-pointer">
                        Sign Out
                    </button>
                </form>
                @else
                <a href="{{ route('login') }}"
                    class="flex-1 text-center py-2 rounded-full border border-white/25 hover:border-[#c5983e] text-white hover:text-[#c5983e] text-[11px] uppercase tracking-wider font-semibold transition-colors">
                    Sign In
                </a>
                <a href="{{ route('register') }}"
                    class="flex-1 text-center py-2 rounded-full bg-[#c5983e] hover:bg-[#b08432] text-white text-[11px] uppercase tracking-wider font-semibold transition-colors">
                    Sign Up
                </a>
                @endauth
            </div>

            <!-- 2 Office Addresses -->
            <div class="space-y-2.5 text-[10.5px] text-white/65 leading-relaxed pt-2 border-t border-white/10">
                <div class="flex items-start gap-2">
                    <i class="fa-solid fa-location-dot text-[#c5983e] mt-0.5 shrink-0"></i>
                    <div>
                        <span class="block uppercase tracking-[0.16em] text-[9px] text-[#c5983e] font-semibold">Mississauga Head Office</span>
                        <span>600 Matheson Blvd W, Unit 5, Mississauga, ON L5R 4C1</span>
                    </div>
                </div>
                <div class="flex items-start gap-2">
                    <i class="fa-solid fa-location-dot text-[#c5983e] mt-0.5 shrink-0"></i>
                    <div>
                        <span class="block uppercase tracking-[0.16em] text-[9px] text-[#c5983e] font-semibold">Toronto Advisory Office</span>
                        <span>1200 Bay Street, Suite 400, Toronto, ON M5R 2A5</span>
                    </div>
                </div>
                <div class="flex items-center justify-between pt-1 text-[10px] text-white/50">
                    <a href="mailto:office@etherealestates.ca" class="hover:text-[#c5983e] transition-colors">office@etherealestates.ca</a>
                    <a href="tel:+14373767611" class="hover:text-[#c5983e] transition-colors">+1 437-376-7611</a>
                </div>
            </div>
        </div>
    </aside>
</div>

{{-- COMMENTED OUT PER USER REQUEST: PREVIOUS FULLSCREEN LUXURY OVERLAY MENU
<!-- ═══════════ FULLSCREEN LUXURY OVERLAY MENU ═══════════ -->
<div x-show="menuOpen"
    x-cloak
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-[-10px]"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-[-10px]"
    class="fixed inset-0 z-[100] bg-[#06130d]/98 backdrop-blur-xl text-white flex flex-col justify-between pl-4 sm:pl-6 lg:pl-8 pr-6 sm:pr-8 lg:pr-10 py-6 sm:py-8 overflow-y-auto">

    <!-- Top Bar Inside Overlay -->
    <div class="flex items-center justify-between">
        <a href="{{ route('home') }}" @click="menuOpen = false" class="block">
<img src="{{ asset('assets/images/logo.png') }}" alt="Ethereal Estates" class="h-10 sm:h-12 md:h-14 w-auto" />
</a>
<button type="button"
    @click="menuOpen = false"
    class="text-white hover:text-[#c5983e] p-2 text-lg cursor-pointer">
    <i class="fa-solid fa-xmark text-xl"></i>
</button>
</div>

<!-- Main Navigation Links Grid -->
<div class="max-w-4xl mx-auto w-full py-8 sm:py-12 grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-4 sm:gap-y-6">
    <div class="space-y-3.5 sm:space-y-4 font-fragment text-base sm:text-lg lg:text-xl uppercase tracking-[0.06em]">
        <div>
            <a href="{{ route('pre-construction') }}" @click="menuOpen = false" class="inline-flex items-center gap-2.5 text-white/90 hover:text-[#c5983e] hover:translate-x-1 transition-all">
                Pre-Construction <i class="fa-solid fa-arrow-up rotate-45 text-xs text-[#c5983e]"></i>
            </a>
        </div>
        <div>
            <a href="{{ route('properties.index') }}" @click="menuOpen = false" class="inline-flex items-center gap-2.5 text-white/90 hover:text-[#c5983e] hover:translate-x-1 transition-all">
                MLS Listings <i class="fa-solid fa-arrow-up rotate-45 text-xs text-[#c5983e]"></i>
            </a>
        </div>
        <div>
            <button type="button" @click="menuOpen = false; savedDrawerOpen = true;" class="inline-flex items-center gap-2.5 text-white/90 hover:text-[#c5983e] hover:translate-x-1 transition-all text-left uppercase cursor-pointer">
                Saved Properties <i class="fa-solid fa-arrow-up rotate-45 text-xs text-[#c5983e]"></i>
            </button>
        </div>
        <div>
            <a href="{{ route('rebate-calculator') }}" @click="menuOpen = false" class="inline-flex items-center gap-2.5 text-white/90 hover:text-[#c5983e] hover:translate-x-1 transition-all">
                Rebate Calculator <i class="fa-solid fa-arrow-up rotate-45 text-xs text-[#c5983e]"></i>
            </a>
        </div>
    </div>

    <div class="space-y-3.5 sm:space-y-4 font-fragment text-base sm:text-lg lg:text-xl uppercase tracking-[0.06em]">
        <div>
            <a href="{{ route('about') }}" @click="menuOpen = false" class="inline-flex items-center gap-2.5 text-white/90 hover:text-[#c5983e] hover:translate-x-1 transition-all">
                Who We Are <i class="fa-solid fa-arrow-up rotate-45 text-xs text-[#c5983e]"></i>
            </a>
        </div>
        <div>
            <a href="{{ route('our-story') }}" @click="menuOpen = false" class="inline-flex items-center gap-2.5 text-white/90 hover:text-[#c5983e] hover:translate-x-1 transition-all">
                Our Story <i class="fa-solid fa-arrow-up rotate-45 text-xs text-[#c5983e]"></i>
            </a>
        </div>
        <div>
            <a href="{{ route('news.index') }}" @click="menuOpen = false" class="inline-flex items-center gap-2.5 text-white/90 hover:text-[#c5983e] hover:translate-x-1 transition-all">
                Ethereal Edit <i class="fa-solid fa-arrow-up rotate-45 text-xs text-[#c5983e]"></i>
            </a>
        </div>
        <div>
            <a href="{{ route('join-ethereal') }}" @click="menuOpen = false" class="inline-flex items-center gap-2.5 text-white/90 hover:text-[#c5983e] hover:translate-x-1 transition-all">
                Join Ethereal <i class="fa-solid fa-arrow-up rotate-45 text-xs text-[#c5983e]"></i>
            </a>
        </div>
        <div>
            <a href="{{ route('contact') }}" @click="menuOpen = false" class="inline-flex items-center gap-2.5 text-white/90 hover:text-[#c5983e] hover:translate-x-1 transition-all">
                Contact Us <i class="fa-solid fa-arrow-up rotate-45 text-xs text-[#c5983e]"></i>
            </a>
        </div>
    </div>
</div>

<!-- Bottom Info, 2 Office Addresses & Account Row -->
<div class="border-t border-white/10 pt-6 sm:pt-8 space-y-5 text-xs text-white/60 tracking-wider">
    <!-- 2 Office Addresses -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-[11px] leading-relaxed">
        <div class="flex items-start gap-2.5">
            <i class="fa-solid fa-location-dot text-[#c5983e] mt-0.5 shrink-0"></i>
            <div>
                <span class="block uppercase tracking-[0.18em] text-[10px] text-[#c5983e] font-semibold">Mississauga Head Office</span>
                <span class="text-white/75">600 Matheson Blvd W, Unit 5, Mississauga, ON L5R 4C1</span>
            </div>
        </div>
        <div class="flex items-start gap-2.5">
            <i class="fa-solid fa-location-dot text-[#c5983e] mt-0.5 shrink-0"></i>
            <div>
                <span class="block uppercase tracking-[0.18em] text-[10px] text-[#c5983e] font-semibold">Toronto Advisory Office</span>
                <span class="text-white/75">1200 Bay Street, Suite 400, Toronto, ON M5R 2A5</span>
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row items-center justify-between gap-4 pt-2 border-t border-white/10">
        <div class="flex items-center gap-6">
            <a href="mailto:office@etherealestates.ca" class="hover:text-[#c5983e] transition-colors">office@etherealestates.ca</a>
            <span>•</span>
            <a href="tel:+14373767611" class="hover:text-[#c5983e] transition-colors">+1 437-376-7611</a>
        </div>

        <div class="flex items-center gap-6 uppercase tracking-widest text-[11px]">
            @auth
            @if(auth()->user()->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="text-[#c5983e] font-semibold">Admin Panel</a>
            @else
            <a href="{{ route('user.dashboard') }}" class="text-[#c5983e] font-semibold">My Client Dashboard</a>
            @endif
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="hover:text-red-400 transition-colors cursor-pointer">Sign Out</button>
            </form>
            @else
            <a href="{{ route('login') }}" class="hover:text-[#c5983e] transition-colors">Sign In</a>
            <a href="{{ route('register') }}" class="text-[#c5983e] font-semibold hover:underline">Sign Up</a>
            @endauth
        </div>
    </div>
</div>
</div>
--}}