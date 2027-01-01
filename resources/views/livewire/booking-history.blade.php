<div class="space-y-6" wire:poll.15s>

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">
            Riwayat Booking
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Pantau status dan detail pemesanan lapangan futsal kamu.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-green-100">
                ✓
            </span>
            {{ session('success') }}
        </div>
    @endif

    <x-input-error :messages="$errors->get('payment')" />

    {{-- Daftar Booking --}}
    <div class="space-y-4">
        @forelse ($bookings as $booking)
            @php
                $label = $booking->paymentLabel();
                $sisa = max(0, $booking->total_price - (int) $booking->paid_total);
            @endphp

            <div wire:key="booking-{{ $booking->id }}"
                class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm transition hover:shadow-md">

                {{-- Header Card --}}
                <div class="flex flex-col gap-3 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-gray-400">
                            Kode Booking
                        </p>
                        <h2 class="mt-1 text-base font-bold text-gray-900">
                            {{ $booking->code }}
                        </h2>
                    </div>

                    <span class="inline-flex w-fit items-center rounded-full px-3 py-1.5 text-xs font-semibold
                        {{ match ($label) {
                            'Lunas' => 'bg-green-100 text-green-700',
                            'Menunggu Pelunasan', 'Menunggu Pembayaran' => 'bg-amber-100 text-amber-700',
                            default => 'bg-gray-100 text-gray-600',
                        } }}">
                        {{ $label }}
                    </span>
                </div>

                {{-- Informasi Booking --}}
                <div class="grid gap-5 p-5 sm:grid-cols-2 lg:grid-cols-3">

                    {{-- Lapangan --}}
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 7h18M5 7v12h14V7M9 7V4h6v3M9 12h6" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Lapangan</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $booking->field->fields_name }}
                            </p>
                        </div>
                    </div>

                    {{-- Tanggal --}}
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Tanggal Bermain</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ $booking->play_date->format('d F Y') }}
                            </p>
                        </div>
                    </div>

                    {{-- Waktu --}}
                    <div class="flex items-start gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs text-gray-400">Waktu Bermain</p>
                            <p class="mt-1 font-semibold text-gray-800">
                                {{ substr($booking->start_time, 0, 5) }}
                                – {{ substr($booking->end_time, 0, 5) }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Rincian Pembayaran --}}
                <div class="border-t border-gray-100 bg-gray-50/70 p-5">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                        <div class="flex-1 space-y-3">
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                Rincian Pembayaran
                            </p>

                            <div class="flex flex-wrap gap-x-8 gap-y-3">

                                {{-- Total Booking --}}
                                <div>
                                    <p class="text-xs text-gray-400">Total Booking</p>
                                    <p class="mt-1 font-bold text-gray-900">
                                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                    </p>
                                </div>

                                {{-- Total Dibayar --}}
                                <div>
                                    <p class="text-xs text-gray-400">Sudah Dibayar</p>
                                    <p class="mt-1 font-semibold text-green-600">
                                        Rp {{ number_format($booking->paid_total, 0, ',', '.') }}
                                    </p>
                                </div>

                                {{-- Sisa Pembayaran --}}
                                @if ($sisa > 0)
                                    <div>
                                        <p class="text-xs text-gray-400">Sisa Pembayaran</p>
                                        <p class="mt-1 font-semibold text-orange-600">
                                            Rp {{ number_format($sisa, 0, ',', '.') }}
                                        </p>
                                    </div>
                                @endif
                            </div>

                            {{-- Informasi Pelunasan di Kasir --}}
                            @if ($label === 'Menunggu Pelunasan')
                                <div class="flex items-start gap-2 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-700">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z" />
                                    </svg>
                                    <span>
                                        Sisa pembayaran dilunasi langsung di kasir.
                                    </span>
                                </div>
                            @endif
                        </div>

                        {{-- Aksi Pembayaran --}}
                        @if ($booking->status === 'pending_payment')
                            <div class="flex flex-col gap-2 sm:items-end">
                                <p class="text-xs text-red-600">
                                    Bayar sebelum
                                    {{ $booking->expires_at->format('d/m/Y H:i') }}
                                </p>

                                <button
                                    type="button"
                                    wire:click="pay({{ $booking->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="pay({{ $booking->id }})"
                                    class="inline-flex items-center justify-center rounded-xl bg-[#0E9B63] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0b8052] disabled:cursor-not-allowed disabled:opacity-60">

                                    <span wire:loading.remove wire:target="pay({{ $booking->id }})">
                                        Bayar Sekarang
                                    </span>

                                    <span wire:loading wire:target="pay({{ $booking->id }})">
                                        Memproses...
                                    </span>
                                </button>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

        @empty
            {{-- Tampilan Kosong --}}
            <div class="rounded-2xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                    <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                            d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z" />
                    </svg>
                </div>

                <h3 class="mt-4 text-lg font-bold text-gray-800">
                    Belum Ada Booking
                </h3>
                <p class="mx-auto mt-1 max-w-sm text-sm text-gray-500">
                    Kamu belum memiliki riwayat pemesanan lapangan.
                    Yuk, pilih jadwal dan mulai booking lapangan futsal!
                </p>
            </div>
        @endforelse
    </div>
</div>