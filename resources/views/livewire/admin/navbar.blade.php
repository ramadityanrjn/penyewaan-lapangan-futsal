<header class="h-20 shrink-0 px-4 sm:px-8 flex items-center justify-between gap-3 border-b border-[#DCEBE3] bg-white">
    <div class="flex items-center gap-3 flex-1 max-w-md">
        <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-[#0E9B63]" aria-label="Buka menu">☰</button>

        <form action="{{ route('admin.bookings') }}" method="GET" class="w-full">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode atau nama penyewa..."
                   class="w-full rounded-xl text-sm bg-[#F4F8F6] border-[#DCEBE3] focus:border-[#0E9B63] focus:ring-[#0E9B63]/30">
        </form>
    </div>

    <div class="flex items-center gap-2">
        <span class="hidden md:inline px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Admin</span>

        <a href="{{ route('profile') }}" wire:navigate class="flex items-center gap-2 px-3 py-1.5 rounded-full border border-[#DCEBE3] text-sm font-medium hover:bg-[#F4F8F6]">
            <span class="w-7 h-7 rounded-full bg-[#0E9B63] text-white flex items-center justify-center text-xs font-bold">
                {{ strtoupper(mb_substr(\Illuminate\Support\Facades\Auth::user()->name, 0, 1)) }}
            </span>
            <span class="hidden sm:inline">Profile</span>
        </a>

        <button type="button" wire:click="logout" class="px-3 py-2 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50">
            Logout
        </button>
    </div>
</header>
