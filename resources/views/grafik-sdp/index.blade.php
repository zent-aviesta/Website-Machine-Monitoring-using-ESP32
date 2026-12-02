<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik Trend 5 Menitan - SDP Monitoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #0f0d1d;
            color: #f3f2ff;
        }
        .navbar-dark {
            background-color: #17142b !important;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .filter-card {
            background: linear-gradient(145deg, #1b1734, #141126);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
        }
        .chart-card {
            background: radial-gradient(circle at top left, #241e47 0%, #16122b 65%);
            border: 1px solid rgba(167, 139, 250, 0.16);
            border-radius: 18px;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
        }
        .chart-card .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            padding: 0.9rem 1.15rem;
        }
        .pill-badge {
            font-size: 0.72rem;
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            background: rgba(255,255,255,0.08);
            color: #d8d4f8;
        }
        .chart-box {
            position: relative;
            height: 210px;
            width: 100%;
        }
        .form-select, .form-control {
            background-color: #120f24;
            color: #f3f2ff;
            border-color: rgba(255,255,255,0.14);
        }
        .form-select:focus, .form-control:focus {
            background-color: #120f24;
            color: #ffffff;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.25);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark sticky-top">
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
                    <li class="nav-item"><a class="nav-link" href="{{ route('histori.gangguan') }}">Histori Gangguan</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('grafik.sdp') }}">Grafik Trend SDP</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div>
                <h4 class="fw-bold mb-1">Grafik Titik Parameter Kelistrikan SDP (Interval 5 Menit)</h4>
                <small class="text-secondary">11 parameter terpisah: Tegangan L-N (3), Tegangan L-L (3), Arus 3 Fasa (3), Frekuensi (1), dan Total Daya Aktif (1)</small>
            </div>
            <span class="pill-badge">Titik Data Tampil: {{ count($histories) }}</span>
        </div>

        <!-- Panel Filter -->
        <div class="card filter-card mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('grafik.sdp') }}" id="filterGrafikForm" class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small text-secondary fw-bold">DEVICE</label>
                        <select name="kode_device" class="form-select" onchange="document.getElementById('filterGrafikForm').submit()">
                            @foreach($devices as $dev)
                                <option value="{{ $dev }}" {{ $kodeDevice == $dev ? 'selected' : '' }}>{{ $dev }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small text-secondary fw-bold">RENTANG WAKTU</label>
                        <select name="filter_waktu" id="filterWaktuGrafik" class="form-select" onchange="toggleCustomDateGrafik()">
                            <option value="24h" {{ $filterWaktu == '24h' ? 'selected' : '' }}>24 Jam Terakhir</option>
                            <option value="today" {{ $filterWaktu == 'today' ? 'selected' : '' }}>Hari Ini</option>
                            <option value="7d" {{ $filterWaktu == '7d' ? 'selected' : '' }}>7 Hari Terakhir</option>
                            <option value="all" {{ $filterWaktu == 'all' ? 'selected' : '' }}>Semua Data</option>
                            <option value="custom" {{ $filterWaktu == 'custom' ? 'selected' : '' }}>Custom Date</option>
                        </select>
                    </div>

                    <div class="col-md-5 {{ $filterWaktu == 'custom' ? '' : 'd-none' }}" id="customDateBox">
                        <div class="row g-2 align-items-center">
                            <div class="col-5">
                                <label class="form-label small text-secondary mb-1">Dari Tanggal</label>
                                <input type="date" name="start_date" value="{{ $startDate }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-5">
                                <label class="form-label small text-secondary mb-1">Sampai Tanggal</label>
                                <input type="date" name="end_date" value="{{ $endDate }}" class="form-control form-control-sm">
                            </div>
                            <div class="col-2 d-grid pt-4">
                                <button type="submit" class="btn btn-primary btn-sm">Terapkan</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @php
            $cards = [
                // 1-3: Tegangan L-N
                ['id' => 'chart_van', 'title' => 'Tegangan Fasa A - Netral (V_AN)', 'unit' => 'V', 'color' => '#22d3ee', 'series' => $series['voltage_an']],
                ['id' => 'chart_vbn', 'title' => 'Tegangan Fasa B - Netral (V_BN)', 'unit' => 'V', 'color' => '#a78bfa', 'series' => $series['voltage_bn']],
                ['id' => 'chart_vcn', 'title' => 'Tegangan Fasa C - Netral (V_CN)', 'unit' => 'V', 'color' => '#facc15', 'series' => $series['voltage_cn']],

                // 4-6: Tegangan L-L
                ['id' => 'chart_vab', 'title' => 'Tegangan Fasa A - B (V_AB)', 'unit' => 'V', 'color' => '#38bdf8', 'series' => $series['voltage_ab']],
                ['id' => 'chart_vbc', 'title' => 'Tegangan Fasa B - C (V_BC)', 'unit' => 'V', 'color' => '#c084fc', 'series' => $series['voltage_bc']],
                ['id' => 'chart_vca', 'title' => 'Tegangan Fasa C - A (V_CA)', 'unit' => 'V', 'color' => '#fbbf24', 'series' => $series['voltage_ca']],

                // 7-9: Arus 3 Fasa
                ['id' => 'chart_ia',  'title' => 'Arus Fasa A (I_A)', 'unit' => 'A', 'color' => '#34d399', 'series' => $series['current_a']],
                ['id' => 'chart_ib',  'title' => 'Arus Fasa B (I_B)', 'unit' => 'A', 'color' => '#fb7185', 'series' => $series['current_b']],
                ['id' => 'chart_ic',  'title' => 'Arus Fasa C (I_C)', 'unit' => 'A', 'color' => '#60a5fa', 'series' => $series['current_c']],

                // 10-11: Frekuensi & Total Daya
                ['id' => 'chart_freq',  'title' => 'Frekuensi Sistem', 'unit' => 'Hz', 'color' => '#2dd4bf', 'series' => $series['frequency']],
                ['id' => 'chart_power', 'title' => 'Total Daya Aktif', 'unit' => 'W', 'color' => '#f472b6', 'series' => $series['active_power']],
            ];
        @endphp

        <div class="row g-3">
            @foreach($cards as $card)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card chart-card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="fw-semibold small">{{ $card['title'] }}</span>
                            <span class="pill-badge">{{ $card['unit'] }}</span>
                        </div>
                        <div class="card-body">
                            <div class="chart-box">
                                <canvas id="{{ $card['id'] }}"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        const labels = @json($labels);
        const chartConfigs = @json($cards);

        const verticalHoverGuide = {
            id: 'verticalHoverGuide',
            afterDatasetsDraw(chart) {
                const active = chart.getActiveElements();
                if (!active || !active.length) return;

                const { ctx, chartArea } = chart;
                const x = active[0].element.x;
                const y = active[0].element.y;
                const color = chart.data.datasets[0].borderColor;

                ctx.save();
                const grad = ctx.createLinearGradient(0, y, 0, chartArea.bottom);
                grad.addColorStop(0, color + '55');
                grad.addColorStop(1, color + '00');

                ctx.fillStyle = grad;
                ctx.fillRect(x - 6, y, 12, chartArea.bottom - y);

                ctx.beginPath();
                ctx.setLineDash([3, 3]);
                ctx.moveTo(x, chartArea.top);
                ctx.lineTo(x, chartArea.bottom);
                ctx.strokeStyle = color + '88';
                ctx.lineWidth = 1;
                ctx.stroke();
                ctx.restore();
            }
        };

        chartConfigs.forEach(cfg => {
            const ctx = document.getElementById(cfg.id).getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: `${cfg.title} (${cfg.unit})`,
                        data: cfg.series,
                        borderColor: cfg.color,
                        backgroundColor: cfg.color + '22',
                        borderWidth: 2.2,
                        tension: 0.35,
                        pointRadius: 4,
                        pointHoverRadius: 7,
                        pointBackgroundColor: '#16122b',
                        pointBorderColor: cfg.color,
                        pointBorderWidth: 2.5,
                        pointHoverBackgroundColor: '#fde047',
                        pointHoverBorderColor: cfg.color,
                        pointHoverBorderWidth: 3,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        mode: 'index',
                        intersect: false
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#1e1938',
                            titleColor: '#e9e6ff',
                            bodyColor: '#ffffff',
                            borderColor: cfg.color,
                            borderWidth: 1,
                            callbacks: {
                                label: function(context) {
                                    return ` ${context.parsed.y} ${cfg.unit}`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#9a94c7',
                                maxTicksLimit: 6,
                                font: { size: 10 }
                            }
                        },
                        y: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.06)'
                            },
                            ticks: {
                                color: '#9a94c7',
                                font: { size: 10 }
                            }
                        }
                    }
                },
                plugins: [verticalHoverGuide]
            });
        });

        function toggleCustomDateGrafik() {
            const val = document.getElementById('filterWaktuGrafik').value;
            const customBox = document.getElementById('customDateBox');
            if (val === 'custom') {
                customBox.classList.remove('d-none');
            } else {
                customBox.classList.add('d-none');
                document.getElementById('filterGrafikForm').submit();
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>