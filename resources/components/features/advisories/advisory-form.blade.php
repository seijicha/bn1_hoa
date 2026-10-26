@props(['prefix' => 'create'])

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2"><x-ui.input id="{{ $prefix }}-advisory-title" label="Notice title" wire:model="form.fields.title" required maxlength="255" wrapperClass="mb-0" /></div>
    <x-ui.select id="{{ $prefix }}-advisory-category" label="Notice category" wire:model="form.fields.category" required wrapperClass="mb-0">
        <option value="general">General Announcement</option><option value="emergency">Emergency</option><option value="security">Security</option><option value="maintenance">Maintenance</option><option value="events">Community Event</option>
    </x-ui.select>
    <x-ui.select id="{{ $prefix }}-advisory-status" label="Publishing status" wire:model="form.fields.status" required wrapperClass="mb-0">
        <option value="published">Published</option><option value="draft">Draft</option><option value="archived">Archived</option>
    </x-ui.select>
    <x-ui.input id="{{ $prefix }}-advisory-office" label="Issuing committee / office" wire:model="form.fields.issuing_office" required maxlength="255" wrapperClass="mb-0" />
    <x-ui.input id="{{ $prefix }}-advisory-area" label="Affected areas" wire:model="form.fields.affected_areas" required maxlength="255" wrapperClass="mb-0" />
    <div class="sm:col-span-2"><x-ui.input id="{{ $prefix }}-advisory-schedule" label="Schedule / effective period (optional)" wire:model="form.fields.schedule_details" maxlength="255" wrapperClass="mb-0" /></div>
    <div class="sm:col-span-2"><x-ui.textarea id="{{ $prefix }}-advisory-summary" label="Brief summary" wire:model="form.fields.summary" required maxlength="1000" rows="2" helper="Up to 1,000 characters. Shown in cards and previews." /></div>
    <div class="sm:col-span-2"><x-ui.textarea id="{{ $prefix }}-advisory-content" label="Full notice / instructions" wire:model="form.fields.content" required rows="5" helper="Write plain text. Paragraph breaks are preserved." /></div>
    <x-ui.input type="datetime-local" id="{{ $prefix }}-advisory-published" label="Publication date (Philippine time)" wire:model="form.fields.published_at" helper="Optional. Published notices keep their date or use the current time." wrapperClass="mb-0" />
    <x-ui.input type="datetime-local" id="{{ $prefix }}-advisory-expires" label="Expiry date (Philippine time)" wire:model="form.fields.expires_at" helper="Optional. Retained as part of the notice record." wrapperClass="mb-0" />
    <div class="sm:col-span-2 flex flex-wrap gap-5 border-t border-slate-200 pt-4">
        <x-ui.checkbox id="{{ $prefix }}-advisory-pinned" label="Pin to top" wire:model="form.fields.is_pinned" />
        <x-ui.checkbox id="{{ $prefix }}-advisory-urgent" label="Mark as urgent" wire:model="form.fields.is_urgent" />
    </div>
</div>
