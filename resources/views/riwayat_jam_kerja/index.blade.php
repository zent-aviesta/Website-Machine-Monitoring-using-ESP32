<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Jam Kerja Mesin - Welding Monitoring System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <style>
        .progress-stacked-bar {
            height: 45px;
            border-radius: 6px;
            overflow: hidden;
            display: flex;
            font-weight: bold;
            color: white;
            font-size: 1.1rem;
        }
        .bg-on { background-color: #2ecc71; }      /* Hijau ON */
        .bg-idle { background-color: #f1c40f; color: #333; }   /* Kuning IDLE/OFF */
        .bg-unused { background-color: #e74c3c; }  /* Merah Sisa/Unused */
    </style>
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
                    <li class="nav-item"><a class="nav-link active" href="{{ route('riwayat-jam-kerja.index') }}">Riwayat Jam Kerja Mesin</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('sdp.index') }}">Monitoring SDP</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('histori.gangguan') }}">Histori Gangguan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('grafik.sdp') }}">Grafik SDP</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4">

        <!-- Header Ringkasan & Filter Tanggal -->
        <div class="row g-3 mb-4">
            
            <!-- Card 1: Rata-rata Seluruh Mesin -->
            <div class="col-md-5">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted fw-bold mb-3">rata-rata seluruh mesin</h6>
                        
                        <!-- Stacked Bar Horizontal -->
                        <div class="progress-stacked-bar shadow-sm">
                            <div class="bg-on d-flex align-items-center justify-content-center" style="width: {{ $rataRataSistem['persen_on'] }}%;">
                                {{ $rataRataSistem['persen_on'] }}%
                            </div>
                            <div class="bg-idle d-flex align-items-center justify-content-center" style="width: {{ $rataRataSistem['persen_off'] }}%;">
                                {{ $rataRataSistem['persen_off'] }}%
                            </div>
                            <div class="bg-unused d-flex align-items-center justify-content-center" style="width: {{ $rataRataSistem['persen_unused'] }}%;">
                                {{ $rataRataSistem['persen_unused'] }}%
                            </div>
                        </div>

                        <!-- Keterangan Warna Legend -->
                        <div class="d-flex justify-content-center gap-3 mt-3 fs-6">
                            <span><span class="badge bg-success">&nbsp;</span> ON</span>
                            <span><span class="badge bg-warning text-dark">&nbsp;</span> IDLE / OFF</span>
                            <span><span class="badge bg-danger">&nbsp;</span> UNUSED (SISA)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card 2 & 3: Filter Tanggal Form -->
            <div class="col-md-7">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="text-muted fw-bold mb-3">Filter tanggal</h6>
                        <form action="{{ route('riwayat-jam-kerja.index') }}" method="GET" class="row g-3 align-items-center">
                            <div class="col-md-5">
                                <label class="form-label text-muted small mb-1">Dari Tanggal:</label>
                                <input type="date" name="start_date" class="form-control bg-light" value="{{ $startDate }}" required>
                            </div>
                            <div class="col-md-2 text-center pt-3">
                                <span class="fw-bold text-muted">s.d.</span>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label text-muted small mb-1">Sampai Tanggal:</label>
                                <input type="date" name="end_date" class="form-control bg-light" value="{{ $endDate }}" required>
                            </div>
                            <div class="col-12 text-end mt-3">
                                <button type="submit" class="btn btn-primary px-4">Terapkan Filter</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        <!-- Section Grafik Bar Stacked Per Mesin -->
        <div class="card border-0 shadow-sm p-3">
            <h6 class="text-muted fw-bold mb-3">Total jam operasi mesin</h6>
            <div style="height: 380px;">
                <canvas id="chartEfisiensiMesin"></canvas>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script Chart.js Stacked Bar Chart -->
    <script>
        const rawData = @json($dataEfisiensiMesin);

        const labels = rawData.map(item => item.kode_mesin);
        const dataOn = rawData.map(item => item.persen_on);
        const dataOff = rawData.map(item => item.persen_off);
        const dataUnused = rawData.map(item => item.persen_unused);

        const ctx = document.getElementById('chartEfisiensiMesin').getContext('2d');
        
        Chart.register(ChartDataLabels);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'ON (%)',
                        data: dataOn,
                        backgroundColor: '#2ecc71',
                        stack: 'Stack 0',
                    },
                    {
                        label: 'IDLE / OFF (%)',
                        data: dataOff,
                        backgroundColor: '#f1c40f',
                        stack: 'Stack 0',
                    },
                    {
                        label: 'UNUSED (%)',
                        data: dataUnused,
                        backgroundColor: '#e74c3c',
                        stack: 'Stack 0',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: { display: false }
                    },
                    y: {
                        stacked: true,
                        max: 100,
                        ticks: {
                            callback: function(value) { return value + "%"; }
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    datalabels: {
                        color: '#ffffff',
                        font: { weight: 'bold', size: 12 },
                        formatter: (value) => {
                            return value > 4 ? value + '%' : ''; // Tampilkan angka jika persentase > 4%
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>