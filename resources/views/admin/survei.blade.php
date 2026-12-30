@extends('layouts.app')

@section('content')
<div class="admin-layout">
    @include('admin.sidebar')

    <section class="admin-content">
        <h1>Jadwal Survei</h1>

        @if (session('pesanBerhasil'))
            <p class="success-message" role="status">{{ session('pesanBerhasil') }}</p>
        @endif

        <nav class="tabs admin-tabs" aria-label="Status jadwal">
            @foreach (['', ...$daftarStatus] as $status)
                <a href="{{ route('admin.survei.index', array_filter(['status' => $status, 'kata_kunci' => $kataKunci])) }}"
                   @class(['active' => ($statusAktif ?? '') === $status])>
                    {{ $status ? ucfirst($status) : 'Semua' }}
                    @if ($status === 'menunggu' && $jumlahMenunggu)
                        <span class="tab-count">{{ $jumlahMenunggu }}</span>
                    @endif
                </a>
            @endforeach
        </nav>

        <form method="get" action="{{ route('admin.survei.index') }}" class="admin-search">
            @if ($statusAktif)
                <input type="hidden" name="status" value="{{ $statusAktif }}">
            @endif
            <input type="search" name="kata_kunci" value="{{ $kataKunci }}" maxlength="100" placeholder="Cari properti atau pemohon" aria-label="Cari jadwal survei">
            <button class="btn admin-button">Cari</button>
        </form>

        <div class="admin-table">
            <table>
                <thead>
                    <tr><th>Waktu</th><th>Properti</th><th>Pemohon</th><th>Catatan</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($daftarJadwal as $jadwal)
                        @php
                            $properti = $jadwal->properti;
                            $daftarAksi = match (true) {
                                $jadwal->status === 'menunggu' && $jadwal->waktu_survei->isFuture() && ! $properti->sedangTampil()
                                    => ['disetujui' => ['Setujui', ''], 'ditolak' => ['Tolak', 'btn-danger'], 'batal' => ['Batalkan', 'btn-danger']],
                                $jadwal->status === 'menunggu' => ['ditolak' => ['Tolak', 'btn-danger'], 'batal' => ['Batalkan', 'btn-danger']],
                                $jadwal->status === 'disetujui' && $jadwal->waktu_survei->isPast()
                                    => ['selesai' => ['Tandai Selesai', ''], 'batal' => ['Batalkan', 'btn-danger']],
                                $jadwal->status === 'disetujui' => ['batal' => ['Batalkan', 'btn-danger']],
                                default => [],
                            };
                        @endphp
                        <tr>
                            <td>
                                {{ $jadwal->waktu_survei->locale('id')->translatedFormat('d F Y') }}
                                <small>{{ $jadwal->waktu_survei->format('H.i') }}</small>
                            </td>
                            <td>
                                {{ $properti->judul }}
                                <small>Penjual: {{ $properti->user->nama }}{{ $properti->trashed() ? ' (properti dihapus)' : '' }}</small>
                            </td>
                            <td>
                                {{ $jadwal->user->nama }}
                                <small>{{ $jadwal->user->no_telp }}</small>
                            </td>
                            <td>{{ $jadwal->catatan ?? '-' }}</td>
                            <td><span class="status status-{{ $jadwal->status }}">{{ ucfirst($jadwal->status) }}</span></td>
                            <td>
                                <div class="admin-actions admin-actions-wrap">
                                    @foreach ($daftarAksi as $statusBaru => [$label, $kelas])
                                        <form method="post" action="{{ route('admin.survei.status', $jadwal) }}" data-konfirmasi="{{ $label }} jadwal survei ini?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $statusBaru }}">
                                            <button class="btn admin-button {{ $kelas }}">{{ $label }}</button>
                                        </form>
                                    @endforeach
                                    <form method="post" action="{{ route('admin.survei.hapus', $jadwal) }}" data-konfirmasi="Hapus jadwal survei ini secara permanen?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger admin-button">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Jadwal survei tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $daftarJadwal->onEachSide(1)->links('partials.pagination-angka') }}
    </section>
</div>
@endsection
