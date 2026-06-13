@extends('layouts.site')

@section('title', 'Our Impact')
@section('meta_description', 'Discover the impact of WCCF across Uganda - statistics, success stories, and financial transparency.')

@section('content')
<section class="relative min-h-[50vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/80 text-xs uppercase tracking-widest mb-6">
                Our Impact
            </div>
            <h1 class="heading-1 text-white mb-6 text-balance">Measuring Our Impact, Sharing Our Progress</h1>
            <p class="body-large text-white/70 max-w-2xl">Transparency and accountability are at the heart of everything we do.</p>
        </div>
    </div>
</section>

@include('components.site.sections.impact-metrics')

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Regional Reach</span>
        <h2 class="heading-2 mt-4 mb-12">Where We Serve</h2>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach([
                ['region' => 'Buganda Region', 'churches' => 'Primary Reach', 'desc' => 'Our largest concentration of member churches, including St. Francis Chapel Makerere and St. Phillips Church Kyebando.', 'color' => 'from-primary to-primary-light'],
                ['region' => 'Busoga Region', 'churches' => 'Active Programs', 'desc' => 'Growing network of member churches with active fellowship and community programs.', 'color' => 'from-primary-light to-primary'],
                ['region' => 'Bunyoro Region', 'churches' => 'Expanding Presence', 'desc' => 'Newest region of operation with expanding fellowship activities and church partnerships.', 'color' => 'from-primary to-primary-light']
            ] as $region)
                <div class="bg-bg rounded-2xl p-8 border border-border/50 hover:border-primary/20 hover:shadow-lg transition-all group" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br {{ $region['color'] }} flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="font-heading text-2xl font-bold text-text-dark mb-2">{{ $region['region'] }}</h3>
                    <span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-semibold mb-3">{{ $region['churches'] }}</span>
                    <p class="text-text-gray text-small">{{ $region['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Success Stories</span>
        <h2 class="heading-2 mt-4 mb-12">Transforming Lives</h2>
        <div class="grid md:grid-cols-2 gap-8">
            @foreach([
                ['title' => 'From Three Churches to a Movement', 'desc' => 'What began with just three member churches—St. Francis Chapel Makerere, St. Paul Church Okuvu, and St. John\'s Church Entebbe—has grown to over 70 member churches across three regions.', 'initiative' => 'Church Expansion'],
                ['title' => 'Overcoming Language Barriers', 'desc' => 'Our fellowship enables West Nile community members to worship in their own languages, ensuring that language is no longer a barrier to spiritual growth and community connection.', 'initiative' => 'Language Inclusion'],
                ['title' => 'Community Charitable Support', 'desc' => 'Through partnerships with government institutions and development agencies, we provide charitable assistance to the needy in our communities, demonstrating God\'s love in action.', 'initiative' => 'Charitable Outreach'],
                ['title' => 'Strengthening Member Churches', 'desc' => 'Our departments support member churches in their social and faith-based developmental efforts, helping them grow and serve their communities more effectively.', 'initiative' => 'Church Development']
            ] as $story)
                <div class="bg-white rounded-2xl p-8 card-shadow group hover:-translate-y-1 transition-all duration-500" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <span class="text-primary text-xs uppercase tracking-wider font-semibold">{{ $story['initiative'] }}</span>
                    <h3 class="font-heading text-xl font-bold text-text-dark mt-2 mb-3 group-hover:text-primary transition-colors">{{ $story['title'] }}</h3>
                    <p class="text-text-gray text-small">{{ $story['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Transparency</span>
        <h2 class="heading-2 mt-4 mb-6">Financial Accountability</h2>
        <p class="body-large text-text-gray max-w-2xl mb-12">As a registered organization under Uganda Registration Services Bureau, we are committed to the highest standards of financial transparency and accountability.</p>
        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-bg rounded-2xl p-8 border border-border/50">
                <h3 class="font-heading text-xl font-bold mb-4">Annual Reports</h3>
                <p class="text-text-gray text-small mb-6">Access our annual reports and financial statements to see how your support is making a difference.</p>
                <a href="{{ route('contact') }}" class="btn-primary">Request Reports</a>
            </div>
            <div class="bg-bg rounded-2xl p-8 border border-border/50">
                <h3 class="font-heading text-xl font-bold mb-4">Downloads</h3>
                <p class="text-text-gray text-small mb-6">Download our constitution, reports, and other official documents.</p>
                <a href="{{ route('contact') }}" class="btn-secondary">Download Documents</a>
            </div>
        </div>
    </div>
</section>

@include('components.site.sections.newsletter')
@endsection
