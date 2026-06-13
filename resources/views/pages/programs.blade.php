@extends('layouts.site')

@section('title', 'Our Programs')
@section('meta_description', 'Explore the programs and services of WCCF including Christian fellowship, seminars, charitable assistance, and member church support.')

@section('content')
<section class="relative min-h-[50vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/80 text-xs uppercase tracking-widest mb-6">
                Our Programs
            </div>
            <h1 class="heading-1 text-white mb-6 text-balance">Serving Communities Through Faith & Action</h1>
            <p class="body-large text-white/70 max-w-2xl">Discover our comprehensive programs designed to unite, support, and uplift the West Nile Christian community.</p>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-large px-6">
        <div class="text-center mb-16">
            <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Core Objectives</span>
            <h2 class="heading-2 mt-4 mb-6">Our Programs & Services</h2>
            <p class="body-large text-text-gray max-w-3xl mx-auto">Guided by our constitution, we are committed to serving our member churches and communities through these core programs.</p>
        </div>

        <div class="space-y-8">
            @foreach([
                ['num' => '01', 'title' => 'Christian Fellowship & Worship', 'desc' => 'To organize the West Nile Christian Community to fellowship with God through evangelism, praise and worship. We bring together over 70 member churches for annual fellowship gatherings.', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'from-primary to-primary-light', 'img' => 'https://images.unsplash.com/photo-1526976668912-1a811878dd87?w=800&q=80'],
                ['num' => '02', 'title' => 'Annual Fellowship Gatherings', 'desc' => 'To organize annual Christian Fellowship in the member Churches through our established Departments. These gatherings strengthen bonds and foster spiritual growth.', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'color' => 'from-primary-light to-primary', 'img' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&q=80'],
                ['num' => '03', 'title' => 'Seminars & Workshops', 'desc' => 'To organize seminars, workshops, conferences and other Christian related social and spiritual activities among our member churches, promoting education and spiritual development.', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'color' => 'from-primary to-primary-light', 'img' => 'https://images.unsplash.com/photo-1504711434969-e33886168d6c?w=800&q=80'],
                ['num' => '04', 'title' => 'Member Church Support', 'desc' => 'To support the established Departments and member churches in their social and faith based developmental efforts, providing resources and guidance.', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'color' => 'from-primary-light to-primary', 'img' => 'https://images.unsplash.com/photo-1438232997411-2a5e1b6e9b7e?w=800&q=80'],
                ['num' => '05', 'title' => 'Charitable Assistance', 'desc' => 'To render charitable assistance to the needy in the community in partnership with government institutions and other development agencies/organizations.', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'color' => 'from-primary to-primary-light', 'img' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=800&q=80'],
                ['num' => '06', 'title' => 'Database & Information Systems', 'desc' => 'To establish system database for keeping all relevant information of the Fellowship, ensuring efficient management and communication.', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'color' => 'from-primary-light to-primary', 'img' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=800&q=80'],
                ['num' => '07', 'title' => 'Additional Activities', 'desc' => 'To do any such activities as shall be deemed necessary from time to time by the Executive for the fulfilment of the objectives of the Fellowship.', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'color' => 'from-primary to-primary-light', 'img' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=800&q=80']
            ] as $program)
                <div class="group bg-bg rounded-2xl overflow-hidden card-shadow transition-all duration-500 hover:-translate-y-1" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="grid lg:grid-cols-3">
                        <div class="aspect-[16/9] lg:aspect-auto overflow-hidden">
                            <img src="{{ $program['img'] }}" alt="{{ $program['title'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        </div>
                        <div class="lg:col-span-2 p-8 lg:p-10 flex flex-col justify-center">
                            <div class="flex items-start gap-6">
                                <div class="flex items-center gap-4 shrink-0">
                                    <span class="font-heading text-4xl font-bold text-primary/20 group-hover:text-primary/30 transition-colors">{{ $program['num'] }}</span>
                                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br {{ $program['color'] }} flex items-center justify-center group-hover:scale-110 transition-transform">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $program['icon'] }}"/></svg>
                                    </div>
                                </div>
                                <div>
                                    <h3 class="font-heading text-2xl font-bold text-text-dark group-hover:text-primary mb-3 transition-colors">{{ $program['title'] }}</h3>
                                    <p class="text-text-gray body-text">{{ $program['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('components.site.sections.house-plan')

<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="text-center mb-12">
            <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Get Involved</span>
            <h2 class="heading-2 mt-4">Support Our Programs</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8 text-center">
            <div class="bg-white rounded-2xl p-8 card-shadow" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                <div class="w-16 h-16 mx-auto rounded-full accent-gradient flex items-center justify-center mb-5">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="font-heading text-xl font-bold mb-3">Donate</h3>
                <p class="text-text-gray text-small mb-6">Your financial support helps us sustain and expand our programs across all regions.</p>
                <a href="{{ route('donate') }}" class="btn-primary">Donate Now</a>
            </div>
            <div class="bg-white rounded-2xl p-8 card-shadow" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                <div class="w-16 h-16 mx-auto rounded-full accent-gradient flex items-center justify-center mb-5">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="font-heading text-xl font-bold mb-3">Volunteer</h3>
                <p class="text-text-gray text-small mb-6">Share your time and talents to support our fellowship activities and community outreach.</p>
                <a href="{{ route('volunteer') }}" class="btn-secondary">Sign Up</a>
            </div>
            <div class="bg-white rounded-2xl p-8 card-shadow" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                <div class="w-16 h-16 mx-auto rounded-full accent-gradient flex items-center justify-center mb-5">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <h3 class="font-heading text-xl font-bold mb-3">Partner</h3>
                <p class="text-text-gray text-small mb-6">Collaborate with us as an organization to amplify our collective impact.</p>
                <a href="{{ route('partner') }}" class="btn-secondary">Partner With Us</a>
            </div>
        </div>
    </div>
</section>
@endsection
