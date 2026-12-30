@php
    $idModal = $pengguna ? "modal-pengguna-{$pengguna->id}" : 'modal-tambah-pengguna';
    // Isian lama dan pesan galat hanya untuk pop up yang baru dikirim
    $modalGagal = old('modal') === $idModal;
    $isian = fn (string $nama) => $modalGagal ? old($nama) : $pengguna?->$nama;
    $akunSendiri = $pengguna?->is(auth()->user()) ?? false;
@endphp

<dialog class="modal" id="{{ $idModal }}" aria-labelledby="judul-{{ $idModal }}" @if ($modalGagal && $errors->any()) data-buka-otomatis @endif>
    <div class="modal-head">
        <h2 id="judul-{{ $idModal }}">{{ $pengguna ? 'Edit Pengguna' : 'Tambah Pengguna' }}</h2>
        <button type="button" class="modal-close" data-tutup-modal aria-label="Tutup">&times;</button>
    </div>

    <form method="post" action="{{ $pengguna ? route('admin.pengguna.perbarui', $pengguna) : route('admin.pengguna.simpan') }}" class="modal-form">
        @csrf
        @if ($pengguna) @method('PUT') @endif
        <input type="hidden" name="modal" value="{{ $idModal }}">

        <label>
            Nama
            <input type="text" name="nama" value="{{ $isian('nama') }}" maxlength="100" required>
        </label>
        <label>
            Email
            <input type="email" name="email" value="{{ $isian('email') }}" maxlength="150" required>
        </label>
        <label>
            No. Telepon
            <input type="tel" name="no_telp" value="{{ $isian('no_telp') }}" maxlength="20" required>
        </label>
        <label>
            Role
            <select name="role" @disabled($akunSendiri)>
                <option value="user" @selected($isian('role') !== 'admin')>User</option>
                <option value="admin" @selected($akunSendiri || $isian('role') === 'admin')>Admin</option>
            </select>
        </label>
        <label>
            {{ $pengguna ? 'Password Baru (kosongkan jika tidak diganti)' : 'Password' }}
            <input type="password" name="password" minlength="8" autocomplete="new-password" @required(! $pengguna)>
        </label>

        @if ($modalGagal)
            @foreach ($errors->all() as $pesanGalat)
                <p class="form-error" role="alert">{{ $pesanGalat }}</p>
            @endforeach
        @endif

        <button class="btn">Simpan</button>
    </form>
</dialog>
