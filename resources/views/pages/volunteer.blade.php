@extends('layouts.site')

@section('title', 'Volunteer With Us')
@section('meta_description', 'Join WCCF as a volunteer and make a difference in communities across Uganda. Share your time and talents.')

@section('content')
<section class="relative min-h-[50vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/80 text-xs uppercase tracking-widest mb-6">
                Volunteer
            </div>
            <h1 class="heading-1 text-white mb-6">Share Your Time, Make a Difference</h1>
            <p class="body-large text-white/70 max-w-2xl">Your skills and passion can help us serve communities and spread the Gospel.</p>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="grid lg:grid-cols-2 gap-16 items-center mb-20">
            <div>
                <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Why Volunteer</span>
                <h2 class="heading-2 mt-4 mb-6">Benefits of Volunteering with WCCF</h2>
                <ul class="space-y-4">
                    @foreach([
                        'Be part of a vibrant Christian community spanning over 70 member churches',
                        'Develop leadership and ministry skills through hands-on experience',
                        'Make meaningful connections with fellow believers across Uganda',
                        'Contribute to charitable work that transforms communities',
                        'Grow spiritually through service and fellowship',
                        'Receive recognition and references for your service'
                    ] as $benefit)
                        <li class="flex items-start gap-3">
                            <div class="w-6 h-6 rounded-full accent-gradient flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3.5 h-3.5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <span class="text-text-gray body-text">{{ $benefit }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-gradient-to-br from-accent-rose to-primary/20 flex items-center justify-center">
                <div class="text-center p-8">
                    <svg class="w-20 h-20 mx-auto text-white/60 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <p class="font-heading text-2xl text-white font-semibold">2,450+ Active Volunteers</p>
                    <p class="text-white/60 text-small mt-3">Making a difference across Uganda</p>
                </div>
            </div>
        </div>

        <div class="mb-20">
            <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Opportunities</span>
            <h2 class="heading-2 mt-4 mb-10">Volunteer Roles</h2>
            <div class="grid md:grid-cols-3 gap-8">
                @foreach([
                    ['title' => 'Worship & Music', 'desc' => 'Join our worship team and help lead praise at fellowship gatherings and events.', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                    ['title' => 'Event Coordination', 'desc' => 'Help organize and coordinate fellowship gatherings, conferences, and community events.', 'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                    ['title' => 'Community Outreach', 'desc' => 'Participate in charitable assistance programs serving the needy in our communities.', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                    ['title' => 'Youth Ministry', 'desc' => 'Work with young people in our member churches, mentoring and guiding the next generation.', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197'],
                    ['title' => 'Administration', 'desc' => 'Support the Fellowship with administrative tasks, database management, and communications.', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                    ['title' => 'Translation & Languages', 'desc' => 'Help break language barriers by assisting with translation during fellowship activities.', 'icon' => 'M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129']
                ] as $role)
                    <div class="bg-bg rounded-2xl p-8 card-shadow group hover:-translate-y-1 transition-all duration-500" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                        <div class="w-12 h-12 rounded-xl accent-gradient flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $role['icon'] }}"/></svg>
                        </div>
                        <h3 class="font-heading text-xl font-bold text-text-dark mb-3">{{ $role['title'] }}</h3>
                        <p class="text-text-gray text-small">{{ $role['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div>
            <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Apply Now</span>
            <h2 class="heading-2 mt-4 mb-10">Volunteer Application</h2>
            <form class="max-w-2xl space-y-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-text-dark mb-2">Full Name *</label>
                        <input type="text" class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="Your full name">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-text-dark mb-2">Email Address *</label>
                        <input type="email" class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="your@email.com">
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-text-dark mb-2">Phone Number</label>
                        <input type="tel" class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="+256 700 000 000">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-text-dark mb-2">Member Church</label>
                        <input type="text" class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="Your church name">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-text-dark mb-2">Area of Interest *</label>
                    <select class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary">
                        <option value="">Select a role...</option>
                        @foreach(['Worship & Music', 'Event Coordination', 'Community Outreach', 'Youth Ministry', 'Administration', 'Translation & Languages'] as $opt)
                            <option>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-text-dark mb-2">Why do you want to volunteer?</label>
                    <textarea rows="4" class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="Share your motivation and any relevant experience..."></textarea>
                </div>
                <button type="submit" class="btn-primary-lg">Submit Application</button>
            </form>
        </div>
    </div>
</section>

<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">FAQ</span>
        <h2 class="heading-2 mt-4 mb-10">Frequently Asked Questions</h2>
        <div class="space-y-4 max-w-3xl" x-data="{ open: null }">
            @foreach([
                ['q' => 'Who can volunteer with WCCF?', 'a' => 'Any member of a WCCF-affiliated church or any Christian who shares our values and mission is welcome to volunteer. We have roles suitable for various skills and availability.'],
                ['q' => 'How much time do I need to commit?', 'a' => 'We offer flexible volunteering opportunities. Some roles require a few hours per month, while others may need a more regular commitment. We will work with your schedule.'],
                ['q' => 'Will I receive training?', 'a' => 'Yes, all volunteers receive orientation and training for their specific roles. We invest in developing our volunteers\' skills and spiritual growth.'],
                ['q' => 'Can I volunteer if I\'m not from Uganda?', 'a' => 'While our primary focus is in Uganda, we welcome volunteers from our diaspora community who wish to serve during visits or through remote support.'],
            ] as $index => $faq)
                <div class="bg-white rounded-xl card-shadow overflow-hidden">
                    <button @click="open === {{ $index }} ? open = null : open = {{ $index }}" class="w-full flex items-center justify-between p-5 text-left">
                        <span class="font-heading font-semibold text-lg text-text-dark">{{ $faq['q'] }}</span>
                        <svg :class="open === {{ $index }} ? 'rotate-180' : ''" class="w-5 h-5 text-primary shrink-0 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open === {{ $index }}" x-cloak x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" class="px-5 pb-5">
                        <p class="text-text-gray text-small">{{ $faq['a'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('components.site.sections.newsletter')
@endsection
