<section class="bg-white border-b border-border" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-large px-6 py-10">
        <div class="flex flex-wrap items-center justify-center gap-8 lg:gap-16 opacity-60">
            @foreach([
                ['name' => 'Uganda Registration Services Bureau', 'img' => ''],
                ['name' => 'Government of Uganda', 'img' => ''],
                ['name' => 'Partner Church Network', 'img' => ''],
                ['name' => 'Faith Based Organization', 'img' => ''],
                ['name' => 'St. Phillips Church Kyebando', 'img' => ''],
                ['name' => 'Alur Community', 'img' => '']
            ] as $partner)
                <div class="flex items-center justify-center h-12">
                    <span class="font-heading font-bold text-xl lg:text-2xl text-text-gray/50 uppercase tracking-wider whitespace-nowrap">{{ $partner['name'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</section>
