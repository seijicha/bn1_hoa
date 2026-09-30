<section class="relative bg-primary py-16 lg:py-24 overflow-hidden border-b border-white/10 flex flex-col lg:flex-row items-center">
    <!-- Left Full-Height Image Layer with Warm Amber Overlay (Alternating picture to left side) -->
    <div class="relative lg:absolute lg:inset-y-0 lg:left-0 w-full lg:w-7/12 h-80 sm:h-96 lg:h-full z-0 overflow-hidden">
        <img src="{{ asset('history-bg.jpg') }}" alt="Bagong Nayon 1 Community Homes" class="w-full h-full object-cover object-center" loading="lazy">
        <div class="absolute inset-0 bg-amber-600/90 flex items-center justify-center lg:justify-start p-6 lg:pl-16 z-10">
            <div class="max-w-xs text-white text-center flex flex-col items-center">
                <h3 class="font-serif text-2xl md:text-3xl font-bold text-white leading-tight mb-5">
                    We&rsquo;re ready to help.<br>
                    Contact us today.
                </h3>
                <a href="{{ route('public.contact') }}" class="inline-flex items-center gap-2 border-2 border-white bg-transparent hover:bg-white text-white hover:text-accent-hover font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-lg mb-4 transition duration-150">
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
        <div class="bg-white text-slate-800 p-8 sm:p-10 lg:p-12 rounded-2xl shadow-2xl max-w-xl w-full ml-auto -mt-16 lg:mt-0 relative z-10">
            <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-3">COMMUNITY VOICES</div>
            <h2 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-normal text-slate-900 leading-tight mb-5 tracking-tight">
                What homeowners say about living in Bagong Nayon 1
            </h2>
            <blockquote class="font-serif italic text-base sm:text-lg text-slate-700 leading-relaxed mb-6 p-0 border-none m-0">
                &ldquo;Living in Bagong Nayon 1 gives our family true peace of mind. The volunteer officers are
                approachable, respectful, and always willing to help any homeowner with questions or concerns. You can
                genuinely feel that they want the best for our community.&rdquo;
            </blockquote>
            <div class="flex items-center gap-4 pt-5 border-t border-slate-100">
                <div class="w-11 h-11 rounded-full bg-primary-light text-primary flex items-center justify-center shrink-0">
                    <x-ui.icon name="user" :size="20" />
                </div>
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-primary">Verified Homeowner &bull; 15 Years Resident</div>
                    <div class="text-xs text-slate-500 mt-1">Phase 2, Barangay Bagong Nayon 1</div>
                </div>
            </div>
        </div>
    </div>
</section>