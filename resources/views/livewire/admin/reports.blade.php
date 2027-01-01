<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Laporan</h1>
            <p class="mt-1 text-sm text-slate-500">
                Ringkasan pendapatan dan aktivitas booking lapangan.
            </p>
        </div>

        <button
            type="button"
            wire:click="export"
            wire:loading.attr="disabled"
            wire:target="export"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0E9B63] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0B8052] disabled:cursor-not-allowed disabled:opacity-60"
        >
            <svg wire:loading.remove wire:target="export"
                xmlns="http://www.w3.org/2000/svg"
                class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 3v12m0 0l4-4m-4 4l-4-4M4 17v3h16v-3" />
            </svg>

            <svg wire:loading wire:target="export"
                class="h-5 w-5 animate-spin"
                xmlns="http://www.w3.org/2000/svg"
                fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10"
                    stroke="currentColor" stroke-width="4" />
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
            </svg>

            <span wire:loading.remove wire:target="export">Unduh Laporan CSV</span>
            <span wire:loading wire:target="export">Menyiapkan CSV...</span>
        </button>
    </div>

    {{-- Filter Periode --}}
    <div class="rounded-2xl border border-[#DCEBE3] bg-white p-5 shadow-sm">
        <div class="mb-4">
            <h2 class="font-semibold text-slate-800">Periode Laporan</h2>
            <p class="mt-1 text-sm text-slate-500">
                Pilih rentang tanggal untuk melihat laporan.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-end gap-4">
            <div class="flex-1 space-y-2">
                <label class="text-sm font-medium text-slate-700">
                    Tanggal Mulai
                </label>
                <input
                    type="date"
                    wire:model.live="from"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#0E9B63] focus:ring-2 focus:ring-[#0E9B63]/10"
                >
            </div>

            <div class="hidden sm:block pb-3 text-sm text-slate-400">
                sampai
            </div>

            <div class="flex-1 space-y-2">
                <label class="text-sm font-medium text-slate-700">
                    Tanggal Akhir
                </label>
                <input
                    type="date"
                    wire:model.live="to"
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#0E9B63] focus:ring-2 focus:ring-[#0E9B63]/10"
                >
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3">
                <x-input-error :messages="$errors->all()" />
            </div>
        @endif
    </div>

    {{-- Ringkasan Pendapatan --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        <div class="lg:col-span-1 rounded-2xl bg-[#0E9B63] p-6 text-white shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-white/80">
                    Uang Diterima
                </p>

                <div class="rounded-xl bg-white/15 p-2">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8c-2.21 0-4 1.12-4 2.5S9.79 13 12 13s4 1.12 4 2.5S14.21 18 12 18m0-10V6m0 2v10m0 0v2" />
                    </svg>
                </div>
            </div>

            <p class="mt-5 text-2xl sm:text-3xl font-extrabold tracking-tight">
                Rp {{ number_format($income, 0, ',', '.') }}
            </p>

            <p class="mt-2 text-xs text-white/75">
                Total pembayaran berhasil pada periode terpilih.
            </p>
        </div>

        {{-- Metode Pembayaran --}}
        <div class="lg:col-span-2 rounded-2xl border border-[#DCEBE3] bg-white p-6 shadow-sm">
            <div class="mb-4">
                <h2 class="font-semibold text-slate-800">
                    Pendapatan Berdasarkan Metode
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Rincian uang diterima berdasarkan metode pembayaran.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @forelse ($methods as $method => $amount)
                    <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-100 bg-slate-50 p-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E8F7EF] text-[#0E9B63]">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 10h18M5 6h14a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z" />
                                </svg>
                            </div>

                            <span class="truncate text-sm font-medium text-slate-600">
                                {{ ucfirst(str_replace('_', ' ', $method)) }}
                            </span>
                        </div>

                        <span class="shrink-0 text-sm font-bold text-slate-800">
                            Rp {{ number_format($amount, 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <div class="sm:col-span-2 rounded-xl bg-slate-50 p-5 text-center text-sm text-slate-500">
                        Belum ada pembayaran pada periode ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Tabel Ringkasan Booking --}}
    <div class="overflow-hidden rounded-2xl border border-[#DCEBE3] bg-white shadow-sm">
        <div class="border-b border-slate-100 p-5">
            <h2 class="font-semibold text-slate-800">
                Performa Booking Lapangan
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Ringkasan jumlah booking, durasi pemakaian, dan nilai booking setiap lapangan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Lapangan</th>
                        <th class="px-6 py-4 text-center font-semibold">Booking</th>
                        <th class="px-6 py-4 text-center font-semibold">Durasi</th>
                        <th class="px-6 py-4 text-right font-semibold">Nilai Booking</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($fields as $name => $row)
                        <tr class="transition hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#E8F7EF] text-[#0E9B63]">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="4" width="18" height="16" rx="2" />
                                            <path stroke-linecap="round" d="M12 4v16M3 12h18" />
                                        </svg>
                                    </div>

                                    <span class="font-semibold text-slate-800">
                                        {{ $name }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-center font-medium text-slate-700">
                                {{ $row['count'] }}
                            </td>

                            <td class="px-6 py-4 text-center text-slate-600">
                                {{ $row['hours'] }} jam
                            </td>

                            <td class="px-6 py-4 text-right font-semibold text-slate-800">
                                Rp {{ number_format($row['value'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="mb-3 rounded-full bg-slate-100 p-4 text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z" />
                                        </svg>
                                    </div>

                                    <p class="font-medium text-slate-700">
                                        Tidak ada booking
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Tidak ditemukan data booking pada periode ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>