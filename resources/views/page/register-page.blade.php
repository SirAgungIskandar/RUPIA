<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun - RUPIA</title>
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
                    Mulai perjalanan mengelola keuangan dengan lebih baik.
                </h2>

                <p class="text-sm text-[#B8C5BB] leading-relaxed">
                    Buat akun RUPIA dan mulai catat pemasukan,
                    pengeluaran, serta perencanaan keuangan Anda.
                </p>
            </div>

            <div class="text-xs text-[#9AA89E] relative z-10">
                &copy; {{ date('Y') }} RUPIA
            </div>
        </aside>

        <!-- PANEL FORM REGISTER -->
        <main class="flex-1 min-w-0 flex items-center justify-center p-6 sm:p-10
            bg-linear-to-br from-[#FAF9F6] via-[#F7F5F0] to-[#F2ECE1]">

            <div class="w-full max-w-md bg-white/95 border border-[#DCE3DA]
                rounded-2xl p-6 sm:p-8
                shadow-[0_12px_28px_-8px_oklch(0.24_0.02_165/0.14)]">

                <div class="mb-6">
                    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-[#4E7254]">
                        Mulai Catatan Kas
                    </p>

                    <h1 class="text-2xl font-bold text-zinc-900 mt-1">
                        Buat Akun
                    </h1>

                    <p class="text-sm text-zinc-500 mt-1">
                        Daftarkan akun Anda untuk mulai menggunakan RUPIA.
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

                <!-- FORM REGISTER -->
                <form action="{{ route('register.process') }}" method="POST" class="space-y-3.5">
                    @csrf

                    <div>
                        <label for="nama_lengkap" class="block text-xs font-semibold
                            text-zinc-700 mb-1.5">
                            Nama Lengkap
                        </label>

                        <input
                            id="nama_lengkap"
                            type="text"
                            name="nama_lengkap"
                            value="{{ old('nama_lengkap') }}"
                            placeholder="Nama lengkap Anda"
                            required
                            autocomplete="name"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-white
                                border border-[#DCD8CF] text-sm
                                focus:outline-none focus:border-[#4E7254]
                                focus:ring-2 focus:ring-[#4E7254]/15 transition">
                    </div>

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
                            autocomplete="email"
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
                            placeholder="Minimal 8 karakter"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-white
                                border border-[#DCD8CF] text-sm
                                focus:outline-none focus:border-[#4E7254]
                                focus:ring-2 focus:ring-[#4E7254]/15 transition">
                    </div>

                    <div>
                        <label for="password_confirmation"
                            class="block text-xs font-semibold text-zinc-700 mb-1.5">
                            Konfirmasi Password
                        </label>

                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-white
                                border border-[#DCD8CF] text-sm
                                focus:outline-none focus:border-[#4E7254]
                                focus:ring-2 focus:ring-[#4E7254]/15 transition">
                    </div>

                    <button
                        type="submit"
                        class="w-full mt-2 py-2.5 px-4 rounded-xl
                            bg-linear-to-r from-[#3B5E43] via-[#4E7557] to-[#6B8E71]
                            text-white text-sm font-semibold
                            hover:brightness-105 active:translate-y-0.5
                            transition-all duration-150 cursor-pointer">
                        Daftar Akun
                    </button>
                </form>

                <div class="mt-5 pt-5 border-t border-[#E8E5DE] text-center">
                    <p class="text-xs text-zinc-500">
                        Sudah punya akun?

                        <a href="{{ route('login') }}"
                            class="font-semibold text-[#3E6146] hover:underline">
                            Masuk di sini
                        </a>
                    </p>
                </div>

            </div>
        </main>

    </div>

</body>
</html>