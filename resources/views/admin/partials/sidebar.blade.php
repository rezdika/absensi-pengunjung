<div class="sidebar">
    <!-- Brand Section -->
    <div class="sidebar-brand text-center">
        <div class="mb-3">
            <div class="bg-white rounded-circle p-2 d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                <i class="fas fa-users fa-lg" style="color: var(--primary-color);"></i>
            </div>
        </div>
        <h6 class="text-white mb-1 fw-bold">ADMIN PANEL</h6>
        <small class="text-white-50">Baknus Livestream</small>
    </div>
    
    <!-- Navigation -->
    <div class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                   href="{{ route('dashboard') }}">
                    <i class="fas fa-chart-bar me-3" style="width: 16px;"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center {{ request()->routeIs('input-absen') ? 'active' : '' }}" 
                   href="{{ route('input-absen') }}">
                    <i class="fas fa-plus me-3" style="width: 16px;"></i>
                    <span>Input Absen</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center {{ request()->routeIs('visitors.*') ? 'active' : '' }}" 
                   href="{{ route('visitors.index') }}">
                    <i class="fas fa-users me-3" style="width: 16px;"></i>
                    <span>Data Pengunjung</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white d-flex align-items-center {{ request()->routeIs('reports') ? 'active' : '' }}" 
                   href="{{ route('reports') }}">
                    <i class="fas fa-file-alt me-3" style="width: 16px;"></i>
                    <span>Laporan</span>
                </a>
            </li>
        </ul>
        
        <!-- Divider -->
        <hr class="mx-3 my-4" style="border-color: rgba(255,255,255,0.2);">
        
        <!-- Quick Stats -->
        <div class="px-3">
            <small class="text-white-50 text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Quick Stats</small>
            <div class="mt-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-white-50">Hari Ini</small>
                    <span class="badge bg-white text-dark">{{ \App\Models\Visitor::whereDate('visit_time', \Carbon\Carbon::now('Asia/Jakarta')->toDateString())->count() }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <small class="text-white-50">Total</small>
                    <span class="badge bg-white text-dark">{{ \App\Models\Visitor::count() }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-white-50">Status</small>
                    <span class="badge bg-white text-dark">
                        <i class="fas fa-circle text-success" style="font-size: 0.5rem;"></i> Online
                    </span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="sidebar-footer text-center">
        <div class="mb-2">
            <small class="text-white-50">{{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('d M Y') }}</small><br>
            <small class="text-white-50 fw-bold">{{ \Carbon\Carbon::now('Asia/Jakarta')->format('H:i') }} WIB</small>
        </div>
        <small class="text-white-50" style="font-size: 0.7rem;">© {{ date('Y') }} Admin Panel</small>
    </div>
</div>