<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FutsalArena</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F8F6] text-slate-800">
    <livewire:customer-navbar />
    <main class="max-w-6xl mx-auto p-4">{{ $slot }}</main>
</body>
</html>