@props([
    'title' => 'Laporan Keuangan',
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - RUPIA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-100 text-zinc-900 antialiased">
    <div class="min-h-screen flex">
        {{-- Memanggil resources/views/components/sidebar.blade.php --}}
        <x-sidebar />

        {{-- Area Konten Utama --}}
        <div class="flex-1 min-w-0 flex flex-col pb-8">
            {{-- Memanggil resources/views/components/navbar.blade.php --}}
            <x-navbar :title="$title" />

            {{-- Isi Halaman --}}
            <main class="mx-4 lg:mx-6 mt-5 flex-1">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>