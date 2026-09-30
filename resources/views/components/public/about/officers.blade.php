<section class="bg-slate-50 py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <x-ui.section-header title="Board of Directors, Term 2025 &ndash; 2027"
            subtitle="Officers are elected by the general membership during the annual assembly and serve as volunteers. Names shown are placeholders pending the posting of the official roster."
            align="center" :serif="true" class="mb-12" />

        <div class="flex flex-col items-center max-w-5xl mx-auto relative">
            <!-- Level 1: President -->
            <div class="w-full flex justify-center relative">
                <x-ui.profile-card name="[Name Placeholder]" role="PRESIDENT" term="Term 2025 &ndash; 2027"
                    ringColor="blue" />
            </div>

            <!-- Single Line Down: President to VP -->
            <div class="w-full h-10 flex justify-center items-center my-2" aria-hidden="true">
                <div class="w-0.5 h-full border-l-2 border-dashed border-slate-300"></div>
            </div>

            <!-- Level 2: Vice President -->
            <div class="w-full flex justify-center relative">
                <x-ui.profile-card name="[Name Placeholder]" role="VICE PRESIDENT" term="Term 2025 &ndash; 2027"
                    ringColor="green" />
            </div>

            <!-- Branch Connector: 4-Column Officers -->
            <div class="w-full flex flex-col items-center relative my-3" aria-hidden="true">
                <div class="w-0.5 h-6 border-l-2 border-dashed border-slate-300"></div>
                <div class="hidden sm:block w-3/4 max-w-2xl border-t-2 border-dashed border-slate-300"></div>
            </div>

            <!-- Level 3: Officers Grid (4-col) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 sm:gap-8 w-full justify-items-center">
                <div class="flex flex-col items-center">
                    <div class="hidden sm:block w-0.5 h-5 border-l-2 border-dashed border-slate-300 mb-2" aria-hidden="true"></div>
                    <x-ui.profile-card name="[Name Placeholder]" role="SECRETARY" term="Term 2025 &ndash; 2027"
                        ringColor="gold" />
                </div>

                <div class="flex flex-col items-center">
                    <div class="hidden sm:block w-0.5 h-5 border-l-2 border-dashed border-slate-300 mb-2" aria-hidden="true"></div>
                    <x-ui.profile-card name="[Name Placeholder]" role="TREASURER" term="Term 2025 &ndash; 2027"
                        ringColor="gold" />
                </div>

                <div class="flex flex-col items-center">
                    <div class="hidden sm:block w-0.5 h-5 border-l-2 border-dashed border-slate-300 mb-2" aria-hidden="true"></div>
                    <x-ui.profile-card name="[Name Placeholder]" role="AUDITOR" term="Term 2025 &ndash; 2027"
                        ringColor="gold" />
                </div>

                <div class="flex flex-col items-center">
                    <div class="hidden sm:block w-0.5 h-5 border-l-2 border-dashed border-slate-300 mb-2" aria-hidden="true"></div>
                    <x-ui.profile-card name="[Name Placeholder]" role="PUBLIC RELATIONS OFFICER"
                        term="Term 2025 &ndash; 2027" ringColor="gold" />
                </div>
            </div>

            <!-- Branch Connector: 3-Column Board Members -->
            <div class="w-full flex flex-col items-center relative my-4" aria-hidden="true">
                <div class="w-0.5 h-6 border-l-2 border-dashed border-slate-300"></div>
                <div class="hidden sm:block w-2/3 max-w-xl border-t-2 border-dashed border-slate-300"></div>
            </div>

            <!-- Level 4: Board Members Grid (3-col) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 sm:gap-8 w-full max-w-3xl justify-items-center">
                <div class="flex flex-col items-center">
                    <div class="hidden sm:block w-0.5 h-5 border-l-2 border-dashed border-slate-300 mb-2" aria-hidden="true"></div>
                    <x-ui.profile-card name="[Name Placeholder]" role="BOARD MEMBER &mdash; PHASE 1 &amp; 2"
                        term="Term 2025 &ndash; 2027" ringColor="teal" />
                </div>

                <div class="flex flex-col items-center">
                    <div class="hidden sm:block w-0.5 h-5 border-l-2 border-dashed border-slate-300 mb-2" aria-hidden="true"></div>
                    <x-ui.profile-card name="[Name Placeholder]" role="BOARD MEMBER &mdash; PHASE 3 &amp; 4"
                        term="Term 2025 &ndash; 2027" ringColor="teal" />
                </div>

                <div class="flex flex-col items-center">
                    <div class="hidden sm:block w-0.5 h-5 border-l-2 border-dashed border-slate-300 mb-2" aria-hidden="true"></div>
                    <x-ui.profile-card name="[Name Placeholder]" role="BOARD MEMBER &mdash; AT LARGE"
                        term="Term 2025 &ndash; 2027" ringColor="teal" />
                </div>
            </div>
        </div>
    </div>
</section>