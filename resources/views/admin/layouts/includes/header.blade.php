<header class="bg-white shadow-sm flex items-center justify-between px-4 py-2">

    <h1 class="text-lg font-bold">Admin Header</h1>


    <div class="flex items-center gap-4">

        {{--  Notification icons --}}
        <div
        x-data="{ open: false }"
        class="relative ml-auto"
        @click.outside="open = false"
        >
    {{-- Bell button --}}
        <button
            type="button"
            class="relative rounded-lg p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700"
            @click="open = !open"
            aria-label="Notifications"
        >
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>

            @if($unreadCount > 0)
                <span class="absolute top-1.5 right-1.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-semibold text-white">
                    {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                </span>
            @endif
        </button>
        
        {{-- Dropdown panel --}}
        <div
        x-show="open"
        x-cloak
        x-transition
        class="absolute right-0 z-50 mt-2 w-80 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lg"
        >
        <div class="border-b border-gray-100 px-4 py-3">
            <h3 class="text-sm font-semibold text-gray-900">Notifications</h3>
        </div>
        
            <ul class="max-h-96 divide-y divide-gray-100 overflow-y-auto">

                @if($notifications->count() > 0)
                @foreach($notifications as $notification)
                @php
                        $isUnread = is_null($notification->read_at);
                        $data = $notification->data; // JSON decoded automatically
                        @endphp

    <li>
        <a
                            href="{{ $data['url'] ?? '#' }}"
                            @class([
                                'block px-4 py-3 transition hover:bg-gray-50',
                                'bg-indigo-50/60' => $isUnread,
                                'bg-white' => ! $isUnread,
                            ])
                        >
                            <div class="flex items-start gap-3">
                                {{-- Unread dot --}}
                                <span @class([
                                    'mt-1.5 h-2 w-2 shrink-0 rounded-full',
                                    'bg-indigo-500' => $isUnread,
                                    'bg-transparent' => ! $isUnread,
                                ])></span>

    <div class="min-w-0">
                                    <p @class([
                                        'text-sm',
                                        'font-semibold text-gray-900' => $isUnread,
                                        'font-medium text-gray-600' => ! $isUnread,
                                    ])>
                                        {{ $data['title'] ?? 'Notification' }}
                                    </p>

                                    <p @class([
                                        'mt-0.5 text-xs line-clamp-2',
                                        'text-gray-700' => $isUnread,
                                        'text-gray-400' => ! $isUnread,
                                    ])>
                                        {{ $data['message'] ?? '' }}
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </li>
                    @endforeach
                @else
                    <li class="px-4 py-8 text-center text-sm text-gray-500">
                        No notifications yet
                    </li>  
                @endif
            </ul>

            <div class="border-t border-gray-100 px-4 py-2 text-center">
                <a href="#" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">
                    View all notifications
                </a>
            </div>
        </div>
    </div>


    {{-- Logout button --}}
    <div class="p-2 hover:bg-gray-100 rounded-lg">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="text-xs font-medium text-indigo-600 hover:text-indigo-700">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
            </button>
        </form>
    </div>
</div>
</header>