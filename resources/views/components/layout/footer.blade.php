<footer class="bg-primary text-white mt-auto border-t border-white/10" data-public-footer>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
            <!-- Column 1: Brand & Registration -->
            <div class="lg:col-span-4">
                <h3 class="font-serif text-2xl font-bold text-white mb-3">Bagong Nayon 1 HOA</h3>
                <p class="text-emerald-100 text-sm leading-relaxed mb-5 max-w-xs">
                    A safe, orderly and progressive community for every homeowner.
                </p>
                <div class="text-xs text-emerald-200 leading-normal">
                    HLURB / DHSUD Registration No. HOA-04-2331-R4A
                </div>
            </div>

            <!-- Column 2: Public Pages Navigation -->
            <div class="lg:col-span-2">
                <h4 class="text-xs font-bold text-white mb-5 tracking-wider uppercase">PUBLIC PAGES</h4>
                <ul class="list-none p-0 m-0 flex flex-col gap-2.5">
                    <li><a href="{{ route('public.about') }}" class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline">About Us</a></li>
                    <li><a href="{{ route('public.advisories') }}" class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline">Advisories</a></li>
                    <li><a href="{{ route('public.amenities') }}" class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline">Amenities &amp; Rentals</a></li>
                    <li><a href="{{ route('public.guest-gate-pass') }}" class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline">Guest Gate Pass</a></li>
                    <li><a href="{{ route('public.contact') }}" class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline">Contact Us</a></li>
                    <li><a href="{{ route('login') }}" class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline">Resident Login</a></li>
                </ul>
            </div>

            <!-- Column 3: Contact Channels -->
            <div class="lg:col-span-3">
                <h4 class="text-xs font-bold text-white mb-5 tracking-wider uppercase">CONTACT</h4>
                <div class="flex flex-col gap-4">
                    <div class="flex items-start gap-3">
                        <div class="text-accent mt-0.5 shrink-0 flex items-center justify-center">
                            <x-ui.icon name="map-pin" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm leading-relaxed">
                            HOA Administration Building,<br>
                            Sampaguita St. cor. Ilang-Ilang St.,<br>
                            Bagong Nayon 1, Brgy. Mayamot,<br>
                            Antipolo City, Rizal 1870
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="text-accent mt-0.5 shrink-0 flex items-center justify-center">
                            <x-ui.icon name="phone" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm leading-relaxed">
                            (02) 8123 4567 &bull; 0917 845 2210
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="text-accent mt-0.5 shrink-0 flex items-center justify-center">
                            <x-ui.icon name="mail" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm leading-relaxed">
                            admin@bagongnayon1hoa.org
                        </div>
                    </div>
                </div>
            </div>

            <!-- Column 4: Office Hours -->
            <div class="lg:col-span-3">
                <h4 class="text-xs font-bold text-white mb-5 tracking-wider uppercase">OFFICE HOURS</h4>
                <div class="flex flex-col gap-4">
                    <div class="flex items-start gap-3">
                        <div class="text-accent mt-0.5 shrink-0 flex items-center justify-center">
                            <x-ui.icon name="clock" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm leading-relaxed">
                            <div class="font-semibold text-white">Monday &ndash; Friday</div>
                            <div class="text-xs text-emerald-200">8:00 AM &ndash; 5:00 PM</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="text-accent mt-0.5 shrink-0 flex items-center justify-center">
                            <x-ui.icon name="clock" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm leading-relaxed">
                            <div class="font-semibold text-white">Saturday</div>
                            <div class="text-xs text-emerald-200">8:00 AM &ndash; 12:00 NN</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="text-accent mt-0.5 shrink-0 flex items-center justify-center">
                            <x-ui.icon name="clock" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm leading-relaxed">
                            <div class="font-semibold text-white">Sunday &amp; Holidays</div>
                            <div class="text-xs text-emerald-200">Closed (Guardhouse open 24/7)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Line Bar -->
    <div class="border-t border-white/10 py-5 bg-primary-hover">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between text-xs text-emerald-100 flex-wrap gap-3">
            <div>&copy; {{ date('Y') }} Bagong Nayon 1 Homeowners Association, Inc.. All rights reserved.</div>
            <div>Emergency Hotline: 0919 776 1188 (BN1 Emergency Response Team)</div>
        </div>
    </div>
</footer>