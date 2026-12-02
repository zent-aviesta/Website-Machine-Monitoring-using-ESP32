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
            background-color: #0e0b1f;
            color: #f3f2ff;
        }
        .navbar-dark {
            background-color: #16122e !important;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .filter-card {
            background: linear-gradient(145deg, #1b1638, #130f29);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 16px;
        }
        .chart-card {
            background: linear-gradient(160deg, #211a46 0%, #14102b 75%);
            border: 1px solid rgba(139, 92, 246, 0.22);
            border-radius: 20px;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.42);
        }
        .chart-card .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            padding: 1rem 1.25rem;
        }
        .legend-dot {
            display: inline-block;
            width: 9px;
            height: 9px;
            border-radius: 50%;
            margin-right: 5px;
        }
        .legend-item {
            font-size: 0.78rem;
            color: #d8d4f8;
            margin-left: 0.75rem;
        }
        .pill-badge {
            font-size: 0.72rem;
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
            background: rgba(255,255,255,0.08);
            color: #d8d4f8;
        }
        .chart-box-lg {
            position: relative;
            height: 260px;
            width: 100%;
        }
        .chart-box-sm {
            position: relative;
            height: 210px;
            width: 100%;
        }
        .form-select, .form-control {
            background-color: #120e26;
            color: #f3f2ff;
            border-color: rgba(255,255,255,0.14);
        }
        .form-select:focus, .form-control:focus {
            background-color: #120e26;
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
                <h4 class="fw-bold mb-1">Grafik Trend Parameter Kelistrikan SDP (Interval 5 Menit)</h4>
                <small class="text-secondary">3 bagan multi-garis (Fasa-Netral, Fasa-Fasa, Arus) + Frekuensi & Total Daya Aktif</small>
            </div>
            <span class="pill-badge">Titik Data Tampil: {{ count($histories) }}</span>
        </div>

        <!-- Panel Filter -->
        <div class="card filter-card mb-4">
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
            $multiCards = [
                [
                    'id' => 'chart_ln',
                    'title' => 'Tegangan Fasa - Netral (L-N)',
                    'unit' => 'V',
                    'lines' => [
                        ['label' => 'V_AN', 'color' => '#22f3ee', 'data' => $series['voltage_an']],
                        ['label' => 'V_BN', 'color' => '#7c5cff', 'data' => $series['voltage_bn']],
                        ['label' => 'V_CN', 'color' => '#facc15', 'data' => $series['voltage_cn']],
                    ],
                ],
                [
                    'id' => 'chart_ll',
                    'title' => 'Tegangan Fasa - Fasa (L-L)',
                    'unit' => 'V',
                    'lines' => [
                        ['label' => 'V_AB', 'color' => '#22f3ee', 'data' => $series['voltage_ab']],
                        ['label' => 'V_BC', 'color' => '#7c5cff', 'data' => $series['voltage_bc']],
                        ['label' => 'V_CA', 'color' => '#facc15', 'data' => $series['voltage_ca']],
                    ],
                ],
                [
                    'id' => 'chart_arus',
                    'title' => 'Arus Beban 3 Fasa',
                    'unit' => 'A',
                    'lines' => [
                        ['label' => 'I_A', 'color' => '#22f3ee', 'data' => $series['current_a']],
                        ['label' => 'I_B', 'color' => '#7c5cff', 'data' => $series['current_b']],
                        ['label' => 'I_C', 'color' => '#facc15', 'data' => $series['current_c']],
                    ],
                ],
            ];

            $singleCards = [
                [
                    'id' => 'chart_freq',
                    'title' => 'Frekuensi Sistem',
                    'unit' => 'Hz',
                    'lines' => [
                        ['label' => 'Frequency', 'color' => '#22f3ee', 'data' => $series['frequency']],
                    ],
                ],
                [
                    'id' => 'chart_power',
                    'title' => 'Total Daya Aktif',
                    'unit' => 'W',
                    'lines' => [
                        ['label' => 'Active Power', 'color' => '#facc15', 'data' => $series['active_power']],
                    ],
                ],
            ];
        @endphp

        <!-- 3 Kartu Grafik Multi-Garis (L-N, L-L, Arus) -->
        <div class="row g-4 mb-4">
            @foreach($multiCards as $card)
                <div class="col-12 col-xl-4">
                    <div class="card chart-card h-100">
                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span class="fw-semibold">{{ $card['title'] }} <span class="pill-badge ms-1">{{ $card['unit'] }}</span></span>
                            <div class="d-flex flex-wrap align-items-center">
                                @foreach($card['lines'] as $line)
                                    <span class="legend-item">
                                        <span class="legend-dot" style="background-color: {{ $line['color'] }};"></span>{{ $line['label'] }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="chart-box-lg">
                                <canvas id="{{ $card['id'] }}"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- 2 Kartu Grafik Pendukung (Frekuensi & Total Daya Aktif) -->
        <div class="row g-4">
            @foreach($singleCards as $card)
                <div class="col-12 col-md-6">
                    <div class="card chart-card h-100">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <span class="fw-semibold">{{ $card['title'] }}</span>
                            <span class="pill-badge">{{ $card['unit'] }}</span>
                        </div>
                        <div class="card-body">
                            <div class="chart-box-sm">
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
        const allCards = @json(array_merge($multiCards, $singleCards));

        const verticalHoverGuide = {
            id: 'verticalHoverGuide',
            afterDatasetsDraw(chart) {
                const active = chart.getActiveElements();
                if (!active || !active.length) return;

                const { ctx, chartArea } = chart;
                const firstActive = active[0];
                const x = firstActive.element.x;
                const y = firstActive.element.y;
                const color = chart.data.datasets[firstActive.datasetIndex].borderColor;

                ctx.save();
                const grad = ctx.createLinearGradient(0, y, 0, chartArea.bottom);
                grad.addColorStop(0, color + '55');
                grad.addColorStop(1, color + '00');

                ctx.fillStyle = grad;
                ctx.fillRect(x - 7, y, 14, chartArea.bottom - y);

                ctx.beginPath();
                ctx.setLineDash([3, 3]);
                ctx.moveTo(x, chartArea.top);
                ctx.lineTo(x, chartArea.bottom);
                ctx.strokeStyle = color + '99';
                ctx.lineWidth = 1;
                ctx.stroke();
                ctx.restore();
            }
        };

        allCards.forEach(cfg => {
            const ctx = document.getElementById(cfg.id).getContext('2d');

            const datasets = cfg.lines.map(line => ({
                label: line.label,
                data: line.data,
                borderColor: line.color,
                backgroundColor: line.color,
                borderWidth: 2.3,
                tension: 0.42,
                pointRadius: 4,
                pointHoverRadius: 7,
                pointBackgroundColor: '#14102b',
                pointBorderColor: line.color,
                pointBorderWidth: 2.5,
                pointHoverBackgroundColor: '#fde047',
                pointHoverBorderColor: line.color,
                pointHoverBorderWidth: 3,
                fill: false
            }));

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: datasets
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
                            backgroundColor: '#1c163b',
                            titleColor: '#e9e6ff',
                            bodyColor: '#ffffff',
                            borderColor: 'rgba(167, 139, 250, 0.4)',
                            borderWidth: 1,
                            callbacks: {
                                label: function(context) {
                                    return ` ${context.dataset.label}: ${context.parsed.y} ${cfg.unit}`;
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
                                color: '#8f89be',
                                maxTicksLimit: 7,
                                font: { size: 11 }
                            }
                        },
                        y: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.06)'
                            },
                            ticks: {
                                color: '#8f89be',
                                font: { size: 11 }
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