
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

    {{-- Notification --}}
    @if (session('success'))
        <div class="flex items-center gap-3 p-4 rounded-xl border border-green-200 bg-green-50 text-green-700">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <p class="text-sm font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <x-input-error :messages="$errors->get('payment')" />
    <x-input-error :messages="$errors->get('cancel')" />

    {{-- Booking List --}}
    <div class="space-y-4">

        @forelse ($bookings as $booking)

            @php
                $label = $booking->paymentLabel();
                $sisa = max(0, $booking->total_price - (int) $booking->paid_total);
                $refund = $booking->refund;

                $statusStyle = match ($label) {
                    'Lunas' => 'bg-green-100 text-green-700',
                    'Menunggu Pembayaran' => 'bg-amber-100 text-amber-700',
                    'Menunggu Pelunasan' => 'bg-blue-100 text-blue-700',
                    default => 'bg-gray-100 text-gray-600',
                };
            @endphp

            <div wire:key="booking-{{ $booking->id }}"
                 class="bg-white border border-gray-200 rounded-2xl shadow-sm
                        hover:shadow-md transition-shadow overflow-hidden">

                {{-- Card Header --}}
                <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 border-b border-gray-100">

                    <div>
                        <p class="text-xs text-gray-400 font-medium uppercase tracking-wider">
                            Kode Booking
                        </p>
                        <p class="mt-1 text-sm font-bold text-gray-900">
                            {{ $booking->code }}
                        </p>
                    </div>

                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusStyle }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                        {{ $label }}
                    </span>

                </div>

                {{-- Card Content --}}
                <div class="p-5 space-y-5">

                    {{-- Field Name --}}
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 shrink-0 rounded-xl bg-green-50 text-[#0E9B63] flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M3 7l9-4 9 4v10l-9 4-9-4V7zM3 7l9 4 9-4M12 11v10"/>
                            </svg>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Lapangan</p>
                            <h3 class="font-bold text-gray-900">
                                {{ $booking->field->name }}
                            </h3>
                        </div>
                    </div>

                    {{-- Schedule --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                        <div class="flex items-center gap-3 p-3.5 bg-gray-50 rounded-xl">
                            <div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center text-gray-500 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-gray-400">Tanggal Bermain</p>
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $booking->play_date->format('d M Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 p-3.5 bg-gray-50 rounded-xl">
                            <div class="w-9 h-9 rounded-lg bg-white flex items-center justify-center text-gray-500 shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-gray-400">Waktu Bermain</p>
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ substr($booking->start_time, 0, 5) }}
                                    - {{ substr($booking->end_time, 0, 5) }}
                                </p>
                            </div>
                        </div>

                    </div>

                    {{-- Payment --}}
                    <div class="rounded-xl border border-gray-100 p-4 space-y-3">

                        <div class="flex items-center justify-between gap-3">
                            <span class="text-sm text-gray-500">Total Pembayaran</span>
                            <span class="text-lg font-bold text-gray-900">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </span>
                        </div>

                        @if ($label === 'Menunggu Pelunasan')
                            <div class="border-t border-dashed border-gray-200 pt-3">
                                <div class="flex justify-between items-center gap-3">
                                    <span class="text-sm text-gray-500">Sisa Pembayaran</span>
                                    <span class="text-sm font-bold text-blue-600">
                                        Rp {{ number_format($sisa, 0, ',', '.') }}
                                    </span>
                                </div>
                                <p class="mt-2 text-xs text-gray-400">
                                    Pelunasan dilakukan melalui Midtrans atau tunai di lokasi.
                                </p>
                            </div>
                        @endif

                    </div>

                    {{-- Payment Deadline --}}
                    @if ($booking->status === 'pending_payment')
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-amber-50 border border-amber-200">
                            <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-sm font-semibold text-amber-800">
                                    Menunggu Pembayaran DP
                                </p>
                                <p class="mt-1 text-xs text-amber-700">
                                    Selesaikan pembayaran sebelum
                                    {{ $booking->expires_at->format('d/m/Y H:i') }}.
                                </p>
                            </div>
                        </div>
                    @endif

                    {{-- Refund --}}
                    @if ($refund)
                        <div class="rounded-xl border border-orange-200 bg-orange-50/50 p-4 space-y-3">

                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="text-sm font-bold text-gray-800">
                                    Informasi Refund
                                </h3>

                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $refund->status === 'processed'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-amber-100 text-amber-700' }}">
                                    {{ $refund->status === 'processed' ? 'Selesai' : 'Menunggu Proses' }}
                                </span>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500">Jumlah Pengembalian Dana</p>
                                <p class="mt-1 text-xl font-bold text-gray-900">
                                    Rp {{ number_format($refund->amount, 0, ',', '.') }}
                                </p>
                            </div>

                            @if ($refund->status === 'pending' && ! $refund->account_number)

                                <div class="border-t border-orange-200 pt-3 space-y-3">

                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">
                                            Informasi Rekening Bank
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500">
                                            Masukkan rekening tujuan untuk pengembalian dana.
                                        </p>
                                    </div>

                                    <form wire:submit="saveBank({{ $booking->id }})"
                                          class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                                        <div class="sm:col-span-2">
                                            <label class="block text-xs font-medium text-gray-600 mb-1.5">
                                                Nama Bank
                                            </label>
                                            <input wire:model="bank.{{ $booking->id }}.bank_name"
                                                   placeholder="Contoh: BCA, BRI, Mandiri"
                                                   class="w-full rounded-xl border-gray-300 text-sm
                                                          focus:border-[#0E9B63] focus:ring-[#0E9B63]">
                                            <x-input-error :messages="$errors->get('bank.' . $booking->id . '.bank_name')" />
                                        </div>

                                        <div>
                                            <label class="block text-xs font-medium text-gray-600 mb-1.5">
                                                Nomor Rekening
                                            </label>
                                            <input wire:model="bank.{{ $booking->id }}.account_number"
                                                   placeholder="Nomor rekening"
                                                   class="w-full rounded-xl border-gray-300 text-sm
                                                          focus:border-[#0E9B63] focus:ring-[#0E9B63]">
                                            <x-input-error :messages="$errors->get('bank.' . $booking->id . '.account_number')" />
                                        </div>

                                        <div>
                                            <label class="block text-xs font-medium text-gray-600 mb-1.5">
                                                Nama Pemilik Rekening
                                            </label>
                                            <input wire:model="bank.{{ $booking->id }}.account_holder"
                                                   placeholder="Nama sesuai rekening"
                                                   class="w-full rounded-xl border-gray-300 text-sm
                                                          focus:border-[#0E9B63] focus:ring-[#0E9B63]">
                                            <x-input-error :messages="$errors->get('bank.' . $booking->id . '.account_holder')" />
                                        </div>

                                        <div class="sm:col-span-2">
                                            <button type="submit"
                                                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl
                                                           bg-[#0E9B63] text-white text-sm font-semibold
                                                           hover:bg-[#0b8052] transition">
                                                Simpan Rekening
                                            </button>
                                        </div>

                                    </form>
                                </div>

                            @elseif ($refund->status === 'pending')

                                <div class="border-t border-orange-200 pt-3">
                                    <p class="text-xs text-gray-500">Rekening Tujuan</p>
                                    <p class="mt-1 text-sm font-semibold text-gray-800">
                                        {{ $refund->bank_name }}
                                    </p>
                                    <p class="text-sm text-gray-600">
                                        {{ $refund->account_number }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        a.n. {{ $refund->account_holder }}
                                    </p>
                                </div>

                            @endif
                        </div>
                    @endif

                    {{-- Action Buttons --}}
                    @if ($booking->status === 'pending_payment' || $booking->canBeCancelled())
                        <div class="flex flex-col sm:flex-row gap-3 pt-1">

                            @if ($booking->status === 'pending_payment')
                                <button type="button"
                                        wire:click="pay({{ $booking->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="pay"
                                        class="flex-1 inline-flex items-center justify-center gap-2
                                               px-5 py-3 rounded-xl bg-[#0E9B63] text-white
                                               text-sm font-semibold hover:bg-[#0b8052]
                                               transition disabled:opacity-50">

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 10h18M7 15h2m4 0h2m-9 5h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>

                                    <span wire:loading.remove wire:target="pay">Bayar Sekarang</span>
                                    <span wire:loading wire:target="pay">Memproses...</span>
                                </button>
                            @endif

                            @if ($booking->canBeCancelled())
                                <button type="button"
                                        wire:click="cancel({{ $booking->id }})"
                                        wire:confirm="Batalkan booking? Dana kembali Rp {{ number_format($booking->refundEstimate(), 0, ',', '.') }}"
                                        class="flex-1 sm:flex-none inline-flex items-center justify-center gap-2
                                               px-5 py-3 rounded-xl border border-red-200
                                               text-red-600 text-sm font-semibold
                                               hover:bg-red-50 transition">

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    Batalkan Booking
                                </button>
                            @endif

                        </div>
                    @endif

                </div>
            </div>

        @empty

            {{-- Empty State --}}
            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-8 sm:p-12 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-green-50 text-[#0E9B63]
                            flex items-center justify-center">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                              d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                    </svg>
                </div>

                <h3 class="mt-5 text-lg font-bold text-gray-900">
                    Belum Ada Booking
                </h3>

                <p class="mt-2 text-sm text-gray-500 max-w-sm mx-auto">
                    Kamu belum memiliki riwayat pemesanan lapangan.
                    Yuk, booking lapangan dan mulai bermain!
                </p>

                <a href="{{ route('sewafutsal') }}"
                   class="inline-flex items-center justify-center mt-6 px-5 py-3
                          rounded-xl bg-[#0E9B63] text-white text-sm font-semibold
                          hover:bg-[#0b8052] transition">
                    Booking Lapangan
                </a>

            </div>

        @endforelse

    </div>

</div>
