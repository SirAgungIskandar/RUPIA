<x-layout judul-tab="Ringkasan - Catatan" judul-atas="Halaman Ringkasan">
    {{-- Semua yang ditulis di dalam sini akan menggantikan posisi {{ $slot }} di layout --}}
    <section>
        <h2>Halo, Selamat Datang</h2>
        <p>Jumlah buku tercatat: {{ $jumlahBuku ?? 0 }}</p>
    </section>
</x-layout>
