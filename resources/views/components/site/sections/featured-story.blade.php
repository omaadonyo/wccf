<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="grid lg:grid-cols-2 rounded-2xl overflow-hidden card-shadow">
            <div class="aspect-[4/3] lg:aspect-auto bg-gradient-to-br from-primary to-primary-light flex items-center justify-center p-12 relative">
                <img src="https://images.unsplash.com/photo-1478147427282-58a87a120781?w=800&q=80" alt="Community gathering" class="absolute inset-0 w-full h-full object-cover opacity-30">
                <div class="relative text-center">
                    <div class="w-16 h-16 mx-auto rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mb-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <p class="font-heading text-3xl text-white font-semibold leading-tight drop-shadow-lg">Transforming Communities<br>Through Faith & Action</p>
                    <p class="text-white/60 text-small mt-4">Since 1990 · Over 70 Churches United</p>
                </div>
            </div>
            <div class="p-10 lg:p-14 flex flex-col justify-center">
                <span class="text-primary font-semibold text-xs uppercase tracking-[0.2em]">Featured Story</span>
                <h3 class="font-heading text-3xl font-bold text-text-dark mt-3 mb-4">From Fellowship to Community Transformation</h3>
                <p class="body-text text-text-gray mb-6">
                    What began as a small fellowship of three member churches — St. Francis Chapel Makerere, St. Paul Church Okuvu, and St. John's Church Entebbe — has grown into a movement encompassing over 70 churches across three regions. Our story is one of faith, unity, and unwavering commitment to serving God and community.
                </p>
                <blockquote class="border-l-4 border-primary pl-6 py-2 mb-6 bg-accent-rose/10 rounded-r-xl">
                    <p class="font-heading text-xl italic text-text-dark">"Not giving up meeting together, as some are in the habit of doing, but encouraging one another—and all the more as you see the Day approaching."</p>
                    <cite class="text-text-gray text-small mt-2 block font-semibold">— Hebrews 10:25 (NIV) — Our Anchor Scripture</cite>
                </blockquote>
                <a href="{{ route('stories') }}" class="btn-secondary self-start">
                    Read Full Story
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>
