<section class="relative bg-primary text-white py-24 sm:py-28 md:py-36 flex items-center justify-center overflow-hidden text-center">
    <!-- Repeating Video Background Wrapper -->
    <div class="absolute inset-0 w-full h-full overflow-hidden z-0" aria-hidden="true">
        <video class="w-full h-full object-cover absolute inset-0 pointer-events-none" autoplay muted loop playsinline>
            <source src="{{ asset('hero.mp4') }}" type="video/mp4">
        </video>
        <!-- Semi-transparent deep green overlay to ensure maximum text readability over repeating video -->
        <div class="absolute inset-0 w-full h-full bg-slate-950/75 z-10"></div>
    </div>

    <!-- Centered Content on top of video -->
    <div class="container mx-auto px-4 relative z-20 max-w-4xl text-center">
        <h1 class="font-serif text-4xl sm:text-5xl md:text-6xl font-bold text-white leading-tight mb-6 tracking-tight">
            Bagong Nayon 1<br>
            Homeowners Association
        </h1>

        <p class="text-base sm:text-lg md:text-xl text-emerald-100 max-w-2xl mx-auto leading-relaxed mb-10 font-normal">
            Mabuhay, kapitbahay! Welcome to the official public website of our association in Barangay Bagong Nayon 1,
            Antipolo City. Here you can read community advisories, view our facilities, and learn how our services work.
        </p>

        <div class="w-full max-w-md border-t border-white/20 mx-auto my-8 md:my-10" aria-hidden="true"></div>

        <div class="flex justify-center items-center flex-wrap gap-6 md:gap-12">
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