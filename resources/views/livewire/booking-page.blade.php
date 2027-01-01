<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div>
        <p class="text-sm font-medium text-[#0E9B63]">
            Pemesanan Lapangan
        </p>
        <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-900">
            Booking {{ $field->fields_name }}
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Pilih tanggal dan jam bermain sesuai kebutuhanmu.
        </p>
    </div>

    {{-- Informasi Lapangan --}}
    <div class="flex flex-col gap-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-50 text-[#0E9B63]">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                        d="M3 7h18M5 7v12h14V7M9 7V4h6v3M9 12h6" />
                </svg>
            </div>

            <div>
                <p class="text-xs text-gray-400">Lapangan yang dipilih</p>
                <h2 class="font-bold text-gray-900">
                    {{ $field->fields_name }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Tarif per jam
                </p>
            </div>
        </div>

        <div class="sm:text-right">
            <p class="text-xs text-gray-400">Harga sewa</p>
            <p class="text-xl font-bold text-[#0E9B63]">
                Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}
                <span class="text-xs font-medium text-gray-400">/ jam</span>
            </p>
        </div>
    </div>

    {{-- Form Booking --}}
    <form wire:submit="book" class="space-y-5">

        {{-- Pilih Jadwal --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 p-5">
                <h2 class="font-bold text-gray-900">
                    1. Pilih Jadwal Bermain
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Tentukan lapangan dan tanggal yang tersedia.
                </p>
            </div>

            <div class="grid gap-4 p-5 sm:grid-cols-2">

                {{-- Tanggal --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Tanggal Bermain
                    </label>
                    <input
                        type="date"
                        wire:model.live="date"
                        min="{{ today()->toDateString() }}"
                        max="{{ today()->addDays(30)->toDateString() }}"
                        class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm focus:border-[#0E9B63] focus:ring-[#0E9B63]"
                    >
                </div>

                {{-- Lapangan --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-gray-700">
                        Pilih Lapangan
                    </label>
                    <select
                        wire:model.live="fieldId"
                        class="w-full rounded-xl border-gray-300 px-4 py-3 text-sm focus:border-[#0E9B63] focus:ring-[#0E9B63]"
                    >
                        @foreach ($fields as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->fields_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Pilihan Jam --}}
            <div class="border-t border-gray-100 p-5">
                <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-semibold text-gray-900">
                            Pilih Jam Bermain
                        </h3>
                        <p class="mt-1 text-xs text-gray-500">
                            Kamu bisa memilih lebih dari satu jam.
                        </p>
                    </div>

                    {{-- Legenda --}}
                    <div class="flex flex-wrap gap-3 text-xs text-gray-500">
                        <div class="flex items-center gap-1.5">
                            <span class="h-3 w-3 rounded border border-green-500 bg-green-50"></span>
                            Tersedia
                        </div>
                        <div class="flex items-center gap-1.5">
                            <span class="h-3 w-3 rounded bg-gray-200"></span>
                            Tidak tersedia
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">

                    @foreach ($schedule as $hour => $status)
                        <label
                            wire:key="{{ $date }}-{{ $hour }}"
                            class="relative flex items-center gap-3 rounded-xl border p-3 transition
                            {{ $status !== 'available'
                                ? 'cursor-not-allowed border-gray-200 bg-gray-100 opacity-50'
                                : 'cursor-pointer border-gray-200 bg-white hover:border-[#0E9B63] hover:bg-green-50' }}">

                            <input
                                type="checkbox"
                                wire:model.live="hours"
                                value="{{ $hour }}"
                                @disabled($status !== 'available')
                                class="rounded border-gray-300 text-[#0E9B63] focus:ring-[#0E9B63] disabled:cursor-not-allowed"
                            >

                            <span class="text-sm font-medium text-gray-700">
                                {{ sprintf('%02d.00 - %02d.00', $hour, $hour + 1) }}
                            </span>
                        </label>
                    @endforeach

                </div>

                @if (count($hours) > 0)
                    <div class="mt-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">
                        <span class="font-semibold">
                            {{ count($hours) }} jam dipilih
                        </span>
                        untuk jadwal bermainmu.
                    </div>
                @endif
            </div>
        </div>

        {{-- Pilihan Pembayaran --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 p-5">
                <h2 class="font-bold text-gray-900">
                    2. Pilih Metode Pembayaran
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Tentukan cara pembayaran untuk booking kamu.
                </p>
            </div>

            <div class="grid gap-3 p-5 sm:grid-cols-2">

                {{-- DP --}}
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition
                    {{ $paymentOption === 'dp'
                        ? 'border-[#0E9B63] bg-green-50 ring-1 ring-[#0E9B63]'
                        : 'border-gray-200 hover:border-gray-300' }}">

                    <input
                        type="radio"
                        name="paymentOption"
                        wire:model.live="paymentOption"
                        value="dp"
                        class="mt-1 border-gray-300 text-[#0E9B63] focus:ring-[#0E9B63]"
                    >

                    <div class="flex-1">
                        <p class="font-bold text-gray-900">
                            DP 50%
                        </p>
                        <p class="mt-1 text-xs leading-relaxed text-gray-500">
                            Bayar 50% terlebih dahulu. Sisa pembayaran dilunasi di kasir.
                        </p>
                    </div>

                    <span class="rounded-lg bg-green-100 px-2 py-1 text-xs font-semibold text-green-700">
                        50%
                    </span>
                </label>

                {{-- Lunas --}}
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition
                    {{ $paymentOption === 'full'
                        ? 'border-[#0E9B63] bg-green-50 ring-1 ring-[#0E9B63]'
                        : 'border-gray-200 hover:border-gray-300' }}">

                    <input
                        type="radio"
                        name="paymentOption"
                        wire:model.live="paymentOption"
                        value="full"
                        class="mt-1 border-gray-300 text-[#0E9B63] focus:ring-[#0E9B63]"
                    >

                    <div class="flex-1">
                        <p class="font-bold text-gray-900">
                            Bayar Lunas
                        </p>
                        <p class="mt-1 text-xs leading-relaxed text-gray-500">
                            Bayar seluruh biaya booking di awal.
                        </p>
                    </div>

                    <span class="rounded-lg bg-blue-100 px-2 py-1 text-xs font-semibold text-blue-700">
                        100%
                    </span>
                </label>
            </div>
        </div>

        {{-- Ringkasan Pembayaran --}}
        @php
            $total = count($hours) * $field->price_per_hour;
            $bayarSekarang = intdiv(
                $total,
                $paymentOption === 'dp' ? 2 : 1
            );
            $sisa = $total - $bayarSekarang;
        @endphp

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-100 p-5">
                <h2 class="font-bold text-gray-900">
                    3. Ringkasan Booking
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Periksa kembali rincian biaya sebelum melakukan booking.
                </p>
            </div>

            <div class="space-y-3 p-5">
                <div class="flex justify-between gap-3 text-sm">
                    <span class="text-gray-500">Jumlah Jam</span>
                    <span class="font-semibold text-gray-900">
                        {{ count($hours) }} jam
                    </span>
                </div>

                <div class="flex justify-between gap-3 text-sm">
                    <span class="text-gray-500">Harga per Jam</span>
                    <span class="font-semibold text-gray-900">
                        Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between gap-3 text-sm">
                    <span class="text-gray-500">Metode Pembayaran</span>
                    <span class="font-semibold text-gray-900">
                        {{ $paymentOption === 'dp' ? 'DP 50%' : 'Lunas' }}
                    </span>
                </div>

                <div class="border-t border-dashed border-gray-200 pt-3">
                    <div class="flex justify-between gap-3">
                        <span class="font-semibold text-gray-700">
                            Total Booking
                        </span>
                        <span class="text-lg font-bold text-gray-900">
                            Rp {{ number_format($total, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="mt-3 flex justify-between gap-3 text-sm">
                        <span class="text-gray-500">
                            Bayar Sekarang
                        </span>
                        <span class="font-bold text-[#0E9B63]">
                            Rp {{ number_format($bayarSekarang, 0, ',', '.') }}
                        </span>
                    </div>

                    @if ($paymentOption === 'dp')
                        <div class="mt-2 flex justify-between gap-3 text-sm">
                            <span class="text-gray-500">
                                Sisa di Kasir
                            </span>
                            <span class="font-semibold text-orange-600">
                                Rp {{ number_format($sisa, 0, ',', '.') }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tombol Submit --}}
            <div class="border-t border-gray-100 bg-gray-50/70 p-5">
                <x-input-error :messages="$errors->all()" />

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    wire:target="book"
                    class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-[#0E9B63] px-5 py-3 font-semibold text-white shadow-sm transition hover:bg-[#0b8052] disabled:cursor-not-allowed disabled:opacity-60">

                    <span wire:loading.remove wire:target="book">
                        Buat Booking Sekarang
                    </span>

                    <span wire:loading wire:target="book">
                        Memproses Booking...
                    </span>
                </button>

                <p class="mt-3 text-center text-xs text-gray-400">
                    Pastikan tanggal, jam, dan pembayaran sudah sesuai.
                </p>
            </div>
        </div>

    </form>
</div>