@extends('admin.main')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white" style="background-color: var(--primary-color);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-1">{{ $todayCount }}</h3>
                        <p class="mb-0 small">Pengunjung Hari Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-1" style="color: var(--primary-color);">{{ $totalCount }}</h3>
                        <p class="mb-0 small text-muted">Total Pengunjung</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-chart-line fa-2x" style="color: var(--primary-color); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-1" style="color: var(--primary-color);">{{ \Carbon\Carbon::now('Asia/Jakarta')->format('H:i') }}</h3>
                        <p class="mb-0 small text-muted">Waktu Sekarang</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x" style="color: var(--primary-color); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h3 class="mb-1" style="color: var(--primary-color);">Aktif</h3>
                        <p class="mb-0 small text-muted">Status Sistem</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x" style="color: var(--primary-color); opacity: 0.3;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Grafik Pengunjung Per Jam</h5>
            </div>
            <div class="card-body d-flex align-items-center">
                <div class="w-100" style="height: 300px;">
                    <canvas id="hourlyChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
                <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Pengunjung Terbaru</h5>
            </div>
            <div class="card-body" style="height: 300px; overflow-y: auto;">
                @forelse($todayVisitors as $visitor)
                    <div class="d-flex align-items-center mb-3 p-2 rounded" style="background-color: #f8f9fa;">
                        <img src="{{ asset('storage/' . $visitor->photo_path) }}" 
                             class="rounded-circle me-3" width="40" height="40" style="object-fit: cover; border: 2px solid var(--primary-color);">
                        <div class="flex-grow-1">
                            <h6 class="mb-1" style="color: var(--primary-color); font-size: 0.9rem;">{{ $visitor->name }}</h6>
                            <small class="text-muted d-block"><i class="fas fa-clock me-1"></i>{{ $visitor->formatted_visit_time }}</small>
                            <small class="badge" style="background-color: var(--primary-color); font-size: 0.7rem;">{{ $visitor->institution_type }}</small>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x mb-3" style="color: var(--primary-color); opacity: 0.3;"></i>
                        <p class="text-muted">Belum ada pengunjung hari ini</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Statistik Instansi</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div style="width: 250px; height: 250px;">
                    <canvas id="institutionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Info Acara</h5>
            </div>
            <div class="card-body d-flex flex-column justify-content-center">
                <div class="text-center mb-4">
                    <i class="fas fa-calendar-alt fa-3x mb-3" style="color: var(--primary-color);"></i>
                    <h4 style="color: var(--primary-color);">Baknus Livestream</h4>
                </div>
                <div class="row text-center">
                    <div class="col-6">
                        <div class="p-3 rounded" style="background-color: #f8f9fa;">
                            <i class="fas fa-map-marker-alt fa-2x mb-2" style="color: var(--primary-color);"></i>
                            <p class="mb-1 small">Lokasi</p>
                            <strong style="color: var(--primary-color);">Aula Utama</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded" style="background-color: #f8f9fa;">
                            <i class="fas fa-clock fa-2x mb-2" style="color: var(--primary-color);"></i>
                            <p class="mb-1 small">Waktu</p>
                            <strong style="color: var(--primary-color);">08:00 - 17:00</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Hourly Chart
const ctx = document.getElementById('hourlyChart').getContext('2d');
const hourlyChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($hourlyData, 'hour')) !!},
        datasets: [{
            label: 'Jumlah Pengunjung',
            data: {!! json_encode(array_column($hourlyData, 'count')) !!},
            borderColor: '#5A0E24',
            backgroundColor: 'rgba(90, 14, 36, 0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#5A0E24',
            pointBorderColor: '#FFFFFF',
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    color: '#5A0E24'
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#5A0E24'
                },
                grid: {
                    color: 'rgba(90, 14, 36, 0.1)'
                }
            },
            x: {
                ticks: {
                    color: '#5A0E24'
                },
                grid: {
                    color: 'rgba(90, 14, 36, 0.1)'
                }
            }
        }
    }
});

// Institution Chart
const institutionCtx = document.getElementById('institutionChart').getContext('2d');
const institutionData = @json($todayVisitors->groupBy('institution_type')->map->count());
const institutionChart = new Chart(institutionCtx, {
    type: 'doughnut',
    data: {
        labels: Object.keys(institutionData),
        datasets: [{
            data: Object.values(institutionData),
            backgroundColor: [
                '#5A0E24',
                'rgba(90, 14, 36, 0.8)',
                'rgba(90, 14, 36, 0.6)',
                'rgba(90, 14, 36, 0.4)',
                'rgba(90, 14, 36, 0.2)'
            ],
            borderColor: '#FFFFFF',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#5A0E24',
                    padding: 15,
                    font: {
                        size: 12
                    }
                }
            }
        }
    }
});
</script>
@endsection