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

    /* Tutup menu Akun saat klik di luar atau tekan Esc */
    function pasangTutupMenuAkun() {
        document.querySelectorAll('[data-tutup-saat-klik-luar]').forEach((menu) => {
            document.addEventListener('click', (event) => {
                if (!menu.contains(event.target)) menu.open = false;
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') menu.open = false;
            });
        });
    }

    /* Form jual properti: klik grid untuk memilih, mengganti, atau menghapus foto */
    function pasangKelolaFoto() {
        const areaFoto = document.querySelector('[data-kelola-foto]');
        if (!areaFoto) return;

        const slotUtama = [...areaFoto.querySelectorAll('.photo-slot')];
        const barisFotoTambahan = areaFoto.querySelector('.extra-photos');
        const inputFotoBaru = document.getElementById('input-foto');
        const wadahPerubahan = areaFoto.querySelector('[data-perubahan-foto-lama]');
        const pemilihFoto = areaFoto.querySelector('[data-pemilih-foto]');
        const pesanGalat = areaFoto.querySelector('.photo-error');
        const modalFoto = document.getElementById('modal-kelola-foto');
        const maksimalFoto = Number(areaFoto.dataset.maksimal);
        const daftarFoto = JSON.parse(areaFoto.dataset.fotoLama);
        let fotoTerpilih = null;
        let fotoYangDiganti = null;

        const fotoAktif = () => daftarFoto.filter((foto) => !foto.dihapus);

        function buatInputTersembunyi(tipe, nama) {
            const input = document.createElement('input');
            input.type = tipe;
            input.name = nama;
            input.hidden = true;
            wadahPerubahan.append(input);
            return input;
        }

        // Samakan isi input form dengan foto yang terlihat di layar
        function sinkronkanForm() {
            const berkasBaru = new DataTransfer();
            wadahPerubahan.replaceChildren();

            daftarFoto.forEach((foto) => {
                if (!foto.id) {
                    berkasBaru.items.add(foto.berkas);
                } else if (foto.dihapus) {
                    buatInputTersembunyi('hidden', 'hapus_foto[]').value = foto.id;
                } else if (foto.berkas) {
                    const berkasPengganti = new DataTransfer();
                    berkasPengganti.items.add(foto.berkas);
                    buatInputTersembunyi('file', `ganti_foto[${foto.id}]`).files = berkasPengganti.files;
                }
            });
            inputFotoBaru.files = berkasBaru.files;
        }

        function bukaPemilih(fotoLamaDiganti = null) {
            fotoYangDiganti = fotoLamaDiganti;
            pemilihFoto.multiple = !fotoLamaDiganti;
            pemilihFoto.value = '';
            pemilihFoto.click();
        }

        function klikFoto(foto) {
            if (!foto) return bukaPemilih();

            fotoTerpilih = foto;
            modalFoto.querySelector('img').src = foto.url;
            modalFoto.showModal();
        }

        function gambarUlang() {
            const daftarAktif = fotoAktif();

            slotUtama.forEach((slot, indeks) => {
                const gambar = slot.querySelector('img');
                gambar.hidden = !daftarAktif[indeks];
                if (daftarAktif[indeks]) gambar.src = daftarAktif[indeks].url;
                slot.onclick = () => klikFoto(daftarAktif[indeks]);
            });

            // Foto ke-5 dan seterusnya, ditambah tombol tambah
            const kotakTambahan = daftarAktif.slice(4).map((foto) => {
                const kotak = document.createElement('button');
                const gambar = document.createElement('img');
                kotak.type = 'button';
                gambar.src = foto.url;
                gambar.alt = 'Foto tambahan';
                kotak.append(gambar);
                kotak.onclick = () => klikFoto(foto);
                return kotak;
            });

            if (daftarAktif.length >= 4 && daftarAktif.length < maksimalFoto) {
                const tombolTambah = document.createElement('button');
                tombolTambah.type = 'button';
                tombolTambah.textContent = '+ Tambah';
                tombolTambah.onclick = () => bukaPemilih();
                kotakTambahan.push(tombolTambah);
            }
            barisFotoTambahan.replaceChildren(...kotakTambahan);
        }

        function perbarui() {
            sinkronkanForm();
            gambarUlang();
        }

        pemilihFoto.addEventListener('change', () => {
            const pilihan = [...pemilihFoto.files];
            const berkasValid = pilihan.filter(
                (berkas) => ['image/jpeg', 'image/png', 'image/webp'].includes(berkas.type) && berkas.size <= 2 * 1024 * 1024
            );
            const sisaTempat = fotoYangDiganti ? 1 : maksimalFoto - fotoAktif().length;
            const berkasDipakai = berkasValid.slice(0, sisaTempat);

            pesanGalat.textContent =
                berkasDipakai.length < pilihan.length
                    ? `Sebagian foto dilewati: harus JPG, PNG, atau WEBP, maksimal 2 MB dan ${maksimalFoto} foto.`
                    : '';

            berkasDipakai.forEach((berkas) => {
                const dataBerkas = { berkas, url: URL.createObjectURL(berkas) };
                // Ganti tetap di posisi yang sama, tambah masuk ke urutan akhir
                if (fotoYangDiganti) Object.assign(fotoYangDiganti, dataBerkas);
                else daftarFoto.push(dataBerkas);
            });
            perbarui();
        });

        modalFoto.querySelector('[data-aksi-foto="ganti"]').addEventListener('click', () => {
            modalFoto.close();
            bukaPemilih(fotoTerpilih);
        });

        modalFoto.querySelector('[data-aksi-foto="hapus"]').addEventListener('click', () => {
            if (fotoTerpilih.id) fotoTerpilih.dihapus = true;
            else daftarFoto.splice(daftarFoto.indexOf(fotoTerpilih), 1);

            modalFoto.close();
            perbarui();
        });

        perbarui();
    }

    /* Label luas mengikuti kategori yang dipilih */
    function pasangLabelLuas() {
        const pilihanKategori = document.querySelector('[data-pilih-kategori]');
        const labelLuas = document.querySelector('[data-label-luas]');
        if (!pilihanKategori || !labelLuas) return;

        const perbaruiLabel = () => {
            const namaKategori = pilihanKategori.selectedOptions[0]?.dataset.nama;
            labelLuas.textContent = namaKategori === 'Tanah' ? 'Luas Tanah' : 'Luas Bangunan';
        };

        pilihanKategori.addEventListener('change', perbaruiLabel);
        perbaruiLabel();
    }

    /* Lokasi: pilih kabupaten/kota dulu, baru kecamatan */
    function pasangLokasiBaru() {
        const pilihanKota = document.querySelector('[data-pilih-kota]');
        const pilihanKecamatan = document.querySelector('[data-pilih-lokasi]');
        const isianBaru = document.querySelector('[data-lokasi-baru]');
        if (!pilihanKota || !pilihanKecamatan || !isianBaru) return;

        const semuaKecamatan = [...pilihanKecamatan.options];
        const { provinsi_baru: isianProvinsi, kota_baru: isianKota } = pilihanKota.form.elements;

        const perbaruiIsian = () => {
            const kotaBaru = pilihanKota.value === 'lainnya';
            const manual = pilihanKecamatan.value === 'lainnya';

            pilihanKecamatan.hidden = kotaBaru;
            isianBaru.hidden = !manual;
            isianBaru.disabled = !manual;
            isianProvinsi.hidden = isianKota.hidden = !kotaBaru;

            // Kota sudah dipilih: provinsi dan kota diisi otomatis
            if (manual && !kotaBaru) {
                const kota = pilihanKota.selectedOptions[0];
                isianProvinsi.value = kota.dataset.provinsi ?? '';
                isianKota.value = kota.dataset.nama ?? '';
            }
        };

        // Hanya tampilkan kecamatan milik kota yang dipilih
        const saringKecamatan = () => {
            const terpilih = pilihanKecamatan.value;
            const daftar = semuaKecamatan.filter(
                (opsi) => !opsi.dataset.kota || opsi.dataset.kota === pilihanKota.value
            );

            pilihanKecamatan.replaceChildren(...daftar);
            pilihanKecamatan.value = daftar.some((opsi) => opsi.value === terpilih) ? terpilih : '';
            if (pilihanKota.value === 'lainnya') pilihanKecamatan.value = 'lainnya';
            pilihanKecamatan.disabled = pilihanKota.value === '';
        };

        pilihanKota.addEventListener('change', () => {
            isianProvinsi.value = isianKota.value = '';
            pilihanKecamatan.value = '';
            saringKecamatan();
            perbaruiIsian();
        });
        pilihanKecamatan.addEventListener('change', perbaruiIsian);

        saringKecamatan();
        perbaruiIsian();
    }

    /* Pop up konfirmasi sebelum form dikirim */
    function pasangKonfirmasi() {
        const modalKonfirmasi = document.getElementById('modal-konfirmasi');
        if (!modalKonfirmasi) return;

        const pesanKonfirmasi = document.getElementById('pesan-konfirmasi');
        let formMenunggu = null;

        document.querySelectorAll('form[data-konfirmasi]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                formMenunggu = form;
                pesanKonfirmasi.textContent = form.dataset.konfirmasi;
                modalKonfirmasi.showModal();
            });
        });

        modalKonfirmasi.querySelector('[data-setujui]').addEventListener('click', (event) => {
            event.currentTarget.disabled = true; // cegah klik ganda
            formMenunggu?.submit();
        });
    }

    pasangKelolaFoto();
    pasangLokasiBaru();
    pasangLabelLuas();
    pasangKonfirmasi();
    pasangTutupMenuAkun();
    pasangPopupFoto();
    pasangGantiCaptcha();
    pasangLihatPassword();
    pasangModal();
    pasangTombolMenu();
    pasangKirimOtomatis();
})();
