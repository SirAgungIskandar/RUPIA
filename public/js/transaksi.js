document.addEventListener('DOMContentLoaded', function () {

    const radioJenis = document.querySelectorAll('input[name="type"]');
    const selectKategori = document.getElementById('modalCategorySelect');

    function filterKategoriModal() {
        if (!selectKategori) return;
        const selectedType = document.querySelector('input[name="type"]:checked')?.value;
        const options = selectKategori.querySelectorAll('option');
        let firstVisible = null;

        options.forEach(opt => {
            const katType = opt.getAttribute('data-type');
            if (!katType || katType === selectedType) {
                opt.hidden = false;
                if (!firstVisible) firstVisible = opt;
            } else {
                opt.hidden = true;
            }
        });

        if (firstVisible) {
            selectKategori.value = firstVisible.value;
        }
    }

    radioJenis.forEach(radio => {
        radio.addEventListener('change', filterKategoriModal);
    });
    filterKategoriModal();

    const inputNominal = document.getElementById('inputNominal');
    if (inputNominal) {
        inputNominal.addEventListener('input', function (e) {
            let angka = this.value.replace(/[^0-9]/g, '');
            this.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        });
    }

    const tombolHapus = document.querySelectorAll('.btn-hapus-transaksi');
    tombolHapus.forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (!confirm('Apakah Anda yakin ingin menghapus catatan transaksi ini?')) {
                e.preventDefault();
            }
        });
    });
});