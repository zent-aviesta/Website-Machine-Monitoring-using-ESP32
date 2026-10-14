<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Maintenance - Welding Monitoring System</title>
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

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Master Aturan / Pemicu Maintenance</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahJadwal">
                + Tambah Jadwal
            </button>
        </div>

        <!-- Tabel Master Maintenance -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Target Running Hour</th>
                                <th>Judul Tindakan</th>
                                <th>Detail Tindakan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwalList as $index => $j)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="badge bg-primary fs-6">{{ $j->target_jam }} Jam</span></td>
                                    <td class="fw-bold">{{ $j->judul_tindakan }}</td>
                                    <td class="text-muted">{{ $j->detail_tindakan ?? '-' }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEditJadwal{{ $j->id }}">
                                            Edit
                                        </button>
                                        <form action="{{ route('jadwal-maintenance.destroy', $j->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus aturan maintenance ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Edit Jadwal -->
                                <div class="modal fade" id="modalEditJadwal{{ $j->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('jadwal-maintenance.update', $j->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Edit Pemicu Maintenance</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Target Jam (Running Hour)</label>
                                                        <input type="number" step="0.1" name="target_jam" class="form-control" value="{{ $j->target_jam }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Judul Tindakan</label>
                                                        <input type="text" name="judul_tindakan" class="form-control" value="{{ $j->judul_tindakan }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Detail Tindakan</label>
                                                        <textarea name="detail_tindakan" class="form-control" rows="3">{{ $j->detail_tindakan }}</textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada pemicu jadwal maintenance.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Jadwal -->
    <div class="modal fade" id="modalTambahJadwal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('jadwal-maintenance.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tambah Pemicu Maintenance Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Target Jam (Running Hour)</label>
                            <input type="number" step="0.1" name="target_jam" class="form-control" placeholder="Contoh: 100" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Judul Tindakan</label>
                            <input type="text" name="judul_tindakan" class="form-control" placeholder="Contoh: Pembersihan Nozzle & Stang Las" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Detail Tindakan</label>
                            <textarea name="detail_tindakan" class="form-control" rows="3" placeholder="Deskripsi rinci instruksi kerja..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Jadwal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>