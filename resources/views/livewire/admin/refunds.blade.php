<div class="space-y-4">
    <h1 class="text-xl font-bold">Refund</h1>

    <x-admin.flash />

    <select wire:model.live="status">
        <option value="pending">Menunggu</option>
        <option value="processed">Selesai</option>
        <option value="">Semua</option>
    </select>

    <table class="w-full bg-white text-sm text-left">
        <tr><th>Booking</th><th>Nama</th><th>Jumlah</th><th>Rekening</th><th>Aksi</th></tr>
        @forelse ($refunds as $refund)
            <tr wire:key="refund-{{ $refund->id }}" class="border-t">
                <td>{{ $refund->booking->code }}</td>
                <td>{{ $refund->booking->user?->name ?? $refund->booking->guest_name }}</td>
                <td>Rp {{ number_format($refund->amount, 0, ',', '.') }}</td>
                <td>{{ $refund->account_number ? "{$refund->bank_name} {$refund->account_number} ({$refund->account_holder})" : 'Belum diisi' }}</td>
                <td>
                    @if ($refund->status === 'pending')
                        <button type="button" wire:click="process({{ $refund->id }})" wire:confirm="Dana sudah ditransfer?" class="text-[#0E9B63]">Tandai Selesai</button>
                    @else
                        {{ $refund->processed_at?->format('d/m/Y H:i') }}
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>
        @endforelse
    </table>

    {{ $refunds->links() }}
</div>