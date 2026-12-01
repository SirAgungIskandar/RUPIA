<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Rupia - Dompet pribadi')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=
    Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])


</head>

<body class="bg-slate-100 text-zinc-900 antialiased">
    <div class="min-h-screen flex">
        <x-sidebar></x-sidebar>

        <div class="flex-1 flex flex-col">
            <x-navbar></x-navbar>
            <main class="max-w-7xl w-full mx-auto px-4 py-6 lg:px-6 lg:py-8 space-y-6">
                @yield('content')
            </main>
        </div>

    </div>


    @yield('scripts')
</body>

</html>
