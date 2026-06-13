<section class="accent-gradient section-padding relative overflow-hidden" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in x-data="{ 
    counters: { countries: 0, projects: 0, volunteers: 0, livesImpacted: 0, schools: 0, waterSystems: 0 },
    init() {
        const final = { countries: 5, projects: 128, volunteers: 2450, livesImpacted: 50000, schools: 15, waterSystems: 42 };
        const animate = (key, target) => {
            let current = 0;
            const step = Math.ceil(target / 60);
            const interval = setInterval(() => {
                current += step;
                if (current >= target) { this.counters[key] = target; clearInterval(interval); }
                else this.counters[key] = current;
            }, 25);
        };
        this.$nextTick(() => {
            Object.entries(final).forEach(([key, val]) => animate(key, val));
        });
    }
}">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-10 w-64 h-64 rounded-full bg-white blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 rounded-full bg-white blur-3xl"></div>
    </div>

    <div class="container-large px-6 relative">
        <div class="text-center mb-16">
            <span class="text-accent-rose font-semibold text-sm uppercase tracking-[0.2em]">Our Impact</span>
            <h2 class="heading-2 text-white mt-4">Transforming Lives Across Uganda</h2>
            <p class="body-large text-white/70 max-w-2xl mx-auto mt-4">Since our founding in 1990, we have been committed to serving communities and spreading the Gospel.</p>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-16">
            @foreach([
                ['key' => 'countries', 'label' => 'Countries Served', 'suffix' => '', 'icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['key' => 'projects', 'label' => 'Projects Completed', 'suffix' => '+', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                ['key' => 'volunteers', 'label' => 'Active Volunteers', 'suffix' => '+', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                ['key' => 'livesImpacted', 'label' => 'Lives Impacted', 'suffix' => '+', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                ['key' => 'schools', 'label' => 'Schools Built', 'suffix' => '', 'icon' => 'M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z'],
                ['key' => 'waterSystems', 'label' => 'Water Systems', 'suffix' => '+', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z']
            ] as $stat)
                <div class="text-center group" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="flex items-center justify-center gap-3 mb-4">
                        <svg class="w-8 h-8 text-accent-rose" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $stat['icon'] }}"/></svg>
                    </div>
                    <div class="text-5xl lg:text-6xl font-heading font-bold text-white mb-2" x-text="counters.{{ $stat['key'] }}.toLocaleString()">0</div>
                    <span class="text-accent-rose font-heading text-2xl font-bold">{{ $stat['suffix'] }}</span>
                    <p class="text-white/60 text-small uppercase tracking-wider mt-2">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-16 relative" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                <div class="grid lg:grid-cols-4 gap-4 text-center text-white/80 text-small">
                    <div class="p-4 rounded-xl bg-white/5">
                        <div class="w-10 h-10 mx-auto rounded-full bg-white/10 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-accent-rose" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="block font-semibold text-white">Buganda Region</span>
                        <span class="text-accent-rose text-xs">Primary Reach · St. Phillips Kyebando</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white/5">
                        <div class="w-10 h-10 mx-auto rounded-full bg-white/10 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-accent-rose" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="block font-semibold text-white">Busoga Region</span>
                        <span class="text-accent-rose text-xs">Active Programs</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white/5">
                        <div class="w-10 h-10 mx-auto rounded-full bg-white/10 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-accent-rose" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="block font-semibold text-white">Bunyoro Region</span>
                        <span class="text-accent-rose text-xs">Growing Presence</span>
                    </div>
                    <div class="p-4 rounded-xl bg-white/5">
                        <div class="w-10 h-10 mx-auto rounded-full bg-white/10 flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-accent-rose" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <span class="block font-semibold text-white">70+ Member Churches</span>
                        <span class="text-accent-rose text-xs">United in Faith</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
