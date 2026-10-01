<section class="bg-slate-50 py-16 lg:py-24">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <x-ui.section-header title="HOA Leadership & Board of Directors, Term 2025 &ndash; 2027"
            subtitle="Elected officers, board directors, and cluster coordinators sworn in to serve the homeowners and residents of Barangay Bagong Nayon 1."
            align="center" :serif="true" class="mb-16" />

        <!-- =========================================================================
             1. EXECUTIVE OFFICERS (MANAGEMENT COMMITTEE)
             ========================================================================= -->
        <div class="mb-20">
            <div class="text-center mb-12">
                <h3 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 mt-3">HOA Executive Committee</h3>
            </div>

            <!-- Top Leadership: President & Vice President (2 Col Centered) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 max-w-xl mx-auto mb-12 justify-items-center">
                <x-ui.profile-card name="Maricris O. Castillo" role="HOA PRESIDENT" ringColor="primary" />

                <x-ui.profile-card name="Romeo Duque" role="HOA VICE PRESIDENT" ringColor="green" />
            </div>

            <!-- Row 1: Executive Officers (4 Col Symmetrical) -->
            <div
                class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-y-12 gap-x-8 max-w-5xl mx-auto mb-12 justify-items-center">
                <x-ui.profile-card name="Michelle Cabaltera" role="HOA SECRETARY" ringColor="gold" />

                <x-ui.profile-card name="Julita Camisera" role="HOA TREASURER" ringColor="gold" />

                <x-ui.profile-card name="Karlo Joseph Pasion" role="HOA AUDITOR" ringColor="gold" />

                <x-ui.profile-card name="Esterlita Sulit" role="HOA BUSINESS MANAGER" ringColor="amber" />
            </div>

            <!-- Row 2: Executive Officers (3 Col Symmetrical) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-y-12 gap-x-8 max-w-3xl mx-auto justify-items-center">
                <x-ui.profile-card name="Janice Murillo" role="HOA PUBLIC RELATIONS OFFICER" ringColor="purple" />

                <x-ui.profile-card name="Alfredo Salibio" role="HOA SGT. AT ARMS" ringColor="teal" />

                <x-ui.profile-card name="Rodolfo Tablang Jr." role="HOA SGT. AT ARMS" ringColor="teal" />
            </div>
        </div>

        <!-- =========================================================================
             2. BOARD OF DIRECTORS
             ========================================================================= -->
        <div class="mb-20 pt-16 border-t border-slate-200">
            <div class="text-center mb-12">
                <h3 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 mt-3">Board Leadership &amp;
                    Directors</h3>
            </div>

            <!-- Board Officers: Chairman, Vice Chairman & Secretary (3 Col Symmetrical) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 max-w-4xl mx-auto mb-12 justify-items-center">
                <x-ui.profile-card name="Cristante Artajos" role="CHAIRMAN OF THE BOARD" ringColor="primary" />

                <x-ui.profile-card name="Vic Pierra" role="VICE CHAIRMAN OF THE BOARD" ringColor="blue" />

                <x-ui.profile-card name="Warren Endozo" role="SECRETARY OF THE BOARD" ringColor="green" />
            </div>

            <!-- Board Directors (8 Members: 4 Col Symmetrical) -->
            <div class="max-w-5xl mx-auto">
                <h4 class="text-center text-xs font-bold text-slate-400 uppercase tracking-widest mb-10">Board Directors
                </h4>
                <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-y-12 gap-x-8 justify-items-center">
                    <x-ui.profile-card name="Nora Alanis" role="BOARD DIRECTOR" ringColor="teal" />

                    <x-ui.profile-card name="Redentor Arlegui" role="BOARD DIRECTOR" ringColor="teal" />

                    <x-ui.profile-card name="Bonifacio Avila, Jr." role="BOARD DIRECTOR" ringColor="teal" />

                    <x-ui.profile-card name="Ernesto Balignasay, Jr." role="BOARD DIRECTOR" ringColor="teal" />

                    <x-ui.profile-card name="Patrick Fronda" role="BOARD DIRECTOR" ringColor="teal" />

                    <x-ui.profile-card name="Marlon Marcos" role="BOARD DIRECTOR" ringColor="teal" />

                    <x-ui.profile-card name="Melody Romero" role="BOARD DIRECTOR" ringColor="teal" />

                    <x-ui.profile-card name="Cristina Tannagan" role="BOARD DIRECTOR" ringColor="teal" />
                </div>
            </div>
        </div>

        <!-- =========================================================================
             3. CLUSTER COORDINATORS (CLUSTERS A – O)
             ========================================================================= -->
        <div class="pt-16 border-t border-slate-200">
            <div class="text-center mb-12">
                <h3 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900 mt-3">Cluster Coordinators (Clusters
                    A &ndash; O)</h3>
                <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto mt-3 leading-relaxed">
                    Liaisons and neighborhood coordinators serving each residential cluster across Barangay Bagong Nayon
                    1.
                </p>
            </div>

            <!-- Responsive Symmetrical Grid: 5 columns on desktop, 3 columns on tablet -->
            <div
                class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-y-12 gap-x-8 max-w-6xl mx-auto justify-items-center">
                @php
                    $clusters = [
                        ['cluster' => 'Cluster A', 'name' => 'Julius Cedazo'],
                        ['cluster' => 'Cluster B', 'name' => 'Rowena Almoguerra'],
                        ['cluster' => 'Cluster C', 'name' => 'Ethel Liban'],
                        ['cluster' => 'Cluster D', 'name' => 'Sean Angeles'],
                        ['cluster' => 'Cluster E', 'name' => 'Gene Delos Reyes'],
                        ['cluster' => 'Cluster F', 'name' => 'Roannie Enaji'],
                        ['cluster' => 'Cluster G', 'name' => 'Lyka Basuel'],
                        ['cluster' => 'Cluster H', 'name' => 'Irene Gomez'],
                        ['cluster' => 'Cluster I', 'name' => 'Romuldo Susaya'],
                        ['cluster' => 'Cluster J', 'name' => 'Gilbert Ariola'],
                        ['cluster' => 'Cluster K', 'name' => 'Neah Tangonan'],
                        ['cluster' => 'Cluster L', 'name' => 'Elmer Fronda'],
                        ['cluster' => 'Cluster M', 'name' => 'Fe Adalin'],
                        ['cluster' => 'Cluster N', 'name' => 'Leilani Pacis'],
                        ['cluster' => 'Cluster O', 'name' => 'Azucena Ebon'],
                    ];
                @endphp

                @foreach ($clusters as $item)
                    <x-ui.profile-card :name="$item['name']" :role="$item['cluster'] . ' Coordinator'" ringColor="blue" />
                @endforeach
            </div>
        </div>
    </div>
</section>