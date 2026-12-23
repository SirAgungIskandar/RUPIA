<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - RUPIA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF9F6] text-zinc-900 antialiased">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- PANEL BRANDING -->
        <aside class="hidden lg:flex flex-col justify-between w-1/2 min-h-screen p-12
            bg-linear-to-b from-[#18221C] via-[#1F2E25] to-[#2B251C]
            text-[#E8EFE9] border-r border-[#C8B28E]/15 relative overflow-hidden">

            <div class="absolute -bottom-24 -left-16 w-80 h-80 rounded-full
                bg-[#C8B28E]/14 blur-3xl"></div>

            <div class="relative z-10 flex items-center gap-2.5">
                <span class="inline-flex items-center justify-center w-8 h-8 rounded-xl
                    bg-[#6D9173]/25 text-[#B5D0B9] border border-white/10">
                    <span class="text-lg">Rp</span>
                </span>
                <span class="text-2xl font-extrabold tracking-tight text-white">
                    RUPIA
                </span>
            </div>

            <div class="max-w-md space-y-3 relative z-10">
                <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-[#DFC9A6]">
                    Personal Finance Ledger
                </p>

                <h2 class="text-3xl xl:text-4xl font-bold leading-tight tracking-tight text-white">
                    Catat pemasukan dan pengeluaran tanpa ribet.
                </h2>

                <p class="text-sm text-[#B8C5BB] leading-relaxed">
                    Pantau arus kas harian dan sisa saldo dalam satu tampilan
                    yang tenang dan terarah.
                </p>
            </div>

            <div class="text-xs text-[#9AA89E] relative z-10">
                &copy; {{ date('Y') }} RUPIA
            </div>
        </aside>

        <!-- PANEL FORM LOGIN -->
        <main class="flex-1 min-w-0 flex items-center justify-center p-6 sm:p-10
            bg-linear-to-br from-[#FAF9F6] via-[#F7F5F0] to-[#F2ECE1]">

            <div class="w-full max-w-md bg-white/95 border border-[#DCE3DA]
                rounded-2xl p-6 sm:p-8
                shadow-[0_12px_28px_-8px_oklch(0.24_0.02_165/0.14)]">

                <div class="mb-6">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#4E7254]">
                        Selamat Datang
                    </p>

                    <h1 class="text-2xl font-bold text-zinc-900 mt-1">
                        Masuk ke Akun
                    </h1>

                    <p class="text-sm text-zinc-500 mt-1">
                        Masuk ke akun RUPIA untuk mengelola keuangan Anda.
                    </p>
                </div>

                <!-- Pesan Error -->
                @if ($errors->any())
                    <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200
                        px-4 py-3 text-xs text-rose-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <!-- Pesan Berhasil -->
                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-[#E9F2EB] border border-[#B9D4BE]
                        px-4 py-3 text-xs text-[#2B4E34]">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- FORM LOGIN -->
                <form action="{{ route('login.process') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold
                            text-zinc-700 mb-1.5">
                            Email
                        </label>

                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            required
                            autofocus
                            class="w-full px-3.5 py-2.5 rounded-xl bg-white
                                border border-[#DCD8CF] text-sm
                                focus:outline-none focus:border-[#4E7254]
                                focus:ring-2 focus:ring-[#4E7254]/15 transition">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold
                            text-zinc-700 mb-1.5">
                            Password
                        </label>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            class="w-full px-3.5 py-2.5 rounded-xl bg-white
                                border border-[#DCD8CF] text-sm
                                focus:outline-none focus:border-[#4E7254]
                                focus:ring-2 focus:ring-[#4E7254]/15 transition">
                    </div>

                    <div class="flex items-center">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                class="w-4 h-4 rounded border-zinc-300
                                    text-[#3E6146] focus:ring-[#4E7254]/20">

                            <span class="text-xs text-zinc-600">
                                Ingat saya di perangkat ini
                            </span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-2.5 px-4 rounded-xl
                            bg-linear-to-r from-[#3B5E43] via-[#4E7557] to-[#6B8E71]
                            text-white text-sm font-semibold
                            hover:brightness-105 active:translate-y-0.5
                            transition-all duration-150 cursor-pointer">
                        Masuk
                    </button>
                </form>

                <div class="mt-5 pt-5 border-t border-[#E8E5DE] text-center">
                    <p class="text-xs text-zinc-500">
                        Belum punya akun?

                        <a href="{{ route('register') }}"
                            class="font-semibold text-[#3E6146] hover:underline">
                            Buat Akun
                        </a>
                    </p>
                </div>

            </div>
        </main>

    </div>

</body>
</html>
