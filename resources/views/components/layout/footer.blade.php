<footer class="public-footer">
    <div class="container footer-main-content">
        <div class="footer-four-columns">
            <!-- Column 1: Brand & Registration -->
            <div class="footer-col footer-col-brand">
                <h3 class="footer-heading-brand">Bagong Nayon 1 HOA</h3>
                <p class="footer-brand-tagline">
                    A safe, orderly and progressive community for every homeowner.
                </p>
                <div class="footer-reg-label">
                    HLURB / DHSUD Registration No. HOA-04-2331-R4A
                </div>
            </div>

            <!-- Column 2: Public Pages Navigation -->
            <div class="footer-col footer-col-links">
                <h4 class="footer-col-header">PUBLIC PAGES</h4>
                <ul class="footer-links-clean">
                    <li><a href="{{ route('public.about') }}">About Us</a></li>
                    <li><a href="{{ route('public.advisories') }}">Advisories</a></li>
                    <li><a href="{{ route('public.amenities') }}">Amenities &amp; Rentals</a></li>
                    <li><a href="{{ route('public.guest-gate-pass') }}">Guest Gate Pass</a></li>
                    <li><a href="{{ route('public.contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('login') }}">Resident Login</a></li>
                </ul>
            </div>

            <!-- Column 3: Contact Channels -->
            <div class="footer-col footer-col-contact">
                <h4 class="footer-col-header">CONTACT</h4>
                <div class="footer-info-stack">
                    <div class="footer-info-entry">
                        <div class="footer-icon-amber">
                            <x-ui.icon name="map-pin" :size="16" />
                        </div>
                        <div class="footer-entry-text">
                            HOA Administration Building,<br>
                            Sampaguita St. cor. Ilang-Ilang St.,<br>
                            Bagong Nayon 1, Brgy. Mayamot,<br>
                            Antipolo City, Rizal 1870
                        </div>
                    </div>

                    <div class="footer-info-entry">
                        <div class="footer-icon-amber">
                            <x-ui.icon name="phone" :size="16" />
                        </div>
                        <div class="footer-entry-text">
                            (02) 8123 4567 &bull; 0917 845 2210
                        </div>
                    </div>

                    <div class="footer-info-entry">
                        <div class="footer-icon-amber">
                            <x-ui.icon name="mail" :size="16" />
                        </div>
                        <div class="footer-entry-text">
                            admin@bagongnayon1hoa.org
                        </div>
                    </div>
                </div>
            </div>

            <!-- Column 4: Office Hours -->
            <div class="footer-col footer-col-hours">
                <h4 class="footer-col-header">OFFICE HOURS</h4>
                <div class="footer-info-stack">
                    <div class="footer-info-entry">
                        <div class="footer-icon-amber">
                            <x-ui.icon name="clock" :size="16" />
                        </div>
                        <div class="footer-entry-text">
                            <div class="font-semibold text-white">Monday &ndash; Friday</div>
                            <div class="text-xs text-muted-green">8:00 AM &ndash; 5:00 PM</div>
                        </div>
                    </div>

                    <div class="footer-info-entry">
                        <div class="footer-icon-amber">
                            <x-ui.icon name="clock" :size="16" />
                        </div>
                        <div class="footer-entry-text">
                            <div class="font-semibold text-white">Saturday</div>
                            <div class="text-xs text-muted-green">8:00 AM &ndash; 12:00 NN</div>
                        </div>
                    </div>

                    <div class="footer-info-entry">
                        <div class="footer-icon-amber">
                            <x-ui.icon name="clock" :size="16" />
                        </div>
                        <div class="footer-entry-text">
                            <div class="font-semibold text-white">Sunday &amp; Holidays</div>
                            <div class="text-xs text-muted-green">Closed (Guardhouse open 24/7)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Line Bar -->
    <div class="footer-bottom-strap">
        <div class="container footer-bottom-flex">
            <div>&copy; {{ date('Y') }} Bagong Nayon 1 Homeowners Association, Inc.. All rights reserved.</div>
            <div>Emergency Hotline: 0919 776 1188 (BN1 Emergency Response Team)</div>
        </div>
    </div>
</footer>