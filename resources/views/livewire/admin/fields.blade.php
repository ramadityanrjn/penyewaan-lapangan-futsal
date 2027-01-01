<div class="space-y-6">
    {{-- Header Halaman --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">
                Kelola Lapangan
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Tambah, ubah, dan kelola data lapangan futsal.
            </p>
        </div>
        <button
            type="button"
            wire:click="openCreate"
            class="inline-flex items-center justify-center gap-2 rounded-xl
                   bg-emerald-600 px-5 py-2.5 text-sm font-semibold
                   text-white shadow-sm transition hover:bg-emerald-700"
        >
            <span class="text-lg">+</span>
            Tambah Lapangan
        </button>
    </div>

    {{-- Flash Message --}}
    <x-admin.flash />

    {{-- Tabel Lapangan --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-4 font-semibold text-gray-700">
                            Nama Lapangan
                        </th>
                        <th class="px-5 py-4 font-semibold text-gray-700">
                            Jenis Permukaan
                        </th>
                        <th class="px-5 py-4 font-semibold text-gray-700">
                            Harga / Jam
                        </th>
                        <th class="px-5 py-4 font-semibold text-gray-700">
                            Status
                        </th>
                        <th class="px-5 py-4 font-semibold text-gray-700 text-center">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($fields as $field)
                        <tr wire:key="field-{{ $field->id }}" class="hover:bg-gray-50 transition">
                            <td class="px-5 py-4 font-medium text-gray-800">
                                {{ $field->fields_name }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $field->type === 'vinyl' ? 'Vinyl' : 'Rumput Sintetis' }}
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($field->is_active)
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-600">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex justify-center gap-2">
                                    <x-admin.action wire:click="edit({{ $field->id }})">
                                        Ubah
                                    </x-admin.action>

                                    <x-admin.action
                                        type="delete"
                                        wire:click="delete({{ $field->id }})"
                                        wire:confirm="Hapus lapangan ini?"
                                    >
                                        Hapus
                                    </x-admin.action>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data lapangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

        {{-- Footer Tabel --}}
        <div class="border-t border-gray-200 bg-gray-50 px-6 py-3">
            <p class="text-xs text-gray-500">
                Total {{ $fields->count() }} lapangan terdaftar.
            </p>
        </div>

    {{-- MODAL TAMBAH / EDIT --}}
    @if ($showModal)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center
                   overflow-y-auto bg-gray-900/60 p-4 backdrop-blur-sm"
            wire:click.self="closeModal"
            wire:key="field-modal"
        >
            <div class="my-auto w-full max-w-2xl overflow-hidden
                        rounded-2xl bg-white shadow-2xl">
                {{-- Header Modal --}}
                <div class="flex items-center justify-between
                            border-b border-gray-200 px-6 py-5">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            {{ $editingId ? 'Edit Lapangan' : 'Tambah Lapangan Baru' }}
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Lengkapi informasi lapangan di bawah ini.
                        </p>
                    </div>

                    <button
                        type="button"
                        wire:click="closeModal"
                        class="rounded-lg p-2 text-gray-400
                               transition hover:bg-gray-100 hover:text-gray-700"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Form Modal --}}
                <form wire:submit="save">
                    <div class="max-h-[65vh] space-y-5 overflow-y-auto p-6">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            {{-- Nama --}}
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-700">
                                    Nama Lapangan
                                </label>
                                <input
                                    type="text"
                                    wire:model="fields_name"
                                    placeholder="Contoh: Lapangan A"
                                    class="w-full rounded-xl border-gray-300 px-4 py-2.5
                                           text-sm focus:border-emerald-500
                                           focus:ring-emerald-500"
                                >
                                @error('fields_name')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="mb-2 block text-sm font-semibold text-gray-700">
                                    Deskripsi Lapangan
                                </label>
                                <textarea
                                    wire:model="description"
                                    rows="3"
                                    placeholder="Contoh: Lapangan futsal dengan rumput sintetis berkualitas dan fasilitas lengkap."
                                    class="w-full rounded-xl border-gray-300 px-4 py-2.5 text-sm
                                        focus:border-emerald-500 focus:ring-emerald-500"
                                ></textarea>
                                @error('description')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-400">
                                    Maksimal 2000 karakter.
                                </p>
                            </div>

                            {{-- Permukaan --}}
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-700">
                                    Jenis Permukaan
                                </label>
                                <select
                                    wire:model="type"
                                    class="w-full rounded-xl border-gray-300 px-4 py-2.5
                                           text-sm focus:border-emerald-500
                                           focus:ring-emerald-500"
                                >
                                    <option value="synthetic_grass">Rumput Sintetis</option>
                                    <option value="vinyl">Vinyl</option>
                                </select>
                                @error('type')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Harga --}}
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-700">
                                    Harga Sewa per Jam
                                </label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2
                                                 -translate-y-1/2 text-sm text-gray-500">
                                        Rp
                                    </span>
                                    <input
                                        type="number"
                                        min="1000"
                                        wire:model="price_per_hour"
                                        placeholder="150000"
                                        class="w-full rounded-xl border-gray-300
                                               py-2.5 pl-11 pr-4 text-sm
                                               focus:border-emerald-500
                                               focus:ring-emerald-500"
                                    >
                                </div>
                                @error('price_per_hour')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Status --}}
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-gray-700">
                                    Status Lapangan
                                </label>
                                <label class="flex h-[42px] cursor-pointer items-center
                                              gap-3 rounded-xl border border-gray-300 px-4">
                                    <input
                                        type="checkbox"
                                        wire:model="is_active"
                                        class="rounded border-gray-300 text-emerald-600
                                               focus:ring-emerald-500"
                                    >
                                    <span class="text-sm text-gray-700">
                                        Lapangan Aktif
                                    </span>
                                </label>
                            </div>
                        </div>

                        {{-- Upload Foto --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Foto Lapangan
                            </label>
                            <div class="rounded-xl border-2 border-dashed
                                        border-gray-300 bg-gray-50 p-5">
                                <input
                                    type="file"
                                    wire:model="photo"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="block w-full text-sm text-gray-600
                                           file:mr-4 file:rounded-lg file:border-0
                                           file:bg-emerald-50 file:px-4 file:py-2
                                           file:font-semibold file:text-emerald-700
                                           hover:file:bg-emerald-100"
                                >
                                <p wire:loading wire:target="photo"
                                   class="mt-2 text-sm text-emerald-600">
                                    Mengunggah foto...
                                </p>
                                @error('photo')
                                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                                @if ($photo && $photo->isPreviewable())
                                    <div class="mt-4">
                                        <img
                                            src="{{ $photo->temporaryUrl() }}"
                                            alt="Pratinjau foto lapangan"
                                            class="h-36 w-full rounded-xl object-cover sm:w-64"
                                        >
                                        <p class="mt-1 text-xs text-gray-500">
                                            Pratinjau foto baru
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    {{-- Footer Modal --}}
                    <div class="flex flex-col-reverse gap-3 border-t
                                border-gray-200 bg-gray-50 px-6 py-4
                                sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            wire:click="closeModal"
                            class="rounded-xl border border-gray-300 bg-white
                                   px-5 py-2.5 text-sm font-semibold
                                   text-gray-700 transition hover:bg-gray-100"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="save"
                            class="rounded-xl bg-emerald-600 px-6 py-2.5
                                   text-sm font-semibold text-white
                                   transition hover:bg-emerald-700
                                   disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="save">
                                {{ $editingId ? 'Perbarui Lapangan' : 'Simpan Lapangan' }}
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
