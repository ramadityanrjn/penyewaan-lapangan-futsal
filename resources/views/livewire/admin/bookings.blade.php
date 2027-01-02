<div class="space-y-4" wire:poll.30s>
    <h1 class="text-xl font-bold">Daftar Booking</h1>
    <x-admin.flash />
    <x-input-error :messages="$errors->get('cancel')" />

    <div class="flex flex-wrap items-center gap-3">
        <select wire:model.live="status" class="rounded-xl border-gray-300">
            <option value="">Semua status</option>
            @foreach (['pending_payment', 'confirmed', 'checked_in', 'awaiting_settlement', 'completed', 'cancelled', 'expired', 'no_show'] as $item)
                <option value="{{ $item }}">{{ $item }}</option>
            @endforeach
        </select>
        <label class="flex items-center gap-2"><input type="checkbox" wire:model.live="todayOnly"> Hari ini saja</label>
    </div>

    @if ($paying)
        <div class="bg-white rounded-2xl border border-[#DCEBE3] p-4 flex flex-wrap items-center gap-3">
            <p>Pelunasan <b>{{ $paying->code }}</b>: <b>Rp {{ number_format($paying->remaining(), 0, ',', '.') }}</b></p>
            <select wire:model="method" class="rounded-xl border-gray-300">
                <option value="cash">Tunai</option>
                <option value="qris">QRIS</option>
                <option value="transfer">Transfer</option>
            </select>
            <button type="button" wire:click="settle" wire:loading.attr="disabled"
                    class="px-4 py-2 rounded-xl bg-[#0E9B63] text-white">Terima Pembayaran</button>
            <button type="button" wire:click="$set('payingId', null)">Batal</button>
        </div>
    @endif

    <table class="w-full bg-white text-sm text-left">
        <tr><th>Kode</th><th>Nama</th><th>Lapangan</th><th>Jadwal</th><th>Sisa</th><th>Status</th><th>Aksi</th></tr>
        @forelse ($bookings as $booking)
            @php $sisa = max(0, $booking->total_price - (int) $booking->paid_total); @endphp
            <tr wire:key="booking-{{ $booking->id }}" class="border-t">
                <td>{{ $booking->code }}</td>
                <td>{{ $booking->user?->name ?? $booking->guest_name }}</td>
                <td>{{ $booking->field->fields_name }}</td>
                <td>{{ $booking->play_date->format('d/m/Y') }}<br>{{ substr($booking->start_time, 0, 5) }} sampai {{ substr($booking->end_time, 0, 5) }}</td>
                <td>Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                <td>{{ $booking->status }}</td>
                <td class="space-x-2">
                @if ($booking->status === 'confirmed')
                    <button type="button" wire:click="checkIn({{ $booking->id }})" wire:confirm="Check in booking ini?"
                            @disabled(! $booking->play_date->isToday())
                            class="text-blue-600 disabled:text-gray-400">Check In</button>
                @endif
                    @if ($sisa > 0 && in_array($booking->status, ['confirmed', 'checked_in', 'awaiting_settlement']))
                        <button type="button" wire:click="choose({{ $booking->id }})" class="text-[#0E9B63]">Lunasi</button>
                    @endif
                    @if ($booking->canBeCancelled())
                        <button type="button" wire:click="cancel({{ $booking->id }}, false)" wire:confirm="Batalkan atas permintaan customer?" class="text-red-600">Batal</button>
                    @endif

                    @if (in_array($booking->status, ['pending_payment', 'confirmed']) && ! $booking->play_date->lt(today()))
                        <button type="button" wire:click="cancel({{ $booking->id }}, true)" wire:confirm="Dibatalkan pengelola dengan refund penuh?" class="text-red-600">Batal Pengelola</button>
                    @endif

                    @if ($booking->status === 'confirmed' && $booking->play_date->lte(today()))
                        <button type="button" wire:click="noShow({{ $booking->id }})" wire:confirm="Tandai tidak hadir?" class="text-gray-600">No Show</button>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center">Belum ada booking.</td></tr>
        @endforelse
    </table>
    {{ $bookings->links() }}
</div>
