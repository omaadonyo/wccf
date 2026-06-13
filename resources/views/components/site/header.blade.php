<header class="fixed left-0 right-0 z-50 bg-transparent transition-all duration-300"
    :style="'top: ' + (announcementVisible ? '40px' : '0px')"
    :class="scrolled ? 'bg-white/95 backdrop-blur-md shadow-sm' : ''"
    x-init="$nextTick(() => { scrolled = window.scrollY > 80 }); window.addEventListener('scroll', () => { scrolled = window.scrollY > 80 }, { passive: true })">
    <nav class="container-large flex items-center justify-between px-6 py-4 lg:py-5" aria-label="Main navigation">
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
            <div class="w-10 h-10 rounded-full accent-gradient flex items-center justify-center">
                <span class="text-white font-heading font-bold text-lg">W</span>
            </div>
            <div class="hidden sm:block">
                <span class="font-heading font-bold text-xl leading-tight block" :class="scrolled ? 'text-primary' : 'text-white'">
                    WCCF
                </span>
                <span class="text-[10px] uppercase tracking-widest block -mt-0.5" :class="scrolled ? 'text-text-gray' : 'text-white/80'">
                    Fellowship
                </span>
            </div>
        </a>

        <div class="hidden lg:flex items-center gap-8">
            @php
                $navItems = [
                    'home' => 'Home',
                    'about' => 'About',
                    'programs' => 'Programs',
                    'impact' => 'Impact',
                    'stories' => 'Stories',
                    'news' => 'News',
                    'events' => 'Events',
                    'volunteer' => 'Volunteer',
                    'contact' => 'Contact',
                ];
            @endphp
            @foreach($navItems as $route => $label)
                <a href="{{ route($route) }}"
                   class="font-body text-sm font-semibold uppercase tracking-wider transition-colors duration-200 hover:text-primary-light relative group"
                   :class="scrolled ? 'text-text-dark' : 'text-white'">
                    {{ $label }}
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-primary-light transition-all duration-300 group-hover:w-full"></span>
                </a>
            @endforeach
        </div>

        <div class="flex items-center gap-4">
            <a href="{{ route('donate') }}" class="btn-primary text-xs px-6 py-2.5">
                Donate
                <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </a>
            <button @click="mobileOpen = !mobileOpen; if(mobileOpen) document.body.style.overflow = 'hidden'; else document.body.style.overflow = ''" class="lg:hidden p-2 -mr-2" :class="scrolled ? 'text-text-dark' : 'text-white'" aria-label="Toggle menu">
                <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </nav>
</header>

<div x-show="mobileOpen" x-cloak class="fixed inset-0 z-40 lg:hidden">
    <div x-show="mobileOpen" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="mobileOpen = false; document.body.style.overflow = ''"></div>
    <div x-show="mobileOpen" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full" class="absolute right-0 top-0 bottom-0 w-80 max-w-[85vw] bg-white shadow-2xl overflow-y-auto">
        <div class="flex items-center justify-between px-6 py-5 border-b border-border">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full accent-gradient flex items-center justify-center">
                    <span class="text-white font-heading font-bold text-sm">W</span>
                </div>
                <span class="font-heading font-bold text-lg text-primary">Menu</span>
            </div>
            <button @click="mobileOpen = false; document.body.style.overflow = ''" class="p-1.5 rounded-lg hover:bg-bg transition-colors text-text-gray">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="px-4 py-4 space-y-1">
            @foreach($navItems as $route => $label)
                <a href="{{ route($route) }}" @click="mobileOpen = false; document.body.style.overflow = ''" class="flex items-center gap-3 py-3 px-4 font-body font-semibold text-text-dark hover:bg-accent-rose/20 hover:text-primary rounded-xl transition-colors group">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary/20 group-hover:bg-primary transition-colors"></span>
                    {{ $label }}
                </a>
            @endforeach
        </div>
        <div class="px-4 py-4 border-t border-border mt-4">
            <a href="{{ route('volunteer') }}" @click="mobileOpen = false; document.body.style.overflow = ''" class="flex items-center gap-3 py-3 px-4 font-body font-semibold text-text-dark hover:bg-accent-rose/20 hover:text-primary rounded-xl transition-colors group">
                <span class="w-1.5 h-1.5 rounded-full bg-primary/20 group-hover:bg-primary transition-colors"></span>
                Volunteer
            </a>
            <a href="{{ route('donate') }}" @click="mobileOpen = false; document.body.style.overflow = ''" class="flex items-center justify-between mt-2 py-3 px-4 font-body font-bold text-white bg-primary hover:bg-primary-light rounded-xl transition-colors">
                <span>Donate Now</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</div>
