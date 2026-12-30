<?php

namespace App\Http\Controllers;

use App\Models\JadwalSurvei;
use App\Models\Properti;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalSurveiController extends Controller
{
    public function bukaFormJadwal(Properti $properti): RedirectResponse
    {
        return redirect()->route('properti.detail', $properti)->with('bukaModalSurvei', true);
    }

    public function simpanJadwal(Request $request, Properti $properti): RedirectResponse
    {
        // Hanya iklan yang tampil, dan bukan milik sendiri
        abort_unless(Properti::tampil()->whereKey($properti->id)->exists(), 404);
        abort_if($properti->user_id === $request->user()->id, 403);

        $dataJadwal = $request->validate(
            [
                'tanggal_survei' => ['required', 'date_format:Y-m-d', 'after:today'],
                'jam_survei' => ['required', 'date_format:H:i', 'after_or_equal:08:00', 'before_or_equal:17:00'],
                'catatan' => ['nullable', 'string', 'max:255'],
            ],
            [
                'tanggal_survei.required' => 'Pilih tanggal survei.',
                'tanggal_survei.after' => 'Tanggal survei paling cepat besok.',
                'jam_survei.*' => 'Pilih jam antara 08.00 dan 17.00.',
                'catatan.max' => 'Catatan maksimal 255 karakter.',
            ]
        );

        DB::transaction(function () use ($request, $properti, $dataJadwal) {
            // Kunci baris properti agar klik ganda tidak membuat dua jadwal
            Properti::whereKey($properti->id)->lockForUpdate()->first();

            if (JadwalSurvei::ambilJadwalAktif($request->user()->id, $properti->id)) {
                return;
            }

            $jadwalSurvei = new JadwalSurvei([
                'properti_id' => $properti->id,
                'waktu_survei' => "{$dataJadwal['tanggal_survei']} {$dataJadwal['jam_survei']}",
                'catatan' => $dataJadwal['catatan'] ?? null,
            ]);
            $jadwalSurvei->user()->associate($request->user());
            $jadwalSurvei->save();
        });

        return redirect()->route('properti.detail', $properti);
    }
}
