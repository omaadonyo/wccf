<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in x-data="{ active: 0 }">
    <div class="container-medium">
        <div class="text-center mb-16">
            <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Testimonials</span>
            <h2 class="heading-2 text-text-dark mt-4">Voices from Our Community</h2>
            <p class="body-large text-text-gray max-w-2xl mx-auto mt-4">Hear from those whose lives have been touched by our fellowship and community.</p>
        </div>

        @php
            $testimonials = [
                ['quote' => 'WCCF has been a spiritual home for our family. The fellowship has strengthened our faith and connected us with brothers and sisters who share our values.', 'name' => 'Pastor John O.', 'role' => 'Member Church Leader', 'type' => 'Beneficiary', 'img' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&q=80'],
                ['quote' => 'Volunteering with WCCF has been one of the most rewarding experiences of my life. Seeing communities come together in faith and unity is truly inspiring.', 'name' => 'Sarah K.', 'role' => 'Volunteer Coordinator', 'type' => 'Volunteer', 'img' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&q=80'],
                ['quote' => 'Our partnership with WCCF has enabled us to reach communities that needed spiritual guidance and practical support. Their organizational structure and dedication are exemplary.', 'name' => 'Dr. Michael A.', 'role' => 'Partner Organization', 'type' => 'Partner', 'img' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=200&q=80'],
                ['quote' => 'The annual fellowship gatherings organized by WCCF have been a source of great spiritual renewal. The worship, teaching, and fellowship are truly world-class and life-changing.', 'name' => 'Grace N.', 'role' => 'Church Member, St. Phillips Kyebando', 'type' => 'Beneficiary', 'img' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=200&q=80'],
            ];
        @endphp

        <div class="relative">
            <div class="overflow-hidden">
                @foreach($testimonials as $index => $testimonial)
                    <div x-show="active === {{ $index }}" x-cloak x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-x-full" x-transition:enter-end="opacity-100 translate-x-0" x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 translate-x-0" x-transition:leave-end="opacity-0 -translate-x-full" class="max-w-3xl mx-auto">
                        <div class="text-center">
                            <svg class="w-12 h-12 text-primary/20 mx-auto mb-8" fill="currentColor" viewBox="0 0 24 24"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10H14.017zM0 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151C7.546 6.068 5.983 8.789 5.983 11H10v10H0z"/></svg>
                            <blockquote>
                                <p class="heading-4 text-text-dark italic font-medium leading-relaxed">"{{ $testimonial['quote'] }}"</p>
                            </blockquote>
                            <div class="mt-8">
                                <div class="w-16 h-16 mx-auto rounded-full overflow-hidden mb-3 ring-2 ring-accent-rose/30">
                                    <img src="{{ $testimonial['img'] }}" alt="{{ $testimonial['name'] }}" class="w-full h-full object-cover">
                                </div>
                                <cite class="not-italic">
                                    <span class="block font-heading font-semibold text-lg text-text-dark">{{ $testimonial['name'] }}</span>
                                    <span class="block text-text-gray text-small">{{ $testimonial['role'] }}</span>
                                </cite>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-center gap-2 mt-10">
                @foreach($testimonials as $index => $testimonial)
                    <button @click="active = {{ $index }}" :class="active === {{ $index }} ? 'bg-primary w-8' : 'bg-border w-3'" class="h-3 rounded-full transition-all duration-300" aria-label="Go to testimonial {{ $index + 1 }}"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>
