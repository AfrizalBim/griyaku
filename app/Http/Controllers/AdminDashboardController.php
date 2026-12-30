<?php

namespace App\Http\Controllers;

use App\Models\JadwalSurvei;
use App\Models\Kategori;
use App\Models\Properti;
use App\Models\User;

class AdminDashboardController extends Controller
{
    private const JUMLAH_DATA_DITAMPILKAN = 5;

    public function index()
    {
        $queryMenunggu = Properti::where('status_verifikasi', 'menunggu');
        // Jadwal dari properti yang sudah dihapus tidak dihitung
        $querySurvei = JadwalSurvei::whereHas('properti');

        return view('admin.dashboard', [
            'daftarRingkasan' => [
                'Pengguna' => User::where('role', 'user')->count(),
                'Properti' => Properti::count(),
                'Menunggu Persetujuan' => (clone $queryMenunggu)->count(),
                'Survei Menunggu' => (clone $querySurvei)->where('status', 'menunggu')->count(),
            ],
            // Yang paling lama menunggu tampil paling atas
            'daftarPropertiMenunggu' => $queryMenunggu
                ->with(Properti::RELASI_KARTU)
                ->oldest()
                ->take(self::JUMLAH_DATA_DITAMPILKAN)
                ->get(),
            'daftarSurveiTerdekat' => $querySurvei
                ->whereIn('status', ['menunggu', 'disetujui'])
                ->where('waktu_survei', '>=', now())
                ->with(['user', 'properti'])
                ->orderBy('waktu_survei')
                ->take(self::JUMLAH_DATA_DITAMPILKAN)
                ->get(),
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
        ]);
    }
}
