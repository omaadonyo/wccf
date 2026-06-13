<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-large px-6">
        <div class="text-center mb-16">
            <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Get Involved</span>
            <h2 class="heading-2 text-text-dark mt-4">Ways to Make a Difference</h2>
            <p class="body-large text-text-gray max-w-2xl mx-auto mt-4">Every contribution, whether of time, talent, or treasure, helps us fulfill our mission of uniting communities through faith.</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-5 gap-6">
            @foreach([
                ['route' => 'volunteer', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Volunteer', 'desc' => 'Share your skills and time with our community of over 70 churches.', 'img' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400&q=80'],
                ['route' => 'donate', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Donate', 'desc' => 'Support our programs with a financial gift of any size.', 'img' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=400&q=80'],
                ['route' => 'partner', 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Partner', 'desc' => 'Collaborate with us as an organization or church.', 'img' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400&q=80'],
                ['route' => 'donate', 'icon' => 'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z', 'title' => 'Sponsor', 'desc' => 'Sponsor a program, event, or community project.', 'img' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=400&q=80'],
                ['route' => 'donate', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'title' => 'Fundraise', 'desc' => 'Start a fundraiser for our causes in your church.', 'img' => 'https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=400&q=80']
            ] as $item)
                <a href="{{ route($item['route']) }}" class="group relative rounded-2xl overflow-hidden card-shadow transition-all duration-500 hover:-translate-y-1 h-72" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <img src="{{ $item['img'] }}" alt="{{ $item['title'] }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-primary-dark via-primary-dark/60 to-transparent"></div>
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative h-full flex flex-col justify-end p-6">
                        <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center mb-3 group-hover:bg-accent-rose/30 transition-colors">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $item['icon'] }}"/></svg>
                        </div>
                        <h3 class="font-heading text-xl font-bold text-white mb-1">{{ $item['title'] }}</h3>
                        <p class="text-white/70 text-small">{{ $item['desc'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
