@extends('layouts.site')

@section('title', 'About Us')
@section('meta_description', 'Learn about West Nile Christian Community Fellowship (WCCF) - our history, mission, vision, core values, and leadership since 1990.')

@section('content')
<section class="relative min-h-[60vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/80 text-xs uppercase tracking-widest mb-6">
                About Us
            </div>
            <h1 class="heading-1 text-white mb-6 text-balance">A Community United in Faith Since 1990</h1>
            <p class="body-large text-white/70 max-w-2xl">Discover our story of faith, unity, and service spanning over three decades.</p>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
            <div x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Who We Are</span>
                <h2 class="heading-2 mt-4 mb-6">Our Story</h2>
                <div class="body-text text-text-gray space-y-4">
                    <p>West Nile Christian Community Fellowship (WCCF) Limited is faith-based not-for-profit umbrella organization registered and limited by Guarantee. The organization was incorporated by Uganda Registration Services Bureau (URSB) as Company Limited by guarantee under Registration No. 80020002936115 on 25th day of February 2021.</p>
                    <p>The Fellowship is legally operating as faith-based organization in Uganda and is guided by its Constitution promulgated in July 2011 and as amended in 2019.</p>
                    <p>WCCF transformed from the former Lugbara Christian Community Fellowship (LCCF) founded in 1990 under the background idea that; "since the Lugbara Community were now mixed with different tribes and languages they could be drawn to worshiping other gods of the land hence deviating from the true God they know back home".</p>
                    <p>Guided by scripture in Hebrews 10:25 (NIV) which states; "not giving up meeting together, as some are in the habit of doing, but encouraging one another—and all the more as you see the Day approaching", this verse became the anchor and driving motto of the organization.</p>
                </div>
            </div>
            <div class="relative" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                <div class="aspect-[4/5] rounded-2xl overflow-hidden relative">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&q=80" alt="WCCF Community" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-8">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-12 h-12 rounded-full accent-gradient flex items-center justify-center">
                                <span class="text-white font-heading font-bold text-xl">W</span>
                            </div>
                            <div>
                                <p class="font-heading text-xl text-white font-semibold drop-shadow-lg">Over 70 Member Churches</p>
                                <p class="text-accent-rose text-small">United in Faith across 3 Regions</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="grid md:grid-cols-3 gap-12">
            <div class="text-center p-8 rounded-2xl bg-white card-shadow" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                <div class="w-16 h-16 mx-auto rounded-full accent-gradient flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                </div>
                <h3 class="font-heading text-2xl font-bold text-text-dark mb-3">Our Vision</h3>
                <p class="text-text-gray body-text italic">"A Christian Community Promoting Renewed, Healed and Prayerful Christians"</p>
            </div>
            <div class="text-center p-8 rounded-2xl bg-white card-shadow" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                <div class="w-16 h-16 mx-auto rounded-full accent-gradient flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <h3 class="font-heading text-2xl font-bold text-text-dark mb-3">Our Mission</h3>
                <p class="text-text-gray body-text italic">"To Discover United; Christian Centred Answers to the Current Challenges of Life"</p>
            </div>
            <div class="text-center p-8 rounded-2xl bg-white card-shadow" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                <div class="w-16 h-16 mx-auto rounded-full accent-gradient flex items-center justify-center mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/></svg>
                </div>
                <h3 class="font-heading text-2xl font-bold text-text-dark mb-3">Our Anchor</h3>
                <p class="text-text-gray body-text italic">"Not giving up meeting together... but encouraging one another" — Hebrews 10:25</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Our Values</span>
        <h2 class="heading-2 mt-4 mb-12">Core Values That Guide Us</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach([
                ['title' => 'Living Biblically', 'desc' => 'We are committed to living according to the teachings of Scripture in all aspects of our fellowship and service.', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                ['title' => 'Building Lovely Families', 'desc' => 'We believe in strengthening families as the foundation of a healthy Christian community and society.', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                ['title' => 'Serving Hurting People', 'desc' => 'We are called to serve the hurting, the needy, and the marginalized in our communities with love and compassion.', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z'],
                ['title' => 'Uplifting Liturgical Worship', 'desc' => 'We are dedicated to developing and uplifting worship that honors God and nurtures the spiritual growth of believers.', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z']
            ] as $value)
                <div class="p-8 rounded-2xl bg-bg border border-border/50 hover:border-primary/20 hover:bg-accent-rose/10 transition-all group" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="w-12 h-12 rounded-xl accent-gradient flex items-center justify-center mb-5 group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $value['icon'] }}"/></svg>
                    </div>
                    <h3 class="font-heading text-xl font-bold text-text-dark mb-3">{{ $value['title'] }}</h3>
                    <p class="text-text-gray text-small">{{ $value['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Leadership</span>
        <h2 class="heading-2 mt-4 mb-12">Meet Our Team</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach([
                ['name' => 'Rev. Dr. James Okello', 'role' => 'Chairperson', 'bio' => 'Providing spiritual leadership and strategic direction for the fellowship.', 'img' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&q=80'],
                ['name' => 'Pastor Sarah Aciro', 'role' => 'Vice Chairperson', 'bio' => 'Coordinating fellowship activities and member church relations across all regions.', 'img' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&q=80'],
                ['name' => 'Elder John M. Drani', 'role' => 'General Secretary', 'bio' => 'Overseeing the day-to-day operations and constitutional governance of WCCF.', 'img' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&q=80'],
                ['name' => 'Ms. Grace L. Andrua', 'role' => 'Treasurer', 'bio' => 'Managing fellowship finances and ensuring transparent financial reporting and accountability.', 'img' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&q=80'],
            ] as $member)
                <div class="group bg-white rounded-2xl overflow-hidden card-shadow transition-all duration-500 hover:-translate-y-1" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="aspect-[3/4] overflow-hidden">
                        <img src="{{ $member['img'] }}" alt="{{ $member['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    </div>
                    <div class="p-6">
                        <h3 class="font-heading text-xl font-bold text-text-dark mb-1">{{ $member['name'] }}</h3>
                        <p class="text-primary font-semibold text-sm uppercase tracking-wider mb-3">{{ $member['role'] }}</p>
                        <p class="text-text-gray text-small">{{ $member['bio'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Our Journey</span>
        <h2 class="heading-2 mt-4 mb-12">Timeline of Faith</h2>
        <div class="relative">
            <div class="absolute left-8 lg:left-1/2 top-0 bottom-0 w-px bg-primary/20 lg:-translate-x-px"></div>
            <div class="space-y-12">
                @foreach([
                    ['year' => '1990', 'title' => 'Foundation of LCCF', 'desc' => 'Lugbara Christian Community Fellowship (LCCF) was founded to unite the West Nile community in diaspora for fellowship in their own languages.', 'align' => 'left', 'img' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=400&q=80'],
                    ['year' => '2009', 'title' => 'Initial Member Churches', 'desc' => 'Started with three member churches: St. Francis Chapel Makerere, St. Paul Church Okuvu, and St. John\'s Church Entebbe. Gabba Church of Uganda later joined.', 'align' => 'right', 'img' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400&q=80'],
                    ['year' => 'July 2011', 'title' => 'First Constitution', 'desc' => 'The Fellowship\'s constitution was written and promulgated, establishing the framework for operations and governance.', 'align' => 'left', 'img' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=400&q=80'],
                    ['year' => '2019', 'title' => 'Constitutional Amendment', 'desc' => 'The constitution was amended to guide the expanded operations of what would become WCCF, bringing together over 70 member churches.', 'align' => 'right', 'img' => 'https://images.unsplash.com/photo-1438232997411-2a5e1b6e9b7e?w=400&q=80'],
                    ['year' => 'Feb 2021', 'title' => 'WCCF Incorporation', 'desc' => 'West Nile Christian Community Fellowship Ltd was officially incorporated by Uganda Registration Services Bureau as Company Limited by guarantee, Registration No. 80020002936115.', 'align' => 'left', 'img' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=400&q=80'],
                ] as $item)
                    <div class="relative flex flex-col lg:flex-row items-start gap-8 {{ $item['align'] === 'right' ? 'lg:flex-row-reverse' : '' }}" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                        <div class="hidden lg:block flex-1"></div>
                        <div class="absolute left-8 lg:left-1/2 w-5 h-5 rounded-full accent-gradient border-4 border-white -translate-x-1/2 mt-1.5 shadow-md z-10"></div>
                        <div class="flex-1 pl-16 lg:pl-0">
                            <div class="bg-white rounded-2xl overflow-hidden card-shadow">
                                <div class="aspect-[16/6] overflow-hidden">
                                    <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}" class="w-full h-full object-cover">
                                </div>
                                <div class="p-6">
                                    <span class="text-primary font-heading font-bold text-xl">{{ $item['year'] }}</span>
                                    <h3 class="font-heading text-xl font-bold text-text-dark mt-1">{{ $item['title'] }}</h3>
                                    <p class="text-text-gray text-small mt-2">{{ $item['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section-padding accent-gradient relative overflow-hidden" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-10 w-64 h-64 rounded-full bg-white blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-96 h-96 rounded-full bg-white blur-3xl"></div>
    </div>
    <div class="container-medium px-6 relative text-center">
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/80 text-xs uppercase tracking-widest mb-6">
            Our Constitution
        </div>
        <h2 class="heading-2 text-white mb-6">Guided by Our Constitution Since 2011</h2>
        <p class="body-large text-white/70 max-w-2xl mx-auto mb-8">The WCCF constitution establishes the framework for our operations, bringing together over 70 member churches across Buganda, Busoga and Bunyoro regions, with St. Phillips Church of Uganda Kyebando as the prominent Alur Community church.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ route('contact') }}" class="btn-outline-rose">Download Constitution</a>
            <a href="{{ route('annual-reports') }}" class="btn-outline-rose">View Reports</a>
        </div>
    </div>
</section>

@include('components.site.sections.partners')
@include('components.site.sections.newsletter')
@endsection
