<div>
    <div class="flex flex-col gap-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="m-0 font-serif text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    My Official Receipts
                </h1>
                <p class="m-0 mt-1 text-sm text-slate-600">
                    Review and print official HOA receipts issued under your account.
                </p>
            </div>
        </div>

        <!-- KPI Metrics -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-ui.stat-card
                title="Total Paid (All Time)"
                :value="$metrics['formatted_issued_total']"
                icon="banknote"
                variant="brand"
                trend="Issued receipts"
            />
            <x-ui.stat-card
                title="Paid This Year"
                :value="$metrics['formatted_year_total']"
                icon="calendar"
                variant="success"
                :trend="now('Asia/Manila')->format('Y').' collections'"
            />
            <x-ui.stat-card
                title="Issued Receipts"
                :value="(string) $metrics['issued_count']"
                icon="receipt"
                variant="info"
                trend="Active official receipts"
            />
            <x-ui.stat-card
                title="Voided Receipts"
                :value="(string) $metrics['voided_count']"
                icon="ban"
                variant="danger"
                trend="Cancelled receipts"
            />
        </div>

        <!-- Filter Toolbar -->
        <x-ui.card bodyClass="p-4 sm:p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <x-ui.input
                    id="portal-receipts-search"
                    name="search"
                    label="Search receipts"
                    placeholder="OR number, reference, notes..."
                    wire:model.live.debounce.300ms="search"
                    wrapperClass="m-0"
                />
                <x-ui.select
                    id="portal-receipts-category"
                    name="category"
                    label="Category"
                    wire:model.live="category"
                    wrapperClass="m-0"
                    :options="array_merge([['value' => 'all', 'label' => 'All categories']], collect($categories)->map(fn ($label, $key) => ['value' => $key, 'label' => $label])->values()->all())"
                />
                <x-ui.select
                    id="portal-receipts-status"
                    name="status"
                    label="Status"
                    wire:model.live="status"
                    wrapperClass="m-0"
                    :options="[
                        ['value' => 'all', 'label' => 'All statuses'],
                        ['value' => 'issued', 'label' => 'Issued'],
                        ['value' => 'voided', 'label' => 'Voided'],
                    ]"
                />
                <div class="flex items-center justify-end">
                    <x-ui.button type="button" variant="outline" size="sm" icon="rotate-ccw" wire:click="clearFilters">
                        Reset Filters
                    </x-ui.button>
                </div>
            </div>
        </x-ui.card>

        <!-- Receipts Table + Shared Pagination Footer -->
        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-3.5">
                <h2 class="m-0 text-sm font-bold text-slate-900">Issued Receipt History</h2>
                <span class="text-xs text-slate-500">{{ $receipts->total() }} {{ \Illuminate\Support\Str::plural('record', $receipts->total()) }}</span>
            </div>

            <x-ui.table>
                <x-slot:head>
                    <tr>
                        <th class="py-3 pl-5 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">OR Number</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Category</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Date</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Method</th>
                        <th class="px-3 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Amount</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="py-3 pl-3 pr-5 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Action</th>
                    </tr>
                </x-slot:head>

                @forelse ($receipts as $receipt)
                    <tr wire:key="portal-receipt-{{ $receipt->id }}" class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 pl-5 pr-3 whitespace-nowrap font-mono text-sm font-bold text-slate-900">
                            {{ $receipt->or_number }}
                        </td>
                        <td class="px-3 py-3.5 text-sm text-slate-700">
                            <div class="font-medium text-slate-900">{{ $receipt->category_label }}</div>
                            @if ($receipt->notes)
                                <div class="text-xs text-slate-500 truncate max-w-xs">{{ $receipt->notes }}</div>
                            @endif
                        </td>
                        <td class="px-3 py-3.5 whitespace-nowrap text-sm text-slate-600">
                            {{ $receipt->payment_date?->format('M d, Y') }}
                        </td>
                        <td class="px-3 py-3.5 whitespace-nowrap text-sm text-slate-600">
                            {{ $receipt->payment_method_label }}
                        </td>
                        <td class="px-3 py-3.5 whitespace-nowrap text-right font-mono text-sm font-bold text-slate-900">
                            {{ $receipt->formatted_amount }}
                        </td>
                        <td class="px-3 py-3.5 whitespace-nowrap">
                            <x-ui.badge :variant="$receipt->status === 'issued' ? 'success' : 'danger'">
                                {{ ucfirst($receipt->status) }}
                            </x-ui.badge>
                        </td>
                        <td class="py-3.5 pl-3 pr-5 whitespace-nowrap text-right">
                            <x-ui.button type="button" variant="outline" size="sm" icon="eye"
                                wire:click="viewReceipt({{ $receipt->id }})">
                                View Receipt
                            </x-ui.button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                            No official receipts match your current filter.
                        </td>
                    </tr>
                @endforelse
            </x-ui.table>

            {{ $receipts->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>
    </div>

    <!-- Reusable Official Receipt Modal (outside flex spacing container) -->
    <x-features.receipts.view-receipt-modal :receipt="$selectedReceipt" />
</div>
