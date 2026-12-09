@props(['resident' => null])

<x-ui.modal id="view-resident-modal" title="Resident details" size="lg" wire:ignore.self>
    @if ($resident)
        <div class="flex flex-col gap-5">
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-slate-200/80 bg-slate-50/80 p-4">
                <div class="flex min-w-0 items-center gap-3.5">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-xl bg-primary/10 font-display text-lg font-bold uppercase text-primary ring-1 ring-primary/15" aria-hidden="true">{{ mb_substr($resident->name, 0, 1) }}</span>
                    <div class="flex min-w-0 flex-col gap-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="m-0 font-display text-lg font-bold text-slate-950">{{ $resident->name }}</h2>
                            @if ($resident->username)
                                <code class="rounded bg-white px-2 py-0.5 font-mono text-xs font-medium text-slate-600 ring-1 ring-slate-200/80">&#64;{{ $resident->username }}</code>
                            @endif
                        </div>
                        <p class="m-0 break-all text-xs text-slate-600">{{ $resident->email }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <x-ui.badge :variant="$resident->is_active ? 'success' : 'warning'" dot>{{ $resident->is_active ? 'Active' : 'Inactive' }}</x-ui.badge>
                    <x-ui.badge :variant="$resident->email_verified_at ? 'success' : 'neutral'">{{ $resident->email_verified_at ? 'Verified account' : 'Unverified account' }}</x-ui.badge>
                </div>
            </div>

            <div class="flex flex-col gap-3 rounded-xl border border-slate-200/80 bg-white p-4">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-2.5">
                    <x-ui.icon name="user" :size="15" class="text-primary" />
                    <h3 class="m-0 text-xs font-bold uppercase tracking-wider text-slate-700">Account &amp; Contact Details</h3>
                </div>
                <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-3.5 sm:grid-cols-2">
                    @foreach ([
                        'Account ID' => '#'.$resident->id,
                        'Username' => $resident->username,
                        'Mobile number' => $resident->mobile_number,
                        'Residency classification' => $resident->residency_type ? $resident->residencyTypeLabel() : null,
                        'Registered (Philippine time)' => $resident->created_at?->timezone('Asia/Manila')->format('M j, Y · h:i A'),
                    ] as $label => $value)
                        <div>
                            <dt class="text-xs text-slate-500">{{ $label }}</dt>
                            <dd class="m-0 mt-0.5 break-words text-sm font-medium text-slate-950">{{ $value ?: 'Not provided' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="flex flex-col gap-3 rounded-xl border border-slate-200/80 bg-white p-4">
                <div class="flex items-center gap-2 border-b border-slate-100 pb-2.5">
                    <x-ui.icon name="map-pin" :size="15" class="text-primary" />
                    <h3 class="m-0 text-xs font-bold uppercase tracking-wider text-slate-700">Household &amp; Emergency Contact</h3>
                </div>
                <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-3.5 sm:grid-cols-2">
                    @foreach ([
                        'House / block and lot' => $resident->house_no,
                        'Street' => $resident->street_name,
                        'Move-in date' => $resident->move_in_date?->format('M j, Y'),
                        'Emergency contact' => $resident->emergency_contact_name,
                        'Emergency phone' => $resident->emergency_contact_phone,
                    ] as $label => $value)
                        <div>
                            <dt class="text-xs text-slate-500">{{ $label }}</dt>
                            <dd class="m-0 mt-0.5 break-words text-sm font-medium text-slate-950">{{ $value ?: 'Not provided' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    @endif
    <x-slot:footer><x-ui.button variant="subtle" data-modal-close>Close</x-ui.button></x-slot:footer>
</x-ui.modal>
