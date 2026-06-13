<section class="relative min-h-screen flex items-center overflow-hidden bg-primary-dark"
    x-data="{
        slide: 0,
        slides: [
            {
                badge: 'Faith-Based Community Fellowship',
                headline: 'A Christian Community Promoting Renewed, Healed and Prayerful Christians',
                sub: 'To Discover United; Christian Centred Answers to the Current Challenges of Life',
                image: 'https://images.unsplash.com/photo-1469571486292-0ba58a3f068b?w=1920&q=80'
            },
            {
                badge: 'Over 70 Member Churches United',
                headline: 'Uniting the West Nile Community in Diaspora for Fellowship in Their Own Languages',
                sub: 'Hebrews 10:25 — Not giving up meeting together, but encouraging one another',
                image: 'https://images.unsplash.com/photo-1526976668912-1a811878dd87?w=1920&q=80'
            },
            {
                badge: 'Transforming Lives Since 1990',
                headline: 'Bringing Together Lugbara, Alur and All West Nile Tribes Under Gods Love',
                sub: 'From LCCF to WCCF — A journey of faith, unity and community transformation',
                image: 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1920&q=80'
            }
        ]
    }"
    x-init="setInterval(() => { slide = (slide + 1) % slides.length }, 3000)">

    <template x-for="(s, i) in slides" :key="i">
        <div x-show="slide === i" x-cloak
            x-transition:enter="transition-all duration-700 ease-in-out"
            x-transition:enter-start="opacity-0 scale-110"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition-all duration-500 ease-in-out"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="absolute inset-0">
            <div class="absolute inset-0 bg-cover bg-center" :style="'background-image: url(' + s.image + ')'"></div>
            <div class="absolute inset-0 dark-overlay-heavy"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-primary-dark/80 to-transparent"></div>
        </div>
    </template>

    <div class="absolute bottom-0 left-0 right-0 z-10">
        <div class="container-large px-6 mx-auto pb-8 flex gap-3">
            <template x-for="(s, i) in slides" :key="'dot-' + i">
                <button @click="slide = i" class="group flex-1 relative overflow-hidden rounded-xl h-1.5 bg-white/20 cursor-pointer hover:bg-white/30 transition-colors">
                    <div class="absolute inset-0 bg-accent-rose rounded-xl transition-all duration-[3000ms] ease-linear"
                        :class="slide === i ? 'opacity-100' : 'opacity-0'"></div>
                </button>
            </template>
        </div>
    </div>

    <div class="absolute top-32 right-6 lg:right-12 z-10 flex items-center gap-2 text-white/60 text-xs font-mono">
        <span class="text-white text-lg font-heading font-bold" x-text="'0' + (slide + 1)"></span>
        <span class="text-white/30">/</span>
        <span class="text-white/30">0<span x-text="slides.length"></span></span>
    </div>

    <div class="absolute bottom-24 right-6 lg:right-12 z-10 hidden lg:flex gap-3">
        <template x-for="(s, i) in slides" :key="'card-' + i">
            <button @click="slide = i"
                :class="slide === i ? 'bg-white/20 border-accent-rose' : 'bg-white/5 border-white/10 hover:bg-white/10'"
                class="w-24 h-28 rounded-xl border backdrop-blur-sm p-3 text-left transition-all cursor-pointer overflow-hidden">
                <div class="w-full h-full flex flex-col justify-end">
                    <div class="w-6 h-0.5 rounded-full mb-1.5" :class="slide === i ? 'bg-accent-rose' : 'bg-white/20'"></div>
                    <p class="text-white/60 text-[10px] leading-tight font-semibold uppercase tracking-wider line-clamp-2" x-text="s.headline.substring(0, 40) + '...'"></p>
                </div>
            </button>
        </template>
    </div>

    <div class="relative container-large px-6 w-full pt-32 pb-20 lg:pt-40 lg:pb-28 z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="max-w-xl">
                <template x-for="(s, i) in slides" :key="'content-' + i">
                    <div x-show="slide === i" x-cloak
                        x-transition:enter="transition-all duration-500 ease-out"
                        x-transition:enter-start="opacity-0 translate-y-8"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition-all duration-300 ease-in"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 -translate-y-4">
                        <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/80 text-xs uppercase tracking-widest mb-8">
                            <span class="w-2 h-2 bg-warning rounded-full animate-pulse"></span>
                            <span x-text="s.badge"></span>
                        </div>
                        <h1 class="heading-1 text-white mb-6 text-balance" x-text="s.headline"></h1>
                        <p class="body-large text-white/80 mb-10" x-text="s.sub"></p>
                        <div class="flex flex-wrap gap-4">
                            <a href="{{ route('donate') }}" class="btn-primary-lg">
                                Support Our Mission
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            </a>
                            <a href="{{ route('about') }}" class="btn-ghost">
                                Learn More
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </a>
                        </div>
                    </div>
                </template>
            </div>

            <div class="lg:justify-self-end w-full max-w-md">
                <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-8 border border-white/20">
                    <h3 class="font-heading text-2xl font-semibold text-white mb-2">Make a Donation</h3>
                    <p class="text-white/60 text-small mb-6">Your generosity brings hope and healing to communities in need.</p>

                    <div class="space-y-4" x-data="{ frequency: 'once', amount: 50, customAmount: '' }">
                        <div class="flex bg-white/10 rounded-xl p-1">
                            <button @click="frequency = 'once'" :class="frequency === 'once' ? 'bg-white text-primary' : 'text-white/70 hover:text-white'" class="flex-1 py-2.5 px-4 rounded-lg text-sm font-semibold transition-all">One-Time</button>
                            <button @click="frequency = 'monthly'" :class="frequency === 'monthly' ? 'bg-white text-primary' : 'text-white/70 hover:text-white'" class="flex-1 py-2.5 px-4 rounded-lg text-sm font-semibold transition-all">Monthly</button>
                        </div>

                        <div class="grid grid-cols-3 gap-2">
                            @foreach([10, 25, 50, 100, 250, 500] as $amt)
                                <button @click="amount = {{ $amt }}; customAmount = ''" :class="amount === {{ $amt }} ? 'bg-accent-rose text-primary border-accent-rose' : 'bg-white/10 text-white border-white/20 hover:bg-white/20'" class="py-3 px-2 rounded-xl text-sm font-bold border transition-all">{{ $amt >= 1000 ? '$' . number_format($amt/1000, 1) . 'K' : '$' . $amt }}</button>
                            @endforeach
                        </div>

                        <div>
                            <input type="number" x-model="customAmount" @input="if(customAmount) amount = 'custom'" placeholder="Custom amount" class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-white placeholder-white/40 text-sm focus:outline-none focus:border-accent-rose">
                        </div>

                        <a href="{{ route('donate') }}" class="btn-primary-lg w-full text-center">
                            Donate <span x-text="frequency === 'monthly' ? 'Monthly' : 'Now'"></span>
                        </a>

                        <p class="text-center text-white/50 text-xs flex items-center justify-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Secure &amp; encrypted donation
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
