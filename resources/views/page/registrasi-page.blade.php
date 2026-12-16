<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Daftar - RUPIA</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-100 text-zinc-900 antialiased flex p-4 lg:p-6">

    <div class="w-full max-w-6xl mx-auto flex flex-col lg:flex-row gap-6 my-auto">

        {{-- Bagian Kiri: Identitas RUPIA --}}
        <div
            class="lg:w-1/2 rounded-3xl bg-black/95 backdrop-blur-md border border-white/10 shadow-xl shadow-black/20 text-zinc-200 p-8 sm:p-12 flex flex-col justify-between min-h-[320px] lg:min-h-[600px]">

            <div class="my-10 lg:my-0 flex flex-col items-start">

                <h1 class="text-6xl sm:text-7xl xl:text-8xl font-extrabold tracking-tight select-none leading-none">
                    <span class="text-green-700">R</span><span class="text-green-600">U</span><span
                        class="text-green-500">P</span><span class="text-yellow-400">I</span><span
                        class="text-yellow-300">A</span>
                </h1>

                <p class="mt-5 max-w-sm text-sm text-zinc-400 leading-relaxed">
                    Catat pemasukan, pantau pengeluaran, dan jaga anggaran pribadi Anda tetap rapi dalam satu tempat.
                </p>
            </div>

            {{-- Footer --}}
            <div class="flex items-center justify-between pt-4 border-t border-white/10 text-xs text-zinc-500">
                <div class="inline-flex items-center gap-3">
                    <span class="font-semibold text-purple-300">Rp</span>
                    <span class="text-zinc-700">|</span>
                    <span class="text-orange-400">↔</span>
                    <span class="text-zinc-700">|</span>
                    <span class="text-amber-400">▤</span>
                </div>
                <span>&copy; {{ date('Y') }} RUPIA</span>
            </div>
        </div>

        {{-- Bagian Kanan: Form Registrasi --}}
        <div
            class="lg:w-1/2 rounded-3xl bg-white/95 backdrop-blur-md border border-zinc-200 shadow-sm p-8 sm:p-12 flex flex-col justify-center">

            <div class="w-full max-w-md mx-auto">

                {{-- Header --}}
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-zinc-900 tracking-tight">
                        Buat Akun Baru
                    </h2>
                    <p class="mt-1.5 text-sm text-zinc-500">
                        Daftarkan akun Anda dan mulai kelola keuangan dengan RUPIA.
                    </p>
                </div>

                {{-- Alert Error --}}
                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- Alert Success --}}
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-2xl bg-green-50 border border-green-200 text-xs text-green-600">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Form Registrasi --}}
                <form action="{{ route('register.process') }}" method="POST" class="space-y-5">
                    @csrf

                    {{-- Nama Lengkap --}}
                    <div>
                        <label for="name" class="block text-xs font-semibold text-zinc-700 mb-2">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="Masukkan nama lengkap"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-zinc-200 text-sm text-zinc-900 placeholder-zinc-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs font-semibold text-zinc-700 mb-2">
                            Alamat Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="nama@email.com"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-zinc-200 text-sm text-zinc-900 placeholder-zinc-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="block text-xs font-semibold text-zinc-700 mb-2">
                            Kata Sandi
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            minlength="8"
                            placeholder="Minimal 8 karakter"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-zinc-200 text-sm text-zinc-900 placeholder-zinc-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-zinc-700 mb-2">
                            Konfirmasi Kata Sandi
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            minlength="8"
                            placeholder="Ulangi kata sandi"
                            class="w-full px-4 py-3 rounded-2xl bg-slate-50 border border-zinc-200 text-sm text-zinc-900 placeholder-zinc-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                    </div>

                    {{-- Tombol Daftar --}}
                    <button
                        type="submit"
                        class="w-full py-3 px-4 rounded-full bg-zinc-900 text-white text-sm font-semibold hover:bg-zinc-800 active:scale-[0.99] transition shadow-sm cursor-pointer">
                        Daftar Sekarang
                    </button>
                </form>

                {{-- Link Login --}}
                <div class="mt-8 pt-6 border-t border-zinc-100 text-center">
                    <p class="text-xs text-zinc-500">
                        Sudah punya akun RUPIA?
                        <a href="{{ route('login') }}"
                            class="font-semibold text-rose-600 hover:text-rose-500 transition">
                            Masuk sekarang
                        </a>
                    </p>
                </div>

            </div>
        </div>

    </div>

</body>
</html>