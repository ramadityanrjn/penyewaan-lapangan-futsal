<div class="space-y-4" wire:poll.30s>
    <h1 class="text-xl font-bold">Daftar Booking</h1>

    <select wire:model.live="status" class="rounded border-gray-300">
        <option value="">Semua status</option>
        @foreach (['pending_payment', 'confirmed', 'checked_in', 'awaiting_settlement', 'completed', 'cancelled', 'expired', 'no_show'] as $item)
            <option value="{{ $item }}">{{ $item }}</option>
        @endforeach
    </select>

    <table class="w-full bg-white rounded shadow text-sm text-left">
        <tr><th class="p-2">Kode</th><th>Nama</th><th>Lapangan</th><th>Tanggal</th><th>Jam</th><th>Status</th></tr>
        @foreach ($bookings as $booking)
            <tr wire:key="booking-{{ $booking->id }}" class="border-t">
                <td class="p-2">{{ $booking->code }}</td>
                <td>{{ $booking->user?->name ?? $booking->guest_name }}</td>
                <td>{{ $booking->field->name }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($booking->play_date)->format('d/m/Y') }}</td>
                <td>{{ substr($booking->start_time, 0, 5) }}</td>
                <td>{{ $booking->status }}</td>
            </tr>
        @endforeach
    </table>

    {{ $bookings->links() }}
</div>
