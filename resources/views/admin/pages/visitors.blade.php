@extends('admin.main')

@section('title', 'Data Pengunjung')
@section('page-title', 'Data Pengunjung')

@section('content')
<div class="row mb-3">
    <div class="col-md-8">
        <div class="d-flex align-items-center">
            <div class="me-3">
                <i class="fas fa-users fa-2x" style="color: var(--primary-color);"></i>
            </div>
            <div>
                <h6 class="mb-0 text-muted">Total Pengunjung Terdaftar</h6>
                <h3 class="mb-0" style="color: var(--primary-color);">{{ $visitors->total() }} Orang</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('input-absen') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Input Absen Baru
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header" style="background-color: var(--primary-color); color: white;">
        <h6 class="mb-0"><i class="fas fa-filter me-2"></i>Filter & Pencarian Data</h6>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <input type="text" class="form-control" name="search" placeholder="Cari nama/HP..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select class="form-control" name="institution_type">
                    <option value="">Semua Instansi</option>
                    <option value="Universitas" {{ request('institution_type') == 'Universitas' ? 'selected' : '' }}>Universitas</option>
                    <option value="SMA" {{ request('institution_type') == 'SMA' ? 'selected' : '' }}>SMA</option>
                    <option value="SMK" {{ request('institution_type') == 'SMK' ? 'selected' : '' }}>SMK</option>
                    <option value="Umum" {{ request('institution_type') == 'Umum' ? 'selected' : '' }}>Umum</option>
                    <option value="Lainnya" {{ request('institution_type') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" class="form-control" name="date" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-outline-primary me-2">
                    <i class="fas fa-search me-1"></i>Filter
                </button>
                <a href="{{ route('visitors.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header" style="background-color: var(--primary-color); color: white;">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-table me-2"></i>Daftar Pengunjung</h5>
            <span class="badge bg-white text-dark">{{ $visitors->total() }} Total</span>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>HP/Email</th>
                        <th>Instansi</th>
                        <th>Waktu Kunjungan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($visitors as $visitor)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $visitor->photo_path) }}" 
                                     class="rounded-circle" width="50" height="50" style="object-fit: cover;">
                            </td>
                            <td>
                                <strong>{{ $visitor->name }}</strong>
                            </td>
                            <td>
                                {{ $visitor->phone }}<br>
                                <small class="text-muted">{{ $visitor->email ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="badge" style="background-color: var(--primary-color);">{{ $visitor->institution_type }}</span><br>
                                <small class="text-muted">{{ $visitor->institution_name ?? '-' }}</small>
                            </td>
                            <td>{{ $visitor->formatted_visit_time }}</td>
                            <td>
                                <button class="btn btn-sm" style="background-color: var(--primary-color); color: white;" onclick="viewPhoto('{{ asset('storage/' . $visitor->photo_path) }}', '{{ $visitor->name }}')">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <form method="POST" action="{{ route('visitors.destroy', $visitor) }}" class="d-inline" 
                                      onsubmit="return confirm('Yakin hapus data {{ $visitor->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-dark" style="border-color: var(--primary-color); color: var(--primary-color);">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Belum ada data pengunjung</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $visitors->links() }}
    </div>
</div>

<!-- Modal View Photo -->
<div class="modal fade" id="photoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="photoModalLabel">Foto Pengunjung</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalPhoto" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function viewPhoto(photoUrl, name) {
    document.getElementById('modalPhoto').src = photoUrl;
    document.getElementById('photoModalLabel').textContent = 'Foto ' + name;
    new bootstrap.Modal(document.getElementById('photoModal')).show();
}
</script>
@endsection