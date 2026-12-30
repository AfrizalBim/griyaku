<aside class="admin-sidebar">
    <h2>Dashboard Admin</h2>
    <nav aria-label="Menu admin">
        <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Dashboard</a>
        <a href="{{ route('admin.pengguna.index') }}" @class(['active' => request()->routeIs('admin.pengguna.*')])>Data Pengguna</a>
        {{-- Halaman di bawah ini belum dibuat --}}
        <a href="#">Data Properti</a>
        <a href="#">Jadwal Survei</a>
    </nav>
</aside>
