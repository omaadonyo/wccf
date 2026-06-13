@extends('layouts.site')

@section('title', 'Gallery')
@section('meta_description', 'Browse photos and videos from WCCF fellowship gatherings, events, and community activities.')

@section('content')
<section class="relative min-h-[40vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1478147427282-58a87a120781?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <h1 class="heading-1 text-white mb-6">Gallery</h1>
            <p class="body-large text-white/70 max-w-2xl">Moments captured from our fellowship gatherings, events, and community activities across Uganda.</p>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-large px-6">
        <div class="flex flex-wrap gap-2 mb-10">
            @foreach(['All', 'Fellowship Gatherings', 'Community Outreach', 'Worship & Praise', 'Conferences', 'Member Churches'] as $cat)
                <button class="px-4 py-2 rounded-lg text-sm font-semibold transition-all {{ $loop->first ? 'bg-primary text-white' : 'bg-bg text-text-gray hover:bg-accent-rose/20' }}">{{ $cat }}</button>
            @endforeach
        </div>

        <!-- Masonry 5x2 Gallery -->
        <div class="masonry-5x2">
            @php
                $images = [
                    ['w' => 400, 'h' => 300, 'cat' => 'Fellowship', 'url' => 'https://images.unsplash.com/photo-1526976668912-1a811878dd87'],
                    ['w' => 400, 'h' => 500, 'cat' => 'Community', 'url' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c'],
                    ['w' => 400, 'h' => 350, 'cat' => 'Worship', 'url' => 'https://images.unsplash.com/photo-1478147427282-58a87a120781'],
                    ['w' => 400, 'h' => 450, 'cat' => 'Conference', 'url' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87'],
                    ['w' => 400, 'h' => 280, 'cat' => 'Fellowship', 'url' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b'],
                    ['w' => 400, 'h' => 420, 'cat' => 'Community', 'url' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a'],
                    ['w' => 400, 'h' => 320, 'cat' => 'Worship', 'url' => 'https://images.unsplash.com/photo-1504711434969-e33886168d6c'],
                    ['w' => 400, 'h' => 480, 'cat' => 'Conference', 'url' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f'],
                    ['w' => 400, 'h' => 300, 'cat' => 'Member Churches', 'url' => 'https://images.unsplash.com/photo-1438232997411-2a5e1b6e9b7e'],
                    ['w' => 400, 'h' => 400, 'cat' => 'Fellowship', 'url' => 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d'],
                ];
            @endphp
            @foreach($images as $img)
                <div class="group relative rounded-2xl overflow-hidden bg-gradient-to-br from-primary to-primary-light cursor-pointer card-shadow" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <img src="{{ $img['url'] }}?w={{ $img['w'] }}&q=80" alt="Gallery image" class="w-full h-auto object-cover group-hover:scale-110 transition-transform duration-700" style="aspect-ratio: {{ $img['w'] }}/{{ $img['h'] }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="absolute bottom-0 left-0 right-0 p-4">
                            <span class="inline-block px-2 py-1 rounded bg-primary/80 text-white text-xs font-semibold mb-1">{{ $img['cat'] }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-12" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
            <button class="btn-primary-lg">Load More Images</button>
        </div>
    </div>
</section>

<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Videos</span>
        <h2 class="heading-2 mt-4 mb-10">Video Gallery</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @for($i = 1; $i <= 3; $i++)
                <div class="group relative aspect-video rounded-2xl overflow-hidden bg-gradient-to-br from-primary-dark to-primary cursor-pointer card-shadow" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <img src="https://images.unsplash.com/photo-1478147427282-58a87a120781?w=600&q=80" alt="Video {{ $i }}" class="absolute inset-0 w-full h-full object-cover opacity-50">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="w-16 h-16 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8 text-white ml-1" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/></svg>
                        </div>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/60">
                        <p class="text-white text-small font-semibold">Fellowship Gathering {{ $i }}</p>
                        <p class="text-white/60 text-xs">WCCF Annual Event</p>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</section>

@include('components.site.sections.newsletter')
@endsection
