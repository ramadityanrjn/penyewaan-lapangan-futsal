<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>FutsalArena — Sewa Lapangan Futsal Mudah &amp; Cepat</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-[#F4F8F6] text-slate-800 selection:bg-[#0E9B63] selection:text-white">
    <!-- NAVBAR -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-[#DCEBE3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 grid grid-cols-2 lg:grid-cols-3 items-center gap-4">
            <!-- Brand Logo (Kiri) -->
            <a href="#beranda" class="flex items-center gap-2.5 shrink-0 justify-self-start">
                <svg class="w-8 h-8 text-[#0E9B63]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 6l4 2.5v4.5L12 16l-4-3V8.5L12 6z"/>
                    <path d="M12 2v4M20.5 7l-4.5 1.5M20.5 17l-4.5-4M12 22v-6M3.5 17l4.5-4M3.5 7l4.5 1.5"/>
                </svg>
                <span class="text-xl font-extrabold tracking-tight text-slate-900">
                    Futsal<span class="text-[#0E9B63]">Arena</span>
                </span>
            </a>

            <!-- Menu Links (Tengah) -->
            <nav class="hidden lg:flex items-center justify-center gap-7 text-sm font-medium text-slate-600 justify-self-center">
                <a href="#beranda" class="text-[#0E9B63] font-semibold">Beranda</a>
                <a href="#lapangan" class="hover:text-[#0E9B63] transition">Lapangan</a>
                <a href="#jadwal" class="hover:text-[#0E9B63] transition">Jadwal</a>
                <a href="#harga" class="hover:text-[#0E9B63] transition">Harga</a>
                <a href="#tentang" class="hover:text-[#0E9B63] transition">Tentang</a>
            </nav>

            <!-- Auth & CTA (Kanan) -->
            <div class="flex items-center gap-2.5 shrink-0 justify-self-end">
                @if (Route::has('login'))
                    <nav class="flex items-center gap-2" aria-label="Authentication">
                        @auth
                            @if (auth()->user()->role === 'admin')
                                <a href="{{ route('dashboard') }}" wire:navigate
                                class="px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-[#F4F8F6] hover:text-[#0E9B63] transition">
                                    Dashboard
                                </a>
                            @endif

                            <a href="{{ route('profile') }}" wire:navigate
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-[#F4F8F6] hover:text-[#0E9B63] transition">
                                Profile
                            </a>
                        @else
                            <a href="{{ route('login') }}" wire:navigate
                            class="px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-[#F4F8F6] hover:text-[#0E9B63] transition">
                                Log in
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" wire:navigate
                                class="hidden sm:inline-flex items-center px-3.5 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:bg-[#F4F8F6] hover:text-[#0E9B63] transition">
                                    Register
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif

                <a href="#jadwal" class="inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-xl bg-[#0E9B63] text-white text-sm font-semibold shadow-sm hover:bg-[#0A7D50] transition">
                    Booking Sekarang
                </a>
            </div>
        </div>
    </header>


    <!-- HERO SECTION -->
    <section id="beranda" class="relative overflow-hidden bg-gradient-to-br from-[#F4F8F6] via-[#EAF4EF] to-[#DDF0E6] border-b border-[#DCEBE3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Kiri: Headline + Widget Cari Jadwal -->
                <div id="jadwal" class="lg:col-span-6 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">
                        <span>★★★★★</span>
                        <span>Lapangan Futsal Terpopuler</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.12]">
                        Sewa Lapangan Futsal Mudah &amp; Cepat
                    </h1>

                    <p class="text-base text-slate-600 leading-relaxed max-w-xl">
                        Temukan lapangan terbaik, cek jadwal real-time, dan booking langsung dalam hitungan menit untuk tim Anda.
                    </p>

                    <!-- Widget Cari Jadwal -->
                    <form action="#lapangan" method="GET" class="bg-white rounded-2xl p-4 sm:p-5 border border-[#DCEBE3] shadow-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- Pilih Lapangan -->
                            <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-[#DCEBE3] bg-[#F9FCFA] focus-within:border-[#0E9B63] focus-within:ring-2 focus-within:ring-[#0E9B63]/20">
                                <svg class="w-5 h-5 text-[#0E9B63] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                <select name="field" class="w-full bg-transparent text-sm text-slate-700 focus:outline-none">
                                    <option value="">Pilih Lapangan</option>
                                    <option value="A">Lapangan A - Sintetis</option>
                                    <option value="B">Lapangan B - Vinyl</option>
                                    <option value="C">Lapangan C - Outdoor</option>
                                </select>
                            </div>

                            <!-- Tanggal -->
                            <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-[#DCEBE3] bg-[#F9FCFA] focus-within:border-[#0E9B63] focus-within:ring-2 focus-within:ring-[#0E9B63]/20">
                                <svg class="w-5 h-5 text-[#0E9B63] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/>
                                    <line x1="8" y1="2" x2="8" y2="6"/>
                                    <line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                <input type="date" name="date" class="w-full bg-transparent text-sm text-slate-700 focus:outline-none">
                            </div>

                            <!-- Jam Main -->
                            <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl border border-[#DCEBE3] bg-[#F9FCFA] focus-within:border-[#0E9B63] focus-within:ring-2 focus-within:ring-[#0E9B63]/20">
                                <svg class="w-5 h-5 text-[#0E9B63] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/>
                                    <polyline points="12 6 12 12 16 14"/>
                                </svg>
                                <select name="time" class="w-full bg-transparent text-sm text-slate-700 focus:outline-none">
                                    <option value="">Jam Main</option>
                                    <option value="08:00">08:00 - 09:00</option>
                                    <option value="16:00">16:00 - 17:00</option>
                                    <option value="19:00">19:00 - 20:00</option>
                                    <option value="21:00">21:00 - 22:00</option>
                                </select>
                            </div>

                            <!-- Tombol Cari Jadwal -->
                            <button type="submit" class="w-full py-2.5 px-5 rounded-xl bg-[#0E9B63] hover:bg-[#0A7D50] text-white text-sm font-semibold shadow-sm transition">
                                Cari Jadwal
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Kanan: Foto Lapangan Indoor -->
                <div class="lg:col-span-6">
                    <div class="rounded-3xl overflow-hidden border border-[#DCEBE3] shadow-lg bg-white">
                        <img
                            src="https://images.unsplash.com/photo-1575361204480-aadea25e6e68?auto=format&fit=crop&w=1200&q=80"
                            alt="Lapangan Futsal Indoor Rumput Sintetis"
                            class="w-full h-[360px] sm:h-[460px] object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PILIHAN LAPANGAN -->
    <section id="lapangan" class="py-16 lg:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-3xl font-bold text-slate-900 tracking-tight">Pilihan Lapangan Terbaik Kami</h2>
                <p class="mt-2 text-sm sm:text-base text-slate-500">Pilih jenis lapangan sesuai dengan gaya bermain tim Anda</p>
            </div>

            <div id="harga" class="grid grid-cols-1 md:grid-cols-3 gap-7">
                <!-- Lapangan A -->
                <div class="rounded-2xl border border-[#DCEBE3] bg-white shadow-sm overflow-hidden flex flex-col">
                    <img
                        src="https://images.unsplash.com/photo-1575361204480-aadea25e6e68?auto=format&fit=crop&w=900&q=80"
                        alt="Lapangan A Sintetis Indoor"
                        class="w-full h-48 object-cover"
                    >
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-5">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Lapangan A - Sintetis (Indoor)</h3>
                            <p class="mt-1.5 text-sm text-slate-500">Rumput Sintetis Premium, Lampu LED, Ruang Ganti</p>
                            <p class="mt-4 text-xl font-extrabold text-[#0E9B63]">
                                Rp 150.000 <span class="text-sm font-normal text-slate-500">/ Jam</span>
                            </p>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <a href="{{ Route::has('login') ? route('login') : '#jadwal' }}" wire:navigate class="flex-1 text-center py-2.5 px-4 rounded-xl bg-[#0E9B63] hover:bg-[#0A7D50] text-white text-sm font-semibold transition">
                                Pesan Lapangan
                            </a>
                            <span class="px-3 py-2 rounded-xl bg-amber-100 text-amber-800 text-xs font-semibold shrink-0">
                                Populer
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Lapangan B -->
                <div class="rounded-2xl border border-[#DCEBE3] bg-white shadow-sm overflow-hidden flex flex-col">
                    <img
                        src="https://images.unsplash.com/photo-1529900748604-07564a03e7a6?auto=format&fit=crop&w=900&q=80"
                        alt="Lapangan B Vinyl Interlock"
                        class="w-full h-48 object-cover"
                    >
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-5">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Lapangan B - Vinyl (Interlock)</h3>
                            <p class="mt-1.5 text-sm text-slate-500">Standar Turnamen, Ventilasi Bagus, Tribun</p>
                            <p class="mt-4 text-xl font-extrabold text-[#0E9B63]">
                                Rp 160.000 <span class="text-sm font-normal text-slate-500">/ Jam</span>
                            </p>
                        </div>
                        <a href="{{ Route::has('login') ? route('login') : '#jadwal' }}" wire:navigate class="w-full text-center py-2.5 px-4 rounded-xl bg-[#0E9B63] hover:bg-[#0A7D50] text-white text-sm font-semibold transition">
                            Pesan Lapangan
                        </a>
                    </div>
                </div>

                <!-- Lapangan C -->
                <div class="rounded-2xl border border-[#DCEBE3] bg-white shadow-sm overflow-hidden flex flex-col">
                    <img
                        src="https://images.unsplash.com/photo-1518604666860-9ed391f76460?auto=format&fit=crop&w=900&q=80"
                        alt="Lapangan C Outdoor Sintetis"
                        class="w-full h-48 object-cover"
                    >
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-5">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Lapangan C - Outdoor (Sintetis)</h3>
                            <p class="mt-1.5 text-sm text-slate-500">Udara Terbuka, Lampu Sorot Malam, Kantin</p>
                            <p class="mt-4 text-xl font-extrabold text-[#0E9B63]">
                                Rp 120.000 <span class="text-sm font-normal text-slate-500">/ Jam</span>
                            </p>
                        </div>
                        <a href="{{ Route::has('login') ? route('login') : '#jadwal' }}" wire:navigate class="w-full text-center py-2.5 px-4 rounded-xl bg-[#0E9B63] hover:bg-[#0A7D50] text-white text-sm font-semibold transition">
                            Pesan Lapangan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- KENAPA PILIH KAMI -->
    <section id="tentang" class="py-16 bg-[#F4F8F6] border-t border-[#DCEBE3]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-slate-900 text-center tracking-tight mb-10">Kenapa Pilih Kami?</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Fitur 1 -->
                <div class="bg-white rounded-2xl p-6 border border-[#DCEBE3] shadow-sm">
                    <div class="w-11 h-11 rounded-xl bg-[#EAF4EF] flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#0E9B63]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                            <path d="M9 16l2 2 4-4"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Booking Instan &amp; Real-time</h3>
                    <p class="mt-1.5 text-sm text-slate-500">Cek jadwal kosong langsung tanpa nunggu konfirmasi manual.</p>
                </div>

                <!-- Fitur 2 -->
                <div class="bg-white rounded-2xl p-6 border border-[#DCEBE3] shadow-sm">
                    <div class="w-11 h-11 rounded-xl bg-[#EAF4EF] flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#0E9B63]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Fasilitas Lengkap</h3>
                    <p class="mt-1.5 text-sm text-slate-500">Kamar bilas, ruang ganti, rompi, bola, parkir luas, dan kantin.</p>
                </div>

                <!-- Fitur 3 -->
                <div class="bg-white rounded-2xl p-6 border border-[#DCEBE3] shadow-sm">
                    <div class="w-11 h-11 rounded-xl bg-[#EAF4EF] flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-[#0E9B63]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="2" y="5" width="20" height="14" rx="2"/>
                            <line x1="2" y1="10" x2="22" y2="10"/>
                            <line x1="6" y1="15" x2="10" y2="15"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">Pembayaran Aman &amp; Mudah</h3>
                    <p class="mt-1.5 text-sm text-slate-500">Beragam metode pembayaran instan, transfer, dan QRIS.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER EMERALD JADE -->
    <footer class="bg-[#0E9B63] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="space-y-3">
                <div class="flex items-center gap-2.5">
                    <svg class="w-7 h-7 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 6l4 2.5v4.5L12 16l-4-3V8.5L12 6z"/>
                        <path d="M12 2v4M20.5 7l-4.5 1.5M20.5 17l-4.5-4M12 22v-6M3.5 17l4.5-4M3.5 7l4.5 1.5"/>
                    </svg>
                    <span class="text-lg font-bold">FutsalArena</span>
                </div>
                <p class="text-sm text-white/85 leading-relaxed">
                    FutsalArena, lapangan terbaik, cek jadwal real-time, dan booking langsung dalam hitungan menit untuk tim Anda.
                </p>
                <div class="flex items-center gap-3 pt-1">
                    <a href="#" aria-label="Facebook" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 22v-8.2h2.7l.4-3.2h-3.1V8.6c0-.9.3-1.6 1.6-1.6h1.7V4.1c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.3H7.5v3.2h2.8V22h3.2z"/></svg>
                    </a>
                    <a href="#" aria-label="Instagram" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                </div>
            </div>

            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white/95 mb-3">Layanan</h4>
                <ul class="space-y-2 text-sm text-white/80">
                    <li><a href="#beranda" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="#lapangan" class="hover:text-white transition">Daftar Lapangan</a></li>
                    <li><a href="#jadwal" class="hover:text-white transition">Jadwal Main</a></li>
                    <li><a href="#harga" class="hover:text-white transition">Tarif &amp; Promo</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white/95 mb-3">Informasi</h4>
                <ul class="space-y-2 text-sm text-white/80">
                    <li><a href="#tentang" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="#tentang" class="hover:text-white transition">Aturan Lapangan</a></li>
                    <li><a href="#tentang" class="hover:text-white transition">Kebijakan Refund</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-sm font-bold uppercase tracking-wider text-white/95 mb-3">Hubungi Kami</h4>
                <ul class="space-y-2 text-sm text-white/80">
                    <li>+62 834 556 7888</li>
                    <li>support@futsalarena.test</li>
                    <li>Jl. Arena Futsal No. 12</li>
                </ul>
            </div>
        </div>

        <div class="border-t border-white/15 py-5 text-center text-xs text-white/80">
            &copy; {{ date('Y') }} FutsalArena. Hak Cipta Dilindungi.
        </div>
    </footer>
</body>
</html>
