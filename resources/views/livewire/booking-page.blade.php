<div class="space-y-4">
    <h1 class="text-xl font-bold">Booking {{ $field->fields_name }}</h1>
    <p>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }} per jam</p>

    <form wire:submit="book" class="bg-white rounded-2xl shadow p-4 space-y-4">
        <input type="date" wire:model.live="date" min="{{ today()->toDateString() }}"
               max="{{ today()->addDays(30)->toDateString() }}" class="rounded-xl border-gray-300">
        <select wire:model.live="fieldId" class="rounded-xl border-gray-300">
            @foreach ($fields as $item)
                <option value="{{ $item->id }}">{{ $item->fields_name }}</option>
            @endforeach
        </select>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-2">
            @foreach ($schedule as $hour => $status)
                <label wire:key="{{ $date }}-{{ $hour }}" class="border rounded-xl p-3 {{ $status !== 'available' ? 'opacity-40' : '' }}">
                    <input type="checkbox" wire:model.live="hours" value="{{ $hour }}" @disabled($status !== 'available')>
                    {{ sprintf('%02d.00 sampai %02d.00', $hour, $hour + 1) }}
                </label>
            @endforeach
        </div>

        <label class="block"><input type="radio" name="paymentOption" wire:model.live="paymentOption" value="dp"> DP 50%</label>
        <label class="block"><input type="radio" name="paymentOption" wire:model.live="paymentOption" value="full"> Lunas</label>

        <p class="font-bold">
            Total: Rp {{ number_format(count($hours) * $field->price_per_hour, 0, ',', '.') }},
            bayar sekarang: Rp {{ number_format(intdiv(count($hours) * $field->price_per_hour, $paymentOption === 'dp' ? 2 : 1), 0, ',', '.') }}
        </p>

        <x-input-error :messages="$errors->all()" />
        <button class="px-4 py-2 rounded-xl bg-[#0E9B63] text-white">Buat Booking</button>
    </form>
</div>