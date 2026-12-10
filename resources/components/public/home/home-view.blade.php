@props([
    'featuredAdvisories' => collect(),
])

<div>
    <!-- 1. Centered Hero Section with Video Background Support -->
    <section x-data="publicHero" x-on:click="finishIntro()" x-on:wheel.window.once="finishIntro()"
        x-on:touchmove.window.once="finishIntro()" x-on:keydown.escape.window="finishIntro()" x-bind:class="{
            'py-36 sm:py-48': $store.publicIntro.active,
            'pt-32 pb-24 sm:pt-36 sm:pb-24': !$store.publicIntro.active,
            'transition-all duration-1000 ease-out': $store.publicIntro.transitioning,
            'transition-none': !$store.publicIntro.transitioning
        }"
        class="relative bg-primary text-white min-h-dvh py-36 sm:py-48 flex items-center justify-center overflow-hidden text-center motion-reduce:transition-none"
        data-hero-section>
        <!-- Initial Whitespace Curtain While Hero Video Loads -->
        <div x-bind:class="{
                'opacity-100': !videoReady,
                'opacity-0': videoReady,
                'transition-opacity duration-500 ease-out': $store.publicIntro.transitioning,
                'transition-none': !$store.publicIntro.transitioning
            }" class="fixed inset-0 z-40 bg-white opacity-100 pointer-events-none motion-reduce:transition-none"
            aria-hidden="true" data-hero-loading-whitespace></div>

        <!-- Repeating Video Background Wrapper -->
        <div class="absolute inset-0 w-full h-full overflow-hidden z-0" aria-hidden="true" data-hero-video-container>
            <video x-bind:class="{
                    'scale-110': $store.publicIntro.active,
                    'scale-100': !$store.publicIntro.active,
                    'transition-transform duration-1000 ease-out': $store.publicIntro.transitioning,
                    'transition-none': !$store.publicIntro.transitioning
                }"
                class="w-full h-full object-cover object-center absolute inset-0 pointer-events-none scale-110 motion-reduce:transition-none motion-reduce:transform-none"
                x-ref="video" autoplay preload="auto" muted loop playsinline data-hero-video>
                <source src="{{ asset('hero.mp4') }}" type="video/mp4">
            </video>
        </div>

        <div x-bind:class="{
                'opacity-40': $store.publicIntro.active,
                'opacity-60': !$store.publicIntro.active,
                'transition-opacity duration-1000 ease-out': $store.publicIntro.transitioning,
                'transition-none': !$store.publicIntro.transitioning
            }" class="absolute inset-0 bg-slate-950 opacity-40 motion-reduce:transition-none" aria-hidden="true"></div>
        <!-- Centered Content on top of video -->
        <div x-bind:class="{
                'scale-105 translate-y-2': $store.publicIntro.active,
                'scale-100 translate-y-0': !$store.publicIntro.active,
                'transition-transform duration-1000 ease-out': $store.publicIntro.transitioning,
                'transition-none': !$store.publicIntro.transitioning
            }"
            class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20 text-center scale-105 translate-y-2 motion-reduce:transition-none motion-reduce:transform-none"
            data-hero-content>
            <h1
                class="font-serif text-4xl sm:text-5xl md:text-6xl font-bold text-white leading-tight mb-6 tracking-tight drop-shadow-md">
                Bagong Nayon 1<br>
                Homeowners Association
            </h1>

            <p
                class="text-base sm:text-lg md:text-xl text-emerald-100 max-w-2xl mx-auto leading-relaxed mb-10 font-normal drop-shadow-md">
                Mabuhay, kapitbahay! Welcome to the official public website of our association in Barangay Bagong Nayon
                1,
                Antipolo City. Here you can read community advisories, view our facilities, and learn how our services
                work.
            </p>

            <div class="w-full max-w-md border-t border-white/20 mx-auto my-8 md:my-10" aria-hidden="true"></div>

            <div class="flex justify-center items-center flex-wrap gap-6 md:gap-12 drop-shadow-md">
                <div x-bind:class="{
                        'translate-y-3 opacity-85': $store.publicIntro.active,
                        'translate-y-0 opacity-100': !$store.publicIntro.active
                    }"
                    class="flex flex-col items-center transition-all duration-700 ease-out delay-100 motion-reduce:transition-none motion-reduce:transform-none">
                    <span class="text-xs uppercase tracking-wider text-slate-200 mb-1 font-medium">Established</span>
                    <span class="font-serif text-2xl md:text-3xl font-bold text-white leading-none">1983</span>
                </div>
                <div class="h-8 border-l border-white/20 hidden sm:block" aria-hidden="true"></div>
                <div x-bind:class="{
                        'translate-y-3 opacity-85': $store.publicIntro.active,
                        'translate-y-0 opacity-100': !$store.publicIntro.active
                    }"
                    class="flex flex-col items-center transition-all duration-700 ease-out delay-200 motion-reduce:transition-none motion-reduce:transform-none">
                    <span class="text-xs uppercase tracking-wider text-slate-200 mb-1 font-medium">Households</span>
                    <span class="font-serif text-2xl md:text-3xl font-bold text-white leading-none">1,480</span>
                </div>
                <div class="h-8 border-l border-white/20 hidden sm:block" aria-hidden="true"></div>
                <div x-bind:class="{
                        'translate-y-3 opacity-85': $store.publicIntro.active,
                        'translate-y-0 opacity-100': !$store.publicIntro.active
                    }"
                    class="flex flex-col items-center transition-all duration-700 ease-out delay-300 motion-reduce:transition-none motion-reduce:transform-none">
                    <span class="text-xs uppercase tracking-wider text-slate-200 mb-1 font-medium">Phases</span>
                    <span class="font-serif text-2xl md:text-3xl font-bold text-white leading-none">4</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Who We Are (Overview) -->
    <section x-data="publicScrollReveal" data-scroll-reveal
        class="relative bg-primary py-16 lg:py-24 overflow-hidden border-b border-white/10 flex flex-col lg:flex-row items-center">
        <!-- Right Full-Height Image Layer (Slides from Right) -->
        <div x-bind:class="{
                'translate-x-12 opacity-0': ready && !revealed,
                'translate-x-0 opacity-100': !ready || revealed
            }"
            class="relative lg:absolute lg:inset-y-0 lg:right-0 w-full lg:w-7/12 h-72 sm:h-96 lg:h-full z-0 overflow-hidden transition-all duration-700 ease-out delay-100 motion-reduce:transition-none motion-reduce:transform-none"
            data-reveal-right>
            <img src="{{ asset('overview.jpg') }}" alt="Bagong Nayon 1 Community"
                class="w-full h-full object-cover object-center" loading="lazy">
            <!-- Light subtle overlay for soft contrast without heavy dimming -->
            <div class="absolute inset-0 w-full h-full bg-slate-950 opacity-20 z-10 pointer-events-none"
                aria-hidden="true"></div>
        </div>

        <!-- Content Container with Overlapping Left Column (Slides from Left) -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div x-bind:class="{
                    '-translate-x-12 opacity-0': ready && !revealed,
                    'translate-x-0 opacity-100': !ready || revealed
                }"
                class="max-w-xl w-full -mt-16 lg:mt-0 relative z-10 transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none"
                data-reveal-left>
                <x-ui.card bodyClass="p-8 sm:p-10 lg:p-12" class="text-slate-800">
                    <h2
                        class="font-serif text-2xl sm:text-3xl lg:text-4xl font-normal text-slate-900 leading-tight mb-5 tracking-tight">
                        A homeowners association run by volunteers, for every household
                    </h2>
                    <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-3">WHO WE ARE</div>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-4">
                        Bagong Nayon 1 HOA is a registered, non-stock and non-profit association of the homeowners of
                        Bagong
                        Nayon 1. Since 1983 our community has grown from a young resettlement neighborhood into 1,480
                        registered households spread across four phases.
                    </p>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-6">
                        Our purpose is simple: keep the community safe, clean, and well-governed. We maintain the roads,
                        drainage and shared facilities, enforce the community rules fairly, and organize the programs
                        that bring neighbors together.
                    </p>
                    <div>
                        <x-ui.button :href="route('public.about')" icon="arrow-right" icon-position="right">
                            <span>Learn more about the association</span>
                        </x-ui.button>
                    </div>
                </x-ui.card>
            </div>
        </div>
    </section>

    <!-- 3. Our Services -->
    <section x-data="publicScrollReveal" data-scroll-reveal
        class="bg-white text-slate-800 py-16 lg:py-24 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10 md:mb-12">
                <h2 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold text-primary m-0 tracking-tight">
                    Our Services
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 md:gap-12 text-center">
                <!-- 1. Full Service / Community Operations -->
                <div x-bind:class="{
                        'translate-y-8 scale-95 opacity-0': ready && !revealed,
                        'translate-y-0 scale-100 opacity-100': !ready || revealed
                    }"
                    class="group flex flex-col items-center p-2 text-center transition-all duration-500 ease-out delay-0 motion-reduce:transition-none motion-reduce:transform-none"
                    data-reveal-pop>
                    <div
                        class="w-20 h-20 rounded-full bg-amber-50 text-accent flex items-center justify-center mb-6 shadow-sm transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-accent group-hover:text-white group-hover:shadow-md motion-reduce:transition-none motion-reduce:transform-none">
                        <x-ui.icon name="home" :size="40" :stroke-width="1.75" />
                    </div>
                    <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900 leading-snug mb-3">
                        Full Service<br>Management Package
                    </h3>
                    <p class="text-sm leading-relaxed text-slate-600 m-0">
                        Comprehensive neighborhood operations, resident coordination, and dedicated
                        community maintenance for all residential blocks.
                    </p>
                </div>

                <!-- 2. Financial Management -->
                <div x-bind:class="{
                        'translate-y-8 scale-95 opacity-0': ready && !revealed,
                        'translate-y-0 scale-100 opacity-100': !ready || revealed
                    }"
                    class="group flex flex-col items-center p-2 text-center transition-all duration-500 ease-out delay-150 motion-reduce:transition-none motion-reduce:transform-none"
                    data-reveal-pop>
                    <div
                        class="w-20 h-20 rounded-full bg-amber-50 text-accent flex items-center justify-center mb-6 shadow-sm transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-accent group-hover:text-white group-hover:shadow-md motion-reduce:transition-none motion-reduce:transform-none">
                        <x-ui.icon name="bar-chart-3" :size="40" :stroke-width="1.75" />
                    </div>
                    <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900 leading-snug mb-3">
                        Financial<br>Management Package
                    </h3>
                    <p class="text-sm leading-relaxed text-slate-600 m-0">
                        Transparent association dues collection, automated billing statements, audited fund accounting,
                        and periodic financial reporting.
                    </p>
                </div>

                <!-- 3. Architectural & Compliance -->
                <div x-bind:class="{
                        'translate-y-8 scale-95 opacity-0': ready && !revealed,
                        'translate-y-0 scale-100 opacity-100': !ready || revealed
                    }"
                    class="group flex flex-col items-center p-2 text-center transition-all duration-500 ease-out delay-300 motion-reduce:transition-none motion-reduce:transform-none"
                    data-reveal-pop>
                    <div
                        class="w-20 h-20 rounded-full bg-amber-50 text-accent flex items-center justify-center mb-6 shadow-sm transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-accent group-hover:text-white group-hover:shadow-md motion-reduce:transition-none motion-reduce:transform-none">
                        <x-ui.icon name="badge-check" :size="40" :stroke-width="1.75" />
                    </div>
                    <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900 leading-snug mb-3">
                        Architectural Control:<br>Compliance Administration
                    </h3>
                    <p class="text-sm leading-relaxed text-slate-600 m-0">
                        Review and administration of residential construction permits, setback clearances, and community
                        master plan covenants.
                    </p>
                </div>

                <!-- 4. Consultation & Assistance -->
                <div x-bind:class="{
                        'translate-y-8 scale-95 opacity-0': ready && !revealed,
                        'translate-y-0 scale-100 opacity-100': !ready || revealed
                    }"
                    class="group flex flex-col items-center p-2 text-center transition-all duration-500 ease-out delay-500 motion-reduce:transition-none motion-reduce:transform-none"
                    data-reveal-pop>
                    <div
                        class="w-20 h-20 rounded-full bg-amber-50 text-accent flex items-center justify-center mb-6 shadow-sm transition-all duration-300 ease-out group-hover:scale-105 group-hover:bg-accent group-hover:text-white group-hover:shadow-md motion-reduce:transition-none motion-reduce:transform-none">
                        <x-ui.icon name="messages-square" :size="40" :stroke-width="1.75" />
                    </div>
                    <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900 leading-snug mb-3">
                        Consultation:<br>Community Assistance
                    </h3>
                    <p class="text-sm leading-relaxed text-slate-600 m-0">
                        Prompt resident grievance resolution, neighbor mediation support, official HOA certifications,
                        and general member assistance.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Homeowner Testimonial & Contact CTA -->
    <section x-data="publicScrollReveal" data-scroll-reveal
        class="relative bg-primary py-16 lg:py-24 overflow-hidden border-b border-white/10 flex flex-col lg:flex-row items-center">
        <!-- Left Full-Height Image Layer with Warm Amber Overlay (Slides from Left) -->
        <div x-bind:class="{
                '-translate-x-12 opacity-0': ready && !revealed,
                'translate-x-0 opacity-100': !ready || revealed
            }"
            class="relative lg:absolute lg:inset-y-0 lg:left-0 w-full lg:w-7/12 h-80 sm:h-96 lg:h-full z-0 overflow-hidden transition-all duration-700 ease-out delay-100 motion-reduce:transition-none motion-reduce:transform-none"
            data-reveal-left>
            <img src="{{ asset('history-bg.jpg') }}" alt="Bagong Nayon 1 Community Homes"
                class="w-full h-full object-cover object-center" loading="lazy">
            <div class="absolute inset-0 bg-accent/30 flex items-center justify-center p-6 z-10">
                <div class="max-w-sm text-white text-center flex flex-col items-center drop-shadow-sm">
                    <h3 class="font-serif text-2xl md:text-3xl font-bold text-white leading-tight mb-5">
                        We&rsquo;re ready to help.<br>
                        Contact us today.
                    </h3>
                    <a href="{{ route('public.contact') }}"
                        class="inline-flex items-center gap-2 text-base font-semibold text-white hover:underline mb-4 transition duration-150">
                        <span>Contact the HOA Office:</span>
                    </a>
                    <div class="flex items-center justify-center gap-2 text-white font-bold text-base">
                        <x-ui.icon name="phone" :size="16" />
                        <a href="tel:0281234567" class="hover:underline">(02) 8123 4567</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Container with Overlapping Right Column (Slides from Right) -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
            <div x-bind:class="{
                    'translate-x-12 opacity-0': ready && !revealed,
                    'translate-x-0 opacity-100': !ready || revealed
                }"
                class="max-w-xl w-full ml-auto -mt-16 lg:mt-0 relative z-10 transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none"
                data-reveal-right>
                <x-ui.card bodyClass="p-8 sm:p-10 lg:p-12" class="text-slate-800">
                    <h2
                        class="font-serif text-2xl sm:text-3xl lg:text-4xl font-normal text-slate-900 leading-tight mb-5 tracking-tight">
                        What homeowners say about living in Bagong Nayon 1
                    </h2>
                    <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-3">COMMUNITY VOICES</div>
                    <blockquote
                        class="font-serif italic text-base sm:text-lg text-slate-700 leading-relaxed mb-6 p-0 border-none m-0">
                        &ldquo;Living in Bagong Nayon 1 gives our family true peace of mind. The volunteer officers are
                        approachable, respectful, and always willing to help any homeowner with questions or concerns.
                        You
                        can
                        genuinely feel that they want the best for our community.&rdquo;
                    </blockquote>
                    <div class="flex items-center gap-4 pt-5 border-t border-slate-100">
                        <div
                            class="w-11 h-11 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0">
                            <x-ui.icon name="user" :size="20" />
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-primary">Verified Homeowner
                                &bull;
                                15 Years Resident</div>
                            <div class="text-xs text-slate-500 mt-1">Phase 2, Barangay Bagong Nayon 1</div>
                        </div>
                    </div>
                </x-ui.card>
            </div>
        </div>
    </section>

    <!-- 5. Latest Advisories -->
    <section x-data="publicScrollReveal" data-scroll-reveal
        class="py-20 lg:py-24 bg-slate-50 border-b border-slate-200 overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row justify-between sm:items-end gap-4 mb-10">
                <div class="flex flex-col gap-3">
                    <h2 class="font-serif text-3xl md:text-4xl font-bold text-slate-900 m-0 tracking-tight">What's
                        happening in the community</h2>
                    <div class="text-xs font-bold text-secondary uppercase tracking-widest">LATEST ADVISORIES</div>
                </div>
                <div>
                    <a href="{{ route('public.advisories') }}"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-primary hover:text-primary-hover transition duration-150">
                        <span>View all advisories</span>
                        <x-ui.icon name="arrow-right" :size="16" />
                    </a>
                </div>
            </div>

            @php
                $primaryAdvisory = $featuredAdvisories->first();
                $secondaryAdvisories = $featuredAdvisories->slice(1, 3)->values();
                $advisoryDelays = ['delay-100', 'delay-200', 'delay-300'];
            @endphp

            <!-- Magazine Split Grid (Big Latest Advisory on Left, 3 Stacked on Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">
                <!-- Left: Dominant Latest Advisory -->
                @if($primaryAdvisory)
                    <x-ui.card bodyClass="p-7 md:p-8 flex flex-col justify-between" x-bind:class="{
                                '-translate-x-8 opacity-0': ready && !revealed,
                                'translate-x-0 opacity-100': !ready || revealed
                            }"
                        class="lg:col-span-7 transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none"
                        data-reveal-left role="article">
                        <div>
                            <div class="flex justify-between items-center mb-4">
                                <x-ui.badge
                                    variant="{{ $primaryAdvisory->category === 'emergency' ? 'danger' : 'primary' }}">
                                    {{ $primaryAdvisory->category_label }}
                                </x-ui.badge>
                                <span class="text-xs text-slate-400">{{ $primaryAdvisory->formatted_date }}</span>
                            </div>

                            <h3
                                class="font-sans text-2xl md:text-3xl font-bold text-slate-900 leading-tight my-4 tracking-tight">
                                {{ $primaryAdvisory->title }}
                            </h3>

                            <p class="text-sm md:text-base text-slate-600 leading-relaxed mb-6">
                                {{ $primaryAdvisory->summary }}
                            </p>

                            @if($primaryAdvisory->affected_areas)
                                <div
                                    class="flex items-center gap-3 bg-blue-50 text-blue-900 px-4 py-2 rounded-lg text-xs md:text-sm font-medium mb-8 border border-blue-100">
                                    <x-ui.icon name="alert-triangle" :size="16" class="text-blue-600 shrink-0" />
                                    <span>Coverage: {{ $primaryAdvisory->affected_areas }}</span>
                                </div>
                            @endif
                        </div>

                        <div class="flex justify-between items-center pt-4 border-t border-slate-100 mt-auto">
                            <span class="text-xs text-slate-400">{{ $primaryAdvisory->issuing_office }}</span>
                            <a href="{{ route('public.advisories') }}"
                                class="text-xs md:text-sm font-semibold text-primary hover:text-primary-hover hover:underline inline-flex items-center gap-1 transition duration-150">
                                <span>Read full notice</span>
                                <x-ui.icon name="arrow-right" :size="14" />
                            </a>
                        </div>
                    </x-ui.card>
                @else
                    <x-commons.notice-box class="lg:col-span-12" icon="newspaper"
                        title="No advisories published yet">Community notices will appear here when the HOA office publishes
                        an update.</x-commons.notice-box>
                @endif

                <!-- Right: 3 Stacked Recent Advisories -->
                <div class="lg:col-span-5 flex flex-col justify-between gap-4 h-full">
                    @foreach($secondaryAdvisories as $index => $advisory)
                        <x-ui.card bodyClass="p-5 md:p-6 flex flex-col justify-between flex-1" x-bind:class="{
                                    'translate-y-6 opacity-0': ready && !revealed,
                                    'translate-y-0 opacity-100': !ready || revealed
                                }"
                            class="transition-all duration-500 ease-out {{ $advisoryDelays[$index] ?? 'delay-300' }} motion-reduce:transition-none motion-reduce:transform-none"
                            data-reveal-pop role="article">
                            <div>
                                <div class="flex justify-between items-center mb-3">
                                    <x-ui.badge
                                        variant="{{ $advisory->category === 'emergency' ? 'danger' : 'primary' }}">{{ $advisory->category_label }}</x-ui.badge>
                                    <span class="text-xs text-slate-400">{{ $advisory->formatted_date }}</span>
                                </div>
                                <h4 class="font-sans text-base md:text-lg font-bold tracking-tight text-slate-900 leading-snug mb-2">
                                    {{ $advisory->title }}
                                </h4>
                                <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4 line-clamp-2">
                                    {{ $advisory->summary }}
                                </p>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-slate-100 mt-auto">
                                <span
                                    class="text-xs text-slate-400 truncate max-w-44">{{ $advisory->issuing_office }}</span>
                                <a href="{{ route('public.advisories') }}"
                                    class="text-xs font-semibold text-primary hover:text-primary-hover hover:underline inline-flex items-center gap-1 transition duration-150 shrink-0">
                                    <span>Details</span>
                                    <x-ui.icon name="arrow-right" :size="12" />
                                </a>
                            </div>
                        </x-ui.card>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Interactive Community Map -->
    @php
        $mapLocations = [
            [
                'id' => 'hoa-office',
                'name' => 'HOA Administration Office',
                'category' => 'Administration',
                'address' => 'BN1HOA OFFICE, Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal',
                'description' => 'Walk-in desk for association dues, clearances, residency verification, and community assistance. Open Mon–Fri (8:00 AM–5:00 PM) and Sat (8:00 AM–12:00 NN).',
                'query' => 'BN1HOA OFFICE, Antipolo, Rizal',
                'zoom' => 18,
                'icon' => 'building-2',
                'ctaLabel' => 'Contact HOA Office',
                'ctaUrl' => route('public.contact'),
            ],
            [
                'id' => 'covered-court',
                'name' => 'Covered Court',
                'category' => 'Community Facility',
                'address' => 'BN1 Multi-Purpose Covered Court, Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal',
                'description' => 'Multi-purpose covered court hosting barangay assemblies, basketball leagues, and neighborhood programs.',
                'query' => 'BN1 Multi-Purpose Covered Court, Antipolo, Rizal',
                'zoom' => 18,
                'icon' => 'map-pin',
                'ctaLabel' => 'View Amenities & Rates',
                'ctaUrl' => route('public.amenities'),
            ],
            [
                'id' => 'multipurpose-hall',
                'name' => 'Multipurpose Hall',
                'category' => 'Community Facility',
                'address' => 'BN1 Multi-Purpose Hall, Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal',
                'description' => 'Versatile multipurpose hall available for homeowner meetings, seminars, workshops, and family gatherings.',
                'query' => 'BN1 Multi-Purpose Hall, Antipolo, Rizal',
                'zoom' => 18,
                'icon' => 'calendar',
                'ctaLabel' => 'View Amenities & Rates',
                'ctaUrl' => route('public.amenities'),
            ],
            [
                'id' => 'community-overview',
                'name' => 'Bagong Nayon 1 Overview',
                'category' => 'Neighborhood',
                'address' => 'Barangay Bagong Nayon 1, Antipolo City, 1870 Rizal',
                'description' => 'Wider aerial view of all four residential phases, access roads, and surrounding landmarks in Antipolo City.',
                'query' => '14.6259,121.1676',
                'zoom' => 16,
                'icon' => 'map',
                'ctaLabel' => 'Learn Our History',
                'ctaUrl' => route('public.about'),
            ],
        ];
    @endphp

    <section x-data="publicScrollReveal" data-scroll-reveal
        class="py-20 lg:py-24 bg-white border-b border-slate-200 overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
            x-data="publicCommunityMap(@js($mapLocations))" data-community-map>
            <div class="flex flex-col sm:flex-row justify-between sm:items-end gap-4 mb-10">
                <div class="flex flex-col gap-3">
                    <h2 class="font-serif text-3xl md:text-4xl font-bold text-slate-900 m-0 tracking-tight">
                        Explore Bagong Nayon 1
                    </h2>
                    <div class="text-xs font-bold text-secondary uppercase tracking-widest">COMMUNITY MAP</div>
                </div>
                <div>
                    <a x-bind:href="mapUrl"
                        href="https://www.google.com/maps/search/?api=1&query=BN1HOA+OFFICE%2C+Antipolo%2C+Rizal"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 text-sm font-semibold text-primary hover:text-primary-hover transition duration-150">
                        <span>Open in Google Maps</span>
                        <x-ui.icon name="external-link" :size="15" />
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">
                <!-- Left: Interactive Landmark Directory -->
                <div x-bind:class="{
                        '-translate-x-8 opacity-0': ready && !revealed,
                        'translate-x-0 opacity-100': !ready || revealed
                    }"
                    class="lg:col-span-4 flex flex-col gap-3 transition-all duration-700 ease-out motion-reduce:transition-none motion-reduce:transform-none"
                    data-reveal-left>
                    @foreach($mapLocations as $location)
                        <button type="button"
                            x-on:click="selectLocation('{{ $location['id'] }}')"
                            x-bind:aria-pressed="activeId === '{{ $location['id'] }}'"
                            x-bind:class="{
                                'border-primary bg-primary-light/50 ring-1 ring-primary/20 shadow-sm': activeId === '{{ $location['id'] }}',
                                'border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50': activeId !== '{{ $location['id'] }}'
                            }"
                            class="w-full text-left rounded-xl border p-4 transition-all duration-200 ease-out focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary cursor-pointer motion-reduce:transition-none">
                            <div class="flex items-start gap-3.5">
                                <div x-bind:class="{
                                        'bg-primary text-white': activeId === '{{ $location['id'] }}',
                                        'bg-amber-50 text-accent': activeId !== '{{ $location['id'] }}'
                                    }"
                                    class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0 transition-colors duration-200">
                                    <x-ui.icon name="{{ $location['icon'] }}" :size="18" />
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold uppercase tracking-wider text-secondary">
                                            {{ $location['category'] }}
                                        </span>
                                    </div>
                                    <h3 class="font-serif text-base font-bold text-slate-900 leading-snug mt-0.5">
                                        {{ $location['name'] }}
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-1 line-clamp-1">
                                        {{ $location['address'] }}
                                    </p>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>

                <!-- Right: Interactive Embedded Map Frame & Details -->
                <div x-bind:class="{
                        'translate-x-8 opacity-0': ready && !revealed,
                        'translate-x-0 opacity-100': !ready || revealed
                    }"
                    class="lg:col-span-8 flex flex-col transition-all duration-700 ease-out delay-100 motion-reduce:transition-none motion-reduce:transform-none"
                    data-reveal-right>
                    <x-ui.card bodyClass="p-0 flex flex-col h-full overflow-hidden" class="h-full">
                        <!-- Map Controls Bar -->
                        <div class="flex flex-wrap items-center justify-between gap-3 px-4 sm:px-5 py-3 bg-slate-50 border-b border-slate-200">
                            <div class="inline-flex items-center rounded-lg bg-white p-1 border border-slate-200 shadow-2xs"
                                role="group" aria-label="Map view style">
                                <button type="button" x-on:click="setMapType('m')"
                                    x-bind:aria-pressed="mapType === 'm'"
                                    x-bind:class="{
                                        'bg-primary text-white shadow-2xs': mapType === 'm',
                                        'text-slate-600 hover:text-slate-900': mapType !== 'm'
                                    }"
                                    class="inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-semibold transition-colors duration-150 cursor-pointer">
                                    <x-ui.icon name="map" :size="14" />
                                    <span>Street</span>
                                </button>
                                <button type="button" x-on:click="setMapType('k')"
                                    x-bind:aria-pressed="mapType === 'k'"
                                    x-bind:class="{
                                        'bg-primary text-white shadow-2xs': mapType === 'k',
                                        'text-slate-600 hover:text-slate-900': mapType !== 'k'
                                    }"
                                    class="inline-flex items-center gap-1.5 rounded-md px-3 py-1.5 text-xs font-semibold transition-colors duration-150 cursor-pointer">
                                    <x-ui.icon name="layers" :size="14" />
                                    <span>Satellite</span>
                                </button>
                            </div>

                            <div class="flex items-center gap-1.5" role="group" aria-label="Map zoom controls">
                                <button type="button" x-on:click="zoomOut()" x-bind:disabled="zoom <= 15"
                                    aria-label="Zoom out"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer">
                                    <x-ui.icon name="minus" :size="15" />
                                </button>
                                <span class="px-2 text-xs font-semibold text-slate-500 tabular-nums"
                                    x-text="`Zoom ${zoom}×`">Zoom 18×</span>
                                <button type="button" x-on:click="zoomIn()" x-bind:disabled="zoom >= 19"
                                    aria-label="Zoom in"
                                    class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 bg-white text-slate-700 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed transition-colors cursor-pointer">
                                    <x-ui.icon name="plus" :size="15" />
                                </button>
                                <button type="button" x-on:click="resetView()"
                                    aria-label="Reset map view"
                                    class="inline-flex items-center gap-1.5 h-8 px-2.5 ml-1 rounded-lg border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition-colors cursor-pointer">
                                    <x-ui.icon name="rotate-ccw" :size="13" />
                                    <span class="hidden sm:inline">Reset</span>
                                </button>
                            </div>
                        </div>

                        <!-- Embedded Interactive Map Viewport -->
                        <div class="relative w-full h-80 sm:h-96 lg:h-auto lg:min-h-96 lg:flex-1 bg-slate-100 overflow-hidden">
                            <iframe
                                src="https://maps.google.com/maps?q=BN1HOA+OFFICE%2C+Antipolo%2C+Rizal&t=m&z=18&ie=UTF8&iwloc=&output=embed"
                                x-bind:src="embedUrl"
                                x-on:load="onFrameLoad()"
                                width="100%"
                                height="100%"
                                title="Interactive map of Bagong Nayon 1, Antipolo, Rizal"
                                class="absolute inset-0 w-full h-full lg:inset-x-0 lg:bottom-auto lg:-top-[185px] lg:h-[calc(100%+370px)] border-0 block"
                                allowfullscreen
                                referrerpolicy="no-referrer-when-downgrade"></iframe>

                            <div x-show="loading" x-cloak
                                class="absolute inset-0 bg-white/70 backdrop-blur-[1px] flex items-center justify-center pointer-events-none transition-opacity duration-200">
                                <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-semibold text-primary shadow-sm border border-slate-200">
                                    Updating map view&hellip;
                                </span>
                            </div>
                        </div>

                        <!-- Selected Location Details Footer -->
                        <div class="p-5 sm:p-6 bg-white border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 text-xs font-semibold text-secondary uppercase tracking-wider">
                                    <x-ui.icon name="map-pin" :size="13" class="text-accent" />
                                    <span x-text="activeLocation?.address">BN1HOA OFFICE, Cluster I, Bagong Nayon 1, Antipolo, 1870 Rizal</span>
                                </div>
                                <h3 class="font-serif text-xl font-bold text-slate-900 mt-1"
                                    x-text="activeLocation?.name">HOA Administration Office</h3>
                                <p class="text-sm text-slate-600 leading-relaxed mt-1"
                                    x-text="activeLocation?.description">
                                    Walk-in desk for association dues, clearances, residency verification, and community assistance. Open Mon–Fri (8:00 AM–5:00 PM) and Sat (8:00 AM–12:00 NN).
                                </p>
                            </div>
                            <div class="flex flex-wrap sm:flex-col items-stretch sm:items-end gap-2 shrink-0">
                                <a x-bind:href="directionsUrl"
                                    href="https://www.google.com/maps/dir/?api=1&destination=BN1HOA+OFFICE%2C+Antipolo%2C+Rizal"
                                    target="_blank" rel="noopener noreferrer"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-xs sm:text-sm font-semibold text-white hover:bg-primary-hover transition-colors">
                                    <x-ui.icon name="navigation" :size="15" />
                                    <span>Get Directions</span>
                                </a>
                                <a x-bind:href="activeLocation?.ctaUrl"
                                    href="{{ route('public.contact') }}"
                                    class="inline-flex items-center justify-center gap-1.5 text-xs font-semibold text-primary hover:text-primary-hover hover:underline px-2 py-1">
                                    <span x-text="activeLocation?.ctaLabel">Contact HOA Office</span>
                                    <x-ui.icon name="arrow-right" :size="13" />
                                </a>
                            </div>
                        </div>
                    </x-ui.card>
                </div>
            </div>
        </div>
    </section>
</div>