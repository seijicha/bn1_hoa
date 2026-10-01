<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
    <!-- Card 1: Office Address -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300 shadow-sm">
        <div class="text-accent mb-4 inline-flex items-center">
            <x-ui.icon name="map-pin" :size="20" />
        </div>
        <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Office address</h3>
        <p class="text-sm leading-relaxed text-slate-600 m-0">
            HOA Administration Building, Sampaguita St. cor. Ilang-Ilang St., Bagong Nayon 1, Brgy. Mayamot, Antipolo City, Rizal 1870
        </p>
    </div>

    <!-- Card 2: Contact Numbers -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300 shadow-sm">
        <div class="text-accent mb-4 inline-flex items-center">
            <x-ui.icon name="phone" :size="20" />
        </div>
        <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Contact numbers</h3>
        <p class="text-sm leading-relaxed text-slate-600 m-0">
            Landline: (02) 8123 4567<br>
            Mobile: 0917 845 2210
        </p>
    </div>

    <!-- Card 3: Email -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300 shadow-sm">
        <div class="text-accent mb-4 inline-flex items-center">
            <x-ui.icon name="mail" :size="20" />
        </div>
        <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Email</h3>
        <p class="text-sm leading-relaxed text-slate-600 m-0">
            admin@bagongnayon1hoa.org
        </p>
    </div>

    <!-- Card 4: Office Hours -->
    <div class="bg-white border border-slate-200 rounded-2xl p-6 flex flex-col transition duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-slate-300 shadow-sm">
        <div class="text-accent mb-4 inline-flex items-center">
            <x-ui.icon name="clock" :size="20" />
        </div>
        <h3 class="font-serif text-lg font-bold text-slate-900 mb-3 leading-snug">Office hours</h3>
        <p class="text-sm leading-relaxed text-slate-600 m-0">
            Monday &ndash; Friday: 8:00 AM &ndash; 5:00 PM<br>
            Saturday: 8:00 AM &ndash; 12:00 NN<br>
            Sunday &amp; Holidays: Closed<br>
            <span class="text-slate-400 text-xs">(Guardhouse open 24/7)</span>
        </p>
    </div>
</div>
