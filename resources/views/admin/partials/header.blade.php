<div class="top-header d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-0" style="color: var(--primary-color); font-weight: 600;">@yield('page-title', 'Dashboard')</h4>
        <small class="text-muted">{{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</small>
    </div>
    <div class="d-flex align-items-center">
        <span class="me-3 text-muted">
            <i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::now('Asia/Jakarta')->format('H:i') }} WIB
        </span>
        <div class="d-flex align-items-center">
            <div class="bg-light rounded-circle p-2 me-2">
                <i class="fas fa-user" style="color: var(--primary-color);"></i>
            </div>
            <span style="color: var(--primary-color); font-weight: 500;">Admin</span>
        </div>
    </div>
</div>