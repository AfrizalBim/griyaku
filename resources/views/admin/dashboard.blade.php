@extends('layouts.app')

@section('content')
<div class="admin-layout">
    @include('admin.sidebar')

    <section class="admin-content">
        <h1>Dashboard</h1>

        @if (session('pesanBerhasil'))
            <p class="success-message" role="status">{{ session('pesanBerhasil') }}</p>
        @endif

        <div class="admin-stats">
            @foreach ($daftarRingkasan as $label => $jumlah)
                <div><strong>{{ $jumlah }}</strong> {{ $label }}</div>
            @endforeach
        </div>

        <h2>Properti Menunggu Persetujuan</h2>
        <div class="admin-table">
            <table>
                <thead>
                    <tr><th>Judul</th><th>Kategori</th><th>Penjual</th><th>Harga</th><th>Dikirim</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($daftarPropertiMenunggu as $properti)
                        <tr>
                            <td>{{ $properti->judul }}</td>
                            <td>{{ $properti->kategori->nama }}</td>
                            <td>{{ $properti->user->nama }}</td>
                            <td>{{ $properti->harga_singkat }}</td>
                            <td>{{ $properti->created_at->locale('id')->diffForHumans() }}</td>
                            <td>
                                <div class="admin-actions">
                                    <button type="button" class="btn btn-outline admin-button" data-buka-modal="modal-properti-{{ $properti->id }}">Detail</button>
                                    @foreach (['aktif' => ['Setujui', ''], 'ditolak' => ['Tolak', 'btn-danger']] as $status => [$label, $kelas])
                                        <form method="post" action="{{ route('admin.properti.verifikasi', $properti) }}" data-konfirmasi="{{ $label }} properti ini?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button class="btn admin-button {{ $kelas }}">{{ $label }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Tidak ada properti yang menunggu persetujuan.</td></tr>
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

@foreach ($daftarPropertiMenunggu as $properti)
    @include('admin.modal-properti')
@endforeach
@endsection
