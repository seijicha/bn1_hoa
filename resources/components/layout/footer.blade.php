<footer class="bg-primary text-white mt-auto border-t border-white/10" data-public-footer>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 lg:py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10">
            <!-- Column 1: Brand & Registration -->
            <div class="lg:col-span-4 flex flex-col items-start">
                <div class="flex items-center gap-3 mb-3">
                    <img src="{{ asset('logo.png') }}" alt="BN1 HOA Logo"
                        class="h-11 w-11 object-contain bg-white/10 p-1 rounded-xl backdrop-blur-xs border border-white/15 shrink-0">
                    <div>
                        <h3 class="font-serif text-xl sm:text-2xl font-bold text-white tracking-tight leading-tight">
                            Bagong Nayon 1 HOA
                        </h3>
                        <span class="text-[11px] sm:text-xs text-amber-300 font-medium">Antipolo City, Rizal</span>
                    </div>
                </div>

                <p class="text-emerald-100 text-sm leading-relaxed mb-4 max-w-sm">
                    A safe, orderly and progressive community for every homeowner.
                </p>
            </div>

            <!-- Column 2: Public Pages Navigation -->
            <div class="lg:col-span-2">
                <h4 class="text-xs font-bold text-amber-300 mb-4 tracking-widest uppercase flex items-center gap-2">
                    <span>Navigation</span>
                    <span class="h-px bg-white/10 flex-1 hidden sm:block"></span>
                </h4>
                <ul class="list-none p-0 m-0 grid grid-cols-2 sm:grid-cols-1 gap-2 sm:gap-2.5">
                    <li>
                        <a href="{{ route('public.landing') }}"
                            class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline flex items-center gap-1.5">
                            <span class="text-amber-400 text-xs">&rsaquo;</span> Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.about') }}"
                            class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline flex items-center gap-1.5">
                            <span class="text-amber-400 text-xs">&rsaquo;</span> About Us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.advisories') }}"
                            class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline flex items-center gap-1.5">
                            <span class="text-amber-400 text-xs">&rsaquo;</span> Advisories
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.amenities') }}"
                            class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline flex items-center gap-1.5">
                            <span class="text-amber-400 text-xs">&rsaquo;</span> Amenities
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.guest-gate-pass') }}"
                            class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline flex items-center gap-1.5">
                            <span class="text-amber-400 text-xs">&rsaquo;</span> Gate Pass
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.contact') }}"
                            class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline flex items-center gap-1.5">
                            <span class="text-amber-400 text-xs">&rsaquo;</span> Contact Us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('login') }}"
                            class="text-emerald-100 text-sm no-underline transition duration-150 hover:text-white hover:underline flex items-center gap-1.5">
                            <span class="text-amber-400 text-xs">&rsaquo;</span> Resident Login
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Column 3: Contact Channels -->
            <div class="lg:col-span-3">
                <h4 class="text-xs font-bold text-amber-300 mb-4 tracking-widest uppercase flex items-center gap-2">
                    <span>Contact Us</span>
                    <span class="h-px bg-white/10 flex-1 hidden sm:block"></span>
                </h4>
                <div class="flex flex-col gap-3.5">
                    <div class="flex items-start gap-3">
                        <div class="p-1.5 rounded-lg bg-white/10 text-amber-300 shrink-0 mt-0.5">
                            <x-ui.icon name="map-pin" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm leading-snug">
                            HOA Administration Building,<br>
                            Sampaguita St. cor. Ilang-Ilang St.,<br>
                            Bagong Nayon 1, Brgy. Mayamot,<br>
                            Antipolo City, Rizal 1870
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="p-1.5 rounded-lg bg-white/10 text-amber-300 shrink-0 mt-0.5">
                            <x-ui.icon name="phone" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm leading-snug flex flex-col gap-0.5">
                            <a href="tel:0281234567" class="hover:text-white hover:underline no-underline">(02) 8123
                                4567</a>
                            <a href="tel:09178452210" class="hover:text-white hover:underline no-underline">0917 845
                                2210</a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="p-1.5 rounded-lg bg-white/10 text-amber-300 shrink-0 mt-0.5">
                            <x-ui.icon name="mail" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm leading-snug">
                            <a href="mailto:admin@bagongnayon1hoa.org"
                                class="hover:text-white hover:underline break-all no-underline">
                                admin@bagongnayon1hoa.org
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Column 4: Office Hours -->
            <div class="lg:col-span-3">
                <h4 class="text-xs font-bold text-amber-300 mb-4 tracking-widest uppercase flex items-center gap-2">
                    <span>Office Hours</span>
                    <span class="h-px bg-white/10 flex-1 hidden sm:block"></span>
                </h4>
                <div class="flex flex-col gap-3.5">
                    <div class="flex items-start gap-3">
                        <div class="p-1.5 rounded-lg bg-white/10 text-amber-300 shrink-0 mt-0.5">
                            <x-ui.icon name="clock" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm">
                            <div class="font-semibold text-white">Monday &ndash; Friday</div>
                            <div class="text-xs text-emerald-200">8:00 AM &ndash; 5:00 PM</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="p-1.5 rounded-lg bg-white/10 text-amber-300 shrink-0 mt-0.5">
                            <x-ui.icon name="clock" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm">
                            <div class="font-semibold text-white">Saturday</div>
                            <div class="text-xs text-emerald-200">8:00 AM &ndash; 12:00 NN</div>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <div class="p-1.5 rounded-lg bg-white/10 text-amber-300 shrink-0 mt-0.5">
                            <x-ui.icon name="clock" :size="16" />
                        </div>
                        <div class="text-emerald-100 text-sm">
                            <div class="font-semibold text-white">Sunday &amp; Holidays</div>
                            <div class="text-xs text-emerald-200">Closed (Guardhouse open 24/7)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Line Bar -->
    <div class="border-t border-white/10 py-4 sm:py-5 bg-primary-hover">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-emerald-100 flex-wrap text-center sm:text-left">
            <div>
                &copy; {{ date('Y') }} Bagong Nayon 1 Homeowners Association, Inc. All rights reserved.
            </div>
            <div>
                <a href="tel:09197761188"
                    class="text-emerald-100 hover:text-white transition duration-150 no-underline">
                    Emergency Hotline: <strong class="text-white">0919 776 1188</strong> (BN1 Emergency Response Team)
                </a>
            </div>
        </div>
    </div>
</footer>