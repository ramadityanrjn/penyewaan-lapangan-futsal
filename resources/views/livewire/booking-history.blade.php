<div class="space-y-3" wire:poll.15s>
    <h1 class="text-xl font-bold">Riwayat Booking</h1>
    @if (session('success')) <p class="p-3 rounded bg-green-100">{{ session('success') }}</p> @endif
    <x-input-error :messages="$errors->get('payment')" />

    @forelse ($bookings as $booking)
        <div wire:key="{{ $booking->id }}" class="bg-white rounded-2xl shadow p-4">
            <p class="font-bold">{{ $booking->code }} ({{ $booking->status }})</p>
            <p>{{ $booking->field->name }}, {{ $booking->play_date->format('d/m/Y') }},
               {{ substr($booking->start_time, 0, 5) }} sampai {{ substr($booking->end_time, 0, 5) }}</p>
            <p>Total Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>

            @if ($booking->status === 'pending_payment')
                <p class="text-sm text-red-600">Bayar sebelum {{ $booking->expires_at->format('d/m/Y H:i') }}</p>
                <button type="button" wire:click="pay({{ $booking->id }})" class="mt-2 px-4 py-2 rounded-xl bg-[#0E9B63] text-white">Bayar</button>
            @endif
        </div>
    @empty
        <p>Belum ada booking.</p>
    @endforelse
</div>
