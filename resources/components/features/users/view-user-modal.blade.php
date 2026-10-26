@props(['user' => null])

<x-ui.modal id="view-user-modal" title="User details" size="lg" wire:ignore.self>
    @if ($user)
        <div class="space-y-6">
            <div class="space-y-2">
                <h2 class="m-0 font-display text-xl font-bold text-slate-950">{{ $user->name }}</h2>
                <p class="m-0 break-all text-sm text-slate-600">{{ $user->email }}</p>
                <x-ui.badge :variant="$user->is_active ? 'success' : 'warning'">{{ $user->is_active ? 'Active' : 'Inactive' }}</x-ui.badge>
            </div>
            <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2">
                @foreach ([
                    'Account ID' => '#'.$user->id,
                    'Username' => $user->username,
                    'Role' => $user->roleLabel(),
                    'Mobile number' => $user->mobile_number,
                    'Residency type' => $user->residency_type ? ucfirst($user->residency_type) : null,
                    'House / block and lot' => $user->house_no,
                    'Street' => $user->street_name,
                    'Move-in date' => $user->move_in_date?->format('M j, Y'),
                    'Emergency contact' => $user->emergency_contact_name,
                    'Emergency phone' => $user->emergency_contact_phone,
                    'Last sign-in (Philippine time)' => $user->last_login_at?->timezone('Asia/Manila')->format('M j, Y · h:i A'),
                ] as $label => $value)
                    <div class="border-t border-slate-100 pt-3"><dt class="text-xs text-slate-600">{{ $label }}</dt><dd class="m-0 mt-1 break-words text-sm font-medium text-slate-950">{{ $value ?: 'Not provided' }}</dd></div>
                @endforeach
            </dl>
        </div>
    @endif
    <x-slot:footer><x-ui.button variant="subtle" data-modal-close>Close</x-ui.button></x-slot:footer>
</x-ui.modal>
