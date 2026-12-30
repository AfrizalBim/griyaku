<?php

namespace App\Http\Controllers;

use App\Models\JadwalSurvei;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SurveikuController extends Controller
{
    private const JUMLAH_JADWAL_PER_HALAMAN = 10;

    public function tampilkanDaftar(Request $request)
    {
        $idPengguna = $request->user()->id;
        $tabAktif = $request->query('tab') === 'masuk' ? 'masuk' : 'diajukan';

        // diajukan: saya sebagai pembeli. masuk: pembeli lain ke properti saya.
        $queryDiajukan = JadwalSurvei::where('user_id', $idPengguna);
        $queryMasuk = JadwalSurvei::whereHas('properti', fn ($query) => $query->where('user_id', $idPengguna));

        $daftarJadwal = (clone ($tabAktif === 'masuk' ? $queryMasuk : $queryDiajukan))
            ->with([
                'user',
                // Properti yang sudah dihapus tetap ditampilkan di riwayat
                'properti' => fn ($query) => $query->withTrashed()->with(['kategori', 'foto']),
            ])
            ->orderByRaw("status = 'menunggu' desc")
            ->orderByDesc('waktu_survei')
            ->paginate(self::JUMLAH_JADWAL_PER_HALAMAN)
            ->withQueryString();

        return view('surveiku.index', [
            'tabAktif' => $tabAktif,
            'daftarJadwal' => $daftarJadwal,
            'jumlahMenungguVerifikasi' => $queryMasuk->where('status', 'menunggu')->count(),
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
        ]);
    }

    // Pemilik properti: setujui, tolak, atau tandai selesai
    public function verifikasiJadwal(Request $request, JadwalSurvei $jadwalSurvei): RedirectResponse
    {
        abort_unless($jadwalSurvei->properti?->user_id === $request->user()->id, 403);

        $statusBaru = $request->validate(['status' => ['required', 'in:disetujui,ditolak,selesai']])['status'];
        $perubahanDiizinkan = match ($statusBaru) {
            'disetujui' => $jadwalSurvei->status === 'menunggu' && $jadwalSurvei->waktu_survei->isFuture() && $jadwalSurvei->properti->sedangTampil(),
            'ditolak' => $jadwalSurvei->status === 'menunggu',
            'selesai' => $jadwalSurvei->status === 'disetujui' && $jadwalSurvei->waktu_survei->isPast(),
        };
        abort_unless($perubahanDiizinkan, 422);

        $jadwalSurvei->forceFill(['status' => $statusBaru])->save();

        return back()->with('pesanBerhasil', "Jadwal survei {$statusBaru}.");
    }

    // Pembeli: batalkan jadwal miliknya
    public function batalkanJadwal(Request $request, JadwalSurvei $jadwalSurvei): RedirectResponse
    {
        abort_unless($jadwalSurvei->user_id === $request->user()->id, 403);
        abort_unless(in_array($jadwalSurvei->status, ['menunggu', 'disetujui']), 422);

        $jadwalSurvei->forceFill(['status' => 'batal'])->save();

        return back()->with('pesanBerhasil', 'Jadwal survei dibatalkan.');
    }
}
