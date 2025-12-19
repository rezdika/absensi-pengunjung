@extends('admin.main')

@section('title', 'Laporan')
@section('page-title', 'Laporan Pengunjung')

@section('content')
<div class="row mb-3">
    <div class="col-md-8">
        <div class="alert" style="background-color: rgba(90, 14, 36, 0.1); border-color: var(--primary-color); color: var(--primary-color);">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Info:</strong> Laporan menampilkan data pengunjung berdasarkan periode tanggal yang dipilih.
        </div>
    </div>
    <div class="col-md-4 text-end">
        <button onclick="window.print()" class="btn" style="background-color: var(--primary-color); color: white;">
            <i class="fas fa-print me-1"></i>Cetak Laporan
        </button>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header" style="background-color: var(--primary-color); color: white;">
        <h6 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Pilih Periode Laporan</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" name="start_date" value="{{ $startDate }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" name="end_date" value="{{ $endDate }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block w-100">
                    <i class="fas fa-filter me-1"></i>Tampilkan Laporan
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-white" style="background-color: var(--primary-color);">
            <div class="card-body text-center">
                <i class="fas fa-users fa-3x mb-2"></i>
                <h2>{{ $summary['total'] }}</h2>
                <p class="mb-0">Total Pengunjung</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
                <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Breakdown Berdasarkan Instansi</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($summary['by_institution'] as $type => $count)
                        <div class="col-md-2 text-center mb-3">
                            <div class="p-3 rounded" style="background-color: rgba(90, 14, 36, 0.1);">
                                <span class="badge mb-2" style="background-color: var(--primary-color);">{{ $type }}</span>
                                <h4 style="color: var(--primary-color);">{{ $count }}</h4>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header" style="background-color: var(--primary-color); color: white;">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-table me-2"></i>Detail Pengunjung</h5>
            <span class="badge bg-white text-dark">{{ $startDate }} s/d {{ $endDate }}</span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>HP</th>
                        <th>Email</th>
                        <th>Instansi</th>
                        <th>Nama Instansi</th>
                        <th>Waktu Kunjungan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visitors as $index => $visitor)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <img src="{{ asset('storage/' . $visitor->photo_path) }}" 
                                     class="rounded" width="40" height="40" style="object-fit: cover;">
                            </td>
                            <td>{{ $visitor->name }}</td>
                            <td>{{ $visitor->phone }}</td>
                            <td>{{ $visitor->email ?? '-' }}</td>
                            <td>{{ $visitor->institution_type }}</td>
                            <td>{{ $visitor->institution_name ?? '-' }}</td>
                            <td>{{ $visitor->formatted_visit_time }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <p class="text-muted">Tidak ada data pada periode ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
@media print {
    .sidebar, nav, button, .btn, .no-print {
        display: none !important;
    }
    .col-md-9, .col-lg-10 {
        width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
    }
}
</style>
@endsection