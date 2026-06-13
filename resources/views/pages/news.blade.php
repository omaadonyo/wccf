@extends('layouts.site')

@section('title', 'News & Updates')
@section('meta_description', 'Stay updated with the latest news, events, and announcements from West Nile Christian Community Fellowship.')

@section('content')
<section class="relative min-h-[40vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1504711434969-e33886168d6c?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <h1 class="heading-1 text-white mb-6">News & Updates</h1>
            <p class="body-large text-white/70 max-w-2xl">Stay informed about the latest happenings in our fellowship community.</p>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-large px-6">
        <div class="grid lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <div class="flex flex-wrap gap-2 mb-10">
                    @foreach(['All', 'Fellowship', 'Community', 'Announcements', 'Events', 'Reports'] as $cat)
                        <button class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ $loop->first ? 'bg-primary text-white' : 'bg-bg text-text-gray hover:bg-accent-rose/20' }}">{{ $cat }}</button>
                    @endforeach
                </div>

                <div class="space-y-8">
                    @foreach([
                        ['title' => 'Annual Fellowship Gathering Brings Together 70+ Member Churches', 'date' => 'June 10, 2026', 'cat' => 'Fellowship', 'excerpt' => 'The annual Christian fellowship gathering saw unprecedented participation from member churches across all three regions, with powerful worship and teaching sessions.'],
                        ['title' => 'New Community Outreach Program Launches in Bunyoro Region', 'date' => 'May 28, 2026', 'cat' => 'Community', 'excerpt' => 'WCCF expands its reach with a new community development initiative serving the Bunyoro region, focusing on social and faith-based development.'],
                        ['title' => 'Constitutional Review Committee Established for 2026 Session', 'date' => 'May 15, 2026', 'cat' => 'Announcements', 'excerpt' => 'The Executive has established a committee to review and propose amendments to the Fellowship constitution, ensuring it continues to guide our operations effectively.'],
                        ['title' => 'Partnership Agreement Signed with Development Agency', 'date' => 'April 28, 2026', 'cat' => 'Community', 'excerpt' => 'WCCF has entered into a new partnership agreement with a development agency to enhance charitable assistance to the needy in our communities.'],
                        ['title' => 'Quarterly Prayer Conference Scheduled for July', 'date' => 'April 15, 2026', 'cat' => 'Events', 'excerpt' => 'Mark your calendars for our upcoming quarterly prayer conference, bringing together member churches for a time of worship, prayer, and fellowship.']
                    ] as $post)
                        <article class="group bg-bg rounded-2xl p-6 lg:p-8 card-shadow hover:accent-gradient hover:text-white transition-all duration-500" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                            <div class="flex items-center gap-3 text-xs uppercase tracking-wider mb-3">
                                <span class="font-semibold group-hover:text-accent-rose transition-colors">{{ $post['cat'] }}</span>
                                <span class="text-text-gray group-hover:text-white/50 transition-colors">•</span>
                                <span class="text-text-gray group-hover:text-white/50 transition-colors">{{ $post['date'] }}</span>
                            </div>
                            <h3 class="font-heading text-2xl font-bold text-text-dark group-hover:text-white mb-3 transition-colors">{{ $post['title'] }}</h3>
                            <p class="text-text-gray body-text group-hover:text-white/80 transition-colors">{{ $post['excerpt'] }}</p>
                            <div class="mt-4 flex items-center text-primary font-semibold text-sm uppercase tracking-wider group-hover:text-accent-rose group-hover:gap-2 transition-all">
                                Read More
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="flex justify-center mt-12 gap-2">
                    <button class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold">1</button>
                    <button class="px-4 py-2 rounded-lg bg-bg text-text-gray hover:bg-accent-rose/20 text-sm font-semibold">2</button>
                    <button class="px-4 py-2 rounded-lg bg-bg text-text-gray hover:bg-accent-rose/20 text-sm font-semibold">3</button>
                    <button class="px-4 py-2 rounded-lg bg-bg text-text-gray hover:bg-accent-rose/20 text-sm font-semibold">Next →</button>
                </div>
            </div>

            <div class="space-y-8">
                <div class="bg-bg rounded-2xl p-6 card-shadow">
                    <h3 class="font-heading text-xl font-bold mb-4">Search</h3>
                    <input type="text" placeholder="Search news..." class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary">
                </div>

                <div class="bg-bg rounded-2xl p-6 card-shadow">
                    <h3 class="font-heading text-xl font-bold mb-4">Categories</h3>
                    <ul class="space-y-2">
                        @foreach(['Fellowship' => 12, 'Community' => 8, 'Announcements' => 6, 'Events' => 5, 'Reports' => 3] as $cat => $count)
                            <li class="flex justify-between items-center py-2 border-b border-border/50 last:border-0">
                                <a href="#" class="text-text-gray hover:text-primary text-small transition-colors">{{ $cat }}</a>
                                <span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full font-semibold">{{ $count }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="accent-gradient rounded-2xl p-6 text-white card-shadow">
                    <h3 class="font-heading text-xl font-bold mb-3">Stay Updated</h3>
                    <p class="text-white/70 text-small mb-4">Subscribe to receive the latest news directly in your inbox.</p>
                    <input type="email" placeholder="Your email" class="w-full px-4 py-3 rounded-xl border-0 bg-white/10 backdrop-blur-sm text-white placeholder-white/50 text-sm mb-3 focus:outline-none focus:ring-2 focus:ring-accent-rose">
                    <button class="w-full btn-primary-lg bg-white text-primary hover:bg-accent-rose">Subscribe</button>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
