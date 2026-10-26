@props(['permissions'])

<x-ui.modal id="create-role-modal" title="Create role" size="lg" wire:ignore.self>
    <form wire:submit="saveRole" class="space-y-6">
        <x-features.roles.role-form prefix="create" />
        @if ($permissions->isNotEmpty())
            <fieldset class="m-0 min-w-0 border-0 border-t border-slate-200 p-0 pt-4">
                <legend class="text-sm font-semibold text-slate-950">Initial permissions (optional)</legend>
                <p class="mb-4 mt-1 text-xs text-slate-600">You can also assign permissions after creating the role.</p>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach ($permissions as $permission)
                        <x-ui.checkbox :id="'new-role-permission-'.$permission->id" :label="$permission->display_name" :helper="$permission->module" :value="$permission->id" wire:model="form.permissions" />
                    @endforeach
                </div>
                @error('form.permissions')<p class="text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
                @error('form.permissions.*')<p class="text-sm text-red-700" role="alert">{{ $message }}</p>@enderror
            </fieldset>
        @endif
        <div class="flex flex-wrap justify-end gap-3 border-t border-slate-200 pt-5">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button type="submit" wire:loading.attr="disabled" wire:target="saveRole">Create role</x-ui.button>
        </div>
    </form>
</x-ui.modal>
