@props(['resident' => null])

<x-ui.modal id="view-resident-modal" title="Resident details" size="lg" wire:ignore.self>
    @if ($resident)
        <div class="space-y-6">
            <div class="space-y-2">
                <h2 class="m-0 font-display text-xl font-bold text-slate-950">{{ $resident->name }}</h2>
                <p class="m-0 break-all text-sm text-slate-600">{{ $resident->email }}</p>
                <div class="flex flex-wrap gap-2">
                    <x-ui.badge :variant="$resident->is_active ? 'success' : 'warning'">{{ $resident->is_active ? 'Active' : 'Inactive' }}</x-ui.badge>
                    <x-ui.badge :variant="$resident->email_verified_at ? 'success' : 'neutral'">{{ $resident->email_verified_at ? 'Verified account' : 'Unverified account' }}</x-ui.badge>
                </div>
            </div>
            <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2">
                @foreach ([
                    'Account ID' => '#'.$resident->id, 'Username' => $resident->username,
                    'Mobile number' => $resident->mobile_number,
                    'Residency classification' => $resident->residency_type ? $resident->residencyTypeLabel() : null,
                    'House / block and lot' => $resident->house_no, 'Street' => $resident->street_name,
                    'Move-in date' => $resident->move_in_date?->format('M j, Y'),
                    'Emergency contact' => $resident->emergency_contact_name, 'Emergency phone' => $resident->emergency_contact_phone,
                    'Registered (Philippine time)' => $resident->created_at?->timezone('Asia/Manila')->format('M j, Y · h:i A'),
                ] as $label => $value)
                    <div class="border-t border-slate-100 pt-3"><dt class="text-xs text-slate-600">{{ $label }}</dt><dd class="m-0 mt-1 break-words text-sm font-medium text-slate-950">{{ $value ?: 'Not provided' }}</dd></div>
                @endforeach
            </dl>
        </div>
    @endif
    <x-slot:footer><x-ui.button variant="subtle" data-modal-close>Close</x-ui.button></x-slot:footer>
</x-ui.modal>
