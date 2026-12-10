@php
    $statusLabels = [
        \App\Models\CommunityInquiry::STATUS_OPEN => 'Open',
        \App\Models\CommunityInquiry::STATUS_IN_PROGRESS => 'In Progress',
        \App\Models\CommunityInquiry::STATUS_RESOLVED => 'Resolved',
    ];
    $statusVariants = [
        \App\Models\CommunityInquiry::STATUS_OPEN => 'warning',
        \App\Models\CommunityInquiry::STATUS_IN_PROGRESS => 'info',
        \App\Models\CommunityInquiry::STATUS_RESOLVED => 'success',
    ];
    $tabs = [
        ['label' => 'All Inquiries', 'count' => $metrics['total'] ?? 0, 'value' => 'all'],
        ['label' => 'Open', 'count' => $metrics['open'] ?? 0, 'value' => 'open'],
        ['label' => 'In Progress', 'count' => $metrics['in_progress'] ?? 0, 'value' => 'in_progress'],
        ['label' => 'Resolved', 'count' => $metrics['resolved'] ?? 0, 'value' => 'resolved'],
    ];
    $tabs = array_map(fn ($tab) => [
        ...$tab,
        'active' => $this->status === $tab['value'],
        'attributes' => ['wire:click' => "\$set('status', '{$tab['value']}')"],
    ], $tabs);
@endphp

<div data-inquiries-module>
    <div class="flex flex-col gap-6">
        <header class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div class="flex flex-col gap-1.5">
                <h1 class="m-0 font-display text-2xl font-bold tracking-tight text-slate-950 sm:text-3xl">Online Inquiries</h1>
                <p class="m-0 max-w-2xl text-sm leading-relaxed text-slate-600">
                    Review, reply by email, and track messages submitted through the public Contact Us form.
                </p>
            </div>
        </header>

        @if ($this->notice)<span class="sr-only" role="status">{{ $this->notice }}</span>@endif

        <div class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-4">
            <x-commons.stat-card compact label="Total Inquiries" :value="number_format($metrics['total'] ?? 0)" icon="inbox" description="All public form submissions" />
            <x-commons.stat-card compact label="Open" :value="number_format($metrics['open'] ?? 0)" icon="clock" iconVariant="amber" description="Awaiting initial response" />
            <x-commons.stat-card compact label="In Progress" :value="number_format($metrics['in_progress'] ?? 0)" icon="message-square" iconVariant="blue" description="Currently being handled" />
            <x-commons.stat-card compact label="Resolved" :value="number_format($metrics['resolved'] ?? 0)" icon="circle-check" iconVariant="emerald" description="Closed and answered inquiries" />
        </div>

        <x-ui.tabs :items="$tabs" />

        <x-commons.search-filter
            :stacked="true"
            :filterColumns="2"
            searchId="inquirySearch"
            searchLabel="Search inquiries"
            wire:model.live.debounce.300ms="search"
            placeholder="Search reference code, sender, email, or message…"
            resetAction="clearFilters"
            wire:submit="resetPage">
            <x-slot:filters>
                <x-ui.select id="inquiryStatusFilter" name="status" label="Status" wire:model.live="status" wrapperClass="m-0">
                    <option value="all">All statuses</option>
                    <option value="open">Open</option>
                    <option value="in_progress">In Progress</option>
                    <option value="resolved">Resolved</option>
                </x-ui.select>

                <x-ui.select id="inquiryTopicFilter" name="topic" label="Topic" wire:model.live="topic" wrapperClass="m-0">
                    <option value="all">All topics</option>
                    @foreach ($topics as $topicOption)
                        <option value="{{ $topicOption }}">{{ $topicOption }}</option>
                    @endforeach
                </x-ui.select>
            </x-slot:filters>
        </x-commons.search-filter>

        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50/50 px-4 py-2.5">
                <div class="flex items-center gap-2">
                    <x-ui.icon name="inbox" :size="15" class="text-slate-500" />
                    <span class="text-xs font-semibold text-slate-700">Online Inquiries Registry</span>
                    <span class="rounded-full bg-slate-200/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700">{{ number_format($inquiries->total()) }}</span>
                </div>
                <p class="m-0 inline-flex items-center gap-1.5 text-xs font-medium text-primary" role="status" wire:loading.delay>
                    <span class="size-1.5 animate-pulse rounded-full bg-primary" aria-hidden="true"></span>
                    Updating inquiries…
                </p>
            </div>

            <x-ui.table :headers="['Reference', 'Sender', 'Topic & Message', 'Status', 'Submitted', 'Actions']" data-inquiry-table-wrapper>
                @forelse ($inquiries as $inquiry)
                    <tr wire:key="inquiry-row-{{ $inquiry->id }}" class="transition-colors hover:bg-slate-50/70">
                        <td class="min-w-36 whitespace-nowrap px-4 py-3.5 align-top">
                            <div class="flex flex-col items-start gap-1">
                                <button
                                    type="button"
                                    wire:click="viewInquiry({{ $inquiry->id }})"
                                    class="cursor-pointer border-0 bg-transparent p-0 text-left font-mono text-xs font-bold text-primary hover:text-primary-hover hover:underline focus-visible:outline-2 focus-visible:outline-primary">
                                    {{ $inquiry->reference_code }}
                                </button>
                                @if ($inquiry->replied_at)
                                    <span class="inline-flex items-center gap-1 text-[11px] font-medium text-emerald-700">
                                        <x-ui.icon name="corner-up-left" :size="11" />
                                        <span>Replied</span>
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="min-w-48 px-4 py-3.5 align-top">
                            <div class="flex flex-col gap-0.5">
                                <span class="text-sm font-semibold text-slate-900">{{ $inquiry->name }}</span>
                                <span class="break-all text-xs text-slate-500">{{ $inquiry->email }}</span>
                                @if ($inquiry->phone)
                                    <span class="font-mono text-[11px] text-slate-400">{{ $inquiry->phone }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="min-w-60 max-w-md px-4 py-3.5 align-top">
                            <div class="flex flex-col items-start gap-1.5">
                                <x-ui.badge variant="neutral" size="sm">{{ $inquiry->topic }}</x-ui.badge>
                                <p class="m-0 line-clamp-2 text-xs leading-relaxed text-slate-600">{{ trim($inquiry->message) }}</p>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 align-top">
                            <x-ui.badge :variant="$statusVariants[$inquiry->status] ?? 'neutral'" :dot="$inquiry->status !== \App\Models\CommunityInquiry::STATUS_RESOLVED">
                                {{ $statusLabels[$inquiry->status] ?? ucfirst($inquiry->status) }}
                            </x-ui.badge>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3.5 align-top text-xs text-slate-500">
                            <div class="font-medium text-slate-800">{{ $inquiry->created_at?->timezone('Asia/Manila')->format('M j, Y') }}</div>
                            <div class="text-[11px] text-slate-400">{{ $inquiry->created_at?->timezone('Asia/Manila')->format('g:i A') }}</div>
                        </td>
                        <td class="min-w-44 whitespace-nowrap px-4 py-3.5 align-top text-right">
                            <div class="flex items-center justify-end gap-1.5">
                                <x-ui.button
                                    type="button"
                                    variant="ghost"
                                    size="sm"
                                    icon="message-square"
                                    wire:click="viewInquiry({{ $inquiry->id }})"
                                    title="View inquiry and send reply">
                                    View &amp; Reply
                                </x-ui.button>
                                @if ($inquiry->status !== \App\Models\CommunityInquiry::STATUS_RESOLVED)
                                    <x-ui.button
                                        type="button"
                                        variant="outline"
                                        size="sm"
                                        icon="check"
                                        class="text-emerald-700 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-800"
                                        wire:click="updateStatus({{ $inquiry->id }}, 'resolved')"
                                        title="Mark inquiry as resolved">
                                        Resolve
                                    </x-ui.button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center">
                            <div class="mx-auto flex max-w-sm flex-col items-center gap-3">
                                <div class="flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                    <x-ui.icon name="inbox" :size="24" />
                                </div>
                                <div class="flex flex-col gap-1">
                                    <p class="m-0 text-sm font-semibold text-slate-900">No inquiries found</p>
                                    <p class="m-0 text-xs text-slate-500">No messages match your search terms or active filters.</p>
                                </div>
                                <x-ui.button variant="outline" size="sm" wire:click="clearFilters">Clear filters</x-ui.button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </x-ui.table>
            {{ $inquiries->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>
    </div>

    <!-- View & Reply Inquiry Modal -->
    <x-ui.modal id="viewInquiryModal" title="Inquiry Details" size="lg" wire:ignore.self>
        @if ($selectedInquiry)
            <div class="flex flex-col gap-6">
                <!-- Topic & Status Row -->
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <h3 class="m-0 text-xl font-bold tracking-tight text-slate-900">{{ $selectedInquiry->topic }}</h3>
                        <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-slate-500">
                            <span class="font-mono font-semibold text-primary">{{ $selectedInquiry->reference_code }}</span>
                            <span aria-hidden="true">&middot;</span>
                            <span>Submitted {{ $selectedInquiry->created_at?->timezone('Asia/Manila')->format('F j, Y · g:i A') }} PHT</span>
                        </div>
                    </div>
                    <x-ui.badge :variant="$statusVariants[$selectedInquiry->status] ?? 'neutral'" class="shrink-0 mt-0.5">
                        {{ $statusLabels[$selectedInquiry->status] ?? ucfirst($selectedInquiry->status) }}
                    </x-ui.badge>
                </div>

                <!-- Sender Metadata Strip -->
                <dl class="m-0 grid grid-cols-1 gap-x-6 gap-y-4 border-y border-slate-200/90 py-4 text-sm sm:grid-cols-3">
                    <div class="min-w-0">
                        <dt class="text-xs font-medium text-slate-500">Sender</dt>
                        <dd class="m-0 mt-1 font-semibold text-slate-900">{{ $selectedInquiry->name }}</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-xs font-medium text-slate-500">Email</dt>
                        <dd class="m-0 mt-1 break-all text-slate-800">{{ $selectedInquiry->email }}</dd>
                    </div>
                    <div class="min-w-0">
                        <dt class="text-xs font-medium text-slate-500">Contact Number</dt>
                        <dd class="m-0 mt-1 text-slate-800">{{ $selectedInquiry->phone ?: 'Not provided' }}</dd>
                    </div>
                </dl>

                <!-- Resident Message -->
                <div class="flex flex-col gap-2">
                    <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Message</div>
                    <div class="rounded-xl bg-slate-50 px-4 py-3.5 text-sm leading-relaxed text-slate-800 whitespace-pre-line">{{ trim($selectedInquiry->message) }}</div>
                </div>

                <!-- Conversation Thread (HOA & Resident Replies) -->
                @php
                    $adminThreadReplies = $selectedInquiry->conversation_replies;
                @endphp
                @if ($adminThreadReplies->isNotEmpty())
                    <div class="flex flex-col gap-3">
                        <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                            {{ $adminThreadReplies->count() > 1 ? 'Conversation Thread' : 'Latest HOA Reply' }}
                        </div>
                        @foreach ($adminThreadReplies as $reply)
                            @if ($reply->isFromAdmin())
                                <div wire:key="admin-reply-{{ $reply->id ?? $loop->index }}" class="flex flex-col gap-1.5 rounded-xl bg-primary-light/60 px-4 py-3.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                        <span class="font-semibold text-primary">{{ $reply->sender_name }} (HOA)</span>
                                        @if ($reply->created_at)
                                            <span class="text-slate-500">{{ $reply->created_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }}</span>
                                        @endif
                                    </div>
                                    <div class="text-sm leading-relaxed text-slate-800 whitespace-pre-line">{{ trim($reply->message) }}</div>
                                </div>
                            @else
                                <div wire:key="admin-reply-{{ $reply->id ?? $loop->index }}" class="flex flex-col gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
                                        <span class="font-semibold text-slate-800">{{ $reply->sender_name }} (Resident Follow-up)</span>
                                        @if ($reply->created_at)
                                            <span class="text-slate-500">{{ $reply->created_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }}</span>
                                        @endif
                                    </div>
                                    <div class="text-sm leading-relaxed text-slate-800 whitespace-pre-line">{{ trim($reply->message) }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif

                <!-- Direct Admin Reply Form -->
                <form wire:submit="sendReply" class="flex flex-col gap-4 border-t border-slate-200/90 pt-6">
                    <x-ui.textarea
                        wire:model="replyMessage"
                        id="adminInquiryReply"
                        name="replyMessage"
                        label="{{ $selectedInquiry->admin_reply ? 'Send a follow-up reply' : 'Reply to ' . $selectedInquiry->name }}"
                        placeholder="Write your response here. A branded email copy will be sent directly to {{ $selectedInquiry->email }}."
                        rows="4"
                        required
                        wrapperClass="m-0"
                    />

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <label class="inline-flex items-center gap-2.5 text-xs font-medium text-slate-700 cursor-pointer select-none">
                            <input type="checkbox" wire:model="markResolvedOnReply"
                                class="size-4 rounded border-slate-300 text-primary focus:ring-primary/30">
                            <span>Mark inquiry as Resolved after sending</span>
                        </label>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <x-ui.button :href="'https://mail.google.com/mail/?view=cm&fs=1&to='.rawurlencode($selectedInquiry->email).'&su='.rawurlencode('Re: ['.$selectedInquiry->reference_code.'] '.$selectedInquiry->topic)"
                                target="_blank" rel="noopener noreferrer"
                                variant="outline" size="sm" icon="external-link">
                                Open in Gmail
                            </x-ui.button>
                            <x-ui.button type="submit" variant="primary" size="sm" icon="send"
                                wire:loading.attr="disabled" wire:target="sendReply">
                                <span wire:loading.remove wire:target="sendReply">Send Reply &amp; Email</span>
                                <span wire:loading wire:target="sendReply">Sending&hellip;</span>
                            </x-ui.button>
                        </div>
                    </div>
                </form>
            </div>

            <x-slot:footer>
                <div class="flex w-full flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-xs font-semibold text-slate-500">Status</span>
                        <x-ui.button type="button" size="sm"
                            :variant="$selectedInquiry->status === 'open' ? 'primary' : 'outline'"
                            wire:click="updateStatus({{ $selectedInquiry->id }}, 'open')">
                            Open
                        </x-ui.button>
                        <x-ui.button type="button" size="sm"
                            :variant="$selectedInquiry->status === 'in_progress' ? 'primary' : 'outline'"
                            wire:click="updateStatus({{ $selectedInquiry->id }}, 'in_progress')">
                            In Progress
                        </x-ui.button>
                        <x-ui.button type="button" size="sm"
                            :variant="$selectedInquiry->status === 'resolved' ? 'success' : 'outline'"
                            wire:click="updateStatus({{ $selectedInquiry->id }}, 'resolved')">
                            Resolved
                        </x-ui.button>
                    </div>

                    <x-ui.button type="button" variant="danger" size="sm" icon="trash-2"
                        wire:click="deleteInquiry({{ $selectedInquiry->id }})"
                        wire:confirm="Permanently delete inquiry {{ $selectedInquiry->reference_code }}?">
                        Delete
                    </x-ui.button>
                </div>
            </x-slot:footer>
        @endif
    </x-ui.modal>
</div>
