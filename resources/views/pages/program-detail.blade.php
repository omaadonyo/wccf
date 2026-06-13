@extends('layouts.site')

@section('title', 'Christian Fellowship & Worship')
@section('meta_description', 'Learn about our Christian Fellowship and Worship program at WCCF.')

@section('content')
<section class="relative min-h-[50vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1478147427282-58a87a120781?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/80 text-xs uppercase tracking-widest mb-6">
                <a href="{{ route('programs') }}" class="hover:text-accent-rose transition-colors">Programs</a>
                <span>/</span>
                <span>Fellowship & Worship</span>
            </div>
            <h1 class="heading-1 text-white mb-6 text-balance">Christian Fellowship & Worship</h1>
            <p class="body-large text-white/70 max-w-2xl">Organizing the West Nile Christian community to fellowship with God through evangelism, praise and worship.</p>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
            <div>
                <h2 class="heading-3 mb-6">Overview</h2>
                <p class="body-text text-text-gray mb-6">Our Christian Fellowship & Worship program is the cornerstone of WCCF's mission. We bring together over 70 member churches across Buganda, Busoga and Bunyoro regions for unified worship, prayer, and spiritual growth.</p>
                <p class="body-text text-text-gray mb-8">The core objective is to unite all the West Nile community in diaspora to fellowship in their own languages, addressing the language barrier that was a big challenge to many ethnic West Nile people.</p>

                <h3 class="heading-4 mb-4">Key Activities</h3>
                <ul class="space-y-3">
                    @foreach(['Annual fellowship gatherings', 'Praise and worship sessions', 'Evangelism outreach programs', 'Language-specific fellowship groups', 'Prayer meetings and conferences'] as $activity)
                        <li class="flex items-start gap-3 text-text-gray body-text">
                            <svg class="w-5 h-5 text-primary shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            {{ $activity }}
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="relative">
                <div class="aspect-[4/5] rounded-2xl overflow-hidden bg-gradient-to-br from-primary to-primary-light flex items-center justify-center">
                    <div class="text-center p-8">
                        <svg class="w-16 h-16 mx-auto text-white/60 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <p class="font-heading text-2xl text-white font-semibold">70+ Member Churches<br>United in Worship</p>
                        <p class="text-white/50 text-small mt-3">Since 1990</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="grid md:grid-cols-3 gap-8 text-center">
            @foreach([
                ['num' => '70+', 'label' => 'Member Churches'],
                ['num' => '3', 'label' => 'Regions Covered'],
                ['num' => '1990', 'label' => 'Founded']
            ] as $stat)
                <div class="bg-white rounded-2xl p-8 card-shadow" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="text-5xl font-heading font-bold text-primary mb-2">{{ $stat['num'] }}</div>
                    <p class="text-text-gray text-small uppercase tracking-wider">{{ $stat['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium text-center">
        <h2 class="heading-3 mb-6">Support This Program</h2>
        <p class="body-large text-text-gray max-w-xl mx-auto mb-8">Your donation helps us continue organizing fellowship gatherings and worship activities that unite our community in faith.</p>
        <a href="{{ route('donate') }}" class="btn-primary-lg">Donate to This Program</a>
    </div>
</section>
@endsection
