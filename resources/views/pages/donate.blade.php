@extends('layouts.site')

@section('title', 'Donate')
@section('meta_description', 'Support WCCF\'s mission with your generous donation. One-time and monthly giving options available.')

@section('content')
<section class="relative min-h-[50vh] flex items-center bg-primary-dark pt-20">
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1920&q=80')] bg-cover bg-center opacity-30"></div>
    <div class="absolute inset-0 dark-overlay-heavy"></div>
    <div class="relative container-large px-6 py-20" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/80 text-xs uppercase tracking-widest mb-6">
                Donate
            </div>
            <h1 class="heading-1 text-white mb-6">Your Generosity Transforms Lives</h1>
            <p class="body-large text-white/70 max-w-2xl">Every gift helps us unite communities, support member churches, and serve the needy.</p>
        </div>
    </div>
</section>

<section class="section-padding bg-white" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="grid lg:grid-cols-2 gap-16 items-start">
            <div>
                <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Make a Gift</span>
                <h2 class="heading-2 mt-4 mb-6">Choose Your Giving Type</h2>

                <div class="space-y-8" x-data="{ frequency: 'once', amount: 50, customAmount: '', giftType: 'general' }">
                    <div class="flex bg-bg rounded-xl p-1">
                        <button @click="frequency = 'once'" :class="frequency === 'once' ? 'bg-white text-primary shadow-sm' : 'text-text-gray hover:text-text-dark'" class="flex-1 py-3 px-4 rounded-lg text-sm font-semibold transition-all">One-Time Gift</button>
                        <button @click="frequency = 'monthly'" :class="frequency === 'monthly' ? 'bg-white text-primary shadow-sm' : 'text-text-gray hover:text-text-dark'" class="flex-1 py-3 px-4 rounded-lg text-sm font-semibold transition-all">Monthly Giving</button>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-text-dark mb-3">Gift Type</label>
                        <div class="grid grid-cols-2 gap-3">
                            @foreach([
                                ['value' => 'general', 'label' => 'General Fund'],
                                ['value' => 'fellowship', 'label' => 'Fellowship Programs'],
                                ['value' => 'outreach', 'label' => 'Community Outreach'],
                                ['value' => 'building', 'label' => 'Church Building Fund']
                            ] as $gift)
                                <button @click="giftType = '{{ $gift['value'] }}'" :class="giftType === '{{ $gift['value'] }}' ? 'bg-primary text-white border-primary' : 'bg-bg text-text-gray border-border hover:border-primary'" class="py-3 px-4 rounded-xl text-sm font-semibold border transition-all">{{ $gift['label'] }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-text-dark mb-3">Select Amount</label>
                        <div class="grid grid-cols-3 gap-3">
                            @foreach([10, 25, 50, 100, 250, 500] as $amt)
                                <button @click="amount = {{ $amt }}; customAmount = ''" :class="amount === {{ $amt }} ? 'bg-primary text-white border-primary' : 'bg-bg text-text-gray border-border hover:border-primary'" class="py-4 px-4 rounded-xl text-lg font-bold border transition-all">${{ $amt }}</button>
                            @endforeach
                        </div>
                        <div class="mt-3">
                            <input type="number" x-model="customAmount" @input="if(customAmount) amount = 'custom'" placeholder="Or enter custom amount" class="w-full px-4 py-3 rounded-xl border border-border bg-white text-text-dark text-sm focus:outline-none focus:border-primary">
                        </div>
                    </div>

                    <button class="btn-primary-lg w-full text-center">
                        Donate <span x-text="frequency === 'monthly' ? 'Monthly' : 'Now'"></span> — $<span x-text="amount === 'custom' ? customAmount || '0' : amount"></span>
                    </button>

                    <div class="flex items-center justify-center gap-2 text-text-gray text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <span>256-bit SSL encrypted for your security</span>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div class="bg-bg rounded-2xl p-8 card-shadow">
                    <h3 class="font-heading text-2xl font-bold mb-6">Other Ways to Give</h3>
                    <div class="space-y-6">
                        <div>
                            <h4 class="font-heading font-semibold text-lg text-text-dark mb-2">Bank Transfer</h4>
                            <div class="bg-white rounded-xl p-4 text-small text-text-gray space-y-1">
                                <p><span class="font-semibold text-text-dark">Bank:</span> [Bank Name]</p>
                                <p><span class="font-semibold text-text-dark">Account:</span> [Account Number]</p>
                                <p><span class="font-semibold text-text-dark">Name:</span> West Nile Christian Community Fellowship Ltd</p>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-heading font-semibold text-lg text-text-dark mb-2">Mobile Money</h4>
                            <div class="bg-white rounded-xl p-4 text-small text-text-gray space-y-1">
                                <p><span class="font-semibold text-text-dark">MTN Mobile Money:</span> +256 700 000 000</p>
                                <p><span class="font-semibold text-text-dark">Airtel Money:</span> +256 700 000 000</p>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-heading font-semibold text-lg text-text-dark mb-2">Corporate Giving</h4>
                            <p class="text-text-gray text-small mb-3">Partner with us as an organization through corporate sponsorships and matching gifts.</p>
                            <a href="{{ route('partner') }}" class="text-primary font-semibold text-sm uppercase tracking-wider hover:gap-2 transition-all inline-flex items-center">
                                Learn More
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="accent-gradient rounded-2xl p-8 text-white card-shadow">
                    <h3 class="font-heading text-2xl font-bold mb-4">Your Impact</h3>
                    <div class="space-y-4 text-white/80 text-small">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-accent-rose shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <p>$50 supports a fellowship gathering for a member church</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-accent-rose shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <p>$100 provides charitable assistance to a family in need</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-accent-rose shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <p>$250 funds a community outreach event</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-accent-rose shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <p>$500 supports our annual fellowship programs</p>
                        </div>
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-accent-rose shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <p>$1,000+ contributes to our Church Building Fund</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-padding bg-bg" x-intersect="$el.classList.add('fade-in-visible')" x-fade-in>
    <div class="container-medium">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative">
                <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-gradient-to-br from-primary to-primary-light relative">
                    <img src="https://images.unsplash.com/photo-1438232997411-2a5e1b6e9b7e?w=800&q=80" alt="Church Building Plan" class="w-full h-full object-cover opacity-30">
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="text-center p-8">
                            <div class="w-20 h-20 mx-auto rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mb-6">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            </div>
                            <p class="font-heading text-2xl text-white font-semibold drop-shadow-lg">Building God's House<br>A Place for All Nations</p>
                        </div>
                    </div>
                </div>
                <div class="absolute -bottom-4 -left-4 w-24 h-24 bg-accent-rose/20 rounded-2xl -z-10"></div>
            </div>
            <div>
                <span class="text-primary font-semibold text-sm uppercase tracking-[0.2em]">Church Building Fund</span>
                <h2 class="heading-2 mt-4 mb-6">Help Us Build a House of Worship</h2>
                <p class="body-text text-text-gray mb-6">
                    As our fellowship continues to grow with over 70 member churches, we have embarked on a vision to establish a central House of Worship and Fellowship Center that will serve as a home for all West Nile Christian communities in Uganda.
                </p>
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <div class="bg-white rounded-xl p-4 card-shadow text-center">
                        <div class="text-3xl font-heading font-bold text-primary">$250K</div>
                        <p class="text-text-gray text-xs uppercase tracking-wider mt-1">Total Goal</p>
                    </div>
                    <div class="bg-white rounded-xl p-4 card-shadow text-center">
                        <div class="text-3xl font-heading font-bold text-primary">$145K</div>
                        <p class="text-text-gray text-xs uppercase tracking-wider mt-1">Raised So Far</p>
                    </div>
                </div>

                <div class="w-full h-3 bg-border rounded-full overflow-hidden mb-6">
                    <div class="h-full bg-primary rounded-full" style="width: 58%"></div>
                </div>
                <div class="flex justify-between text-xs text-text-gray mb-6">
                    <span>58% Funded</span>
                    <span>$105,000 Still Needed</span>
                </div>

                <a href="{{ route('donate') }}" class="btn-primary-lg w-full text-center">
                    Donate to Building Fund
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

@include('components.site.sections.newsletter')
@endsection
