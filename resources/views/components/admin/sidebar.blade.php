@php
    $menus = [
        ['admin.fields', 'Fields', 'M4 5h16v14H4zM12 5v14M12 9a3 3 0 100 6 3 3 0 000-6z'],
        ['admin.bookings', 'Bookings', 'M8 3v4M16 3v4M4 9h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z'],
        ['admin.closures', 'Maintenance', 'M14.7 6.3a4 4 0 00-5.4 5.4L4 17l3 3 5.3-5.3a4 4 0 005.4-5.4l-2.5 2.5-3-3z'],
        ['admin.users', 'Users', 'M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2M9 11a4 4 0 100-8 4 4 0 000 8zM22 21v-2a4 4 0 00-3-3.9'],
    ];
@endphp

<div x-cloak x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-slate-900/40 lg:hidden"></div>

<aside class="fixed inset-y-0 left-0 z-40 w-64 shrink-0 bg-white border-r border-[#DCEBE3] transform transition -translate-x-full lg:static lg:translate-x-0"
       :class="sidebarOpen && '!translate-x-0'">
    <a href="{{ route('admin.dashboard') }}" wire:navigate class="h-20 flex items-center px-6 border-b border-[#DCEBE3] text-xl font-extrabold">
        Futsal<span class="text-[#0E9B63]">Arena</span>
    </a>

    <nav class="p-4 space-y-1">
        @foreach ($menus as [$route, $label, $icon])
            <a href="{{ route($route) }}" wire:navigate
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition
                      {{ request()->routeIs($route) ? 'bg-[#0E9B63] text-white' : 'text-slate-600 hover:bg-[#EAF4EF] hover:text-[#0E9B63]' }}">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="{{ $icon }}"/>
                </svg>
                {{ $label }}
            </a>
        @endforeach
    </nav>
</aside>