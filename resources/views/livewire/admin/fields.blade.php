<div class="space-y-4">
    <h1 class="text-xl font-bold">Kelola Lapangan</h1>
    <x-admin.flash />

    <form wire:submit="save" class="bg-white rounded shadow p-4 flex flex-wrap gap-3">
        <input type="text" wire:model="name" placeholder="Nama lapangan" class="rounded border-gray-300">
        <select wire:model="surface_type" class="rounded border-gray-300">
            <option value="synthetic_grass">Rumput Sintetis</option>
            <option value="vinyl">Vinyl</option>
        </select>
        <input type="number" wire:model="price_per_hour" placeholder="Harga per jam" class="rounded border-gray-300">
        <label class="flex items-center gap-2"><input type="checkbox" wire:model="is_active"> Aktif</label>
        <button class="px-4 py-2 rounded bg-green-600 text-white">{{ $editingId ? 'Perbarui' : 'Tambah' }}</button>
        @if ($editingId) <button type="button" wire:click="clear">Batal</button> @endif
        <x-input-error :messages="$errors->all()" class="w-full" />
    </form>

    <table class="w-full bg-white rounded shadow text-sm text-left">
        <tr><th class="p-2">Nama</th><th>Jenis</th><th>Harga</th><th>Status</th><th>Aksi</th></tr>
        @foreach ($fields as $field)
            <tr wire:key="field-{{ $field->id }}" class="border-t">
                <td class="p-2">{{ $field->fields_name }}</td>
                <td>{{ $field->type === 'vinyl' ? 'Vinyl' : 'Rumput Sintetis' }}</td>
                <td>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</td>
                <td>{{ $field->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                <td class="space-x-2 whitespace-nowrap">
                    <x-admin.action wire:click="edit({{ $field->id }})">Ubah</x-admin.action>
                    <x-admin.action type="delete" wire:click="delete({{ $field->id }})" wire:confirm="Hapus lapangan ini?">Hapus</x-admin.action>
                </td>
            </tr>
        @endforeach
    </table>
</div>
