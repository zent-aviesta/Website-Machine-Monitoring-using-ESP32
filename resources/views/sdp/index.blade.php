<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring SDP - Welding Monitoring System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
                    <li class="nav-item"><a class="nav-link active" href="{{ route('sdp.index') }}">Monitoring SDP</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('histori.gangguan') }}">Histori Gangguan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('grafik.sdp') }}">Grafik SDP</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-0">Real-Time Electrical Monitoring (SDP - PD-3ST3)</h4>
                <small class="text-muted">Pembaruan Terakhir: {{ $dataSdp['updated_at'] ?? '-' }}</small>
            </div>
            <span class="badge bg-success fs-6 px-3 py-2">Device Connected (Live)</span>
        </div>

        @php
            $v_ab = $dataSdp['voltage_ab'] ?? 0;
            $v_bc = $dataSdp['voltage_bc'] ?? 0;
            $v_ca = $dataSdp['voltage_ca'] ?? 0;
            $freq = $dataSdp['frequency'] ?? 50;

            // Standar IEC & SNI (380V phase-phase ±10% -> Min 342V, Max 418V)
            // Flicker / Frekuensi rendah (< 35 Hz)
            $isOvervoltage = ($v_ab > 418 || $v_bc > 418 || $v_ca > 418);
            $isUndervoltage = (($v_ab > 0 && $v_ab < 342) || ($v_bc > 0 && $v_bc < 342) || ($v_ca > 0 && $v_ca < 342));
            $isFlicker = ($freq > 0 && $freq < 35);
            
            $hasProblem = $isOvervoltage || $isUndervoltage || $isFlicker;
        @endphp

        <!-- Baris Paling Atas: Kotak Status / Notifikasi Besar[cite: 6] -->
        <div class="row g-3 mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm text-white text-center py-4 {{ $hasProblem ? 'bg-danger' : 'bg-success' }}">
                    <div class="card-body py-2">
                        @if(!$hasProblem)
                            <h1 class="fw-bold display-5 mb-0">SISTEM AMAN (NORMAL)</h1>
                        @else
                            <h1 class="fw-bold display-5 mb-0 text-uppercase">
                                @if($isOvervoltage) OVERVOLTAGE @endif
                                @if($isUndervoltage) UNDERVOLTAGE @endif
                                @if($isFlicker) FLICKER (FREQ < 35Hz) @endif
                            </h1>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Kedua: Total Daya & Frekuensi Berdampingan[cite: 6] -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm border-start border-primary border-4 h-100">
                    <div class="card-body">
                        <small class="text-muted fw-bold">TOTAL DAYA (ACTIVE POWER)</small>
                        <h2 class="fw-bold text-primary mb-0 mt-1">{{ $dataSdp['active_power'] ?? 0 }} <small class="fs-6 text-muted">W</small></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm border-start border-info border-4 h-100">
                    <div class="card-body">
                        <small class="text-muted fw-bold">FREKUENSI</small>
                        <h2 class="fw-bold text-dark mb-0 mt-1">{{ $dataSdp['frequency'] ?? 0 }} <small class="fs-6 text-muted">Hz</small></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Grid 3 Kolom untuk Phasa R, S, T[cite: 6] -->
        <div class="row g-3">
            <!-- Kolom 1: Phasa - Netral (V) -->
            <div class="col-md-4">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm border-start border-danger border-4 h-100">
                            <div class="card-body">
                                <small class="text-muted fw-bold">PHASA - NETRAL R (L1)</small>
                                <h3 class="fw-bold text-danger mb-0 mt-1">{{ $dataSdp['voltage_an'] ?? 0 }} <small class="fs-6 text-muted">V</small></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm border-start border-warning border-4 h-100">
                            <div class="card-body">
                                <small class="text-muted fw-bold">PHASA - NETRAL S (L2)</small>
                                <h3 class="fw-bold text-warning mb-0 mt-1">{{ $dataSdp['voltage_bn'] ?? 0 }} <small class="fs-6 text-muted">V</small></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm border-start border-primary border-4 h-100">
                            <div class="card-body">
                                <small class="text-muted fw-bold">PHASA - NETRAL T (L3)</small>
                                <h3 class="fw-bold text-primary mb-0 mt-1">{{ $dataSdp['voltage_cn'] ?? 0 }} <small class="fs-6 text-muted">V</small></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom 2: Phasa - Phasa (V) -->
            <div class="col-md-4">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <small class="text-muted fw-bold">PHASA - PHASA R-S (VAB)</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">{{ $dataSdp['voltage_ab'] ?? 0 }} <small class="fs-6 text-muted">V</small></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <small class="text-muted fw-bold">PHASA - PHASA S-T (VBC)</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">{{ $dataSdp['voltage_bc'] ?? 0 }} <small class="fs-6 text-muted">V</small></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <small class="text-muted fw-bold">PHASA - PHASA T-R (VCA)</small>
                                <h3 class="fw-bold text-dark mb-0 mt-1">{{ $dataSdp['voltage_ca'] ?? 0 }} <small class="fs-6 text-muted">V</small></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom 3: Arus Beban (Current / CT) -->
            <div class="col-md-4">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm border-start border-danger border-4 h-100">
                            <div class="card-body">
                                <small class="text-muted fw-bold">ARUS PHASA R (L1)</small>
                                <h3 class="fw-bold text-danger mb-0 mt-1">{{ $dataSdp['current_a'] ?? 0 }} <small class="fs-6 text-muted">A</small></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm border-start border-warning border-4 h-100">
                            <div class="card-body">
                                <small class="text-muted fw-bold">ARUS PHASA S (L2)</small>
                                <h3 class="fw-bold text-warning mb-0 mt-1">{{ $dataSdp['current_b'] ?? 0 }} <small class="fs-6 text-muted">A</small></h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm border-start border-primary border-4 h-100">
                            <div class="card-body">
                                <small class="text-muted fw-bold">ARUS PHASA T (L3)</small>
                                <h3 class="fw-bold text-primary mb-0 mt-1">{{ $dataSdp['current_c'] ?? 0 }} <small class="fs-6 text-muted">A</small></h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Script Auto Refresh tiap 5 detik -->
    <script>
        setTimeout(function(){
            location.reload();
        }, 5000);
    </script>
</body>
</html>