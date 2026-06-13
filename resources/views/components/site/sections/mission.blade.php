<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-gradient-to-br from-accent-rose to-primary/20 flex items-center justify-center">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&q=80" alt="WCCF Fellowship" class="w-full h-full object-cover opacity-60">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center p-8">
                            <div class="w-20 h-20 mx-auto rounded-full accent-gradient flex items-center justify-center mb-6 shadow-lg">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                            </div>
                            <p class="font-heading text-3xl text-white font-semibold leading-tight drop-shadow-lg">Uniting Over<br>70 Member Churches</p>
                            <p class="text-white/70 text-small mt-4 drop-shadow">Across Buganda, Busoga & Bunyoro regions</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-6 -right-6 w-32 h-32 bg-primary/5 rounded-2xl -z-10"></div>
            </div>

            <div x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Our Mission</span>
                <h2 class="heading-2 mt-4 mb-6 text-balance">To Discover United; Christian Centred Answers to the Current Challenges of Life</h2>
                <p class="body-text text-text-gray mb-8">
                    West Nile Christian Community Fellowship (WCCF) is a faith-based not-for-profit umbrella organization registered and limited by Guarantee. Incorporated by Uganda Registration Services Bureau (URSB) as Company Limited by guarantee under Registration No. 80020002936115.
                </p>
                <div class="grid gap-6">
                    @foreach([
                        ['icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Evangelism & Worship', 'desc' => 'Organizing the West Nile Christian community to fellowship through evangelism, praise and worship.'],
                        ['icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title' => 'Education & Seminars', 'desc' => 'Organizing seminars, workshops, conferences and other Christian related social and spiritual activities.'],
                        ['icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'title' => 'Charitable Assistance', 'desc' => 'Rendering charitable assistance to the needy in partnership with government institutions and development agencies.']
                    ] as $pillar)
                        <div class="flex gap-4 group cursor-pointer">
                            <div class="w-12 h-12 rounded-xl accent-gradient flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $pillar['icon'] }}"/></svg>
                            </div>
                            <div>
                                <h4 class="font-heading font-semibold text-lg text-text-dark">{{ $pillar['title'] }}</h4>
                                <p class="text-text-gray text-small">{{ $pillar['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
