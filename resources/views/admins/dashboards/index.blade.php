@extends('admins.layouts.index')
@section('content')
<div class="container-fluid">

    <!-- Page Heading & Filter Bulan -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        @php
            $prevMonth = \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->subMonth()->format('Y-m');
            $nextMonth = \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->addMonth()->format('Y-m');
        @endphp
        <form action="{{ route('admins.dashboard.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <label for="monthFilter" class="mb-0 small font-weight-bold text-gray-700">Bulan Aktif:</label>
            <div class="input-group input-group-sm" style="width: auto;">
                <a href="{{ route('admins.dashboard.index', ['month' => $prevMonth]) }}" class="btn btn-outline-secondary" title="Bulan Sebelumnya">&laquo;</a>
                <input type="month" id="monthFilter" name="month" class="form-control form-control-sm"
                    value="{{ $selectedMonth }}" onchange="this.form.submit()" style="width: 150px;">
                <a href="{{ route('admins.dashboard.index', ['month' => $nextMonth]) }}" class="btn btn-outline-secondary" title="Bulan Berikutnya">&raquo;</a>
            </div>
        </form>
    </div>

    <!-- Row 1: Jumlah Patrol, Bar Chart Temuan vs Penanganan & Doughnut Persentase -->
    <div class="row">
        <div class="col-lg-2 col-md-6 mb-4 d-flex flex-column justify-content-between gap-3">
            <div class="card border-left-primary shadow py-2 flex-fill d-flex justify-content-center">
                <div class="card-body py-2 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Jumlah Patrol</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalPatrol }}</div>
                    </div>
                    <i class="fas fa-search fa-lg text-gray-300"></i>
                </div>
            </div>
            <div class="card border-left-warning shadow py-2 flex-fill d-flex justify-content-center">
                <div class="card-body py-2 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Temuan</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalTemuan }}</div>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-lg text-gray-300"></i>
                </div>
            </div>
            <div class="card border-left-danger shadow py-2 flex-fill d-flex justify-content-center">
                <div class="card-body py-2 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Belum Selesai</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">{{ $totalPending }}</div>
                    </div>
                    <i class="fas fa-clock fa-lg text-gray-300"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Statistik Temuan & Penanganan ({{ \Carbon\Carbon::parse($selectedMonth . '-01')->translatedFormat('F Y') }})
                    </h6>
                </div>
                <div class="card-body">
                    <div style="height: 300px;">
                        <canvas id="dashboardChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Persentase Penyelesaian</h6>
                    <span class="badge bg-success text-white">{{ $persentaseSelesai }}% Selesai</span>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div style="height: 260px; width: 100%;">
                        <canvas id="completionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Tren 6 Bulan Terakhir -->
    <div class="row">
        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Tren Temuan & Penanganan (6 Bulan Terakhir)</h6>
                </div>
                <div class="card-body">
                    <div style="height: 280px;">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<script src="{{ asset('assets/js/chart.umd.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // 1. Bar Chart Temuan & Penanganan
        new Chart(document.getElementById('dashboardChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Jumlah Temuan', 'Penanganan Selesai'],
                datasets: [{
                    label: 'Jumlah',
                    data: [{{ $totalTemuan }}, {{ $totalPenanganan }}],
                    backgroundColor: ['#f6c23e', '#1cc88a'],
                    borderRadius: 6,
                    maxBarThickness: 80
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } } }
            }
        });

        // 2. Doughnut Chart Persentase Penyelesaian
        new Chart(document.getElementById('completionChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Selesai (Done)', 'Belum Selesai (Pending)'],
                datasets: [{
                    data: [{{ $totalPenanganan }}, {{ $totalPending }}],
                    backgroundColor: ['#1cc88a', '#e74a3b'],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });

        // 3. Line Chart Tren 6 Bulan Terakhir
        new Chart(document.getElementById('trendChart').getContext('2d'), {
            type: 'line',
            data: {
                labels: @json($trendLabels),
                datasets: [
                    {
                        label: 'Jumlah Temuan',
                        data: @json($trendTemuan),
                        borderColor: '#f6c23e',
                        backgroundColor: 'rgba(246, 194, 62, 0.15)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Penanganan Selesai',
                        data: @json($trendPenanganan),
                        borderColor: '#1cc88a',
                        backgroundColor: 'rgba(28, 200, 138, 0.15)',
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } } }
            }
        });

    });
</script>
@endsection
