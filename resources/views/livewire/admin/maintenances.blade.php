<div class="space-y-4">
    <h1 class="text-xl font-bold">Penutupan Lapangan</h1>
    <x-admin.flash />

    <form wire:submit="save" class="bg-white rounded shadow p-4 flex flex-wrap gap-3">
        <select wire:model="field_id" class="rounded border-gray-300">
            <option value="">Pilih lapangan</option>
            @foreach ($fields as $field)
                <option value="{{ $field->id }}">{{ $field->fields_name }}</option>
            @endforeach
        </select>
        <input type="datetime-local" wire:model="starts_at" class="rounded border-gray-300">
        <input type="datetime-local" wire:model="ends_at" class="rounded border-gray-300">
        <input type="text" wire:model="reason" placeholder="Alasan" class="rounded border-gray-300">
        <button class="px-4 py-2 rounded bg-green-600 text-white">{{ $editingId ? 'Perbarui' : 'Tambah' }}</button>
        @if ($editingId) <button type="button" wire:click="clear">Batal</button> @endif
        <x-input-error :messages="$errors->all()" class="w-full" />
    </form>

    <table class="w-full bg-white rounded shadow text-sm text-left">
        <tr><th class="p-2">Lapangan</th><th>Mulai</th><th>Selesai</th><th>Alasan</th><th>Aksi</th></tr>
        @foreach ($closures as $closure)
            <tr wire:key="closure-{{ $closure->id }}" class="border-t">
                <td class="p-2">{{ $names[$closure->field_id] ?? '' }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($closure->starts_at)->format('d/m/Y H:i') }}</td>
                <td>{{ \Illuminate\Support\Carbon::parse($closure->ends_at)->format('d/m/Y H:i') }}</td>
                <td>{{ $closure->reason }}</td>
                <td class="space-x-2 whitespace-nowrap">
                    <x-admin.action wire:click="edit({{ $closure->id }})">Ubah</x-admin.action>
                    <x-admin.action type="delete" wire:click="delete({{ $closure->id }})" wire:confirm="Hapus penutupan ini?">Hapus</x-admin.action>
                </td>
            </tr>
        @endforeach
    </table>
</div>
