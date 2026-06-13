@extends('layouts.site')

@section('title', 'Success Stories')
@section('meta_description', 'Read inspiring stories of faith, transformation, and community impact from WCCF\'s work across Uganda.')

@section('content')
<section class="relative min-h-[50vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/80 text-xs uppercase tracking-widest mb-6">
                Stories
            </div>
            <h1 class="heading-1 text-white mb-6 text-balance">Stories of Faith & Transformation</h1>
            <p class="body-large text-white/70 max-w-2xl">Discover how God is working through our fellowship to transform lives and communities.</p>
        </div>
    </div>
</section>

@include('components.site.sections.featured-story')

<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-large px-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-12">
            <div>
                <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">All Stories</span>
                <h2 class="heading-2 mt-4">More Stories</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach(['All', 'Beneficiary', 'Volunteer', 'Partner', 'Community'] as $filter)
                    <button class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ $loop->first ? 'bg-primary text-white' : 'bg-white text-text-gray hover:bg-accent-rose/20' }}">{{ $filter }}</button>
                @endforeach
            </div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'A Journey of Faith from LCCF to WCCF', 'excerpt' => 'The transformation from Lugbara Christian Community Fellowship to West Nile Christian Community Fellowship represents a journey of growth and unity.', 'type' => 'Beneficiary', 'color' => 'from-primary to-primary-light'],
                ['title' => 'Volunteering: A Heart of Service', 'excerpt' => 'Our volunteers share their experiences of serving the West Nile Christian community and the joy of fellowship.', 'type' => 'Volunteer', 'color' => 'from-primary-light to-primary'],
                ['title' => 'Partnering for Greater Impact', 'excerpt' => 'How our partnerships with government institutions and development agencies amplify our charitable work.', 'type' => 'Partner', 'color' => 'from-primary to-primary-light'],
                ['title' => 'Worshiping in Our Heart Languages', 'excerpt' => 'The importance of worshiping in one\'s own language and how WCCF makes this possible for the West Nile community.', 'type' => 'Beneficiary', 'color' => 'from-primary-light to-primary'],
                ['title' => 'Building Families, Building Faith', 'excerpt' => 'Our focus on building lovely families as a core value and how it strengthens our community.', 'type' => 'Community', 'color' => 'from-primary to-primary-light'],
                ['title' => 'The Annual Fellowship Gathering', 'excerpt' => 'Highlights from our annual Christian Fellowship gatherings that bring together over 70 member churches.', 'type' => 'Community', 'color' => 'from-primary-light to-primary']
            ] as $story)
                <div class="group bg-white rounded-2xl overflow-hidden card-shadow transition-all duration-500 hover:-translate-y-1" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="aspect-[16/9] bg-gradient-to-br {{ $story['color'] }} flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <div class="p-6">
                        <span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-semibold mb-3">{{ $story['type'] }}</span>
                        <h3 class="font-heading text-xl font-bold text-text-dark mb-3 group-hover:text-primary transition-colors">{{ $story['title'] }}</h3>
                        <p class="text-text-gray text-small">{{ $story['excerpt'] }}</p>
                        <div class="mt-4 flex items-center text-primary font-semibold text-sm uppercase tracking-wider group-hover:gap-2 transition-all">
                            Read Story
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-12" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
            <button class="btn-primary-lg">Load More Stories</button>
        </div>
    </div>
</section>

@include('components.site.sections.newsletter')
@endsection
