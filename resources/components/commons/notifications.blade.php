@props(['skipFlash' => []])

@php
    $notifications = [];
    $notification = session('notify');
    if (is_array($notification) && is_string($notification['message'] ?? null)) {
        $type = $notification['type'] ?? 'info';
        $notifications[] = [
            'type' => $type instanceof BackedEnum ? $type->value : $type,
            'title' => $notification['title'] ?? null,
            'message' => $notification['message'],
            'duration' => $notification['duration'] ?? config('notify.timeout', 5000),
            'actions' => $notification['actions'] ?? [],
        ];
    }
    foreach (['success', 'error', 'warning', 'info', 'status'] as $type) {
        if (!in_array($type, $skipFlash, true) && is_string(session($type)) && session($type) !== '') {
            $notifications[] = ['type' => $type === 'status' ? 'info' : $type, 'message' => session($type)];
        }
    }
@endphp

<section x-data="uiNotifications(@js($notifications))" x-on:ui-notify.window="add($event.detail)" aria-label="Notifications" class="pointer-events-none fixed inset-x-4 top-4 z-50 sm:left-auto sm:right-6 sm:w-96" data-notifications>
    <ul class="m-0 list-none space-y-3 p-0">
        <template x-for="item in items" :key="item.id">
            <li class="pointer-events-auto" x-on:mouseenter="pause(item.id)" x-on:mouseleave="resume(item.id, $el.contains(document.activeElement))" x-on:focusin="pause(item.id)" x-on:focusout="resume(item.id, $el.matches(':hover') || $el.contains($event.relatedTarget))" x-on:keydown.escape.stop="dismiss(item.id, true)">
                <x-ui.card bodyClass="p-4" x-bind:role="item.type === 'error' || item.type === 'warning' ? 'alert' : 'status'" aria-atomic="true">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 shrink-0" aria-hidden="true">
                            <x-ui.icon name="circle-check" :size="20" class="text-emerald-700" x-show="item.type === 'success'" />
                            <x-ui.icon name="circle-alert" :size="20" class="text-red-700" x-show="item.type === 'error'" />
                            <x-ui.icon name="triangle-alert" :size="20" class="text-amber-700" x-show="item.type === 'warning'" />
                            <x-ui.icon name="info" :size="20" class="text-blue-700" x-show="item.type === 'info'" />
                        </span>
                        <div class="min-w-0 flex-1 space-y-1">
                            <p class="m-0 break-words text-sm font-semibold text-slate-950" x-text="item.title"></p>
                            <p class="m-0 max-h-60 overflow-y-auto whitespace-pre-line break-words text-sm leading-relaxed text-slate-700" x-text="item.message"></p>
                            <template x-if="item.actions.length">
                                <div class="flex flex-wrap gap-2 pt-2">
                                    <template x-for="action in item.actions" :key="action.href + action.label">
                                        <div>
                                            <template x-if="!action.submit"><x-ui.button href="#" variant="outline" size="sm" x-bind:href="action.href" x-bind:target="action.newTab ? '_blank' : null" rel="noopener noreferrer"><span x-text="action.label"></span></x-ui.button></template>
                                            <template x-if="action.submit">
                                                <form method="POST" x-bind:action="action.href">
                                                    @csrf
                                                    <input type="hidden" name="_method" x-bind:value="action.method">
                                                    <x-ui.button type="submit" variant="outline" size="sm"><span x-text="action.label"></span></x-ui.button>
                                                </form>
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>
                        <x-ui.button variant="subtle" size="sm" icon="x" x-on:click="dismiss(item.id, true)" x-bind:aria-label="'Dismiss ' + item.title" aria-label="Dismiss notification" data-notification-dismiss />
                    </div>
                </x-ui.card>
            </li>
        </template>
    </ul>
</section>
