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

    pasangTombolMenu();
    pasangKirimOtomatis();
})();
