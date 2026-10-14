<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Monitoring Hour Meter Mesin Las</title>
        <!-- Bootstrap 5 CSS CDN -->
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
            
            <!-- Summary Cards & Machine Status -->
            <!-- Total Jam Kerja Seluruh Sistem -->
            <div class="mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted fw-bold">TOTAL AKUMULASI JAM KERJA</h6>
                        <h2 class="text-primary fw-bold mb-0">{{ $totalJamSemua }} <small class="fs-6 text-muted">Jam</small></h2>
                    </div>
                </div>
            </div>
            <div class="row g-3 mb-4">

                <!-- Status Mesin & Maintenance Level -->
                @foreach($mesinList as $m)
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100 {{ $m->pending_maintenance->count() > 0 ? 'border-start border-danger border-4' : '' }}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="fw-bold mb-0">{{ $m->kode_mesin }}</h5>
                                    <small class="text-muted">{{ $m->nama_mesin }}</small>
                                </div>
                                @if($m->status == 'ON')
                                    <span class="badge bg-success fs-6">ON</span>
                                @elseif($m->status == 'OFF')
                                    <span class="badge bg-warning text-dark fs-6">OFF</span>
                                @else
                                    <span class="badge bg-danger fs-6">DEVICE OFF</span>
                                @endif
                            </div>

                            <hr class="my-2">

                            <!-- Total Jam Kerja Individual Mesin -->
                            <div class="d-flex justify-content-between align-items-center my-2">
                                <small class="text-muted">Total Running Hour:</small>
                                <span class="fw-bold fs-5 text-dark">{{ $m->total_jam_kerja }} Jam</span>
                            </div>

                            <!-- List Peringatan Maintenance Aktif -->
                            @if($m->pending_maintenance->count() > 0)
                                <div class="alert alert-danger p-2 mt-3 mb-0">
                                    <strong class="d-block mb-1">⚠️ PERINGATAN MAINTENANCE:</strong>
                                    @foreach($m->pending_maintenance as $item)
                                        <div class="bg-white p-2 rounded text-dark mb-2 shadow-sm">
                                            <div class="fw-bold text-danger">[{{ $item->target_jam }} Jam] {{ $item->judul_tindakan }}</div>
                                            <small class="d-block text-muted">{{ $item->detail_tindakan }}</small>
                                            
                                            <!-- Form Tombol Selesai / Hapus Peringatan -->
                                            <form action="{{ route('maintenance.complete', $item->id) }}" method="POST" class="mt-2 text-end">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    ✓ Selesai & Hapus Peringatan
                                                </button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-success p-2 mt-3 mb-0 text-center">
                                    <small>✓ Kondisi Mesin Baik (Tidak Ada Peringatan)</small>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Tabel Riwayat Log Aktivitas -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">
                    <h5 class="card-title mb-0">Riwayat Aktivitas Mesin</h5>
                </div>
                <div class="card-body p-0">
                    <!-- Wrapper dengan Scrollable & Batas Tinggi Maksimal -->
                    <div class="table-responsive" style="max-height: 420px; overflow-y: auto;">
                        <table class="table table-striped table-hover mb-0 align-middle">
                            <!-- Header Tabel Tetap Tampak di Atas Saat Di-scroll (Sticky Header) -->
                            <thead class="table-light" style="position: sticky; top: 0; z-index: 1;">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Mesin</th>
                                    <th>Status</th>
                                    <th>Durasi (Detik)</th>
                                    <th>Waktu Log</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $index => $log)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><span class="badge bg-secondary">{{ $log->kode_mesin }}</span></td>
                                        <td>
                                            @if($log->status_mesin == 'ON')
                                                <span class="badge bg-success">ON</span>
                                            @elseif($log->status_mesin == 'OFF')
                                                <span class="badge bg-warning text-dark">OFF</span>
                                            @else
                                                <span class="badge bg-danger">DEVICE OFF</span>
                                            @endif
                                        </td>
                                        <td>{{ $log->durasi_detik }} detik</td>
                                        <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y, H:i:s') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-3">Belum ada riwayat aktivitas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
        <!-- Script bootstrap -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Script Auto Refresh Halaman tiap 5 detik untuk cek data baru -->
        <script>
            setTimeout(function(){
                location.reload();
            }, 5000);
        </script>
    </body>
</html>