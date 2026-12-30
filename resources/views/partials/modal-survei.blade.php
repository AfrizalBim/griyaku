<dialog class="modal" id="modal-survei" aria-labelledby="judul-modal-survei" @if ($errors->any() || session('bukaModalSurvei')) data-buka-otomatis @endif>
    <div class="modal-head">
        <h2 id="judul-modal-survei">Jadwalkan Survei</h2>
        <button type="button" class="modal-close" data-tutup-modal aria-label="Tutup">&times;</button>
    </div>
    <p>{{ $properti->judul }}</p>

    <form method="post" action="{{ route('properti.survei', $properti) }}" class="modal-form">
        @csrf
        <label>
            Tanggal
            <input type="date" name="tanggal_survei" value="{{ old('tanggal_survei') }}" min="{{ now()->addDay()->toDateString() }}" required>
        </label>
        <label>
            Jam (08.00 - 17.00)
            <input type="time" name="jam_survei" value="{{ old('jam_survei', '09:00') }}" min="08:00" max="17:00" required>
        </label>
        <label>
            Catatan (opsional)
            <textarea name="catatan" rows="3" maxlength="255">{{ old('catatan') }}</textarea>
        </label>

        @foreach ($errors->all() as $pesanGalat)
            <p class="form-error">{{ $pesanGalat }}</p>
        @endforeach

        <button class="btn">Kirim Jadwal</button>
    </form>
</dialog>
