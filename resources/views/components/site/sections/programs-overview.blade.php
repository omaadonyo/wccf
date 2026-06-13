<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-large px-6">
        <div class="text-center mb-16">
            <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Our Programs</span>
            <h2 class="heading-2 text-text-dark mt-4">Serving Communities Through Faith</h2>
            <p class="body-large text-text-gray max-w-2xl mx-auto mt-4">Guided by our constitution, we support member churches and communities through various social and faith-based developmental efforts.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197', 'title' => 'Christian Fellowship', 'desc' => 'Organizing annual Christian Fellowship in member Churches through our established Departments.', 'color' => 'from-primary to-primary-light', 'img' => 'https://images.unsplash.com/photo-1526976668912-1a811878dd87?w=600&q=80'],
                ['icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title' => 'Seminars & Workshops', 'desc' => 'Organizing seminars, workshops, conferences and other Christian related social and spiritual activities.', 'color' => 'from-primary-light to-primary', 'img' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&q=80'],
                ['icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'title' => 'Charitable Assistance', 'desc' => 'Rendering charitable assistance to the needy in the community in partnership with government and development agencies.', 'color' => 'from-primary to-primary-light', 'img' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=600&q=80'],
                ['icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'title' => 'Member Church Support', 'desc' => 'Supporting established Departments and member churches in their social and faith-based developmental efforts.', 'color' => 'from-primary-light to-primary', 'img' => 'https://images.unsplash.com/photo-1438232997411-2a5e1b6e9b7e?w=600&q=80'],
                ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'title' => 'Database & Records', 'desc' => 'Establishing a system database for keeping all relevant information of the Fellowship.', 'color' => 'from-primary to-primary-light', 'img' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=600&q=80'],
                ['icon' => 'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Evangelism & Outreach', 'desc' => 'Organizing the community to fellowship with God through evangelism, praise and worship.', 'color' => 'from-primary-light to-primary', 'img' => 'https://images.unsplash.com/photo-1478147427282-58a87a120781?w=600&q=80']
            ] as $program)
                <a href="{{ route('programs') }}" class="group relative bg-white rounded-2xl overflow-hidden card-shadow transition-all duration-500 hover:-translate-y-1" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="aspect-[16/9] overflow-hidden">
                        <img src="{{ $program['img'] }}" alt="{{ $program['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    </div>
                    <div class="p-8 -mt-16 relative z-10">
                        <div class="w-14 h-14 rounded-xl bg-gradient-to-br {{ $program['color'] }} flex items-center justify-center mb-5 group-hover:scale-110 transition-transform shadow-lg">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $program['icon'] }}"/></svg>
                        </div>
                        <h3 class="font-heading text-2xl font-bold text-white mb-3 drop-shadow-lg">{{ $program['title'] }}</h3>
                        <p class="text-white/80 text-small leading-relaxed drop-shadow">{{ $program['desc'] }}</p>
                        <div class="mt-6 flex items-center text-accent-rose font-semibold text-sm uppercase tracking-wider group-hover:gap-2 transition-all">
                            Learn More
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="text-center mt-12" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
            <a href="{{ route('programs') }}" class="btn-primary-lg">View All Programs</a>
        </div>
    </div>
</section>
