@extends('layouts.site')

@section('title', 'Partner With Us')
@section('meta_description', 'Partner with WCCF to amplify our impact. Explore corporate, foundation, government, and NGO partnership opportunities.')

@section('content')
<section class="relative min-h-[50vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/80 text-xs uppercase tracking-widest mb-6">
                Partnerships
            </div>
            <h1 class="heading-1 text-white mb-6">Partner With Us for Greater Impact</h1>
            <p class="body-large text-white/70 max-w-2xl">Together, we can achieve more for the communities we serve.</p>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Partnership Types</span>
        <h2 class="heading-2 mt-4 mb-12">Ways to Partner</h2>
        <div class="grid md:grid-cols-2 gap-8">
            @foreach([
                ['title' => 'Corporate Partnerships', 'desc' => 'Partner your business with WCCF through sponsorships, employee engagement, and corporate social responsibility initiatives that make a lasting impact.', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'color' => 'from-primary to-primary-light'],
                ['title' => 'Foundation Support', 'desc' => 'Foundations can fund specific programs and initiatives that align with their grantmaking priorities and desire to see communities transformed.', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'from-primary-light to-primary'],
                ['title' => 'Government Partnerships', 'desc' => 'We collaborate with government institutions to provide charitable assistance to the needy and support community development, as outlined in our constitution.', 'icon' => 'M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3', 'color' => 'from-primary to-primary-light'],
                ['title' => 'NGO & Church Partnerships', 'desc' => 'Other non-profit organizations and churches can partner with us to amplify our collective impact on communities across Uganda.', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'color' => 'from-primary-light to-primary']
            ] as $type)
                <div class="group bg-bg rounded-2xl p-8 card-shadow transition-all duration-500 hover:-translate-y-1" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br {{ $type['color'] }} flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $type['icon'] }}"/></svg>
                    </div>
                    <h3 class="font-heading text-2xl font-bold text-text-dark mb-3">{{ $type['title'] }}</h3>
                    <p class="text-text-gray body-text">{{ $type['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Benefits</span>
                <h2 class="heading-2 mt-4 mb-8">Why Partner With WCCF?</h2>
                <ul class="space-y-4">
                    @foreach([
                        'Access to a network of over 70 member churches across three regions',
                        'Demonstrated track record of community impact since 1990',
                        'Registered and regulated by Uganda Registration Services Bureau',
                        'Transparent financial reporting and accountability',
                        'Constitutional governance with clear objectives and values',
                        'Direct connection to communities in need across Uganda'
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
                    <p class="font-heading text-2xl text-white font-semibold">Since 1990</p>
                    <p class="text-white/60 text-small mt-3">Trusted partnership spanning decades</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Get in Touch</span>
        <h2 class="heading-2 mt-4 mb-10">Start a Partnership Conversation</h2>
        <form class="max-w-2xl space-y-6">
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-text-dark mb-2">Organization Name *</label>
                    <input type="text" class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="Your organization">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-text-dark mb-2">Contact Person *</label>
                    <input type="text" class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="Full name">
                </div>
            </div>
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-text-dark mb-2">Email Address *</label>
                    <input type="email" class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="email@organization.com">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-text-dark mb-2">Phone Number</label>
                    <input type="tel" class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="+256 700 000 000">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Partnership Interest *</label>
                <select class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary">
                    <option value="">Select type...</option>
                    @foreach(['Corporate Partnership', 'Foundation Support', 'Government Partnership', 'NGO Partnership', 'Church Partnership'] as $opt)
                        <option>{{ $opt }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-text-dark mb-2">Tell Us About Your Interest</label>
                <textarea rows="4" class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="Describe your organization and how you'd like to partner..."></textarea>
            </div>
            <button type="submit" class="btn-primary-lg">Submit Inquiry</button>
        </form>
    </div>
</section>
@endsection
