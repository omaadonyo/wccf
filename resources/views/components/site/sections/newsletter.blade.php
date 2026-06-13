<section class="section-padding accent-gradient relative overflow-hidden" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full bg-white blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-60 h-60 rounded-full bg-white blur-3xl"></div>
    </div>
    <div class="container-small px-6 relative text-center">
        <div class="w-16 h-16 mx-auto rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center mb-6">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
        </div>
        <h2 class="heading-2 text-white mb-4">Stay Connected</h2>
        <p class="body-large text-white/70 max-w-lg mx-auto mb-8">Subscribe to our newsletter to receive updates on fellowship activities, events, and community impact across Uganda.</p>
        <form class="max-w-md mx-auto flex gap-3" @submit.prevent>
            <input type="email" placeholder="Enter your email address" class="flex-1 px-5 py-3.5 rounded-xl border-0 bg-white/10 backdrop-blur-sm text-white placeholder-white/50 text-sm focus:outline-none focus:ring-2 focus:ring-accent-rose">
            <button type="submit" class="btn-primary-lg bg-white text-primary hover:bg-accent-rose shrink-0">
                Subscribe
                <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </form>
        <p class="text-white/50 text-xs mt-4">We respect your privacy. Unsubscribe at any time.</p>
    </div>
</section>
