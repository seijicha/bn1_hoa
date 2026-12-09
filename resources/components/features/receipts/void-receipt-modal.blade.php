@props(['receipt' => null, 'voidReason' => ''])

<x-ui.modal id="void-receipt-modal" title="Void Official Receipt" size="md" wire:ignore.self>
    @if ($receipt)
        <div class="flex flex-col gap-4">
            <!-- Summary Card -->
            <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-4 text-xs text-rose-950">
                <div class="flex items-center gap-2 font-bold text-rose-800">
                    <x-ui.icon name="triangle-alert" :size="16" class="text-rose-600" />
                    <span>Irreversible Action Warning</span>
                </div>
                <p class="m-0 mt-1 text-slate-700 leading-relaxed">
                    You are about to void Official Receipt <strong class="font-mono text-slate-900">{{ $receipt->or_number }}</strong>.
                    Once voided, this receipt cannot be un-voided and the financial record will be cancelled.
                </p>
                <div class="mt-3 grid grid-cols-2 gap-2 border-t border-rose-200/80 pt-2 text-slate-600">
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider text-slate-500">Payor:</span>
                        <span class="font-medium text-slate-900">{{ $receipt->payor_name }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase tracking-wider text-slate-500">Amount:</span>
                        <span class="font-mono font-bold text-rose-700">{{ $receipt->formatted_amount }}</span>
                    </div>
                </div>
            </div>

            <!-- Mandatory Rationale -->
            <div>
                <x-ui.textarea
                    id="receipt-void-reason"
                    label="Official Voiding Rationale (Mandatory)"
                    wire:model="voidReason"
                    rows="3"
                    required
                    placeholder="Provide a detailed explanation (e.g. Encoded wrong payor name/amount; duplicate payment; payment bounced)…"
                />
                @error('voidReason')
                    <p class="m-0 mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>
    @else
        <p class="m-0 text-sm text-slate-600">No official receipt selected.</p>
    @endif

    <x-slot:footer>
        <div class="flex items-center justify-end gap-3">
            <x-ui.button variant="subtle" data-modal-close>Cancel</x-ui.button>
            <x-ui.button
                variant="danger"
                icon="ban"
                wire:click="applyVoidReceipt"
                wire:loading.attr="disabled">
                <span wire:loading.remove>Confirm Void Receipt</span>
                <span wire:loading>Voiding…</span>
            </x-ui.button>
        </div>
    </x-slot:footer>
</x-ui.modal>

