@php
    $footerLinks = [
        ['label' => 'Home', 'route' => 'public.landing'],
        ['label' => 'About Us', 'route' => 'public.about'],
        ['label' => 'Advisories', 'route' => 'public.advisories'],
        ['label' => 'Amenities', 'route' => 'public.amenities'],
        ['label' => 'Contact Us', 'route' => 'public.contact'],
        ['label' => 'Resident Login', 'route' => 'login'],
    ];
@endphp

<footer class="mt-auto border-t border-white/10 bg-primary-hover text-white" data-public-footer>
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:grid-cols-2 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-16">
        <div class="lg:col-span-4">
            <a href="{{ route('public.landing') }}" class="inline-flex items-center gap-3 text-white no-underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-white">
                <img src="{{ asset('logo.png') }}" alt="BN1 HOA Logo" class="size-12 shrink-0 object-contain">
                <span class="flex flex-col gap-1">
                    <span class="font-serif text-xl font-bold leading-tight sm:text-2xl">Bagong Nayon 1 HOA</span>
                    <span class="text-xs text-white/90">Antipolo City, Rizal</span>
                </span>
            </a>
            <p class="mb-0 mt-4 max-w-sm text-sm leading-relaxed text-white/90">A safe, orderly and progressive community for every homeowner.</p>
        </div>
        <nav class="lg:col-span-2" aria-label="Footer navigation">
            <h2 class="m-0 mb-3 text-sm font-semibold text-white">Navigation</h2>
            <ul class="m-0 grid list-none grid-cols-2 gap-x-4 p-0 sm:grid-cols-1">
                @foreach ($footerLinks as $link)
                    <li><x-ui.nav-link wire:key="footer-nav-{{ $link['route'] }}" variant="footer" :href="route($link['route'])" :label="$link['label']" /></li>
                @endforeach
            </ul>
        </nav>
        <div class="lg:col-span-3">
            <h2 class="m-0 mb-4 text-sm font-semibold text-white">Contact Us</h2>
            <address class="space-y-4 text-sm not-italic leading-relaxed text-white/90">
                <div class="flex items-start gap-3">
                    <x-ui.icon name="map-pin" :size="18" class="mt-0.5 shrink-0" />
                    <span>HOA Administration Building,<br>Sampaguita St. cor. Ilang-Ilang St.,<br>Bagong Nayon 1, Brgy. Mayamot,<br>Antipolo City, Rizal 1870</span>
                </div>
                <div class="flex items-start gap-3">
                    <x-ui.icon name="phone" :size="18" class="mt-0.5 shrink-0" />
                    <div class="flex flex-col gap-2">
                        <a href="tel:0281234567" class="text-white underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-white">(02) 8123 4567</a>
                        <a href="tel:09178452210" class="text-white underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-white">0917 845 2210</a>
                    </div>
                </div>
                <a href="mailto:admin@bagongnayon1hoa.org" class="flex items-start gap-3 text-white underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-white">
                    <x-ui.icon name="mail" :size="18" class="mt-0.5 shrink-0" /><span class="min-w-0 break-all">admin@bagongnayon1hoa.org</span>
                </a>
            </address>
        </div>
        <div class="lg:col-span-3">
            <h2 class="m-0 mb-4 text-sm font-semibold text-white">Office Hours</h2>
            <dl class="m-0 space-y-4 text-sm leading-relaxed">
                <div><dt class="font-medium">Monday &ndash; Friday</dt><dd class="m-0 text-white/90">8:00 AM &ndash; 5:00 PM</dd></div>
                <div><dt class="font-medium">Saturday</dt><dd class="m-0 text-white/90">8:00 AM &ndash; 12:00 NN</dd></div>
                <div><dt class="font-medium">Sunday &amp; Holidays</dt><dd class="m-0 text-white/90">Closed (Guardhouse open 24/7)</dd></div>
            </dl>
        </div>
    </div>
    <div class="border-t border-white/15">
        <div class="mx-auto flex max-w-7xl flex-col gap-3 px-4 py-5 text-xs leading-relaxed text-white/90 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <span>&copy; {{ now()->year }} Bagong Nayon 1 Homeowners Association, Inc. All rights reserved.</span>
            <a href="tel:09197761188" class="text-white underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-white">Emergency Hotline: <strong>0919 776 1188</strong> (BN1 Emergency Response Team)</a>
        </div>
    </div>
</footer>
