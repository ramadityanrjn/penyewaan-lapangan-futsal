<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Panel Admin</title>
    <style>[x-cloak] { display: none !important; }</style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F4F8F6] text-slate-800 overflow-hidden">
    <div x-data="{ sidebarOpen: false }" class="h-screen flex overflow-hidden">
        <x-admin.sidebar />

        <div class="flex-1 flex flex-col min-w-0">
            <livewire:admin.navbar />

            <main class="admin-content flex-1 overflow-auto p-6 sm:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>