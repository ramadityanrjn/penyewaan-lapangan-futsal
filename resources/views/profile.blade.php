<x-app-layout>
    @php
        $user = auth()->user();
        $userName = $user?->name ?? 'User';
        $userEmail = $user?->email ?? '';
        $userRole = $user?->role ?? 'user';
        $userInitial = strtoupper(mb_substr($userName, 0, 1));
    @endphp

    <div
        x-data="{
            reloadPage() {
                setTimeout(() => {
                    if (window.Livewire && typeof Livewire.navigate === 'function') {
                        Livewire.navigate(window.location.href);
                    } else {
                        window.location.reload();
                    }
                }, 400);
            }
        }"
        x-on:profile-updated.window="reloadPage()"
        x-on:password-updated.window="reloadPage()"
        class="max-w-6xl mx-auto space-y-6"
    >
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 tracking-tight">{{ __('Profile') }}</h1>
                <p class="text-sm text-slate-500 mt-0.5">Kelola informasi akun, email, dan keamanan password kamu.</p>
            </div>
        </div>

        <!-- Grid 2 Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <!-- KIRI: Kartu Ringkasan Profil -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-[#DCEBE3] shadow-sm overflow-hidden">
                    <div class="h-24 bg-gradient-to-r from-[#0E9B63] to-[#14B876]"></div>

                    <div class="px-6 pb-6">
                        <div class="-mt-12 mb-4 flex justify-center lg:justify-start">
                            <div class="w-24 h-24 rounded-2xl bg-white p-1.5 shadow-md">
                                <div class="w-full h-full rounded-xl bg-[#0E9B63] text-white flex items-center justify-center text-3xl font-bold">
                                    {{ $userInitial }}
                                </div>
                            </div>
                        </div>

                        <div class="text-center lg:text-left">
                            <h2 class="text-lg font-bold text-slate-800 truncate">{{ $userName }}</h2>
                            <p class="text-sm text-slate-500 truncate mt-0.5">{{ $userEmail }}</p>

                            <div class="mt-3 flex flex-wrap justify-center lg:justify-start gap-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $userRole === 'admin' ? 'bg-amber-100 text-amber-800' : 'bg-[#EAF4EF] text-[#0E9B63]' }}">
                                    {{ ucfirst($userRole) }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-[#EAF4EF] text-[#0E9B63]">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#0E9B63]"></span>
                                    Aktif
                                </span>
                            </div>
                        </div>

                        <div class="mt-6 pt-5 border-t border-[#EAF4EF] space-y-3 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Bergabung</span>
                                <span class="font-medium text-slate-700">
                                    {{ $user?->created_at?->translatedFormat('d M Y') ?? '-' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Terakhir Diperbarui</span>
                                <span class="font-medium text-slate-700">
                                    {{ $user?->updated_at?->diffForHumans() ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- KANAN: Form-form -->
            <div class="lg:col-span-2 space-y-6">
                <div class="p-6 sm:p-8 bg-white border border-[#DCEBE3] shadow-sm rounded-2xl">
                    <div class="max-w-xl">
                        <livewire:profile.update-profile-information-form />
                    </div>
                </div>

                <div class="p-6 sm:p-8 bg-white border border-[#DCEBE3] shadow-sm rounded-2xl">
                    <div class="max-w-xl">
                        <livewire:profile.update-password-form />
                    </div>
                </div>

                <div class="p-6 sm:p-8 bg-white border border-rose-100 shadow-sm rounded-2xl">
                    <div class="max-w-xl">
                        <livewire:profile.delete-user-form />
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
