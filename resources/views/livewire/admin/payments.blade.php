<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">
            Riwayat Pembayaran
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Pantau seluruh transaksi pembayaran booking lapangan.
        </p>
    </div>

    {{-- Ringkasan Total Pembayaran --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-green-50 text-[#0E9B63]">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 8c-2.2 0-4 .9-4 2s1.8 2 4 2 4 .9 4 2-1.8 2-4 2m0-10V6m0 12v-2m9-4a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>

            <div>
                <p class="text-sm text-gray-500">
                    Total Pembayaran Berhasil
                </p>
                <p class="mt-1 text-2xl font-extrabold text-gray-900">
                    Rp {{ number_format($total, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="mb-4">
            <h2 class="font-bold text-gray-900">
                Filter Transaksi
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Cari transaksi berdasarkan tanggal, metode, atau status.
            </p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

            {{-- Filter Tanggal --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Tanggal Pembayaran
                </label>
                <input
                    type="date"
                    wire:model.live="date"
                    class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm focus:border-[#0E9B63] focus:ring-[#0E9B63]"
                >
            </div>

            {{-- Filter Metode --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Metode Pembayaran
                </label>
                <select
                    wire:model.live="method"
                    class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm focus:border-[#0E9B63] focus:ring-[#0E9B63]"
                >
                    <option value="">Semua metode</option>
                    <option value="cash">Tunai</option>
                    <option value="qris">QRIS</option>
                    <option value="transfer">Transfer</option>
                </select>
            </div>

            {{-- Filter Status --}}
            <div>
                <label class="mb-2 block text-sm font-semibold text-gray-700">
                    Status Pembayaran
                </label>
                <select
                    wire:model.live="status"
                    class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm focus:border-[#0E9B63] focus:ring-[#0E9B63]"
                >
                    <option value="">Semua status</option>
                    <option value="paid">Berhasil</option>
                    <option value="pending">Menunggu</option>
                    <option value="failed">Gagal</option>
                </select>
            </div>

        </div>
    </div>

    {{-- Tabel Pembayaran --}}
    <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

        {{-- Header Tabel --}}
        <div class="flex flex-col gap-2 border-b border-gray-100 p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-gray-900">
                    Daftar Transaksi
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Riwayat pembayaran pelanggan.
                </p>
            </div>

            <span class="w-fit rounded-lg bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                Riwayat Pembayaran
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] text-left text-sm">

                <thead class="border-b border-gray-100 bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Tanggal</th>
                        <th class="px-5 py-4 font-semibold">Kode Booking</th>
                        <th class="px-5 py-4 font-semibold">Nama Pelanggan</th>
                        <th class="px-5 py-4 font-semibold">Jenis</th>
                        <th class="px-5 py-4 font-semibold">Metode</th>
                        <th class="px-5 py-4 font-semibold">Jumlah</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($payments as $payment)
                        <tr wire:key="payment-{{ $payment->id }}"
                            class="transition hover:bg-gray-50">

                            {{-- Tanggal --}}
                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                {{ $payment->created_at->format('d/m/Y') }}
                                <p class="mt-1 text-xs text-gray-400">
                                    {{ $payment->created_at->format('H:i') }}
                                </p>
                            </td>

                            {{-- Booking --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-semibold text-gray-800">
                                    {{ $payment->booking->code }}
                                </span>
                            </td>

                            {{-- Nama --}}
                            <td class="px-5 py-4 font-medium text-gray-700">
                                {{ $payment->booking->user?->name ?? $payment->booking->guest_name }}
                            </td>

                            {{-- Jenis Pembayaran --}}
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                    {{ [
                                        'dp' => 'DP',
                                        'full' => 'Lunas',
                                        'settlement' => 'Pelunasan'
                                    ][$payment->type] ?? ucfirst($payment->type) }}
                                </span>
                            </td>

                            {{-- Metode --}}
                            <td class="px-5 py-4 text-gray-600">
                                @php
                                    $methodLabels = [
                                        'cash' => 'Tunai',
                                        'qris' => 'QRIS',
                                        'transfer' => 'Transfer',
                                    ];
                                @endphp

                                {{ $methodLabels[$payment->method] ?? ($payment->method ?: 'Belum dipilih') }}
                            </td>

                            {{-- Jumlah --}}
                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-gray-900">
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                    {{ match ($payment->status) {
                                        'paid' => 'bg-green-100 text-green-700',
                                        'pending' => 'bg-amber-100 text-amber-700',
                                        'failed' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-600',
                                    } }}">
                                    {{ match ($payment->status) {
                                        'paid' => 'Berhasil',
                                        'pending' => 'Menunggu',
                                        'failed' => 'Gagal',
                                        default => ucfirst($payment->status),
                                    } }}
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-400">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 8c-2.2 0-4 .9-4 2s1.8 2 4 2 4 .9 4 2-1.8 2-4 2m0-10V6m0 12v-2" />
                                    </svg>
                                </div>

                                <p class="mt-3 font-semibold text-gray-700">
                                    Belum Ada Transaksi
                                </p>
                                <p class="mt-1 text-sm text-gray-400">
                                    Tidak ada data pembayaran yang ditemukan.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($payments->hasPages())
            <div class="border-t border-gray-100 px-5 py-4">
                {{ $payments->links() }}
            </div>
        @endif

    </div>

</div>
