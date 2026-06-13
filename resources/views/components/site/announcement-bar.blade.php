<div x-show="announcementVisible" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="-translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-y-0" x-transition:leave-end="-translate-y-full" class="fixed top-0 left-0 right-0 z-[60] bg-primary-dark text-white text-small py-2.5 px-6 shadow-lg">
    <div class="container-large flex items-center justify-between gap-4 mx-auto">
        <div class="flex items-center gap-2">
            <span class="flex h-2 w-2 rounded-full bg-warning animate-pulse"></span>
            <span class="font-semibold">URGENT:</span>
            <span class="hidden sm:inline">Help us reach our fundraising goal to support 5,000 families in need this year.</span>
            <span class="sm:hidden">Support 5,000 families in need.</span>
        </div>
        <div class="flex items-center gap-4 shrink-0">
            <div class="hidden md:flex items-center gap-2">
                <div class="w-32 h-1.5 bg-white/20 rounded-full overflow-hidden">
                    <div class="h-full bg-warning rounded-full" style="width: 68%"></div>
                </div>
                <span class="text-white/80 text-xs font-semibold">68%</span>
            </div>
            <a href="{{ route('donate') }}" class="text-xs font-bold uppercase tracking-wider text-warning hover:text-white transition-colors shrink-0">Donate Now →</a>
            <button @click="announcementVisible = false" class="text-white/60 hover:text-white transition-colors shrink-0" aria-label="Close announcement">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>
</div>
