@props(['prefix' => 'create'])

<div class="flex flex-col gap-5">
    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="megaphone" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Notice details &amp; priority</h3>
                <p class="m-0 text-xs text-slate-500">Headline, classification, publishing status and priority flags.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <x-ui.input id="{{ $prefix }}-advisory-title" label="Notice title" wire:model="form.fields.title" required maxlength="255" wrapperClass="m-0" />
            </div>
            <x-ui.select id="{{ $prefix }}-advisory-category" label="Notice category" wire:model="form.fields.category" required wrapperClass="m-0">
                <option value="general">General Announcement</option><option value="emergency">Emergency</option><option value="security">Security</option><option value="maintenance">Maintenance</option><option value="events">Community Event</option>
            </x-ui.select>
            <x-ui.select id="{{ $prefix }}-advisory-status" label="Publishing status" wire:model="form.fields.status" required wrapperClass="m-0">
                <option value="published">Published</option><option value="draft">Draft</option><option value="archived">Archived</option>
            </x-ui.select>
            <div class="flex items-center rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5">
                <x-ui.checkbox id="{{ $prefix }}-advisory-pinned" label="Pin to top" helper="Prioritize at the top of the advisories feed." wire:model="form.fields.is_pinned" />
            </div>
            <div class="flex items-center rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5">
                <x-ui.checkbox id="{{ $prefix }}-advisory-urgent" label="Mark as urgent" helper="Highlight with an urgent priority badge." wire:model="form.fields.is_urgent" />
            </div>
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="map-pin" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Coverage, issuer &amp; schedule</h3>
                <p class="m-0 text-xs text-slate-500">Issuing committee, affected streets or phases, and effective dates.</p>
            </div>
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <x-ui.input id="{{ $prefix }}-advisory-office" label="Issuing committee / office" wire:model="form.fields.issuing_office" required maxlength="255" wrapperClass="m-0" />
            <x-ui.input id="{{ $prefix }}-advisory-area" label="Affected areas" wire:model="form.fields.affected_areas" required maxlength="255" wrapperClass="m-0" />
            <div class="sm:col-span-2">
                <x-ui.input id="{{ $prefix }}-advisory-schedule" label="Schedule / effective period (optional)" wire:model="form.fields.schedule_details" maxlength="255" wrapperClass="m-0" />
            </div>
            <x-ui.date mode="datetime" id="{{ $prefix }}-advisory-published" label="Publication date (Philippine time)" wire:model="form.fields.published_at" helper="Optional. Published notices keep their date or use the current time." wrapperClass="m-0" />
            <x-ui.date mode="datetime" id="{{ $prefix }}-advisory-expires" label="Expiry date (Philippine time)" wire:model="form.fields.expires_at" helper="Optional. Retained as part of the notice record." wrapperClass="m-0" />
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded-xl border border-slate-200/80 bg-slate-50/40 p-4">
        <div class="flex items-center gap-2 border-b border-slate-200/70 pb-3">
            <span class="flex size-7 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <x-ui.icon name="file-text" :size="15" />
            </span>
            <div>
                <h3 class="m-0 text-sm font-semibold text-slate-950">Summary &amp; full notice content</h3>
                <p class="m-0 text-xs text-slate-500">Short card preview and complete instructions for residents.</p>
            </div>
        </div>
        <div class="flex flex-col gap-4">
            <x-ui.textarea id="{{ $prefix }}-advisory-summary" label="Brief summary" wire:model="form.fields.summary" required maxlength="1000" rows="2" helper="Up to 1,000 characters. Shown in cards and previews." wrapperClass="m-0" />
            <x-ui.textarea id="{{ $prefix }}-advisory-content" label="Full notice / instructions" wire:model="form.fields.content" required rows="5" helper="Write plain text. Paragraph breaks are preserved." wrapperClass="m-0" />
        </div>
    </div>
</div>
