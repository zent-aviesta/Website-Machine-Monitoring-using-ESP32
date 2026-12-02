<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori & Rekapitulasi Gangguan - SDP Monitoring</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold" href="{{ url('/dashboard') }}">MONITORING SYSTEM</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse mt-2" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Welding Monitoring System</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('mesin.index') }}">List Mesin</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('jadwal-maintenance.index') }}">List Jadwal Maintenance</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('riwayat-maintenance.index') }}">List Riwayat Maintenance</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('riwayat-jam-kerja.index') }}">Riwayat Jam Kerja Mesin</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('sdp.index') }}">Monitoring SDP</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('histori.gangguan') }}">Histori Gangguan</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('grafik.sdp') }}">Grafik SDP</a></li>
            </ul>
        </div>
    </div>
</nav>

    <div class="container-fluid px-4 py-4">
        
        <div class="mb-4">
            <h4 class="fw-bold mb-0">Rekapitulasi & Histori Gangguan Kelistrikan</h4>
            <small class="text-muted">Standar Acuan: IEC & SNI (Tegangan Nominal 380V ±10%, Frekuensi min 35Hz)</small>
        </div>

        <!-- Bagian Atas: Chart Rekap & Panel Filter -->
        <div class="row g-3 mb-4">
            
            <!-- Kotak Rekap (Pie Chart) -->
            <div class="col-md-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white fw-bold text-secondary">Rekap Gangguan yang Pernah Terjadi</div>
                    <div class="card-body d-flex justify-content-center align-items-center" style="min-height: 250px;">
                        <div style="width: 220px; height: 220px;">
                            <canvas id="rekapPieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kotak Filter Ganda -->
            <div class="col-md-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white fw-bold text-secondary">Filter Data Gangguan</div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('histori.gangguan') }}" id="filterForm">
                            <div class="row g-3">
                                <!-- Filter Jenis Gangguan -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">FILTER GANGGUAN</label>
                                    <select name="filter_gangguan" class="form-select" onchange="document.getElementById('filterForm').submit()">
                                        <option value="All" {{ $filterGangguan == 'All' ? 'selected' : '' }}>ALL (Semua Gangguan)</option>
                                        <option value="Overvoltage" {{ $filterGangguan == 'Overvoltage' ? 'selected' : '' }}>Overvoltage</option>
                                        <option value="Undervoltage" {{ $filterGangguan == 'Undervoltage' ? 'selected' : '' }}>Undervoltage</option>
                                        <option value="Flicker" {{ $filterGangguan == 'Flicker' ? 'selected' : '' }}>Flicker</option>
                                    </select>
                                </div>

                                <!-- Filter Waktu -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small text-muted">FILTER WAKTU</label>
                                    <select name="filter_waktu" id="filterWaktu" class="form-select" onchange="toggleCustomDate()">
                                        <option value="All" {{ $filterWaktu == 'All' ? 'selected' : '' }}>ALL (Semua Waktu)</option>
                                        <option value="1 Week" {{ $filterWaktu == '1 Week' ? 'selected' : '' }}>1 Week (7 Hari Terakhir)</option>
                                        <option value="1 Month" {{ $filterWaktu == '1 Month' ? 'selected' : '' }}>1 Month (30 Hari Terakhir)</option>
                                        <option value="Custom" {{ $filterWaktu == 'Custom' ? 'selected' : '' }}>Custom Date (Pilih Tanggal)</option>
                                    </select>
                                </div>

                                <!-- Input Tanggal Kustom (Muncul jika Custom dipilih) -->
                                <div class="col-12" id="customDateSection" style="display: {{ $filterWaktu == 'Custom' ? 'block' : 'none' }};">
                                    <div class="row g-2 align-items-center bg-light p-2 rounded border">
                                        <div class="col-md-5">
                                            <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-md-2 text-center small fw-bold text-muted">s.d.</div>
                                        <div class="col-md-5">
                                            <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
                                        </div>
                                        <div class="col-12 mt-2 text-end">
                                            <button type="submit" class="btn btn-dark btn-sm px-4">Terapkan Filter</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian Bawah: Tabel Histori Gangguan -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center">
                <span>Histori Gangguan Sistem</span>
                <span class="badge bg-light text-dark">Total: {{ count($historis) }} Data</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>NO</th>
                                <th>Jenis Gangguan</th>
                                <th>Waktu Muncul</th>
                                <th>Waktu Selesai</th>
                                <th>Durasi (Detik)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($historis as $index => $item)
                                <tr>
                                    <td class="fw-bold">{{ $index + 1 }}</td>
                                    <td>
                                        @if($item->jenis_gangguan == 'Overvoltage')
                                            <span class="badge bg-danger px-3 py-2">Overvoltage</span>
                                        @elseif($item->jenis_gangguan == 'Undervoltage')
                                            <span class="badge bg-warning text-dark px-3 py-2">Undervoltage</span>
                                        @else
                                            <span class="badge bg-info text-dark px-3 py-2">Flicker</span>
                                        @endif
                                    </td>
                                    <td>{{ $item->waktu_muncul }}</td>
                                    <td>{{ $item->waktu_selesai ?? 'Sedang Berlangsung...' }}</td>
                                    <td class="fw-bold">{{ $item->durasi_detik }} detik</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-muted py-4">Belum ada data histori gangguan yang tercatat pada filter ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Script Chart.js untuk Pie Chart -->
    <script>
        const ctx = document.getElementById('rekapPieChart').getContext('2d');
        const rekapPieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: ['Overvoltage', 'Undervoltage', 'Flicker'],
                datasets: [{
                    data: [{{ $persenOver }}, {{ $persenUnder }}, {{ $persenFlicker }}],
                    backgroundColor: ['#dc3546', '#ffc107', '#0dcaf0'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, font: { size: 11 } }
                    }
                }
            }
        });

        // Toggle Form Custom Date
        function toggleCustomDate() {
            const val = document.getElementById('filterWaktu').value;
            const customSection = document.getElementById('customDateSection');
            if (val === 'Custom') {
                customSection.style.display = 'block';
            } else {
                customSection.style.display = 'none';
                document.getElementById('filterForm').submit();
            }
        }
    </script>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>