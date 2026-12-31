<div>
    <div class="grid md:grid-cols-3 gap-4" wire:poll.30s>
        <div class="bg-white rounded shadow p-4">Main hari ini<p class="text-2xl font-bold">{{ $total }}</p></div>
        <div class="bg-white rounded shadow p-4">Menunggu bayar<p class="text-2xl font-bold">{{ $pending }}</p></div>
        <div class="bg-white rounded shadow p-4">Pemasukan hari ini<p class="text-2xl font-bold">Rp {{ number_format($income, 0, ',', '.') }}</p></div>
    </div>
</div>
