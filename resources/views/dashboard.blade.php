@extends('layouts.app')

@section('title', 'Energy Monitor Dashboard')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/dashboard.css') }}">
@endsection

@section('content')
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-top">
                <h1>
                    <img src="{{ asset('assets/icon/lightning.svg') }}" alt="Energy" class="header-icon"> Energy Monitor Dashboard
                </h1>
                
                <!-- Secure Logout using POST request disguised as a button link -->
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="logout-btn">
                    <img src="{{ asset('assets/icon/logout.svg') }}" alt="Logout">
                    Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
            
            <div style="color: #888; margin-top: 10px;">
                @if ($latestData)
                    Device: <strong style="color: #00f2fe;">{{ $latestData->device_id }}</strong> | 
                    Last Update: <strong style="color: #00f2fe;">{{ $latestData->created_at->format('d M Y H:i:s') }}</strong>
                @else
                    No data available
                @endif
            </div>
        </div>

        <!-- Real-time Stats -->
        @if ($latestData)
        <div class="stats-grid">
            <div class="stat-card voltage">
                <div class="stat-icon">
                    <img src="{{ asset('assets/icon/voltage.svg') }}" alt="Voltage">
                </div>
                <div class="stat-label">Voltage</div>
                <div class="stat-value">
                    {{ number_format($latestData->voltage, 2) }}
                    <span class="stat-unit">V</span>
                </div>
            </div>

            <div class="stat-card current">
                <div class="stat-icon">
                    <img src="{{ asset('assets/icon/current.svg') }}" alt="Current">
                </div>
                <div class="stat-label">Current</div>
                <div class="stat-value">
                    {{ number_format($latestData->current, 3) }}
                    <span class="stat-unit">A</span>
                </div>
            </div>

            <div class="stat-card power">
                <div class="stat-icon">
                    <img src="{{ asset('assets/icon/power.svg') }}" alt="Power">
                </div>
                <div class="stat-label">Power</div>
                <div class="stat-value">
                    {{ number_format($latestData->power, 2) }}
                    <span class="stat-unit">W</span>
                </div>
            </div>

            <div class="stat-card energy">
                <div class="stat-icon">
                    <img src="{{ asset('assets/icon/energy.svg') }}" alt="Energy">
                </div>
                <div class="stat-label">Energy</div>
                <div class="stat-value">
                    {{ number_format($latestData->energy, 3) }}
                    <span class="stat-unit">kWh</span>
                </div>
            </div>

            <div class="stat-card frequency">
                <div class="stat-icon">
                    <img src="{{ asset('assets/icon/frequency.svg') }}" alt="Frequency">
                </div>
                <div class="stat-label">Frequency</div>
                <div class="stat-value">
                    {{ number_format($latestData->frequency, 1) }}
                    <span class="stat-unit">Hz</span>
                </div>
            </div>

            <div class="stat-card pf">
                <div class="stat-icon">
                    <img src="{{ asset('assets/icon/power-factor.svg') }}" alt="Power Factor">
                </div>
                <div class="stat-label">Power Factor</div>
                <div class="stat-value">
                    {{ number_format($latestData->power_factor, 2) }}
                </div>
            </div>
        </div>
        @else
        <div class="alert alert-error" style="margin-bottom: 20px;">
            <img src="{{ asset('assets/icon/alert.svg') }}" alt="Error" class="alert-icon">
            Belum ada data sensor yang terkirim dari hardware ESP32.
        </div>
        @endif

        <!-- Daily Summary -->
        <div class="summary-grid">
            <div class="summary-card">
                <div class="summary-label">
                    <img src="{{ asset('assets/icon/readings.svg') }}" alt="Readings" class="summary-icon readings"> Total Readings Today
                </div>
                <div class="summary-value">{{ number_format($todayStats['total_readings']) }}</div>
            </div>

            <div class="summary-card">
                <div class="summary-label">
                    <img src="{{ asset('assets/icon/average.svg') }}" alt="Average" class="summary-icon average"> Average Power
                </div>
                <div class="summary-value">{{ number_format($todayStats['avg_power'], 2) }} W</div>
            </div>

            <div class="summary-card">
                <div class="summary-label">
                    <img src="{{ asset('assets/icon/peak.svg') }}" alt="Peak" class="summary-icon peak"> Peak Power
                </div>
                <div class="summary-value">{{ number_format($todayStats['max_power'], 2) }} W</div>
            </div>

            <div class="summary-card">
                <div class="summary-label">
                    <img src="{{ asset('assets/icon/battery.svg') }}" alt="Battery" class="summary-icon battery"> Energy Today
                </div>
                <div class="summary-value">{{ number_format($todayStats['energy_today'], 3) }} kWh</div>
            </div>
        </div>

        <!-- Charts -->
        <div class="charts-grid">
            <div class="chart-card">
                <div class="chart-title">
                    <img src="{{ asset('assets/icon/chart-voltage.svg') }}" alt="Chart" class="chart-icon chart-voltage"> Voltage & Current (24H)
                </div>
                <canvas id="voltageCurrentChart"></canvas>
            </div>

            <div class="chart-card">
                <div class="chart-title">
                    <img src="{{ asset('assets/icon/chart-power.svg') }}" alt="Chart" class="chart-icon chart-power"> Power Consumption (24H)
                </div>
                <canvas id="powerChart"></canvas>
            </div>

            <div class="chart-card">
                <div class="chart-title">
                    <img src="{{ asset('assets/icon/chart-energy.svg') }}" alt="Chart" class="chart-icon chart-energy"> Energy Usage (24H)
                </div>
                <canvas id="energyChart"></canvas>
            </div>

            <div class="chart-card">
                <div class="chart-title">
                    <img src="{{ asset('assets/icon/chart-frequency.svg') }}" alt="Chart" class="chart-icon chart-frequency"> Frequency & Power Factor (24H)
                </div>
                <canvas id="freqPfChart"></canvas>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script>
        // Data dari Blade (Controller)
        const chartData = @json($chartData);
        
        // Prepare data
        const labels = chartData.map(d => {
            const date = new Date(d.created_at);
            return date.getHours() + ':' + String(date.getMinutes()).padStart(2, '0');
        });
        
        const voltageData = chartData.map(d => parseFloat(d.voltage));
        const currentData = chartData.map(d => parseFloat(d.current));
        const powerData = chartData.map(d => parseFloat(d.power));
        const energyData = chartData.map(d => parseFloat(d.energy));
        const frequencyData = chartData.map(d => parseFloat(d.frequency));
        const pfData = chartData.map(d => parseFloat(d.power_factor));

        // Chart configuration
        const chartConfig = {
            type: 'line',
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        labels: {
                            color: '#ffffff'
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: { color: '#888' },
                        grid: { color: '#333' }
                    },
                    y: {
                        ticks: { color: '#888' },
                        grid: { color: '#333' }
                    }
                }
            }
        };

        // Voltage & Current Chart
        new Chart(document.getElementById('voltageCurrentChart'), {
            ...chartConfig,
            data: {
                labels: labels,
                datasets: [{
                    label: 'Voltage (V)',
                    data: voltageData,
                    borderColor: '#00f2fe',
                    backgroundColor: 'rgba(0, 242, 254, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y'
                }, {
                    label: 'Current (A)',
                    data: currentData,
                    borderColor: '#feca57',
                    backgroundColor: 'rgba(254, 202, 87, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }]
            },
            options: {
                ...chartConfig.options,
                scales: {
                    ...chartConfig.options.scales,
                    y1: {
                        type: 'linear',
                        position: 'right',
                        ticks: { color: '#888' },
                        grid: { display: false }
                    }
                }
            }
        });

        // Power Chart
        new Chart(document.getElementById('powerChart'), {
            ...chartConfig,
            data: {
                labels: labels,
                datasets: [{
                    label: 'Power (W)',
                    data: powerData,
                    borderColor: '#ff6b6b',
                    backgroundColor: 'rgba(255, 107, 107, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            }
        });

        // Energy Chart
        new Chart(document.getElementById('energyChart'), {
            ...chartConfig,
            data: {
                labels: labels,
                datasets: [{
                    label: 'Energy (kWh)',
                    data: energyData,
                    borderColor: '#a29bfe',
                    backgroundColor: 'rgba(162, 155, 254, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            }
        });

        // Frequency & PF Chart
        new Chart(document.getElementById('freqPfChart'), {
            ...chartConfig,
            data: {
                labels: labels,
                datasets: [{
                    label: 'Frequency (Hz)',
                    data: frequencyData,
                    borderColor: '#fd79a8',
                    backgroundColor: 'rgba(253, 121, 168, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y'
                }, {
                    label: 'Power Factor',
                    data: pfData,
                    borderColor: '#00d2d3',
                    backgroundColor: 'rgba(0, 210, 211, 0.1)',
                    tension: 0.4,
                    yAxisID: 'y1'
                }]
            },
            options: {
                ...chartConfig.options,
                scales: {
                    ...chartConfig.options.scales,
                    y1: {
                        type: 'linear',
                        position: 'right',
                        ticks: { color: '#888' },
                        grid: { display: false }
                    }
                }
            }
        });

        // Auto refresh every 5 seconds (sesuai spesifikasi native)
        setInterval(() => {
            location.reload();
        }, 5000);
    </script>
@endsection
