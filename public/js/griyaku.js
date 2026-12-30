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

    pasangTombolMenu();
})();
