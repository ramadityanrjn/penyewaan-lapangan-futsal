@php
    $menus = [
        ['admin.dashboard', 'Dashboard', 'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z'],
        ['admin.bookings', 'Bookings', 'M8 3v4M16 3v4M4 9h16M4 5h16v16H4z'],
        ['admin.payments', 'Pembayaran', 'M3 6h18v12H3zM3 10h18'],
        ['admin.refunds', 'Refunds', 'M3 10h11a5 5 0 010 10H9M3 10l5-5M3 10l5 5'],
        ['admin.fields', 'Fields', 'M4 5h16v14H4zM12 5v14'],
        ['admin.closures', 'Maintenance', 'M14.7 6.3a4 4 0 00-5.4 5.4L4 17l3 3 5.3-5.3a4 4 0 005.4-5.4l-2.5 2.5-3-3z'],
        ['admin.users', 'Users', 'M12 11a4 4 0 100-8 4 4 0 000 8zM4 21v-2a4 4 0 014-4h8a4 4 0 014 4v2'],
        ['admin.reports', 'Laporan', 'M5 21V10M12 21V3M19 21v-7'],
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