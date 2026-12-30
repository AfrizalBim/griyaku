/**
 * GriyaKu - interaksi halaman
 */
(() => {
    'use strict';

    /* Menu mobile */
    function pasangTombolMenu() {
        const tombolMenu = document.querySelector('.toggle');

        tombolMenu?.addEventListener('click', () => {
            const menuTerbuka = document.body.classList.toggle('open');
            tombolMenu.setAttribute('aria-expanded', String(menuTerbuka));
        });
    }

    /* Kirim form saat pilihan berubah (dropdown urutan) */
    function pasangKirimOtomatis() {
        document.querySelectorAll('[data-kirim-otomatis]').forEach((pilihan) => {
            pilihan.addEventListener('change', () => pilihan.form.submit());
        });
    }

    /* Modal pop up */
    function pasangModal() {
        document.querySelectorAll('[data-buka-modal]').forEach((tombol) => {
            tombol.addEventListener('click', () => document.getElementById(tombol.dataset.bukaModal)?.showModal());
        });

        document.querySelectorAll('[data-tutup-modal]').forEach((tombol) => {
            tombol.addEventListener('click', () => tombol.closest('dialog').close());
        });

        // Buka lagi jika ada pesan validasi
        document.querySelector('dialog[data-buka-otomatis]')?.showModal();
    }

    pasangModal();
    pasangTombolMenu();
    pasangKirimOtomatis();
})();
