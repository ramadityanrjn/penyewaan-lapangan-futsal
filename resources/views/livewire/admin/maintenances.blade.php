<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Penutupan Lapangan</h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola jadwal penutupan lapangan karena perawatan atau keperluan lainnya.
            </p>
        </div>

        <button
            type="button"
            wire:click="openModal"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0E9B63] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#0B8052]"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
            </svg>
            Tambah Penutupan
        </button>
    </div>

    <x-admin.flash />

    {{-- Tabel --}}
    <div class="overflow-hidden rounded-2xl border border-[#DCEBE3] bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">Lapangan</th>
                        <th class="px-5 py-4 font-semibold">Mulai</th>
                        <th class="px-5 py-4 font-semibold">Selesai</th>
                        <th class="px-5 py-4 font-semibold">Alasan</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($closures as $closure)
                        <tr wire:key="closure-{{ $closure->id }}" class="transition hover:bg-slate-50/70">
                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $names[$closure->field_id] ?? '-' }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-slate-600">
                                {{ \Illuminate\Support\Carbon::parse($closure->starts_at)->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-5 py-4 whitespace-nowrap text-slate-600">
                                {{ \Illuminate\Support\Carbon::parse($closure->ends_at)->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $closure->reason ?: '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <x-admin.action wire:click="edit({{ $closure->id }})">
                                        Ubah
                                    </x-admin.action>

                                    <x-admin.action
                                        type="delete"
                                        wire:click="delete({{ $closure->id }})"
                                        wire:confirm="Hapus penutupan ini?"
                                    >
                                        Hapus
                                    </x-admin.action>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="mb-3 rounded-full bg-slate-100 p-4 text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z" />
                                        </svg>
                                    </div>
                                    <p class="font-medium text-slate-700">Belum ada penutupan lapangan</p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Klik tombol Tambah Penutupan untuk membuat jadwal baru.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Form --}}
    @if ($showModal)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-black/50 px-4 py-6"
            wire:click.self="clear"
        >
            <div class="w-full max-w-xl rounded-2xl bg-white shadow-xl">

                {{-- Modal Header --}}
                <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            {{ $editingId ? 'Ubah Penutupan Lapangan' : 'Tambah Penutupan Lapangan' }}
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Lengkapi informasi jadwal penutupan lapangan.
                        </p>
                    </div>

                    <button
                        type="button"
                        wire:click="clear"
                        class="rounded-lg p-2 text-slate-400 transition hover:bg-slate-100 hover:text-slate-700"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Modal Body --}}
                <form wire:submit="save" class="space-y-5 p-6">

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700">
                            Pilih Lapangan
                        </label>

                        <select
                            wire:model="field_id"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#0E9B63] focus:ring-2 focus:ring-[#0E9B63]/10"
                        >
                            <option value="">Pilih lapangan</option>
                            @foreach ($fields as $field)
                                <option value="{{ $field->id }}">
                                    {{ $field->fields_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-slate-700">
                                Tanggal dan Waktu Mulai
                            </label>

                            <input
                                type="datetime-local"
                                wire:model="starts_at"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#0E9B63] focus:ring-2 focus:ring-[#0E9B63]/10"
                            >
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-medium text-slate-700">
                                Tanggal dan Waktu Selesai
                            </label>

                            <input
                                type="datetime-local"
                                wire:model="ends_at"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#0E9B63] focus:ring-2 focus:ring-[#0E9B63]/10"
                            >
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-sm font-medium text-slate-700">
                            Alasan Penutupan
                        </label>

                        <input
                            type="text"
                            wire:model="reason"
                            placeholder="Contoh: Perawatan rumput lapangan"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#0E9B63] focus:ring-2 focus:ring-[#0E9B63]/10"
                        >
                    </div>

                    @if ($errors->any())
                        <div class="rounded-xl border border-red-200 bg-red-50 p-3">
                            <x-input-error :messages="$errors->all()" />
                        </div>
                    @endif

                    {{-- Modal Footer --}}
                    <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                        <button
                            type="button"
                            wire:click="clear"
                            class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                        >
                            Batal
                        </button>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="save"
                            class="rounded-xl bg-[#0E9B63] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#0B8052] disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="save">
                                {{ $editingId ? 'Simpan Perubahan' : 'Tambah Penutupan' }}
                            </span>
                            <span wire:loading wire:target="save">
                                Menyimpan...
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

</div>