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
@endphp

<div>
    <div class="flex flex-col gap-6">
        <!-- Page Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="m-0 font-serif text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">
                    My Inquiries &amp; HOA Replies
                </h1>
                <p class="m-0 mt-1 text-sm text-slate-600">
                    Track inquiries you sent to the HOA office and read official responses.
                </p>
            </div>
            <div class="shrink-0">
                <x-ui.button :href="route('public.contact').'#contact-inquiry'" icon="send">
                    Submit New Inquiry
                </x-ui.button>
            </div>
        </div>

        <!-- KPI Metrics -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-ui.stat-card
                title="Total Inquiries"
                :value="(string) $metrics['total']"
                icon="inbox"
                variant="brand"
                trend="Submitted under your account"
            />
            <x-ui.stat-card
                title="HOA Replies"
                :value="(string) $metrics['replied']"
                icon="corner-up-left"
                variant="success"
                trend="Answered by the HOA office"
            />
            <x-ui.stat-card
                title="Awaiting Reply"
                :value="(string) $metrics['awaiting']"
                icon="clock"
                variant="warning"
                trend="Pending office response"
            />
            <x-ui.stat-card
                title="Resolved"
                :value="(string) $metrics['resolved']"
                icon="circle-check"
                variant="info"
                trend="Closed inquiries"
            />
        </div>

        <!-- Filter Toolbar -->
        <x-ui.card bodyClass="p-4 sm:p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                <x-ui.input
                    id="portal-inquiries-search"
                    name="search"
                    label="Search inquiries"
                    placeholder="Reference #, topic, message, reply..."
                    wire:model.live.debounce.300ms="search"
                    wrapperClass="m-0"
                />
                <x-ui.select
                    id="portal-inquiries-reply"
                    name="replyState"
                    label="Reply status"
                    wire:model.live="replyState"
                    wrapperClass="m-0"
                    :options="[
                        ['value' => 'all', 'label' => 'All inquiries'],
                        ['value' => 'replied', 'label' => 'Replied by HOA'],
                        ['value' => 'awaiting', 'label' => 'Awaiting reply'],
                    ]"
                />
                <x-ui.select
                    id="portal-inquiries-topic"
                    name="topic"
                    label="Topic"
                    wire:model.live="topic"
                    wrapperClass="m-0"
                    :options="array_merge([['value' => 'all', 'label' => 'All topics']], collect($topics)->map(fn ($label) => ['value' => $label, 'label' => $label])->values()->all())"
                />
                <div class="flex items-center justify-end">
                    <x-ui.button type="button" variant="outline" size="sm" icon="rotate-ccw" wire:click="clearFilters">
                        Reset Filters
                    </x-ui.button>
                </div>
            </div>
        </x-ui.card>

        <!-- Inquiries Table + Shared Pagination Footer -->
        <x-ui.card bodyClass="p-0" wire:loading.class="opacity-60">
            <div class="flex items-center justify-between gap-3 border-b border-slate-200 px-5 py-3.5">
                <h2 class="m-0 text-sm font-bold text-slate-900">Inquiry History</h2>
                <span class="text-xs text-slate-500">{{ $inquiries->total() }} {{ \Illuminate\Support\Str::plural('record', $inquiries->total()) }}</span>
            </div>

            <x-ui.table>
                <x-slot:head>
                    <tr>
                        <th class="py-3 pl-5 pr-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Reference</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Topic &amp; Message</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">HOA Reply</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Status</th>
                        <th class="py-3 pl-3 pr-5 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Action</th>
                    </tr>
                </x-slot:head>

                @forelse ($inquiries as $inquiry)
                    <tr wire:key="portal-inquiry-{{ $inquiry->id }}" class="hover:bg-slate-50/80 transition-colors">
                        <td class="py-3.5 pl-5 pr-3 whitespace-nowrap align-top">
                            <div class="font-mono text-sm font-bold text-slate-900">{{ $inquiry->reference_code }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                {{ $inquiry->created_at?->timezone('Asia/Manila')->format('M d, Y') }}
                            </div>
                        </td>
                        <td class="px-3 py-3.5 align-top max-w-sm">
                            <x-ui.badge variant="neutral" size="sm">{{ $inquiry->topic }}</x-ui.badge>
                            <p class="m-0 mt-1.5 text-xs text-slate-600 line-clamp-2 leading-relaxed">
                                {{ $inquiry->message }}
                            </p>
                        </td>
                        <td class="px-3 py-3.5 align-top max-w-md">
                            @if ($inquiry->admin_reply)
                                <div class="flex flex-col gap-1">
                                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                                        <x-ui.icon name="corner-up-left" :size="12" />
                                        Replied {{ $inquiry->replied_at?->timezone('Asia/Manila')->format('M d, Y') }}
                                    </span>
                                    <p class="m-0 text-xs text-slate-700 line-clamp-2 leading-relaxed">
                                        {{ $inquiry->admin_reply }}
                                    </p>
                                </div>
                            @else
                                <span class="text-xs text-slate-400 italic">Awaiting HOA response</span>
                            @endif
                        </td>
                        <td class="px-3 py-3.5 whitespace-nowrap align-top">
                            <x-ui.badge :variant="$statusVariants[$inquiry->status] ?? 'neutral'">
                                {{ $statusLabels[$inquiry->status] ?? ucfirst($inquiry->status) }}
                            </x-ui.badge>
                        </td>
                        <td class="py-3.5 pl-3 pr-5 whitespace-nowrap text-right align-top">
                            <x-ui.button
                                type="button"
                                :variant="$inquiry->admin_reply ? 'primary' : 'outline'"
                                size="sm"
                                icon="eye"
                                wire:click="viewInquiry({{ $inquiry->id }})">
                                {{ $inquiry->admin_reply ? 'View Reply' : 'View Details' }}
                            </x-ui.button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                            No inquiries match your current filter.
                        </td>
                    </tr>
                @endforelse
            </x-ui.table>

            {{ $inquiries->links('vendor.pagination.tailwind', ['reactive' => true]) }}
        </x-ui.card>
    </div>

    <!-- Inquiry & HOA Reply Detail Modal (outside flex spacing container) -->
    <x-ui.modal id="view-inquiry-modal" title="Inquiry & HOA Reply" size="lg" wire:ignore.self>
        @if ($selectedInquiry)
            <div class="flex flex-col gap-5">
                <!-- Metadata Header -->
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-sm font-bold text-slate-900">{{ $selectedInquiry->reference_code }}</span>
                        <x-ui.badge variant="neutral" size="sm">{{ $selectedInquiry->topic }}</x-ui.badge>
                        <x-ui.badge :variant="$statusVariants[$selectedInquiry->status] ?? 'neutral'" size="sm">
                            {{ $statusLabels[$selectedInquiry->status] ?? ucfirst($selectedInquiry->status) }}
                        </x-ui.badge>
                    </div>
                    <span class="text-xs text-slate-500">
                        Submitted {{ $selectedInquiry->created_at?->timezone('Asia/Manila')->format('M d, Y h:i A') }}
                    </span>
                </div>

                <!-- Original Resident Message -->
                <div class="flex flex-col gap-1.5">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Your Inquiry</span>
                    <div class="rounded-xl border border-slate-200 bg-white p-4 text-sm leading-relaxed text-slate-800 whitespace-pre-line">{{ $selectedInquiry->message }}</div>
                </div>

                <!-- Conversation Thread -->
                @php
                    $threadReplies = $selectedInquiry->conversation_replies;
                @endphp
                <div class="flex flex-col gap-2.5">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                        {{ $threadReplies->count() > 1 ? 'Conversation History' : 'HOA Office Reply' }}
                    </span>

                    @if ($threadReplies->isNotEmpty())
                        <div class="flex flex-col gap-3">
                            @foreach ($threadReplies as $reply)
                                @if ($reply->isFromAdmin())
                                    <div wire:key="portal-reply-{{ $reply->id ?? $loop->index }}" class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-emerald-200/80 pb-2.5 mb-2.5">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800">
                                                <x-ui.icon name="corner-up-left" :size="14" class="text-emerald-600" />
                                                {{ $reply->sender_name }}
                                            </span>
                                            @if ($reply->created_at)
                                                <span class="text-xs text-emerald-700">
                                                    {{ $reply->created_at->timezone('Asia/Manila')->format('M d, Y h:i A') }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="m-0 text-sm leading-relaxed text-slate-800 whitespace-pre-line">{{ $reply->message }}</p>
                                    </div>
                                @else
                                    <div wire:key="portal-reply-{{ $reply->id ?? $loop->index }}" class="rounded-xl border border-slate-200 bg-slate-50/80 p-4">
                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200/80 pb-2.5 mb-2.5">
                                            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700">
                                                <x-ui.icon name="user" :size="14" class="text-slate-500" />
                                                You ({{ $reply->sender_name }})
                                            </span>
                                            @if ($reply->created_at)
                                                <span class="text-xs text-slate-500">
                                                    {{ $reply->created_at->timezone('Asia/Manila')->format('M d, Y h:i A') }}
                                                </span>
                                            @endif
                                        </div>
                                        <p class="m-0 text-sm leading-relaxed text-slate-800 whitespace-pre-line">{{ $reply->message }}</p>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 text-sm text-slate-600">
                            The HOA office has not replied to this inquiry yet. Responses are typically sent within two working days.
                        </div>
                    @endif
                </div>

                @if ($selectedInquiry->hasAdminReply())
                    <!-- Resident Follow-Up Reply Form -->
                    <form wire:submit="sendReply" class="flex flex-col gap-3 border-t border-slate-200 pt-4">
                        <x-ui.textarea
                            id="portal-inquiry-reply"
                            name="replyMessage"
                            label="Send a follow-up reply"
                            placeholder="Write your follow-up message to the HOA office..."
                            rows="3"
                            required
                            wire:model="replyMessage"
                            wrapperClass="m-0"
                        />
                        <div class="flex items-center justify-between gap-3 flex-wrap">
                            <span class="text-xs text-slate-500">
                                @if ($selectedInquiry->status === \App\Models\CommunityInquiry::STATUS_RESOLVED)
                                    Replying will reopen this inquiry as In Progress for the HOA office.
                                @else
                                    Your reply will be added to this inquiry thread for HOA review.
                                @endif
                            </span>
                            <x-ui.button type="submit" size="sm" icon="send" wire:loading.attr="disabled" wire:target="sendReply">
                                <span wire:loading.remove wire:target="sendReply">Send Reply</span>
                                <span wire:loading wire:target="sendReply">Sending&hellip;</span>
                            </x-ui.button>
                        </div>
                    </form>
                @endif
            </div>
        @else
            <p class="m-0 text-sm text-slate-600">The selected inquiry is not available.</p>
        @endif

        <x-slot:footer>
            <div class="flex justify-end">
                <x-ui.button variant="subtle" data-modal-close>Close</x-ui.button>
            </div>
        </x-slot:footer>
    </x-ui.modal>
</div>
