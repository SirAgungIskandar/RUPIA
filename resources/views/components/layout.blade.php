@props([
    'title' => 'RUPIA - dompet pribadi',
    'headerTitle' => 'Dashboard Keuangan',
])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="min-h-screen flex">

        <x-sidebar></x-sidebar>

        <div class="flex-1 flex flex-col">
            <x-navbar :title="$headerTitle"></x-navbar>
            <main class="p-4 lg:p-6 "> {{ $slot }}</main>
        </div>

    </div>



</body>

</html>
