@props([
    'judulTab' => 'Aplikasi Catatan',
    'judulAtas' => 'Ringkasan',
])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $judulTab }}</title>
</head>

<body>
    {{-- Bagian atas yang selalu ada --}}
    <header>
        <span>Aplikasi Catatan</span>
        <strong>{{ $judulAtas }}</strong>
    </header>

    {{-- Bagian tengah: isi dari halaman pemanggil akan masuk ke sini --}}
    <main>
        {{ $slot }}
    </main>

    {{-- Bagian bawah yang selalu ada --}}
    <footer>
        <small>Catatan Sederhana</small>
    </footer>
</body>

</html>
