@extends('layouts.site')

@section('title', 'Annual Reports')
@section('meta_description', 'Access WCCF annual reports, financial statements, and impact reports demonstrating our commitment to transparency.')

@section('content')
<section class="relative min-h-[40vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <h1 class="heading-1 text-white mb-6">Annual Reports & Financials</h1>
            <p class="body-large text-white/70 max-w-2xl">Transparency and accountability in every aspect of our operations.</p>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Reports</span>
        <h2 class="heading-2 mt-4 mb-10">Download Our Reports</h2>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach([
                ['title' => 'Annual Report 2025', 'desc' => 'Comprehensive overview of our activities, impact, and financial performance for the fiscal year 2025.', 'type' => 'Annual Report'],
                ['title' => 'Financial Statement 2025', 'desc' => 'Detailed financial statements audited and approved by our governing board.', 'type' => 'Financial'],
                ['title' => 'Impact Report 2025', 'desc' => 'Stories and statistics showcasing the difference your support made in 2025.', 'type' => 'Impact'],
                ['title' => 'Constitution (Amended 2019)', 'desc' => 'The governing constitution of West Nile Christian Community Fellowship Ltd.', 'type' => 'Governing'],
                ['title' => 'Annual Report 2024', 'desc' => 'Comprehensive overview of our activities, impact, and financial performance for the fiscal year 2024.', 'type' => 'Annual Report'],
                ['title' => 'Strategic Plan 2024-2028', 'desc' => 'Our five-year strategic plan outlining our vision, goals, and roadmap for the future.', 'type' => 'Strategic']
            ] as $report)
                <div class="group bg-bg rounded-2xl p-8 card-shadow transition-all duration-500 hover:-translate-y-1" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
                    <div class="w-12 h-12 rounded-xl accent-gradient flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full bg-primary/10 text-primary text-xs font-semibold mb-3">{{ $report['type'] }}</span>
                    <h3 class="font-heading text-xl font-bold text-text-dark mb-3">{{ $report['title'] }}</h3>
                    <p class="text-text-gray text-small mb-6">{{ $report['desc'] }}</p>
                    <button class="btn-primary text-xs w-full text-center">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Download PDF
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
