<div class="space-y-4">
    <h1 class="text-xl font-bold">Kelola Pengguna</h1>
    <x-admin.flash />

    <form wire:submit="save" class="bg-white rounded shadow p-4 flex flex-wrap gap-3">
        <input type="text" wire:model="name" placeholder="Nama" class="rounded border-gray-300">
        <input type="email" wire:model="email" placeholder="Email" class="rounded border-gray-300">
        <input type="text" wire:model="phone" placeholder="Nomor HP" class="rounded border-gray-300">
        <select wire:model="role" class="rounded border-gray-300">
            <option value="customer">Customer</option>
            <option value="admin">Admin</option>
        </select>
        <input type="password" wire:model="password" autocomplete="new-password"
               placeholder="{{ $editingId ? 'Kosongkan jika tetap' : 'Kata sandi' }}" class="rounded border-gray-300">
        <button class="px-4 py-2 rounded bg-green-600 text-white">{{ $editingId ? 'Perbarui' : 'Tambah' }}</button>
        @if ($editingId) <button type="button" wire:click="clear">Batal</button> @endif
        <x-input-error :messages="$errors->all()" class="w-full" />
    </form>

    <table class="w-full bg-white rounded shadow text-sm text-left">
        <tr><th class="p-2">Nama</th><th>Email</th><th>Nomor HP</th><th>Peran</th><th>Aksi</th></tr>
        @foreach ($users as $user)
            <tr wire:key="user-{{ $user->id }}" class="border-t">
                <td class="p-2">{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone }}</td>
                <td>{{ ucfirst($user->role) }}</td>
                <td class="space-x-2 whitespace-nowrap">
                    <x-admin.action wire:click="edit({{ $user->id }})">Ubah</x-admin.action>
                    <x-admin.action type="delete" wire:click="delete({{ $user->id }})" wire:confirm="Hapus pengguna ini?">Hapus</x-admin.action>
                </td>
            </tr>
        @endforeach
    </table>

    {{ $users->links() }}
</div>