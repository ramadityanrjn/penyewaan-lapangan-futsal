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
    $role = auth()->user()?->role;
    $isAdmin = $role === 'admin';$userName = auth()->user()?->name ?? 'User';
    $userEmail = auth()->user()?->email ?? '';
    $userInitial = strtoupper(mb_substr($userName, 0, 1));
@endphp

<div>
    <!-- Backdrop Mobile -->
    <div x-show="sidebarOpen"
         x-transition.opacity
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-slate-900/40 lg:hidden"
         style="display: none;"></div>

    <!-- SIDEBAR EMERALD JADE -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-50 w-64 h-screen overflow-y-auto bg-[#0E9B63] text-white flex flex-col justify-between shrink-0 shadow-md transition-transform duration-200 ease-out lg:static lg:translate-x-0">
        <div>
            <!-- Brand -->
            <div class="h-20 flex items-center justify-between px-6 border-b border-white/15">
                <a href="{{ $isAdmin ? route('dashboard') : route('sewafutsal') }}" wire:navigate class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                        <x-application-logo class="block h-5 w-auto fill-current text-white" />
                    </div>
                    <span class="text-base font-bold tracking-wide truncate">
                        {{ config('app.name', 'Laravel') }}
                    </span>
                </a>

                <button type="button"
                        @click="sidebarOpen = false"
                        class="lg:hidden p-1.5 rounded-lg text-white/85 hover:text-white hover:bg-white/10">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Menu -->
            <nav class="mt-6 pl-4 space-y-2">
                @if ($isAdmin)
                    <a href="{{ route('dashboard') }}" wire:navigate
                       class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all rounded-l-2xl
                       {{ request()->routeIs('dashboard') ? 'bg-[#F4F8F6] text-[#0E9B63] shadow-sm font-semibold' : 'text-white/90 hover:bg-[#0A7D50] hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                @else
                    <a href="{{ route('sewafutsal') }}" wire:navigate
                       class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all rounded-l-2xl
                       {{ request()->routeIs('sewafutsal') ? 'bg-[#F4F8F6] text-[#0E9B63] shadow-sm font-semibold' : 'text-white/90 hover:bg-[#0A7D50] hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>{{ __('Sewa Futsal') }}</span>
                    </a>
                @endif

                <a href="{{ route('profile') }}" wire:navigate
                   class="flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all rounded-l-2xl
                   {{ request()->routeIs('profile') ? 'bg-[#F4F8F6] text-[#0E9B63] shadow-sm font-semibold' : 'text-white/90 hover:bg-[#0A7D50] hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>{{ __('Profile') }}</span>
                </a>

                <div class="pt-4 mt-4 mr-4 border-t border-white/15">
                    <button type="button"
                            wire:click="logout"
                            class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium transition-all rounded-l-2xl text-white/90 hover:bg-[#0A7D50] hover:text-white text-left">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>{{ __('Log Out') }}</span>
                    </button>
                </div>
            </nav>
        </div>

        <!-- Info User Bawah -->
        <!-- Info User Bawah (Lebih soft & nyatu) -->
        <div class="p-4 m-4 rounded-2xl bg-white/15 border border-white/15 text-white">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-full bg-white text-[#0E9B63] flex items-center justify-center font-bold text-sm shrink-0">
                    {{ $userInitial }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold truncate"
                    x-data="{{ json_encode(['name' => $userName]) }}"
                    x-text="name"
                    x-on:profile-updated.window="name = $event.detail.name"></p>
                    <p class="text-xs text-white/80 truncate">{{ $userEmail }}</p>
                </div>
            </div>
        </div>
    </aside>
</div>
