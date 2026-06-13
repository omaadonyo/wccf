<section class="relative h-[450px] lg:h-[550px] flex items-center justify-center overflow-hidden bg-primary-dark" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1920&q=80')] bg-fixed bg-cover bg-center opacity-40"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-primary-dark/60 to-primary/60"></div>
    
    <!-- Decorative elements -->
    <div class="absolute top-10 left-10 w-32 h-32 border border-white/10 rounded-full"></div>
    <div class="absolute bottom-10 right-10 w-48 h-48 border border-white/5 rounded-full"></div>
    
    <div class="relative text-center px-6" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/80 text-xs uppercase tracking-widest mb-6">
            <span class="w-2 h-2 bg-warning rounded-full animate-pulse"></span>
            Join Us in Making a Difference
        </div>
        <h2 class="heading-2 text-white mb-6 drop-shadow-lg">Together, We Can Transform Communities</h2>
        <p class="body-large text-white/70 max-w-xl mx-auto mb-8">Your support helps us continue our mission of uniting communities through faith and serving the needy across Uganda.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('donate') }}" class="btn-primary-lg">
                Support Our Mission
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </a>
            <a href="{{ route('volunteer') }}" class="btn-outline-rose">Become a Volunteer</a>
        </div>
    </div>
</section>
