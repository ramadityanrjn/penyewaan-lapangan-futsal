<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#F4F8F6] text-slate-800">
    @if (auth()->user()?->role === 'admin')
        {{-- Layout khusus admin --}}
        <div x-data="{ sidebarOpen: false }" class="h-screen flex overflow-hidden">
            <x-admin.sidebar />
            <div class="flex-1 flex flex-col min-w-0">
                <livewire:admin.navbar />
                <main class="admin-content flex-1 overflow-auto p-6 sm:p-8">
                    @if (isset($header))
                        <div class="mb-6">
                            {{ $header }}
                        </div>
                    @endif
                    {{ $slot }}
                </main>
            </div>
        </div>
    @else
        {{-- Layout Customer tanpa sidebar --}}
        <div class="min-h-screen bg-[#F4F8F6]">
            <livewire:layout.navigation />
            <main class="p-6 sm:p-8">
                @if (isset($header))
                    <div class="mb-6">
                        {{ $header }}
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    @endif
</body>
</html>