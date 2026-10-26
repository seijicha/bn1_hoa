@props(['advisories' => null])

<div>
    <x-commons.page-hero tag="ADVISORIES" title="Official community<br>announcements and notices"
        subtitle="All advisories issued by the Board, committees, and the security office are posted here. Emergency and urgent notices appear first." />
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
        <livewire:portal.advisory-directory />
    </div>
</div>
