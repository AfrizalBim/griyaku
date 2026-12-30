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

    /* Tombol mata: tampilkan atau sembunyikan password */
    function pasangLihatPassword() {
        document.querySelectorAll('[data-lihat-password]').forEach((tombol) => {
            tombol.addEventListener('click', () => {
                const inputPassword = document.getElementById(tombol.dataset.lihatPassword);
                const akanTampil = inputPassword.type === 'password';

                inputPassword.type = akanTampil ? 'text' : 'password';
                tombol.setAttribute('aria-pressed', String(akanTampil));
                tombol.setAttribute('aria-label', akanTampil ? 'Sembunyikan password' : 'Tampilkan password');
            });
        });
    }

    /* Ganti gambar captcha tanpa memuat ulang halaman */
    function pasangGantiCaptcha() {
        document.querySelectorAll('[data-ganti-captcha]').forEach((tombol) => {
            tombol.addEventListener('click', () => {
                const gambarCaptcha = document.getElementById(tombol.dataset.gantiCaptcha);

                // Parameter waktu agar browser tidak memakai gambar lama
                gambarCaptcha.src = `${gambarCaptcha.src.split('?')[0]}?t=${Date.now()}`;
                document.getElementById('captcha').value = '';
            });
        });
    }

    /* Pop up foto: klik gambar kartu untuk memperbesar */
    function pasangPopupFoto() {
        const modalFoto = document.getElementById('modal-foto');
        if (!modalFoto) return;

        const gambarBesar = modalFoto.querySelector('.lightbox-image');
        const penghitungFoto = modalFoto.querySelector('.lightbox-counter');
        const tombolGeser = modalFoto.querySelectorAll('[data-geser-foto]');
        let daftarUrlFoto = [];
        let judulFoto = '';
        let indeksAktif = 0;

        function tampilkanFoto(indeks) {
            // Setelah foto terakhir kembali ke foto pertama, dan sebaliknya
            indeksAktif = (indeks + daftarUrlFoto.length) % daftarUrlFoto.length;
            gambarBesar.src = daftarUrlFoto[indeksAktif];
            gambarBesar.alt = `${judulFoto} - foto ${indeksAktif + 1}`;
            penghitungFoto.textContent = `${indeksAktif + 1} / ${daftarUrlFoto.length}`;
        }

        document.querySelectorAll('[data-indeks-foto]').forEach((tombolFoto) => {
            tombolFoto.addEventListener('click', () => {
                const kumpulanFoto = tombolFoto.closest('[data-daftar-foto]');

                daftarUrlFoto = JSON.parse(kumpulanFoto.dataset.daftarFoto);
                judulFoto = kumpulanFoto.dataset.judulFoto;
                tombolGeser.forEach((tombol) => (tombol.hidden = daftarUrlFoto.length < 2));
                tampilkanFoto(Number(tombolFoto.dataset.indeksFoto));
                modalFoto.showModal();
            });
        });

        tombolGeser.forEach((tombol) => {
            tombol.addEventListener('click', () => tampilkanFoto(indeksAktif + Number(tombol.dataset.geserFoto)));
        });

        modalFoto.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') tampilkanFoto(indeksAktif - 1);
            if (event.key === 'ArrowRight') tampilkanFoto(indeksAktif + 1);
        });

        // Klik area gelap di luar gambar untuk menutup
        modalFoto.addEventListener('click', (event) => {
            if (event.target === modalFoto) modalFoto.close();
        });
    }

    pasangPopupFoto();
    pasangGantiCaptcha();
    pasangLihatPassword();
    pasangModal();
    pasangTombolMenu();
    pasangKirimOtomatis();
})();
