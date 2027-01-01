<div>
<header class="bg-white border-b border-[#DCEBE3]">
    <div class="max-w-6xl mx-auto p-4 flex flex-wrap gap-4">
        <a href="{{ route('home') }}" class="font-extrabold mr-auto">Futsal<span class="text-[#0E9B63]">Arena</span></a>
        <a href="{{ route('schedule') }}">Jadwal</a>
        @auth
            <a href="{{ route('bookings.index') }}">Riwayat</a>
            <a href="{{ route('profile') }}">Profil</a>
            <button type="button" wire:click="logout">Keluar</button>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
    </div>
</header>
</div>
