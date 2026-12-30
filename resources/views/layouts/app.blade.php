<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F4F8F6] text-slate-800 overflow-hidden">
    <div x-data="{ sidebarOpen: false }" class="h-screen flex overflow-hidden bg-[#F4F8F6]">

        <!-- SIDEBAR (Livewire Volt) -->
        <livewire:layout.navigation />

        <!-- AREA KANAN: TOP NAVBAR FIX + KONTEN SAJA YANG SCROLL -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-hidden">
            <header class="h-20 shrink-0 px-4 sm:px-8 flex items-center justify-between border-b border-[#DCEBE3] bg-white z-30">
                <div class="flex items-center gap-3 flex-1 max-w-md">
                    <!-- Hamburger (Mobile) -->
                    <button type="button"
                            @click="sidebarOpen = true"
                            class="lg:hidden p-2 rounded-xl text-[#0E9B63] hover:bg-[#EAF4EF] transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <!-- Search Bar -->
                    <div class="relative flex items-center w-full bg-[#F4F8F6] border border-[#DCEBE3] rounded-xl px-3 py-1.5 focus-within:ring-2 focus-within:ring-[#0E9B63]/30 focus-within:border-[#0E9B63]">
                        <svg class="w-4 h-4 text-[#0E9B63] shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text"
                               placeholder="Cari jadwal, lapangan, atau penyewa..."
                               class="w-full pl-2.5 pr-2 py-1 text-sm bg-transparent border-0 focus:outline-none focus:ring-0 placeholder-slate-400">
                    </div>
                </div>

                @php
                    $role = auth()->user()?->role;
                    $isAdmin = $role === 'admin';
                    $userName = auth()->user()?->name ?? 'User';
                    $userInitial = strtoupper(mb_substr($userName, 0, 1));
                @endphp

                <div class="flex items-center gap-3 sm:gap-4 ml-3">
                    <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                        {{ $isAdmin ? 'Admin' : ($role === 'customer' ? 'Customer' : 'User') }}
                    </span>

                    <a href="{{ route('profile') }}" wire:navigate
                       class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full border border-[#DCEBE3] bg-white text-sm font-medium text-slate-700 hover:bg-[#F4F8F6] transition">
                        <span class="w-7 h-7 rounded-full bg-[#0E9B63] text-white flex items-center justify-center text-xs font-bold">
                            {{ $userInitial }}
                        </span>
                        <span class="hidden sm:inline"
                              x-data="{{ json_encode(['name' => $userName]) }}"
                              x-text="name"
                              x-on:profile-updated.window="name = $event.detail.name"></span>
                    </a>

                    <button type="button" class="relative p-2 rounded-full text-slate-500 hover:text-[#0E9B63] hover:bg-[#EAF4EF] transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-amber-400"></span>
                    </button>
                </div>
            </header>

            <!-- HANYA AREA INI YANG BISA SCROLL -->
            <main class="flex-1 overflow-y-auto p-6 sm:p-8">
                @if (isset($header))
                    <div class="mb-6">
                        {{ $header }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
