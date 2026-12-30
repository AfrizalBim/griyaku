@extends('layouts.app')

@section('content')
<div class="admin-layout">
    @include('admin.sidebar')

    <section class="admin-content">
        <h1>Data Properti</h1>

        @if (session('pesanBerhasil'))
            <p class="success-message" role="status">{{ session('pesanBerhasil') }}</p>
        @endif

        <nav class="tabs" aria-label="Status verifikasi">
            @foreach (['' => 'Semua', 'menunggu' => 'Menunggu', 'aktif' => 'Aktif', 'ditolak' => 'Ditolak'] as $status => $label)
                <a href="{{ route('admin.properti.index', array_filter(['status' => $status, 'kata_kunci' => $kataKunci])) }}"
                   @class(['active' => ($statusAktif ?? '') === $status])>
                    {{ $label }}
                    @if ($status === 'menunggu' && $jumlahMenunggu)
                        <span class="tab-count">{{ $jumlahMenunggu }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <form method="get" action="{{ route('admin.properti.index') }}" class="admin-search">
            @if ($statusAktif)
                <input type="hidden" name="status" value="{{ $statusAktif }}">
            @endif
            <input type="search" name="kata_kunci" value="{{ $kataKunci }}" maxlength="100" placeholder="Cari judul, alamat, atau penjual" aria-label="Cari properti">
            <button class="btn admin-button">Cari</button>
        </form>

        <div class="admin-table">
            <table>
                <thead>
                    <tr><th>Properti</th><th>Penjual</th><th>Harga</th><th>Verifikasi</th><th>Penjualan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($daftarProperti as $properti)
                        <tr>
                            <td>
                                <div class="admin-property">
                                    <img src="{{ $properti->foto->first()?->url ?? $properti->kategori->gambar_url }}" alt="" loading="lazy">
                                    <div>
                                        {{ $properti->judul }}
                                        <small>{{ $properti->kategori->nama }}, {{ $properti->kecamatan->kota->nama }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $properti->user->nama }}</td>
                            <td>{{ $properti->harga_singkat }}</td>
                            <td><span class="status status-{{ $properti->status_verifikasi }}">{{ ucfirst($properti->status_verifikasi) }}</span></td>
                            <td>{{ ucfirst($properti->status_jual) }}</td>
                            <td>
                                <button type="button" class="btn admin-button" data-buka-modal="modal-properti-{{ $properti->id }}">Detail</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Properti tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $daftarProperti->onEachSide(1)->links('partials.pagination-angka') }}
    </section>
</div>

@foreach ($daftarProperti as $properti)
    @include('admin.modal-properti')
@endforeach
@endsection
