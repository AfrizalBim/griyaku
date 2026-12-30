@extends('layouts.app')

@section('content')
<div class="admin-layout">
    @include('admin.sidebar')

    <section class="admin-content">
        <h1>Dashboard</h1>

        <div class="admin-stats">
            @foreach ($daftarRingkasan as $label => $jumlah)
                <div><strong>{{ $jumlah }}</strong> {{ $label }}</div>
            @endforeach
        </div>

        <h2>Properti Menunggu Persetujuan</h2>
        <div class="admin-table">
            <table>
                <thead>
                    <tr><th>Judul</th><th>Kategori</th><th>Penjual</th><th>Harga</th><th>Dikirim</th></tr>
                </thead>
                <tbody>
                    @forelse ($daftarPropertiMenunggu as $properti)
                        <tr>
                            <td>{{ $properti->judul }}</td>
                            <td>{{ $properti->kategori->nama }}</td>
                            <td>{{ $properti->user->nama }}</td>
                            <td>{{ $properti->harga_singkat }}</td>
                            <td>{{ $properti->created_at->locale('id')->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Tidak ada properti yang menunggu persetujuan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h2>Jadwal Survei Terdekat</h2>
        <div class="admin-table">
            <table>
                <thead>
                    <tr><th>Waktu</th><th>Properti</th><th>Pemohon</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($daftarSurveiTerdekat as $jadwal)
                        <tr>
                            <td>{{ $jadwal->waktu_survei->locale('id')->translatedFormat('d F Y - H.i') }}</td>
                            <td>{{ $jadwal->properti->judul }}</td>
                            <td>{{ $jadwal->user->nama }}</td>
                            <td><span class="status status-{{ $jadwal->status }}">{{ ucfirst($jadwal->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Belum ada jadwal survei mendatang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
