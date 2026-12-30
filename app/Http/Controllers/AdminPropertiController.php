<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Properti;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminPropertiController extends Controller
{
    private const JUMLAH_PROPERTI_PER_HALAMAN = 10;

    private const PILIHAN_STATUS = ['menunggu', 'aktif', 'ditolak'];

    public function index(Request $request)
    {
        $filter = $request->validate([
            'status' => ['nullable', Rule::in(self::PILIHAN_STATUS)],
            'kata_kunci' => ['nullable', 'string', 'max:100'],
        ]);
        $statusAktif = $filter['status'] ?? null;
        $kataKunci = $filter['kata_kunci'] ?? null;

        $daftarProperti = Properti::query()
            ->when($statusAktif, fn ($query) => $query->where('status_verifikasi', $statusAktif))
            ->when($kataKunci, fn ($query) => $query->where(
                fn ($query) => $query
                    ->where('judul', 'like', "%{$kataKunci}%")
                    ->orWhere('alamat', 'like', "%{$kataKunci}%")
                    ->orWhereRelation('user', 'nama', 'like', "%{$kataKunci}%")
            ))
            ->with(Properti::RELASI_KARTU)
            // Yang menunggu persetujuan tampil paling atas
            ->orderByRaw("status_verifikasi = 'menunggu' desc")
            ->latest()
            ->latest('id')
            ->paginate(self::JUMLAH_PROPERTI_PER_HALAMAN)
            ->withQueryString();

        // Halaman terakhir bisa kosong setelah data dihapus atau statusnya berubah
        if ($daftarProperti->currentPage() > $daftarProperti->lastPage()) {
            return redirect($daftarProperti->url($daftarProperti->lastPage()));
        }

        return view('admin.properti', [
            'daftarProperti' => $daftarProperti,
            'statusAktif' => $statusAktif,
            'kataKunci' => $kataKunci,
            'jumlahMenunggu' => Properti::where('status_verifikasi', 'menunggu')->count(),
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
        ]);
    }

    public function verifikasiProperti(Request $request, Properti $properti): RedirectResponse
    {
        $statusBaru = $request->validate(['status' => ['required', Rule::in(['aktif', 'ditolak'])]])['status'];

        $properti->forceFill(['status_verifikasi' => $statusBaru])->save();

        $hasil = $statusBaru === 'aktif' ? 'disetujui' : 'ditolak';

        return back()->with('pesanBerhasil', "Properti \"{$properti->judul}\" {$hasil}.");
    }

    public function hapusProperti(Properti $properti): RedirectResponse
    {
        $properti->delete(); // soft delete, sama seperti hapus oleh pemilik

        return back()->with('pesanBerhasil', 'Properti dihapus.');
    }
}
