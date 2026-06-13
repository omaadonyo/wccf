<footer class="bg-primary-dark text-white">
    <div class="container-large px-6 py-16 lg:py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-12 lg:gap-8">
            <div class="lg:col-span-2">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 rounded-full bg-white/10 flex items-center justify-center">
                        <span class="text-white font-heading font-bold text-xl">W</span>
                    </div>
                    <div>
                        <span class="font-heading font-bold text-2xl leading-tight block text-white">WCCF</span>
                        <span class="text-[10px] uppercase tracking-widest block text-accent-rose">West Nile Christian Community Fellowship</span>
                    </div>
                </div>
                <p class="text-white/70 text-small leading-relaxed max-w-md mb-6">
                    A faith-based not-for-profit umbrella organization uniting over 70 member churches across Buganda, Busoga and Bunyoro regions since 1990.
                </p>
                <div class="flex gap-3">
                    @foreach(['facebook', 'twitter', 'instagram', 'youtube', 'linkedin'] as $social)
                        <a href="#" class="w-10 h-10 rounded-full border border-white/20 flex items-center justify-center text-white/60 hover:text-white hover:bg-white/10 transition-all" aria-label="{{ ucfirst($social) }}">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2C6.477 2 2 6.477 2 12c0 5.523 4.477 10 10 10s10-4.477 10-10c0-5.523-4.477-10-10-10z"/>
                            </svg>
                        </a>
                    @endforeach
                </div>
            </div>

            <div>
                <h4 class="font-heading font-semibold text-lg text-white mb-6">Quick Links</h4>
                <ul class="space-y-3">
                    @foreach([['route' => 'about', 'label' => 'About Us'], ['route' => 'programs', 'label' => 'Our Programs'], ['route' => 'impact', 'label' => 'Our Impact'], ['route' => 'stories', 'label' => 'Success Stories'], ['route' => 'news', 'label' => 'News & Updates'], ['route' => 'events', 'label' => 'Events']] as $link)
                        <li>
                            <a href="{{ route($link['route']) }}" class="text-white/60 hover:text-accent-rose text-small transition-colors">{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="font-heading font-semibold text-lg text-white mb-6">Get Involved</h4>
                <ul class="space-y-3">
                    @foreach([['route' => 'volunteer', 'label' => 'Volunteer'], ['route' => 'donate', 'label' => 'Donate'], ['route' => 'partner', 'label' => 'Partner With Us'], ['route' => 'gallery', 'label' => 'Gallery']] as $link)
                        <li>
                            <a href="{{ route($link['route']) }}" class="text-white/60 hover:text-accent-rose text-small transition-colors">{{ $link['label'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h4 class="font-heading font-semibold text-lg text-white mb-6">Contact</h4>
                <ul class="space-y-4 text-white/60 text-small">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-accent-rose" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Kyebando, Kampala, Uganda</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-accent-rose" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <span>info@wccfuganda.org</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-accent-rose" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>+256 (0) 700 000 000</span>
                    </li>
                </ul>
            </div>
        </div>

        <hr class="border-white/10 my-10">

        <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-white/40 text-xs">
            <p>&copy; {{ date('Y') }} West Nile Christian Community Fellowship Ltd. All rights reserved. Registration No. 80020002936115</p>
            <div class="flex gap-6">
                <a href="#" class="hover:text-white/60 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-white/60 transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
