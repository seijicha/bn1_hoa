@props([
    'featuredAdvisories' => collect(),
])

<div>
    <!-- 1. Centered Hero Section with Video Background Support -->
    <section
        class="relative bg-primary text-white py-24 sm:py-28 md:py-36 flex items-center justify-center overflow-hidden text-center"
        data-hero-section>
        <!-- Repeating Video Background Wrapper -->
        <div class="absolute inset-0 w-full h-full overflow-hidden z-0" aria-hidden="true" data-hero-video-container>
            <video class="w-full h-full object-cover absolute inset-0 pointer-events-none" autoplay muted loop
                playsinline data-hero-video>
                <source src="{{ asset('hero.mp4') }}" type="video/mp4">
            </video>
        </div>

        <!-- Centered Content on top of video -->
        <div class="container mx-auto px-4 relative z-20 max-w-4xl text-center" data-hero-content>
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
                <div class="flex flex-col items-center">
                    <span class="text-xs uppercase tracking-wider text-slate-200 mb-1 font-medium">Established</span>
                    <span class="font-serif text-2xl md:text-3xl font-bold text-white leading-none">1983</span>
                </div>
                <div class="h-8 border-l border-white/20 hidden sm:block" aria-hidden="true"></div>
                <div class="flex flex-col items-center">
                    <span class="text-xs uppercase tracking-wider text-slate-200 mb-1 font-medium">Households</span>
                    <span class="font-serif text-2xl md:text-3xl font-bold text-white leading-none">1,480</span>
                </div>
                <div class="h-8 border-l border-white/20 hidden sm:block" aria-hidden="true"></div>
                <div class="flex flex-col items-center">
                    <span class="text-xs uppercase tracking-wider text-slate-200 mb-1 font-medium">Phases</span>
                    <span class="font-serif text-2xl md:text-3xl font-bold text-white leading-none">4</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Who We Are (Overview) -->
    <section
        class="relative bg-primary py-16 lg:py-24 overflow-hidden border-b border-white/10 flex flex-col lg:flex-row items-center">
        <!-- Right Full-Height Image Layer -->
        <div
            class="relative lg:absolute lg:inset-y-0 lg:right-0 w-full lg:w-7/12 h-72 sm:h-96 lg:h-full z-0 overflow-hidden">
            <img src="{{ asset('overview.jpg') }}" alt="Bagong Nayon 1 Community"
                class="w-full h-full object-cover object-center" loading="lazy">
            <!-- Light subtle overlay for soft contrast without heavy dimming -->
            <div class="absolute inset-0 w-full h-full bg-slate-950 opacity-20 z-10 pointer-events-none"
                aria-hidden="true"></div>
        </div>

        <!-- Content Container with Overlapping Left Column -->
        <div class="container mx-auto px-4 relative z-10 w-full">
            <div
                class="bg-white text-slate-800 p-8 sm:p-10 lg:p-12 rounded-2xl shadow-2xl max-w-xl w-full -mt-16 lg:mt-0 relative z-10">
                <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-3">WHO WE ARE</div>
                <h2
                    class="font-serif text-2xl sm:text-3xl lg:text-4xl font-normal text-slate-900 leading-tight mb-5 tracking-tight">
                    A homeowners association run by volunteers, for every household
                </h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-4">
                    Bagong Nayon 1 HOA is a registered, non-stock and non-profit association of the homeowners of Bagong
                    Nayon 1. Since 1983 our community has grown from a young resettlement neighborhood into 1,480
                    registered households spread across four phases.
                </p>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-6">
                    Our purpose is simple: keep the community safe, clean, and well-governed. We manage gate security
                    and visitor control, maintain the roads, drainage and shared facilities, enforce the community rules
                    fairly, and organize the programs that bring neighbors together.
                </p>
                <div>
                    <a href="{{ route('public.about') }}"
                        class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-white font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-lg shadow-md hover:shadow-lg transition duration-150">
                        <span>Learn more about the association</span>
                        <x-ui.icon name="arrow-right" :size="16" />
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Our Services -->
    <section class="bg-white text-slate-800 py-24 lg:py-32 border-b border-slate-200">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 md:mb-20">
                <h2 class="font-serif text-3xl sm:text-4xl md:text-5xl font-bold text-primary m-0 tracking-tight">
                    Our Services
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 md:gap-12 text-center">
                <!-- 1. Full Service / Community Operations -->
                <div class="flex flex-col items-center p-2 text-center">
                    <div
                        class="w-20 h-20 rounded-full bg-amber-50 text-accent flex items-center justify-center mb-6 shadow-sm">
                        <x-ui.icon name="home" :size="40" :stroke-width="1.75" />
                    </div>
                    <h3 class="font-serif text-lg md:text-xl font-bold text-slate-900 leading-snug mb-3">
                        Full Service<br>Management Package
                    </h3>
                    <p class="text-sm leading-relaxed text-slate-600 m-0">
                        Comprehensive round-the-clock neighborhood operations, security gate protocols, and dedicated
                        community maintenance for all residential blocks.
                    </p>
                </div>

                <!-- 2. Financial Management -->
                <div class="flex flex-col items-center p-2 text-center">
                    <div
                        class="w-20 h-20 rounded-full bg-amber-50 text-accent flex items-center justify-center mb-6 shadow-sm">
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
                <div class="flex flex-col items-center p-2 text-center">
                    <div
                        class="w-20 h-20 rounded-full bg-amber-50 text-accent flex items-center justify-center mb-6 shadow-sm">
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
                <div class="flex flex-col items-center p-2 text-center">
                    <div
                        class="w-20 h-20 rounded-full bg-amber-50 text-accent flex items-center justify-center mb-6 shadow-sm">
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
    <section
        class="relative bg-primary py-16 lg:py-24 overflow-hidden border-b border-white/10 flex flex-col lg:flex-row items-center">
        <!-- Left Full-Height Image Layer with Warm Amber Overlay -->
        <div
            class="relative lg:absolute lg:inset-y-0 lg:left-0 w-full lg:w-7/12 h-80 sm:h-96 lg:h-full z-0 overflow-hidden">
            <img src="{{ asset('history-bg.jpg') }}" alt="Bagong Nayon 1 Community Homes"
                class="w-full h-full object-cover object-center" loading="lazy">
            <div class="absolute inset-0 bg-amber-600/90 flex items-center justify-center p-6 z-10">
                <div class="max-w-sm text-white text-center flex flex-col items-center">
                    <h3 class="font-serif text-2xl md:text-3xl font-bold text-white leading-tight mb-5">
                        We&rsquo;re ready to help.<br>
                        Contact us today.
                    </h3>
                    <a href="{{ route('public.contact') }}"
                        class="inline-flex items-center justify-center gap-2 border-2 border-white bg-transparent hover:bg-white text-white hover:text-accent-hover font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-lg mb-4 transition duration-150">
                        <span>Contact the HOA Office</span>
                        <x-ui.icon name="arrow-right" :size="14" />
                    </a>
                    <div class="flex items-center justify-center gap-2 text-white font-bold text-base">
                        <x-ui.icon name="phone" :size="16" />
                        <a href="tel:0281234567" class="hover:underline">(02) 8123 4567</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Container with Overlapping Right Column -->
        <div class="container mx-auto px-4 relative z-10 w-full">
            <div
                class="bg-white text-slate-800 p-8 sm:p-10 lg:p-12 rounded-2xl shadow-2xl max-w-xl w-full ml-auto -mt-16 lg:mt-0 relative z-10">
                <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-3">COMMUNITY VOICES</div>
                <h2
                    class="font-serif text-2xl sm:text-3xl lg:text-4xl font-normal text-slate-900 leading-tight mb-5 tracking-tight">
                    What homeowners say about living in Bagong Nayon 1
                </h2>
                <blockquote
                    class="font-serif italic text-base sm:text-lg text-slate-700 leading-relaxed mb-6 p-0 border-none m-0">
                    &ldquo;Living in Bagong Nayon 1 gives our family true peace of mind. The volunteer officers are
                    approachable, respectful, and always willing to help any homeowner with questions or concerns. You
                    can
                    genuinely feel that they want the best for our community.&rdquo;
                </blockquote>
                <div class="flex items-center gap-4 pt-5 border-t border-slate-100">
                    <div
                        class="w-11 h-11 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0">
                        <x-ui.icon name="user" :size="20" />
                    </div>
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wider text-primary">Verified Homeowner &bull;
                            15 Years Resident</div>
                        <div class="text-xs text-slate-500 mt-1">Phase 2, Barangay Bagong Nayon 1</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Latest Advisories -->
    <section class="py-20 lg:py-24 bg-slate-50 border-b border-slate-200">
        <div class="container mx-auto px-4">
            <div class="flex flex-col sm:flex-row justify-between sm:items-end gap-4 mb-10">
                <div>
                    <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-2">LATEST ADVISORIES</div>
                    <h2 class="font-serif text-3xl md:text-4xl font-bold text-slate-900 m-0 tracking-tight">What's happening in the community</h2>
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
                $secondaryAdvisories = $featuredAdvisories->slice(1, 3);
            @endphp

            <!-- Magazine Split Grid (Big Latest Advisory on Left, 3 Stacked on Right) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">
                <!-- Left: Dominant Latest Advisory -->
                @if($primaryAdvisory)
                    <article
                        class="lg:col-span-7 bg-white border border-slate-200 border-t-4 border-t-accent rounded-2xl p-7 md:p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition duration-200">
                        <div>
                            <div class="flex justify-between items-center mb-4">
                                <x-ui.badge variant="{{ $primaryAdvisory->category === 'emergency' ? 'danger' : 'primary' }}">
                                    {{ $primaryAdvisory->category_label }}
                                </x-ui.badge>
                                <span class="text-xs text-slate-400">{{ $primaryAdvisory->formatted_date }}</span>
                            </div>

                            <h3
                                class="font-serif text-2xl md:text-3xl font-bold text-slate-900 leading-tight my-4 tracking-tight">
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
                    </article>
                @else
                    <article
                        class="lg:col-span-7 bg-white border border-slate-200 border-t-4 border-t-accent rounded-2xl p-7 md:p-8 shadow-sm flex flex-col justify-between hover:shadow-md transition duration-200">
                        <div>
                            <div class="flex justify-between items-center mb-4">
                                <x-ui.badge variant="primary">Emergency</x-ui.badge>
                                <span class="text-xs text-slate-400">Sept 11, 2026</span>
                            </div>
                            <h3 class="font-serif text-2xl md:text-3xl font-bold text-slate-900 leading-tight my-4 tracking-tight">
                                Scheduled Water Service Interruption &mdash; Phases 3 and 4
                            </h3>
                            <p class="text-sm md:text-base text-slate-600 leading-relaxed mb-6">
                                Water service will be temporarily shut off for emergency repair of the main distribution
                                line along Sampaguita Street. Homeowners are advised to store sufficient water.
                            </p>
                        </div>
                        <div class="flex justify-between items-center pt-4 border-t border-slate-100 mt-auto">
                            <span class="text-xs text-slate-400">HOA Utilities Committee</span>
                            <a href="{{ route('public.advisories') }}" class="text-xs md:text-sm font-semibold text-primary hover:text-primary-hover hover:underline inline-flex items-center gap-1 transition duration-150">
                                <span>Read full notice</span>
                                <x-ui.icon name="arrow-right" :size="14" />
                            </a>
                        </div>
                    </article>
                @endif

                <!-- Right: 3 Stacked Recent Advisories -->
                <div class="lg:col-span-5 flex flex-col justify-between gap-4 h-full">
                    @forelse($secondaryAdvisories as $advisory)
                        <article
                            class="bg-white border border-slate-200 rounded-xl p-5 md:p-6 flex flex-col justify-between shadow-sm hover:shadow-md hover:border-slate-300 transition duration-200 flex-1">
                            <div>
                                <div class="flex justify-between items-center mb-3">
                                    <x-ui.badge variant="{{ $advisory->category === 'emergency' ? 'danger' : 'primary' }}">{{ $advisory->category_label }}</x-ui.badge>
                                    <span class="text-xs text-slate-400">{{ $advisory->formatted_date }}</span>
                                </div>
                                <h4 class="font-serif text-base md:text-lg font-bold text-slate-900 leading-snug mb-2">
                                    {{ $advisory->title }}
                                </h4>
                                <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4 line-clamp-2">
                                    {{ $advisory->summary }}
                                </p>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-slate-100 mt-auto">
                                <span class="text-xs text-slate-400 truncate max-w-[180px]">{{ $advisory->issuing_office }}</span>
                                <a href="{{ route('public.advisories') }}"
                                    class="text-xs font-semibold text-primary hover:text-primary-hover hover:underline inline-flex items-center gap-1 transition duration-150 shrink-0">
                                    <span>Details</span>
                                    <x-ui.icon name="arrow-right" :size="12" />
                                </a>
                            </div>
                        </article>
                    @empty
                        <article class="bg-white border border-slate-200 rounded-xl p-5 md:p-6 flex flex-col justify-between shadow-sm hover:shadow-md hover:border-slate-300 transition duration-200 flex-1">
                            <div>
                                <div class="flex justify-between items-center mb-3">
                                    <x-ui.badge variant="primary">Security</x-ui.badge>
                                    <span class="text-xs text-slate-400">Sept 8, 2026</span>
                                </div>
                                <h4 class="font-serif text-base md:text-lg font-bold text-slate-900 leading-snug mb-2">
                                    Enhanced Community Night Patrols and Perimeter Security
                                </h4>
                                <p class="text-xs md:text-sm text-slate-500 leading-relaxed mb-4">
                                    The HOA Security Committee has deployed coordinated roving patrols and updated perimeter lighting.
                                </p>
                            </div>
                            <div class="flex justify-between items-center pt-3 border-t border-slate-100 mt-auto">
                                <span class="text-xs text-slate-400">Security Committee</span>
                                <a href="{{ route('public.advisories') }}" class="text-xs font-semibold text-primary hover:text-primary-hover hover:underline inline-flex items-center gap-1 transition duration-150">
                                    <span>Details</span>
                                    <x-ui.icon name="arrow-right" :size="12" />
                                </a>
                            </div>
                        </article>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
</div>