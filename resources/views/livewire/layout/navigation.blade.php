
<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

@php
    $user = auth()->user();
    $userName = $user?->name ?? 'User';
    $userEmail = $user?->email ?? '';
    $userInitial = strtoupper(mb_substr($userName, 0, 1));
@endphp

<nav class="w-full bg-white border-b border-[#DCEBE3] shadow-sm z-30">
    <div class="max-w-screen-2xl mx-auto px-4 sm:px-8">
        <div class="h-20 flex items-center justify-between gap-4">

            <!-- Brand -->
            <a href="{{ route('home') }}" wire:navigate
               class="flex items-center gap-3 shrink-0">
                <span class="text-xl font-extrabold tracking-tight text-slate-900">
                    Futsal<span class="text-[#0E9B63]">Arena</span>
                </span>
            </a>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center gap-2">
                {{-- <a href="{{ route('home') }}" wire:navigate
                   class="px-4 py-2 rounded-xl text-sm font-semibold transition
                   {{ request()->routeIs('home') ? 'bg-[#EAF4EF] text-[#0E9B63]' : 'text-slate-600 hover:bg-[#F4F8F6] hover:text-[#0E9B63]' }}">
                    Sewa Futsal
                </a>

                <a href="{{ route('schedule') }}" wire:navigate
                   class="px-4 py-2 rounded-xl text-sm font-semibold transition
                   {{ request()->routeIs('schedule') ? 'bg-[#EAF4EF] text-[#0E9B63]' : 'text-slate-600 hover:bg-[#F4F8F6] hover:text-[#0E9B63]' }}">
                    Jadwal
                </a>

                <a href="{{ route('bookings.index') }}" wire:navigate
                   class="px-4 py-2 rounded-xl text-sm font-semibold transition
                   {{ request()->routeIs('bookings.*') ? 'bg-[#EAF4EF] text-[#0E9B63]' : 'text-slate-600 hover:bg-[#F4F8F6] hover:text-[#0E9B63]' }}">
                    Riwayat Booking
                </a> --}}
            </div>

            <!-- User Profile -->
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('profile') }}" wire:navigate
                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl border transition
                   {{ request()->routeIs('profile') ? 'border-[#0E9B63] bg-[#EAF4EF]' : 'border-[#DCEBE3] hover:bg-[#F4F8F6]' }}">

                    <span class="w-8 h-8 rounded-full bg-[#0E9B63] text-white flex items-center justify-center text-xs font-bold">
                        {{ $userInitial }}
                    </span>

                    <span class="hidden sm:block text-sm font-semibold text-slate-700">
                        {{ $userName }}
                    </span>
                </a>

                <button type="button" wire:click="logout"
                        class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-xl text-sm font-semibold text-red-500 hover:bg-red-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Keluar
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="md:hidden border-t border-[#DCEBE3] px-4 py-2 flex items-center gap-2 overflow-x-auto">
        {{-- <a href="{{ route('home') }}" wire:navigate
           class="whitespace-nowrap px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('home') ? 'bg-[#EAF4EF] text-[#0E9B63]' : 'text-slate-600' }}">
            Sewa Futsal
        </a>

        <a href="{{ route('schedule') }}" wire:navigate
           class="whitespace-nowrap px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('schedule') ? 'bg-[#EAF4EF] text-[#0E9B63]' : 'text-slate-600' }}">
            Jadwal
        </a>

        <a href="{{ route('bookings.index') }}" wire:navigate
           class="whitespace-nowrap px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('bookings.*') ? 'bg-[#EAF4EF] text-[#0E9B63]' : 'text-slate-600' }}">
            Riwayat Booking
        </a> --}}

        <button type="button" wire:click="logout"
                class="whitespace-nowrap px-3 py-2 rounded-lg text-sm font-semibold text-red-500">
            Keluar
        </button>
    </div>
</nav>
