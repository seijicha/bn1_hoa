@props(['prefix' => 'create', 'lockedIdentifier' => false])

<div class="space-y-4">
    <x-ui.input :id="$prefix.'-role-display'" label="Display name" wire:model="form.display_name" required wrapperClass="mb-0" />
    <x-ui.input :id="$prefix.'-role-name'" label="Role identifier" wire:model="form.name" :readonly="$lockedIdentifier" helper="Use letters, numbers, dashes or underscores. Identifiers for system and assigned roles are fixed." required wrapperClass="mb-0" />
    <x-ui.textarea :id="$prefix.'-role-description'" label="Description" wire:model="form.description" rows="3" wrapperClass="mb-0" />
</div>
