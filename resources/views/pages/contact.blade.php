@extends('layouts.site')

@section('title', 'Contact Us')
@section('meta_description', 'Get in touch with West Nile Christian Community Fellowship. Find our office locations, contact information, and send us a message.')

@section('content')
<section class="relative min-h-[40vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <h1 class="heading-1 text-white mb-6">Get in Touch</h1>
            <p class="body-large text-white/70 max-w-2xl">We'd love to hear from you. Reach out with questions, partnership inquiries, or prayer requests.</p>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="grid lg:grid-cols-2 gap-16">
            <div>
                <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Contact Form</span>
                <h2 class="heading-2 mt-4 mb-8">Send Us a Message</h2>
                <form class="space-y-6">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-text-dark mb-2">Full Name *</label>
                            <input type="text" class="w-full px-4 py-3 rounded-xl border border-border bg-bg text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="Your name">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-text-dark mb-2">Email *</label>
                            <input type="email" class="w-full px-4 py-3 rounded-xl border border-border bg-bg text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="your@email.com">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-text-dark mb-2">Subject *</label>
                        <select class="w-full px-4 py-3 rounded-xl border border-border bg-bg text-text-dark text-sm focus:outline-none focus:border-primary">
                            <option value="">Select a subject...</option>
                            @foreach(['General Inquiry', 'Partnership Opportunity', 'Prayer Request', 'Volunteer Interest', 'Donation Question', 'Media & Press', 'Feedback'] as $subject)
                                <option>{{ $subject }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-text-dark mb-2">Message *</label>
                        <textarea rows="5" class="w-full px-4 py-3 rounded-xl border border-border bg-bg text-text-dark text-sm focus:outline-none focus:border-primary" placeholder="How can we help you?"></textarea>
                    </div>
                    <button type="submit" class="btn-primary-lg">Send Message</button>
                </form>
            </div>

            <div class="space-y-8">
                <div>
                    <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Contact Info</span>
                    <h2 class="heading-2 mt-4 mb-8">Our Office</h2>
                    <div class="space-y-6">
                        @foreach([
                            ['icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z', 'label' => 'Office Address', 'value' => "St. Phillips Church of Uganda Kyebando\nKampala, Uganda"],
                            ['icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'label' => 'Email Address', 'value' => 'info@wccfuganda.org'],
                            ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'label' => 'Phone', 'value' => '+256 (0) 700 000 000']
                        ] as $info)
                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-xl accent-gradient flex items-center justify-center shrink-0">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $info['icon'] }}"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-heading font-semibold text-text-dark">{{ $info['label'] }}</h4>
                                    <p class="text-text-gray text-small whitespace-pre-line">{{ $info['value'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="accent-gradient rounded-2xl p-8 text-white card-shadow">
                    <h3 class="font-heading text-2xl font-bold mb-4">Registration Information</h3>
                    <div class="space-y-2 text-white/80 text-small">
                        <p><span class="font-semibold text-white">Organization:</span> West Nile Christian Community Fellowship Ltd</p>
                        <p><span class="font-semibold text-white">Registration No:</span> 80020002936115</p>
                        <p><span class="font-semibold text-white">Registered By:</span> Uganda Registration Services Bureau (URSB)</p>
                        <p><span class="font-semibold text-white">Date Incorporated:</span> February 25, 2021</p>
                        <p><span class="font-semibold text-white">Type:</span> Company Limited by Guarantee</p>
                        <p><span class="font-semibold text-white">Constitution:</span> Promulgated July 2011, Amended 2019</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Support Channels</span>
        <h2 class="heading-2 mt-4 mb-10">Other Ways to Reach Us</h2>
        <div class="grid md:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'Prayer Request', 'desc' => 'Share your prayer requests with our fellowship. We believe in the power of united prayer.', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z', 'action' => 'Submit Prayer Request'],
                ['title' => 'Media & Press', 'desc' => 'Members of the media seeking information, interviews, or press materials about WCCF.', 'icon' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z', 'action' => 'Media Inquiries'],
                ['title' => 'Feedback', 'desc' => 'We value your feedback. Let us know how we can improve our fellowship and service.', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'action' => 'Give Feedback']
            ] as $channel)
                <div class="bg-white rounded-2xl p-8 card-shadow text-center group hover:-translate-y-1 transition-all duration-500">
                    <div class="w-14 h-14 mx-auto rounded-full accent-gradient flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $channel['icon'] }}"/></svg>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-text-dark mb-3">{{ $channel['title'] }}</h3>
                    <p class="text-text-gray text-small mb-6">{{ $channel['desc'] }}</p>
                    <button class="btn-secondary text-sm">{{ $channel['action'] }}</button>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('components.site.sections.newsletter')
@endsection
