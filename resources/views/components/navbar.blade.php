<header
    class="mx-4 lg:mx-6 mt-4 h-14 px-4 lg:px-5 rounded-full bg-white/95 backdrop-blur-md border border-zinc-200 shadow-sm flex items-center justify-between">
    <div class="min-w-0">
        <h1 class="text-base sm:text-lg font-bold text-zinc-900 truncate">@yield('header-title', 'Dashboard Keuangan')</h1>
    </div>

    @php
        $user = auth()->user();
        $namaUser = $user?->nama_lengkap ?? $user?->name ?? (session('user_name') ?? 'Pengguna');
        $photoUrl = (!empty($user?->foto) && file_exists(public_path('storage/' . $user->foto)))
            ? asset('storage/' . $user->foto)
            : null;
    @endphp

    <div class="flex items-center gap-2 text-xs font-medium shrink-0">
        <span class="flex items-center gap-2 text-xs font-medium shrink-0">
            @if ($photoUrl)
                <img
                    src="{{ $photoUrl }}"
                    alt="Foto {{ $namaUser }}"
                    class="w-7 h-7 rounded-full object-cover object-top border border-zinc-200 shrink-0">
            @else
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"
                    class="w-4 h-4 text-zinc-700 shrink-0">
                    <circle cx="12" cy="8" r="5" />
                    <path d="M20 21a8 8 0 0 0-16 0" />
                </svg>
            @endif
            <span>Halo, {{ $namaUser }}</span>
        </span>

        <button
            type="button"
            onclick="openProfileSettingsModal()"
            title="Edit Profil (Nama & Foto)"
            class="px-3 py-1.5 rounded-full bg-zinc-100 text-zinc-700 border border-zinc-200 hover:bg-zinc-200/70 transition cursor-pointer">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
                class="w-4 h-4 lucide lucide-settings">
                <path
                    d="M9.671 4.136a2.34 2.34 0 0 1 4.659 0 2.34 2.34 0 0 0 3.319 1.915 2.34 2.34 0 0 1 2.33 4.033 2.34 2.34 0 0 0 0 3.831 2.34 2.34 0 0 1-2.33 4.033 2.34 2.34 0 0 0-3.319 1.915 2.34 2.34 0 0 1-4.659 0 2.34 2.34 0 0 0-3.32-1.915 2.34 2.34 0 0 1-2.33-4.033 2.34 2.34 0 0 0 0-3.831A2.34 2.34 0 0 1 6.35 6.051a2.34 2.34 0 0 0 3.319-1.915" />
                <circle cx="12" cy="12" r="3" />
            </svg>
        </button>

        <a href="#"
            class="px-3 py-1.5 rounded-full bg-rose-50 text-rose-600 border border-rose-200 hover:bg-rose-100 transition">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round"
                class="w-4 h-4 lucide lucide-log-out">
                <path d="m16 17 5-5-5-5" />
                <path d="M21 12H9" />
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
            </svg>
        </a>
    </div>
</header>

{{-- Modal Edit Profil (Nama & Foto) --}}
<div
    id="profile-settings-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-zinc-950/60 p-4 backdrop-blur-xs">
    <div class="w-full max-w-sm rounded-2xl border border-zinc-200 bg-white p-5 text-zinc-900 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-sm font-bold text-zinc-900">Edit Profil</h3>
            <button
                type="button"
                onclick="closeProfileSettingsModal()"
                class="rounded-lg px-2 py-1 text-xs text-zinc-500 hover:bg-zinc-100 hover:text-zinc-800 cursor-pointer">
                ✕
            </button>
        </div>

        <form
            action="{{ route('profile.update') }}"
            method="POST"
            enctype="multipart/form-data"
            class="mt-4 space-y-4">
            @csrf

            <div class="flex flex-col items-center gap-2">
                <img
                    id="preview-profile-photo"
                    src="{{ $photoUrl ?? '' }}"
                    alt="Preview Foto"
                    class="{{ $photoUrl ? '' : 'hidden' }} h-20 w-20 rounded-full border-2 border-rose-200 object-cover object-top">
                <span class="text-[11px] text-zinc-500">Foto: JPG, JPEG, PNG, WEBP (maks. 2MB)</span>
            </div>

            <div>
                <label for="input-nama-lengkap" class="block text-xs font-semibold text-zinc-700 mb-1">
                    Nama Lengkap
                </label>
                <input
                    type="text"
                    name="nama_lengkap"
                    id="input-nama-lengkap"
                    value="{{ old('nama_lengkap', $namaUser) }}"
                    required
                    class="w-full rounded-xl border border-zinc-200 px-3 py-2 text-xs text-zinc-900 focus:border-rose-400 focus:outline-none">
            </div>

            <div>
                <label for="input-profile-photo" class="block text-xs font-semibold text-zinc-700 mb-1">
                    Ganti Foto Profil
                </label>
                <input
                    type="file"
                    name="photo"
                    id="input-profile-photo"
                    accept="image/jpeg,image/png,image/webp"
                    onchange="previewProfilePhoto(this)"
                    class="block w-full text-xs text-zinc-600 file:mr-3 file:rounded-full file:border-0 file:bg-rose-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-rose-600 hover:file:bg-rose-100">
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button
                    type="button"
                    onclick="closeProfileSettingsModal()"
                    class="rounded-xl border border-zinc-200 px-3.5 py-2 text-xs font-semibold text-zinc-600 hover:bg-zinc-50 cursor-pointer">
                    Batal
                </button>
                <button
                    type="submit"
                    class="rounded-xl bg-rose-600 px-4 py-2 text-xs font-semibold text-white hover:bg-rose-700 cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openProfileSettingsModal() {
        const modal = document.getElementById('profile-settings-modal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeProfileSettingsModal() {
        const modal = document.getElementById('profile-settings-modal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function previewProfilePhoto(input) {
        const preview = document.getElementById('preview-profile-photo');
        if (input.files && input.files[0]) {
            preview.src = URL.createObjectURL(input.files[0]);
            preview.classList.remove('hidden');
        }
    }
</script>