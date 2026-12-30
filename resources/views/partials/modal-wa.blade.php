<dialog class="modal confirm-modal" id="modal-wa" aria-labelledby="pesan-wa" @if (session('bukaModalWa')) data-buka-otomatis @endif>
    <p id="pesan-wa">Lanjutkan ke WhatsApp untuk bertanya kepada {{ $properti->user->nama }}?</p>
    <div class="confirm-actions">
        <button type="button" class="confirm-cancel" data-tutup-modal>Batal</button>
        {{-- Dibuka di tab baru agar halaman ini tetap terbuka --}}
        <a href="{{ $properti->ambilTautanTanyaPenjual() }}" class="btn" target="_blank" rel="noopener" data-tutup-modal>Ya, lanjutkan</a>
    </div>
</dialog>
