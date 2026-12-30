@extends('layouts.app')

@section('content')
<div class="admin-layout">
    @include('admin.sidebar')

    <section class="admin-content">
        <div class="section-head">
            <h1>Data Pengguna</h1>
            <button type="button" class="btn admin-button" data-buka-modal="modal-tambah-pengguna">Tambah Pengguna</button>
        </div>

        @if (session('pesanBerhasil'))
            <p class="success-message" role="status">{{ session('pesanBerhasil') }}</p>
        @endif
        @if (session('pesanGalat'))
            <p class="form-error" role="alert">{{ session('pesanGalat') }}</p>
        @endif

        <form method="get" action="{{ route('admin.pengguna.index') }}" class="admin-search">
            <input type="search" name="kata_kunci" value="{{ $kataKunci }}" maxlength="100" placeholder="Cari nama, email, atau no. telp" aria-label="Cari pengguna">
            <button class="btn admin-button">Cari</button>
        </form>

        <div class="admin-table">
            <table>
                <thead>
                    <tr><th>Nama</th><th>Email</th><th>No. Telp</th><th>Role</th><th>Properti</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($daftarPengguna as $pengguna)
                        <tr>
                            <td>{{ $pengguna->nama }}</td>
                            <td>{{ $pengguna->email }}</td>
                            <td>{{ $pengguna->no_telp }}</td>
                            <td><span @class(['status', 'status-disetujui' => $pengguna->isAdmin()])>{{ ucfirst($pengguna->role) }}</span></td>
                            <td>{{ $pengguna->properti_count }}</td>
                            <td>
                                <div class="admin-actions">
                                    <button type="button" class="btn admin-button" data-buka-modal="modal-pengguna-{{ $pengguna->id }}">Edit</button>
                                    @unless ($pengguna->is(auth()->user()))
                                        <form method="post" action="{{ route('admin.pengguna.hapus', $pengguna) }}" data-konfirmasi="Hapus pengguna {{ $pengguna->nama }}?">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger admin-button">Hapus</button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Pengguna tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $daftarPengguna->onEachSide(1)->links('partials.pagination-angka') }}
    </section>
</div>

@include('admin.modal-pengguna', ['pengguna' => null])
@foreach ($daftarPengguna as $pengguna)
    @include('admin.modal-pengguna')
@endforeach
@endsection
