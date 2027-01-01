<div>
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
                {{-- <a href="{{route('schedule')}}" class="hover:text-[#0E9B63] transition">Jadwal</a> --}}
                <a href="#harga" class="hover:text-[#0E9B63] transition">Harga</a>
                <a href="#tentang" class="hover:text-[#0E9B63] transition">Tentang</a>
            </nav>

            <!-- Auth & CTA (Kanan) -->
            <div class="flex items-center gap-2.5 shrink-0 justify-self-end">
                @auth
                    <a href="{{ route('bookings.index') }}" class="px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:text-[#0E9B63]">Riwayat</a>
                    <a href="{{ route('profile') }}" class="px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:text-[#0E9B63]">Profil</a>
                    <button type="button" wire:click="logout" class="px-3 py-2 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50">Keluar</button>
                @else
                    <a href="{{ route('login') }}" class="px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:text-[#0E9B63]">Masuk</a>
                    <a href="{{ route('register') }}" class="px-3 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:text-[#0E9B63]">Daftar</a>
                @endauth

                {{-- <a href="{{ route('booking.create') }}" class="px-5 py-2.5 rounded-xl bg-[#0E9B63] text-white text-sm font-semibold hover:bg-[#0A7D50]">
                    Booking Sekarang
                </a> --}}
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
                    <form wire:submit="search" class="bg-white rounded-2xl p-4 sm:p-5 border border-[#DCEBE3] shadow-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="px-3.5 py-2.5 rounded-xl border border-[#DCEBE3] bg-[#F9FCFA]">
                                <select wire:model="fieldId" class="w-full border-0 p-0 bg-transparent text-sm focus:ring-0">
                                    <option value="">Semua Lapangan</option>
                                    @foreach ($fields as $field)
                                        <option value="{{ $field->id }}">{{ $field->fields_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="px-3.5 py-2.5 rounded-xl border border-[#DCEBE3] bg-[#F9FCFA]">
                                <input type="date" wire:model="date"
                                    min="{{ today()->toDateString() }}" max="{{ today()->addDays(30)->toDateString() }}"
                                    class="w-full border-0 p-0 bg-transparent text-sm focus:ring-0">
                            </div>
                            <div class="px-3.5 py-2.5 rounded-xl border border-[#DCEBE3] bg-[#F9FCFA]">
                                <select wire:model="hour" class="w-full border-0 p-0 bg-transparent text-sm focus:ring-0">
                                    <option value="">Jam Main</option>
                                    @foreach (range(8, 21) as $h)
                                        <option value="{{ $h }}">{{ sprintf('%02d.00 sampai %02d.00', $h, $h + 1) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="w-full py-2.5 px-5 rounded-xl bg-[#0E9B63] hover:bg-[#0A7D50] text-white text-sm font-semibold">
                                Cari Jadwal
                            </button>
                        </div>

                        @if ($errors->any())
                            <p class="mt-3 text-sm text-red-600">{{ $errors->first() }}</p>
                        @endif
                    </form>
                </div>

                <!-- Kanan: Foto Lapangan Indoor -->
                <div class="lg:col-span-6">
                    <div class="rounded-3xl overflow-hidden border border-[#DCEBE3] shadow-lg bg-white">
                        <img
                            src="https://www.techindojaring.com/wp-content/uploads/2026/11/techindo-jaring-hero-supplier-lantai-lapangan-interlock.webp"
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
                @foreach ($fields as $field)
                    <div class="bg-[#F4F8F6] rounded-2xl border border-[#DCEBE3] shadow-sm overflow-hidden">
                        <img 
                            src="{{ $field->photo ? asset('storage/' . $field->photo) : 'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?auto=format&fit=crop&w=900&q=80' }}"
                            alt="{{ $field->fields_name }}"
                            class="w-full h-48 object-cover">
                        <div class="p-5 space-y-3">
                            <h3 class="text-lg font-bold text-slate-900">{{ $field->fields_name }}</h3>
                            <p class="text-sm text-slate-600">{{ $field->description }}</p>
                            <p class="text-sm font-semibold text-[#0E9B63]">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }} / jam</p>
                            <a href="{{ route('booking.create', ['field' => $field->id]) }}" class="inline-block px-4 py-2 rounded-xl bg-[#0E9B63] text-white text-sm font-semibold hover:bg-[#0A7D50] transition">Booking Sekarang</a>
                        </div>
                    </div>
                @endforeach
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
</div>
