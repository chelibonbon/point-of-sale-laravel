@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="ri-bar-chart-box-line me-2"></i>Laporan Keuangan
        </h4>
        <div>
            <a href="{{ route('financial-report.print', ['filter_type' => $filterType, 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="btn btn-info">
                <i class="ri-printer-line"></i> Print Laporan
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('financial-report.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">Filter Periode</label>
                        <select class="form-select" name="filter_type" id="filterType" onchange="toggleDateFields()">
                            <option value="all" {{ $filterType == 'all' ? 'selected' : '' }}>Semua Data</option>
                            <option value="today" {{ $filterType == 'today' ? 'selected' : '' }}>Hari Ini</option>
                            <option value="week" {{ $filterType == 'week' ? 'selected' : '' }}>Minggu Ini</option>
                            <option value="month" {{ $filterType == 'month' ? 'selected' : '' }}>Bulan Ini</option>
                            <option value="year" {{ $filterType == 'year' ? 'selected' : '' }}>Tahun Ini</option>
                            <option value="custom" {{ $filterType == 'custom' ? 'selected' : '' }}>Custom</option>
                        </select>
                    </div>
                    <div class="col-md-3" id="startDateField">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="start_date" value="{{ $startDate }}" {{ $filterType != 'custom' ? 'disabled' : '' }}>
                    </div>
                    <div class="col-md-3" id="endDateField">
                        <label class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" name="end_date" value="{{ $endDate }}" {{ $filterType != 'custom' ? 'disabled' : '' }}>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-search-line"></i> Filter
                        </button>
                        <a href="{{ route('financial-report.index') }}?filter_type=all" class="btn btn-outline-secondary">
                            <i class="ri-refresh-line"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title mb-1">Total Modal (HPP)</h6>
                    <h4 class="text-warning mb-0">Rp {{ number_format($summary['total_cost'], 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title mb-1">Total Pendapatan</h6>
                    <h4 class="text-primary mb-0">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title mb-1">Total Laba / Keuntungan</h6>
                    <h4 class="text-success mb-0">Rp {{ number_format($summary['total_profit'], 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart & Table -->
    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Grafik Batang Keuangan</h5>
                    <small class="text-muted">Perbandingan Modal (HPP), Pendapatan, dan Laba per hari</small>
                </div>
                <div class="card-body">
                    <canvas id="financialChart" height="220"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Ringkasan Laporan</h5>
                    <small class="text-muted">
                        @if($filterType == 'all')
                            Periode: Semua Data
                        @elseif($filterType == 'today')
                            Periode: Hari Ini ({{ \Carbon\Carbon::parse($startDate)->format('d M Y') }})
                        @elseif($filterType == 'week')
                            Periode: Minggu Ini ({{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }})
                        @elseif($filterType == 'month')
                            Periode: Bulan Ini ({{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }})
                        @elseif($filterType == 'year')
                            Periode: Tahun Ini ({{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }})
                        @else
                            Periode: {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                        @endif
                    </small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-sm">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th class="text-end">Modal</th>
                                    <th class="text-end">Pendapatan</th>
                                    <th class="text-end">Laba</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($chartLabels as $index => $label)
                                <tr>
                                    <td>{{ $label }}</td>
                                    <td class="text-end">Rp {{ number_format($chartCost[$index], 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($chartRevenue[$index], 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($chartProfit[$index], 0, ',', '.') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function toggleDateFields() {
    const filterType = document.getElementById('filterType').value;
    const startDateField = document.getElementById('startDateField');
    const endDateField = document.getElementById('endDateField');
    const startDateInput = startDateField.querySelector('input');
    const endDateInput = endDateField.querySelector('input');
    
    if (filterType === 'custom') {
        startDateInput.disabled = false;
        endDateInput.disabled = false;
        startDateField.style.opacity = '1';
        endDateField.style.opacity = '1';
    } else {
        startDateInput.disabled = true;
        endDateInput.disabled = true;
        startDateField.style.opacity = '0.5';
        endDateField.style.opacity = '0.5';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    // Initialize toggle state
    toggleDateFields();
    
    const ctx = document.getElementById('financialChart').getContext('2d');

    const labels = @json($chartLabels);
    const revenueData = @json($chartRevenue);
    const costData = @json($chartCost);
    const profitData = @json($chartProfit);

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Modal (HPP)',
                    data: costData,
                    backgroundColor: 'rgba(255, 193, 7, 0.7)',
                    borderColor: 'rgba(255, 193, 7, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Pendapatan',
                    data: revenueData,
                    backgroundColor: 'rgba(0, 123, 255, 0.7)',
                    borderColor: 'rgba(0, 123, 255, 1)',
                    borderWidth: 1
                },
                {
                    label: 'Laba / Keuntungan',
                    data: profitData,
                    backgroundColor: 'rgba(40, 167, 69, 0.7)',
                    borderColor: 'rgba(40, 167, 69, 1)',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                x: {
                    stacked: false
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const val = context.parsed.y || 0;
                            return context.dataset.label + ': Rp ' + val.toLocaleString('id-ID');
                        }
                    }
                },
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endpush

