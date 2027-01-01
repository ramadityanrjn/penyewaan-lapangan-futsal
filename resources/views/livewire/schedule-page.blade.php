
<div class="space-y-6" wire:poll.30s>

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            Jadwal Lapangan
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Lihat ketersediaan seluruh lapangan dan pilih waktu bermainmu.
        </p>
    </div>

    {{-- Filter Tanggal --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
        <label for="booking-date"
            class="mb-2 block text-sm font-semibold text-gray-700">
            Pilih Tanggal Bermain
        </label>

        <input
            id="booking-date"
            type="date"
            wire:model.live="date"
            min="{{ today()->toDateString() }}"
            max="{{ today()->addDays(30)->toDateString() }}"
            class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm
                   shadow-sm focus:border-emerald-500 focus:ring-emerald-500 sm:w-64"
        >
    </div>

    @if ($schedule)

        {{-- Legenda --}}
        <div class="flex flex-wrap items-center gap-x-5 gap-y-3 rounded-2xl
                    border border-gray-200 bg-white px-5 py-4 shadow-sm">

            <span class="text-sm font-semibold text-gray-700">
                Keterangan:
            </span>

            <div class="flex items-center gap-2 text-sm text-gray-600">
                <span class="h-3 w-3 rounded-full bg-emerald-500"></span>
                Tersedia
            </div>

            <div class="flex items-center gap-2 text-sm text-gray-600">
                <span class="h-3 w-3 rounded-full bg-red-500"></span>
                Dibooking
            </div>

            <div class="flex items-center gap-2 text-sm text-gray-600">
                <span class="h-3 w-3 rounded-full bg-gray-400"></span>
                Tutup
            </div>

            <div class="flex items-center gap-2 text-sm text-gray-600">
                <span class="h-3 w-3 rounded-full bg-gray-200 ring-1 ring-gray-300"></span>
                Lewat
            </div>
        </div>

        {{-- Tabel Jadwal --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm">

            <div class="border-b border-gray-200 px-5 py-4">
                <h2 class="font-bold text-gray-900">
                    Ketersediaan Lapangan
                </h2>
                <p class="mt-1 text-xs text-gray-500">
                    Klik jadwal berwarna hijau untuk melakukan booking.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[650px] text-center text-sm">

                    {{-- Nama Lapangan --}}
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="sticky left-0 z-10 border-b border-gray-200
                                       bg-gray-50 px-5 py-4 font-bold text-gray-700">
                                Jam
                            </th>

                            @foreach ($fields as $field)
                                <th wire:key="field-{{ $field->id }}"
                                    class="border-b border-gray-200 px-5 py-4
                                           font-bold text-gray-800">
                                    <div class="flex flex-col items-center gap-1">
                                        <span class="text-emerald-600">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="h-5 w-5"
                                                fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="1.8">
                                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                                <path stroke-linecap="round"
                                                    d="M12 3v18M3 12h18"/>
                                            </svg>
                                        </span>
                                        {{ $field->fields_name }}
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>

                    {{-- Isi Jadwal --}}
                    <tbody class="divide-y divide-gray-100">

                        @foreach (range(8, 21) as $hour)
                            <tr wire:key="row-{{ $hour }}"
                                class="transition hover:bg-gray-50/70">

                                {{-- Jam --}}
                                <td class="sticky left-0 z-10 bg-white px-5 py-3
                                           whitespace-nowrap font-semibold text-gray-700">
                                    <div>{{ sprintf('%02d.00', $hour) }}</div>
                                    <div class="text-xs font-normal text-gray-400">
                                        sampai {{ sprintf('%02d.00', $hour + 1) }}
                                    </div>
                                </td>

                                {{-- Status Setiap Lapangan --}}
                                @foreach ($fields as $field)
                                    @php
                                        $status = $schedule[$field->id][$hour];

                                        [$color, $label] = match ($status) {
                                            'available' => [
                                                'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                                'Tersedia'
                                            ],
                                            'booked' => [
                                                'bg-red-50 text-red-600 ring-red-200',
                                                'Dibooking'
                                            ],
                                            'closed' => [
                                                'bg-gray-100 text-gray-500 ring-gray-200',
                                                'Tutup'
                                            ],
                                            'past' => [
                                                'bg-gray-50 text-gray-400 ring-gray-100',
                                                'Lewat'
                                            ],
                                        };
                                    @endphp

                                    <td class="px-3 py-2">

                                        @if ($status === 'available')

                                            <a href="{{ route('booking.create', [
                                                'field' => $field,
                                                'date' => $date,
                                                'hour' => $hour
                                            ]) }}"
                                                class="block rounded-xl bg-emerald-50 px-3 py-2.5
                                                       font-semibold text-emerald-700
                                                       ring-1 ring-inset ring-emerald-200
                                                       transition duration-200
                                                       hover:bg-emerald-600 hover:text-white
                                                       hover:ring-emerald-600
                                                       active:scale-95">
                                                + Booking
                                            </a>

                                        @else

                                            <div class="rounded-xl px-3 py-2.5
                                                        font-semibold ring-1 ring-inset {{ $color }}">
                                                {{ $label }}
                                            </div>

                                        @endif

                                    </td>
                                @endforeach

                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- Footer --}}
            <div class="border-t border-gray-200 bg-gray-50 px-5 py-3">
                <p class="text-xs text-gray-500">
                    Jadwal diperbarui otomatis setiap 30 detik.
                </p>
            </div>

        </div>

    @else

        {{-- Empty State --}}
        <div class="rounded-2xl border border-dashed border-gray-300
                    bg-white px-6 py-14 text-center">

            <div class="mx-auto flex h-14 w-14 items-center justify-center
                        rounded-2xl bg-emerald-50 text-emerald-600">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                </svg>
            </div>

            <h3 class="mt-4 text-lg font-bold text-gray-900">
                Pilih Tanggal Bermain
            </h3>

            <p class="mx-auto mt-2 max-w-sm text-sm text-gray-500">
                Silakan pilih tanggal untuk melihat ketersediaan
                seluruh lapangan futsal.
            </p>

        </div>

    @endif

</div>
