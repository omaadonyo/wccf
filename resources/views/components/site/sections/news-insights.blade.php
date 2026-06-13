<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-large px-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-16">
            <div>
                <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">News & Insights</span>
                <h2 class="heading-2 text-text-dark mt-4">Latest Updates</h2>
                <p class="body-large text-text-gray max-w-xl mt-2">Stay informed about our fellowship activities, events, and community impact across Uganda.</p>
            </div>
            <a href="{{ route('news') }}" class="btn-secondary shrink-0">View All News</a>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @foreach([
                ['category' => 'Fellowship', 'date' => 'June 10, 2026', 'title' => 'Annual Fellowship Gathering Brings Together 70+ Member Churches', 'excerpt' => 'The annual Christian fellowship gathering saw unprecedented participation from member churches across all three regions.', 'color' => 'from-primary to-primary-light', 'img' => 'https://images.unsplash.com/photo-1526976668912-1a811878dd87?w=600&q=80'],
                ['category' => 'Community', 'date' => 'May 28, 2026', 'title' => 'New Community Outreach Program Launches in Bunyoro Region', 'excerpt' => 'WCCF expands its reach with a new community development initiative serving the Bunyoro region.', 'color' => 'from-primary-light to-primary', 'img' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=600&q=80'],
                ['category' => 'Announcement', 'date' => 'May 15, 2026', 'title' => 'Constitutional Review Committee Established for 2026 Session', 'excerpt' => 'The Executive has established a committee to review and propose amendments to the Fellowship constitution.', 'color' => 'from-primary to-primary-light', 'img' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=600&q=80']
            ] as $post)
                <a href="{{ route('news') }}" class="group bg-white rounded-2xl overflow-hidden card-shadow transition-all duration-500 hover:-translate-y-1" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="aspect-[16/9] overflow-hidden">
                        <img src="{{ $post['img'] }}" alt="{{ $post['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-3 text-xs uppercase tracking-wider mb-3">
                            <span class="text-primary font-semibold">{{ $post['category'] }}</span>
                            <span class="text-text-gray">•</span>
                            <span class="text-text-gray">{{ $post['date'] }}</span>
                        </div>
                        <h3 class="font-heading text-xl font-bold text-text-dark mb-3 group-hover:text-primary transition-colors">{{ $post['title'] }}</h3>
                        <p class="text-text-gray text-small">{{ $post['excerpt'] }}</p>
                        <div class="mt-4 flex items-center text-primary font-semibold text-sm uppercase tracking-wider group-hover:gap-2 transition-all">
                            Read More
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
