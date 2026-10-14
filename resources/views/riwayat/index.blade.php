<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Maintenance - Welding Monitoring System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar (Menggunakan 'navbar' saja tanpa 'navbar-expand-*' agar selalu bertoggler) -->
    <nav class="navbar navbar-dark bg-dark sticky-top">
        <div class="container-fluid px-4">
            <!-- Brand / Judul Utama -->
            <a class="navbar-brand fw-bold" href="{{ url('/dashboard') }}">WELDING MONITORING SYSTEM</a>
            
            <!-- Tombol Toggler (Selalu Tampak) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <!-- Menu Navigation Links (Selalu Terlipat Dalam Toggler) -->
            <div class="collapse navbar-collapse mt-2" id="navbarNavDropdown">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('mesin*') ? 'active' : '' }}" href="{{ route('mesin.index') }}">
                            List Mesin
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('jadwal-maintenance*') ? 'active' : '' }}" href="{{ route('jadwal-maintenance.index') }}">
                            List Jadwal Maintenance
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('riwayat-maintenance*') ? 'active' : '' }}" href="{{ route('riwayat-maintenance.index') }}">
                            List Riwayat Maintenance
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Request::is('riwayat-jam-kerja*') ? 'active' : '' }}" href="{{ route('riwayat-jam-kerja.index') }}">
                            Riwayat Jam Kerja Mesin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <h4 class="fw-bold mb-3">Log Riwayat Maintenance Mesin</h4>

        <!-- Tabel Riwayat Maintenance -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Mesin</th>
                                <th>Target Jam</th>
                                <th>Tindakan</th>
                                <th>Status</th>
                                <th>Waktu Muncul</th>
                                <th>Waktu Selesai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatList as $index => $r)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="badge bg-secondary fs-6">{{ $r->kode_mesin }}</span></td>
                                    <td><strong>{{ $r->target_jam }} Jam</strong></td>
                                    <td>
                                        <div class="fw-bold">{{ $r->judul_tindakan }}</div>
                                        <small class="text-muted">{{ $r->detail_tindakan }}</small>
                                    </td>
                                    <td>
                                        @if($r->status == 'PENDING')
                                            <span class="badge bg-danger">PENDING</span>
                                        @else
                                            <span class="badge bg-success">DONE</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($r->created_at)->format('d M Y, H:i') }}</td>
                                    <td>
                                        {{ $r->waktu_selesai ? \Carbon\Carbon::parse($r->waktu_selesai)->format('d M Y, H:i') : '-' }}
                                    </td>
                                    <td>
                                        @if($r->status == 'PENDING')
                                            <form action="{{ route('riwayat-maintenance.complete', $r->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success me-1">✓ Selesai</button>
                                            </form>
                                        @endif

                                        <form action="{{ route('riwayat-maintenance.destroy', $r->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus catatan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Belum ada riwayat maintenance.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>