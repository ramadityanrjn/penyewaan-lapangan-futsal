<div class="space-y-6" wire:poll.30s>

    {{-- Header Dashboard --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Dashboard
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Ringkasan aktivitas dan performa penyewaan lapangan futsal.
            </p>
        </div>

        <div class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2 text-sm text-gray-600 shadow-sm">
            <svg class="h-4 w-4 text-[#0E9B63]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z" />
            </svg>
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- Statistik --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Jadwal Hari Ini --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z" />
                    </svg>
                </div>
                <span class="rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600">
                    Hari ini
                </span>
            </div>

            <p class="mt-4 text-sm text-gray-500">Jadwal main hari ini</p>
            <p class="mt-1 text-3xl font-extrabold text-gray-900">
                {{ $schedule->count() }}
            </p>
            <p class="mt-1 text-xs text-gray-400">Booking terjadwal</p>
        </div>

        {{-- Pendapatan --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-[#0E9B63]">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 8c-2.2 0-4 .9-4 2s1.8 2 4 2 4 .9 4 2-1.8 2-4 2m0-10V6m0 12v-2m9-4a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="rounded-lg bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                    Hari ini
                </span>
            </div>

            <p class="mt-4 text-sm text-gray-500">Pendapatan hari ini</p>
            <p class="mt-1 text-2xl font-extrabold text-gray-900">
                Rp {{ number_format($online + $cashier, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-gray-400">
                Online: Rp {{ number_format($online, 0, ',', '.') }}
            </p>
            <p class="text-xs text-gray-400">
                Kasir: Rp {{ number_format($cashier, 0, ',', '.') }}
            </p>
        </div>

        {{-- Belum Lunas --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 8v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z" />
                </svg>
            </div>

            <p class="mt-4 text-sm text-gray-500">Belum dilunasi</p>
            <p class="mt-1 text-2xl font-extrabold text-gray-900">
                Rp {{ number_format($unpaid, 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-gray-400">
                Sisa pembayaran pelanggan
            </p>
        </div>

        {{-- Keterisian --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8v-6" />
                </svg>
            </div>

            <p class="mt-4 text-sm text-gray-500">Keterisian hari ini</p>
            <p class="mt-1 text-3xl font-extrabold text-gray-900">
                {{ $occupancy }}%
            </p>

            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-100">
                <div class="h-full rounded-full bg-purple-500 transition-all"
                    style="width: {{ min(100, max(0, $occupancy)) }}%">
                </div>
            </div>
            <p class="mt-2 text-xs text-gray-400">Dari jam yang tersedia</p>
        </div>

    </div>

    {{-- Informasi Perlu Perhatian --}}
    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
        <div class="flex items-start gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 8v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.7 3h16.96a2 2 0 001.7-3L13.7 3.86a2 2 0 00-3.4 0z" />
                </svg>
            </div>

            <div class="flex-1">
                <h2 class="font-bold text-amber-900">
                    Perlu Perhatian
                </h2>
                <p class="mt-1 text-sm leading-relaxed text-amber-800">
                    Terdapat
                    <span class="font-bold">{{ $waiting }} booking</span>
                    yang menunggu pembayaran dan
                    <span class="font-bold">{{ $toSettle }} booking</span>
                    yang sudah bermain tetapi belum lunas.
                </p>
            </div>
        </div>
    </div>

    {{-- Jadwal Hari Ini --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-gray-900">
                    Jadwal Hari Ini
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Daftar pemesanan lapangan pada hari ini.
                </p>
            </div>

            <span class="w-fit rounded-lg bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                {{ $schedule->count() }} Booking
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Jam</th>
                        <th class="px-5 py-4 font-semibold">Nama Pelanggan</th>
                        <th class="px-5 py-4 font-semibold">Lapangan</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($schedule as $booking)
                        <tr wire:key="today-{{ $booking->id }}" class="transition hover:bg-gray-50">
                            <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-700">
                                {{ substr($booking->start_time, 0, 5) }}
                                –
                                {{ substr($booking->end_time, 0, 5) }}
                            </td>

                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $booking->user?->name ?? $booking->guest_name }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $booking->field->fields_name }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                    {{ match ($booking->status) {
                                        'confirmed' => 'bg-green-100 text-green-700',
                                        'pending_payment' => 'bg-amber-100 text-amber-700',
                                        'completed' => 'bg-blue-100 text-blue-700',
                                        'cancelled', 'expired' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-600',
                                    } }}">
                                    {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.bookings', ['q' => $booking->code]) }}"
                                    class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-xs font-semibold text-[#0E9B63] transition hover:bg-green-50">
                                    Kelola
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-400">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M8 3v3m8-3v3M4 9h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z" />
                                    </svg>
                                </div>
                                <p class="mt-3 font-semibold text-gray-700">
                                    Belum Ada Jadwal
                                </p>
                                <p class="mt-1 text-sm text-gray-400">
                                    Belum ada pemesanan lapangan untuk hari ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Grafik dan Lapangan Terlaris --}}
    <div class="grid gap-5 lg:grid-cols-2">

        {{-- Grafik Pendapatan --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="mb-5">
                <h2 class="font-bold text-gray-900">
                    Pendapatan 7 Hari
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Ringkasan pendapatan selama satu minggu terakhir.
                </p>
            </div>

            <div class="flex h-44 items-end gap-3">
                @foreach ($chart as $day)
                    <div wire:key="chart-{{ $loop->index }}"
                        class="group flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2">

                        <div class="flex h-full w-full items-end justify-center">
                            <div
                                class="relative w-full max-w-10 rounded-t-lg bg-[#0E9B63] transition hover:bg-green-700"
                                style="height: {{ $max > 0 ? max(3, ($day['total'] / $max) * 100) : 3 }}%"
                                title="Rp {{ number_format($day['total'], 0, ',', '.') }}">
                            </div>
                        </div>

                        <span class="text-xs font-medium text-gray-500">
                            {{ $day['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Lapangan Terlaris --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
            <div class="mb-5">
                <h2 class="font-bold text-gray-900">
                    Lapangan Terlaris
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Berdasarkan total jam pemesanan bulan ini.
                </p>
            </div>

            @php
                $popularMax = max(1, $popular->max());
            @endphp

            <div class="space-y-5">
                @forelse ($popular as $name => $hours)
                    <div wire:key="popular-{{ $loop->index }}">
                        <div class="mb-2 flex items-center justify-between gap-3">
                            <span class="text-sm font-semibold text-gray-700">
                                {{ $name }}
                            </span>
                            <span class="text-sm font-bold text-gray-900">
                                {{ $hours }} jam
                            </span>
                        </div>

                        <div class="h-2.5 overflow-hidden rounded-full bg-gray-100">
                            <div class="h-full rounded-full bg-[#0E9B63] transition-all"
                                style="width: {{ ($hours / $popularMax) * 100 }}%">
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-10 text-center">
                        <p class="text-sm text-gray-500">
                            Belum ada data pemesanan bulan ini.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
