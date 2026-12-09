@php
    $feed = $this->feed;
    $unreadCount = $feed['unreadCount'];
    $totalCount = $feed['totalCount'];
    $counts = $feed['counts'];
@endphp

<div wire:poll.30s class="relative inline-block text-left" data-admin-notifications>
    <x-ui.dropdown align="right" width="w-80 sm:w-96">
        <x-slot:trigger>
            <div class="relative inline-flex">
                <x-ui.button variant="ghost" icon="bell"
                    class="border border-white/20 bg-white/10 text-white hover:bg-white/20 hover:text-white active:bg-white/25 focus-visible:outline-white"
                    :aria-label="$unreadCount > 0 ? $unreadCount.' unread notifications' : 'Open notifications'"
                    title="Notifications" />

                @if ($unreadCount > 0)
                    <span
                        class="pointer-events-none absolute -top-1 -right-1 inline-flex min-w-5 h-5 items-center justify-center rounded-full bg-accent px-1 text-[11px] font-bold leading-none text-slate-950 ring-2 ring-primary tabular-nums"
                        data-notification-badge>
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                @endif
            </div>
        </x-slot:trigger>

        <!-- Panel Header -->
        <div class="flex items-center justify-between gap-2 bg-slate-50/80 px-4 py-3 border-b border-slate-100">
            <div class="flex items-center gap-2 min-w-0">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-900">Notifications</span>
                @if ($totalCount > 0)
                    <span class="inline-flex items-center rounded-full bg-primary-light px-2 py-0.5 text-[11px] font-semibold text-primary tabular-nums">
                        {{ $totalCount }} pending
                    </span>
                @endif
            </div>
            @if ($unreadCount > 0)
                <button type="button" wire:click.stop="markAllRead"
                    class="text-xs font-semibold text-primary hover:text-primary-hover hover:underline cursor-pointer bg-transparent border-0 p-0">
                    Mark all read
                </button>
            @endif
        </div>

        @if ($totalCount > 0)
            <!-- Quick Summary Chips -->
            <div class="flex flex-wrap items-center gap-1.5 px-4 py-2 bg-white border-b border-slate-100 text-[11px] font-medium text-slate-600">
                @if ($counts['bookings'] > 0)
                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2 py-0.5 text-amber-800 border border-amber-200/70">
                        {{ $counts['bookings'] }} {{ str('booking')->plural($counts['bookings']) }}
                    </span>
                @endif
                @if ($counts['verifications'] > 0)
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 px-2 py-0.5 text-emerald-800 border border-emerald-200/70">
                        {{ $counts['verifications'] }} {{ str('verification')->plural($counts['verifications']) }}
                    </span>
                @endif
                @if ($counts['inquiries'] > 0)
                    <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2 py-0.5 text-blue-800 border border-blue-200/70">
                        {{ $counts['inquiries'] }} {{ str('inquiry')->plural($counts['inquiries']) }}
                    </span>
                @endif
            </div>
        @endif

        <!-- Notification Items -->
        @if (! empty($feed['items']))
            <div class="divide-y divide-slate-100 max-h-72 overflow-y-auto">
                @foreach ($feed['items'] as $item)
                    <div wire:key="notif-{{ $item['id'] }}"
                        class="px-4 py-3 transition-colors hover:bg-slate-50/90 {{ $item['unread'] ? 'bg-primary-light/25' : 'bg-white' }}">
                        <div class="flex items-start gap-3">
                            <div @class([
                                'mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-lg',
                                'bg-amber-50 text-amber-700' => $item['type'] === 'booking',
                                'bg-emerald-50 text-primary' => $item['type'] === 'verification',
                                'bg-blue-50 text-blue-700' => $item['type'] === 'inquiry',
                            ])>
                                <x-ui.icon :name="$item['icon']" :size="15" />
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    @if ($item['href'])
                                        <a href="{{ $item['href'] }}"
                                            class="truncate text-xs font-semibold text-slate-900 hover:text-primary no-underline">
                                            {{ $item['title'] }}
                                        </a>
                                    @else
                                        <span class="truncate text-xs font-semibold text-slate-900">
                                            {{ $item['title'] }}
                                        </span>
                                    @endif

                                    <div class="flex items-center gap-1.5 shrink-0">
                                        @if ($item['unread'])
                                            <span class="size-2 rounded-full bg-primary" aria-label="Unread"></span>
                                        @endif
                                        <span class="text-[11px] text-slate-400">{{ $item['time_ago'] }}</span>
                                    </div>
                                </div>

                                <p class="m-0 mt-0.5 text-xs font-medium text-slate-700 truncate">
                                    {{ $item['subtitle'] }}
                                </p>

                                @if (! empty($item['meta']))
                                    <p class="m-0 mt-0.5 text-[11px] leading-relaxed text-slate-500 line-clamp-2">
                                        {{ $item['meta'] }}
                                    </p>
                                @endif

                                <div class="mt-2 flex items-center gap-3">
                                    @if ($item['href'])
                                        <a href="{{ $item['href'] }}"
                                            class="inline-flex items-center gap-1 text-[11px] font-semibold text-primary hover:text-primary-hover hover:underline no-underline">
                                            <span>Review</span>
                                            <x-ui.icon name="arrow-right" :size="11" />
                                        </a>
                                    @elseif ($item['type'] === 'inquiry' && ! empty($item['inquiry_id']))
                                        <button type="button" wire:click.stop="resolveInquiry({{ $item['inquiry_id'] }})"
                                            class="inline-flex items-center gap-1 text-[11px] font-semibold text-primary hover:text-primary-hover hover:underline cursor-pointer bg-transparent border-0 p-0">
                                            <x-ui.icon name="check" :size="12" />
                                            <span>Mark handled</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="px-4 py-8 text-center">
                <div class="mx-auto mb-2.5 flex size-10 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <x-ui.icon name="bell-off" :size="18" />
                </div>
                <p class="m-0 text-xs font-semibold text-slate-800">You&rsquo;re all caught up</p>
                <p class="m-0 mt-1 text-[11px] text-slate-500">
                    No pending bookings, verifications, or open inquiries right now.
                </p>
            </div>
        @endif
    </x-ui.dropdown>
</div>
