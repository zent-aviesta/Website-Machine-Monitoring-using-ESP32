<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Mesin - Welding Monitoring System</title>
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
        <!-- Alert Sukses -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Daftar Mesin Las</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahMesin">
                + Tambah Mesin
            </button>
        </div>

        <!-- Tabel List Mesin -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Mesin</th>
                                <th>Nama Mesin</th>
                                <th>Status Terakhir</th>
                                <th>Total Running Hour</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mesinList as $index => $m)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><span class="badge bg-secondary fs-6">{{ $m->kode_mesin }}</span></td>
                                    <td>{{ $m->nama_mesin }}</td>
                                    <td>
                                        @if($m->status == 'ON')
                                            <span class="badge bg-success">ON</span>
                                        @elseif($m->status == 'OFF')
                                            <span class="badge bg-warning text-dark">OFF</span>
                                        @else
                                            <span class="badge bg-danger">DEVICE OFF</span>
                                        @endif
                                    </td>
                                    <td><strong>{{ $m->total_jam_kerja }}</strong> Jam</td>
                                    <td>
                                        <!-- Tombol Edit -->
                                        <button class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#modalEditMesin{{ $m->id }}">
                                            Edit
                                        </button>

                                        <!-- Form Hapus -->
                                        <form action="{{ route('mesin.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus mesin ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Modal Edit Mesin -->
                                <div class="modal fade" id="modalEditMesin{{ $m->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('mesin.update', $m->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Edit Mesin: {{ $m->kode_mesin }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Nama Mesin</label>
                                                        <input type="text" name="nama_mesin" class="form-control" value="{{ $m->nama_mesin }}" required>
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
                                    <td colspan="6" class="text-center text-muted py-4">Belum ada data mesin las.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Mesin -->
    <div class="modal fade" id="modalTambahMesin" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('mesin.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Tambah Mesin Las Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Kode Mesin (Unik)</label>
                            <input type="text" name="kode_mesin" class="form-control" placeholder="Contoh: WELD_02" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Mesin</label>
                            <input type="text" name="nama_mesin" class="form-control" placeholder="Contoh: Mesin Las SMAW Bengkel A" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Tambah Mesin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>