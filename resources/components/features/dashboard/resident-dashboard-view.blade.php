<div class="space-y-6" data-resident-dashboard>
    <div><h1 class="m-0 text-2xl font-bold tracking-tight text-slate-950">Resident portal</h1><p class="mb-0 mt-2 text-sm text-slate-600">Welcome, {{ auth()->user()?->name }}.</p></div>
    <x-ui.card title="Community updates" subtitle="Read published notices from the HOA">
        <p class="mb-4 mt-0 text-sm leading-relaxed text-slate-600">Find community announcements, schedules and important instructions on the public advisory board.</p>
        <x-ui.button :href="route('public.advisories')" icon="megaphone">Read advisories</x-ui.button>
    </x-ui.card>
    <x-ui.alert type="info" :dismissible="false">Online payments and reservations are not available here yet. Contact the HOA office for assistance.</x-ui.alert>
</div>
