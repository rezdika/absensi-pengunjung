@extends('admin.main')

@section('title', 'Input Absen Pengunjung')
@section('page-title', 'Input Absen Pengunjung')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white" style="background-color: var(--primary-color);">
            <div class="card-body text-center">
                <i class="fas fa-users fa-2x mb-2"></i>
                <h4>{{ \App\Models\Visitor::whereDate('visit_time', \Carbon\Carbon::now('Asia/Jakarta')->toDateString())->count() }}</h4>
                <small>Hari Ini</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-chart-line fa-2x mb-2" style="color: var(--primary-color);"></i>
                <h4 style="color: var(--primary-color);">{{ \App\Models\Visitor::count() }}</h4>
                <small class="text-muted">Total Pengunjung</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-clock fa-2x mb-2" style="color: var(--primary-color);"></i>
                <h4 style="color: var(--primary-color);">{{ \Carbon\Carbon::now('Asia/Jakarta')->format('H:i') }}</h4>
                <small class="text-muted">Waktu Sekarang</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-calendar-check fa-2x mb-2" style="color: var(--primary-color);"></i>
                <h4 style="color: var(--primary-color);">{{ \Carbon\Carbon::now('Asia/Jakarta')->format('d') }}</h4>
                <small class="text-muted">{{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('M Y') }}</small>
            </div>
        </div>
    </div>
</div>

<!-- Alert Info -->
<div class="row mb-3">
    <div class="col-12">
        <div class="alert" style="background-color: rgba(90, 14, 36, 0.1); border-color: var(--primary-color); color: var(--primary-color);">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Petunjuk:</strong> Isi data pengunjung dengan lengkap dan ambil foto sebagai bukti kehadiran di acara Baknus Livestream.
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <a href="{{ route('visitors.index') }}" class="btn btn-outline-dark w-100 mb-2" 
                           style="border-color: var(--primary-color); color: var(--primary-color);">
                            <i class="fas fa-list me-1"></i><br>Lihat Data
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-dark w-100 mb-2" 
                           style="border-color: var(--primary-color); color: var(--primary-color);">
                            <i class="fas fa-chart-bar me-1"></i><br>Dashboard
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('reports') }}" class="btn btn-outline-dark w-100 mb-2" 
                           style="border-color: var(--primary-color); color: var(--primary-color);">
                            <i class="fas fa-file-alt me-1"></i><br>Laporan
                        </a>
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-outline-dark w-100 mb-2" 
                                style="border-color: var(--primary-color); color: var(--primary-color);" 
                                onclick="location.reload()">
                            <i class="fas fa-refresh me-1"></i><br>Reset Form
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i>Form Input Data Pengunjung</h5>
                    <span class="badge bg-white text-dark">
                        <i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::now('Asia/Jakarta')->format('H:i:s') }} WIB
                    </span>
                </div>
            </div>
            <div class="card-body" style="background-color: #fafafa;">
                <form id="visitorForm" action="{{ route('visitors.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" style="color: var(--primary-color); font-weight: 500;">
                                    <i class="fas fa-user me-1"></i>Nama Pengunjung *
                                </label>
                                <input type="text" class="form-control" name="name" required 
                                       style="border-color: var(--primary-color);" 
                                       placeholder="Masukkan nama lengkap">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" style="color: var(--primary-color); font-weight: 500;">
                                    <i class="fas fa-phone me-1"></i>No. HP *
                                </label>
                                <input type="text" class="form-control" name="phone" required 
                                       style="border-color: var(--primary-color);" 
                                       placeholder="08xxxxxxxxxx">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" style="color: var(--primary-color); font-weight: 500;">
                                    <i class="fas fa-envelope me-1"></i>Email
                                </label>
                                <input type="email" class="form-control" name="email" 
                                       style="border-color: var(--primary-color);" 
                                       placeholder="email@example.com">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label" style="color: var(--primary-color); font-weight: 500;">
                                    <i class="fas fa-building me-1"></i>Asal Instansi *
                                </label>
                                <select class="form-control" name="institution_type" required 
                                        style="border-color: var(--primary-color);">
                                    <option value="">Pilih Asal Instansi</option>
                                    <option value="Universitas">Universitas</option>
                                    <option value="SMA">SMA</option>
                                    <option value="SMK">SMK</option>
                                    <option value="Umum">Umum</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" style="color: var(--primary-color); font-weight: 500;">
                            <i class="fas fa-school me-1"></i>Nama Instansi
                        </label>
                        <input type="text" class="form-control" name="institution_name" 
                               style="border-color: var(--primary-color);" 
                               placeholder="Contoh: SMKN 1 Jakarta">
                    </div>
                    
                    <input type="hidden" name="photo" id="photoData">
                    
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                            <i class="fas fa-save me-1"></i>Simpan Data Pengunjung
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header" style="background-color: var(--primary-color); color: white;">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-camera me-2"></i>Foto Pengunjung</h5>
                    <span class="badge bg-white text-dark" id="photoStatus">
                        <i class="fas fa-exclamation-triangle me-1"></i>Belum Ada
                    </span>
                </div>
            </div>
            <div class="card-body text-center">
                <div class="camera-container mb-3" style="position: relative;">
                    <video id="video" width="100%" height="200" autoplay 
                           style="border-radius: 8px; border: 3px solid var(--primary-color);"></video>
                    <canvas id="canvas" style="display: none;"></canvas>
                    <div class="camera-overlay" style="position: absolute; top: 10px; right: 10px;">
                        <span class="badge" style="background-color: var(--primary-color);">
                            <i class="fas fa-video me-1"></i>Live
                        </span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1" style="color: var(--primary-color);"></i>
                        Pastikan wajah terlihat jelas dalam frame
                    </small>
                </div>
                
                <div class="mt-3">
                    <button type="button" class="btn" style="background-color: var(--primary-color); color: white;" id="captureBtn">
                        <i class="fas fa-camera me-1"></i>Ambil Foto
                    </button>
                    <button type="button" class="btn btn-outline-dark" id="retakeBtn" 
                            style="display: none; border-color: var(--primary-color); color: var(--primary-color);">
                        <i class="fas fa-redo me-1"></i>Foto Ulang
                    </button>
                </div>
                
                <div id="photoPreview" class="mt-3" style="display: none;">
                    <img id="previewImg" width="100%" 
                         style="border-radius: 8px; border: 3px solid var(--primary-color);">
                    <div class="mt-2">
                        <span class="badge" style="background-color: var(--primary-color);">
                            <i class="fas fa-check me-1"></i>Foto Berhasil Diambil
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const captureBtn = document.getElementById('captureBtn');
const retakeBtn = document.getElementById('retakeBtn');
const photoPreview = document.getElementById('photoPreview');
const previewImg = document.getElementById('previewImg');
const photoData = document.getElementById('photoData');
const submitBtn = document.getElementById('submitBtn');

// Start camera
navigator.mediaDevices.getUserMedia({ video: true })
    .then(stream => {
        video.srcObject = stream;
    })
    .catch(err => {
        alert('Error accessing camera: ' + err.message);
    });

// Capture photo
captureBtn.addEventListener('click', function() {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    canvas.getContext('2d').drawImage(video, 0, 0);
    
    const dataURL = canvas.toDataURL('image/jpeg');
    photoData.value = dataURL;
    previewImg.src = dataURL;
    
    video.style.display = 'none';
    photoPreview.style.display = 'block';
    captureBtn.style.display = 'none';
    retakeBtn.style.display = 'inline-block';
    submitBtn.disabled = false;
});

// Retake photo
retakeBtn.addEventListener('click', function() {
    video.style.display = 'block';
    photoPreview.style.display = 'none';
    captureBtn.style.display = 'inline-block';
    retakeBtn.style.display = 'none';
    submitBtn.disabled = true;
    photoData.value = '';
    
    // Update status
    document.getElementById('photoStatus').innerHTML = '<i class="fas fa-exclamation-triangle me-1"></i>Belum Ada';
});

// Update photo status when captured
captureBtn.addEventListener('click', function() {
    // ... existing capture code ...
    
    // Update status after capture
    setTimeout(() => {
        document.getElementById('photoStatus').innerHTML = '<i class="fas fa-check me-1"></i>Tersimpan';
    }, 100);
});
</script>
@endsection