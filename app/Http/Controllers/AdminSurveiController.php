<?php

namespace App\Http\Controllers;

use App\Models\JadwalSurvei;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminSurveiController extends Controller
{
    private const JUMLAH_JADWAL_PER_HALAMAN = 10;

    private const PILIHAN_STATUS = ['menunggu', 'disetujui', 'ditolak', 'selesai', 'batal'];

    public function index(Request $request)
    {
        $filter = $request->validate([
            'status' => ['nullable', Rule::in(self::PILIHAN_STATUS)],
            'kata_kunci' => ['nullable', 'string', 'max:100'],
        ]);
        $statusAktif = $filter['status'] ?? null;
        $kataKunci = $filter['kata_kunci'] ?? null;

        $daftarJadwal = JadwalSurvei::query()
            ->when($statusAktif, fn ($query) => $query->where('status', $statusAktif))
            ->when($kataKunci, fn ($query) => $query->where(
                fn ($query) => $query
                    ->whereHas('properti', fn ($query) => $query->withTrashed()->where('judul', 'like', "%{$kataKunci}%"))
                    ->orWhereRelation('user', 'nama', 'like', "%{$kataKunci}%")
            ))
            ->with([
                'user',
                // Properti yang sudah dihapus tetap ditampilkan di riwayat
                'properti' => fn ($query) => $query->withTrashed()->with('user'),
            ])
            ->orderByRaw("status = 'menunggu' desc")
            ->orderByDesc('waktu_survei')
            ->orderByDesc('id')
            ->paginate(self::JUMLAH_JADWAL_PER_HALAMAN)
            ->withQueryString();

        // Halaman terakhir bisa kosong setelah data dihapus atau statusnya berubah
        if ($daftarJadwal->currentPage() > $daftarJadwal->lastPage()) {
            return redirect($daftarJadwal->url($daftarJadwal->lastPage()));
        }

        return view('admin.survei', [
            'daftarJadwal' => $daftarJadwal,
            'daftarStatus' => self::PILIHAN_STATUS,
            'statusAktif' => $statusAktif,
            'kataKunci' => $kataKunci,
            'jumlahMenunggu' => JadwalSurvei::where('status', 'menunggu')->count(),
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
        ]);
    }

    public function ubahStatusJadwal(Request $request, JadwalSurvei $jadwalSurvei): RedirectResponse
    {
        $statusBaru = $request->validate(['status' => ['required', Rule::in(['disetujui', 'ditolak', 'selesai', 'batal'])]])['status'];

        // Aturan perubahan sama dengan halaman SurveiKu
        $perubahanDiizinkan = match ($statusBaru) {
            // Jadwal untuk properti yang sudah dihapus tidak bisa disetujui
            'disetujui' => $jadwalSurvei->status === 'menunggu' && $jadwalSurvei->waktu_survei->isFuture() && (bool) $jadwalSurvei->properti?->sedangTampil(),
            'ditolak' => $jadwalSurvei->status === 'menunggu',
            'selesai' => $jadwalSurvei->status === 'disetujui' && $jadwalSurvei->waktu_survei->isPast(),
            'batal' => in_array($jadwalSurvei->status, ['menunggu', 'disetujui']),
        };
        abort_unless($perubahanDiizinkan, 422);

        $jadwalSurvei->forceFill(['status' => $statusBaru])->save();

        return back()->with('pesanBerhasil', "Jadwal survei {$statusBaru}.");
    }

    public function hapusJadwal(JadwalSurvei $jadwalSurvei): RedirectResponse
    {
        $jadwalSurvei->delete();

        return back()->with('pesanBerhasil', 'Jadwal survei dihapus.');
    }
}
