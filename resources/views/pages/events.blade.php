@extends('layouts.site')

@section('title', 'Events')
@section('meta_description', 'View upcoming and past events from WCCF including fellowship gatherings, conferences, seminars, and prayer meetings.')

@section('content')
<section class="relative min-h-[40vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <h1 class="heading-1 text-white mb-6">Events & Gatherings</h1>
            <p class="body-large text-white/70 max-w-2xl">Join us for fellowship, worship, and community gatherings.</p>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-large px-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 mb-12">
            <div>
                <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Upcoming</span>
                <h2 class="heading-2 mt-4">Events Calendar</h2>
            </div>
            <div class="flex gap-2">
                <button class="px-4 py-2 rounded-lg bg-primary text-white text-sm font-semibold">Upcoming</button>
                <button class="px-4 py-2 rounded-lg bg-bg text-text-gray hover:bg-accent-rose/20 text-sm font-semibold">Past Events</button>
            </div>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'Annual Christian Fellowship Gathering', 'date' => 'August 15-17, 2026', 'time' => '9:00 AM - 5:00 PM', 'location' => 'St. Francis Chapel, Makerere', 'type' => 'Fellowship', 'desc' => 'Our flagship annual gathering bringing together all member churches for worship, teaching, and fellowship.'],
                ['title' => 'Quarterly Prayer Conference', 'date' => 'July 12, 2026', 'time' => '10:00 AM - 4:00 PM', 'location' => "St. John's Church, Entebbe", 'type' => 'Prayer', 'desc' => 'A day dedicated to prayer, worship, and seeking God\'s direction for our fellowship.'],
                ['title' => 'Leadership Workshop & Seminar', 'date' => 'June 28, 2026', 'time' => '8:00 AM - 3:00 PM', 'location' => 'St. Paul Church, Okuvu', 'type' => 'Seminar', 'desc' => 'Training workshop for church leaders on effective ministry and community service.'],
                ['title' => 'Community Outreach Day', 'date' => 'June 20, 2026', 'time' => '8:00 AM - 2:00 PM', 'location' => 'Kyebando Community Center', 'type' => 'Outreach', 'desc' => 'Serving the needy in our community through charitable assistance and spiritual support.'],
                ['title' => 'Youth Fellowship Meeting', 'date' => 'June 14, 2026', 'time' => '2:00 PM - 5:00 PM', 'location' => 'St. Phillips Church, Kyebando', 'type' => 'Youth', 'desc' => 'Monthly youth gathering focused on spiritual growth and fellowship.'],
                ['title' => 'Choir Festival & Worship Night', 'date' => 'May 30, 2026', 'time' => '4:00 PM - 8:00 PM', 'location' => 'Gabba Church of Uganda', 'type' => 'Worship', 'desc' => 'An evening of praise and worship featuring choirs from our member churches.']
            ] as $event)
                <div class="group bg-bg rounded-2xl overflow-hidden card-shadow transition-all duration-500 hover:-translate-y-1" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-semibold">{{ $event['type'] }}</span>
                        </div>
                        <h3 class="font-heading text-xl font-bold text-text-dark mb-3 group-hover:text-primary transition-colors">{{ $event['title'] }}</h3>
                        <p class="text-text-gray text-small mb-4">{{ $event['desc'] }}</p>
                        <div class="space-y-2 text-text-gray text-small">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>{{ $event['date'] }} | {{ $event['time'] }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>{{ $event['location'] }}</span>
                            </div>
                        </div>
                        <div class="mt-6">
                            <button class="btn-primary w-full text-center text-xs">Register for Event</button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
