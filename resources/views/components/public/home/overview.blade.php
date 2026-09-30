<section class="relative bg-primary py-16 lg:py-24 overflow-hidden border-b border-white/10 flex flex-col lg:flex-row items-center">
    <!-- Right Full-Height Image Layer -->
    <div class="relative lg:absolute lg:inset-y-0 lg:right-0 w-full lg:w-7/12 h-72 sm:h-96 lg:h-full z-0 overflow-hidden">
        <img src="{{ asset('overview.jpg') }}" alt="Bagong Nayon 1 Community" class="w-full h-full object-cover object-center" loading="lazy">
    </div>

    <!-- Content Container with Overlapping Left Column -->
    <div class="container mx-auto px-4 relative z-10 w-full">
        <div class="bg-white text-slate-800 p-8 sm:p-10 lg:p-12 rounded-2xl shadow-2xl max-w-xl w-full -mt-16 lg:mt-0 relative z-10">
            <div class="text-xs font-bold text-secondary uppercase tracking-widest mb-3">WHO WE ARE</div>
            <h2 class="font-serif text-2xl sm:text-3xl lg:text-4xl font-normal text-slate-900 leading-tight mb-5 tracking-tight">
                A homeowners association run by volunteers, for every household
            </h2>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-4">
                Bagong Nayon 1 HOA is a registered, non-stock and non-profit association of the homeowners of Bagong Nayon 1. Since 1983 our community has grown from a young resettlement neighborhood into 1,480 registered households spread across four phases.
            </p>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-6">
                Our purpose is simple: keep the community safe, clean, and well-governed. We manage gate security and visitor control, maintain the roads, drainage and shared facilities, enforce the community rules fairly, and organize the programs that bring neighbors together.
            </p>
            <div>
                <a href="{{ route('public.about') }}" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-white font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-lg shadow-md hover:shadow-lg transition duration-150">
                    <span>Learn more about the association</span>
                    <x-ui.icon name="arrow-right" :size="16" />
                </a>
            </div>
        </div>
    </div>
</section>
