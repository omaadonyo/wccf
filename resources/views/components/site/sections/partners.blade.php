<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-large px-6">
        <div class="text-center mb-16">
            <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Our Partners & Member Churches</span>
            <h2 class="heading-2 text-text-dark mt-4">Trusted by Leading Organizations</h2>
            <p class="body-large text-text-gray max-w-2xl mx-auto mt-4">We work with government institutions, churches, and development agencies to fulfill our mission.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach([
                ['name' => 'Government of Uganda', 'type' => 'Government', 'img' => ''],
                ['name' => 'Uganda Registration Services Bureau', 'type' => 'Government', 'img' => ''],
                ['name' => 'St. Francis Chapel Makerere', 'type' => 'Founding Church', 'img' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400&q=80'],
                ['name' => 'St. Phillips Church Kyebando', 'type' => 'Alur Community', 'img' => 'https://images.unsplash.com/photo-1478147427282-58a87a120781?w=400&q=80'],
                ['name' => 'St. Paul Church Okuvu', 'type' => 'Founding Church', 'img' => 'https://images.unsplash.com/photo-1526976668912-1a811878dd87?w=400&q=80'],
                ['name' => "St. John's Church Entebbe", 'type' => 'Founding Church', 'img' => 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400&q=80'],
                ['name' => 'Gabba Church of Uganda', 'type' => 'Member Church', 'img' => 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=400&q=80'],
                ['name' => 'Development Partners Network', 'type' => 'NGO', 'img' => '']
            ] as $partner)
                <div class="group relative rounded-xl overflow-hidden bg-bg border border-border/50 hover:border-primary/20 transition-all {{ $partner['img'] ? 'aspect-[4/3]' : 'p-8 flex items-center justify-center' }}">
                    @if($partner['img'])
                        <img src="{{ $partner['img'] }}" alt="{{ $partner['name'] }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-primary-dark/80 to-primary-dark/20"></div>
                        <div class="relative z-10 flex flex-col justify-end h-full p-4">
                            <span class="font-heading font-bold text-sm text-white drop-shadow-lg">{{ $partner['name'] }}</span>
                            <span class="text-accent-rose text-xs">{{ $partner['type'] }}</span>
                        </div>
                    @else
                        <span class="font-heading font-bold text-lg text-text-gray/60 group-hover:text-primary text-center leading-tight">{{ $partner['name'] }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
