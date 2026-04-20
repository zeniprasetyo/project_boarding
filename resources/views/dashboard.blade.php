@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    :root {
        --glass-bg: rgba(255, 255, 255, 0.7);
        --glass-border: rgba(255, 255, 255, 0.3);
        --premium-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
    }

    .welcome-banner {
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        border-radius: 20px;
        padding: 2.5rem;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
        box-shadow: 0 10px 25px -5px rgba(99, 102, 241, 0.3);
    }

    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }

    .stat-card {
        border: none;
        border-radius: 16px;
        padding: 1.5rem;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        display: flex;
        flex-direction: column;
        color: white;
        position: relative;
        overflow: hidden;
        height: 100%;
        box-shadow: var(--premium-shadow);
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        width: 100px;
        height: 100px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        top: -20px;
        right: -20px;
    }

    .card-primary { background: linear-gradient(135deg, #4f46e5, #06b6d4); }
    .card-success { background: linear-gradient(135deg, #10b981, #3b82f6); }
    .card-warning { background: linear-gradient(135deg, #f59e0b, #ef4444); }
    .card-danger { background: linear-gradient(135deg, #ef4444, #ec4899); }
    .card-info { background: linear-gradient(135deg, #06b6d4, #3b82f6); }

    .stat-icon {
        width: 48px;
        height: 48px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.25rem;
        backdrop-filter: blur(4px);
    }

    .stat-number {
        font-size: 2.25rem;
        font-weight: 800;
        margin-bottom: 0.25rem;
        letter-spacing: -0.025em;
    }

    .stat-title {
        font-size: 0.875rem;
        font-weight: 600;
        opacity: 0.9;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .premium-card {
        background: var(--glass-bg);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        box-shadow: var(--premium-shadow);
        transition: all 0.3s ease;
    }

    .premium-card:hover {
        border-color: rgba(99, 102, 241, 0.4);
    }

    .user-profile-widget {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .user-avatar-large {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        backdrop-filter: blur(4px);
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .role-badge-premium {
        padding: 0.4rem 1rem;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .role-admin { background: #fee2e2; color: #991b1b; }
    .role-musyrif { background: #dcfce7; color: #166534; }
    .role-santri { background: #fef9c3; color: #854d0e; }

    .timeline-item {
        position: relative;
        padding-left: 2.5rem;
        margin-bottom: 1.5rem;
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: 11px;
        top: 0;
        bottom: -1.5rem;
        width: 2px;
        background: #e2e8f0;
    }

    .timeline-item:last-child::before {
        display: none;
    }

    .timeline-dot {
        position: absolute;
        left: 0;
        top: 0;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: white;
        border: 2px solid #6366f1;
        z-index: 1;
    }

    .notification-item {
        border-left: 4px solid #6366f1;
        background: #f8fafc;
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1rem;
        transition: all 0.2s ease;
    }

    .notification-item:hover {
        background: #f1f5f9;
        transform: translateX(5px);
    }

    .pulse-animation {
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0.4); }
        70% { box-shadow: 0 0 0 10px rgba(99, 102, 241, 0); }
        100% { box-shadow: 0 0 0 0 rgba(99, 102, 241, 0); }
    }

    .loading-shimmer {
        background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
        border-radius: 8px;
    }

    @keyframes shimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>
@endpush

@section('content')
    {{-- WELCOME BANNER --}}
    <div class="welcome-banner">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-2">Halo, {{ auth()->user()->name }}!</h1>
                <p class="lead mb-4 opacity-90">Selamat datang kembali di <span class="fw-bold">Boarding Management System</span>. Pantau aktivitas santri dengan lebih mudah dan modern hari ini.</p>
                <div class="d-flex gap-3">
                    @php
                        $role = auth()->user()->getRoleNames()->first() ?? 'Pengguna';
                        $roleClass = 'role-' . strtolower($role);
                        $roleIcon = '';
                        switch(strtolower($role)) {
                            case 'admin': $roleIcon = 'fas fa-user-shield'; break;
                            case 'musyrif': $roleIcon = 'fas fa-user-tie'; break;
                            case 'santri': $roleIcon = 'fas fa-user-graduate'; break;
                            default: $roleIcon = 'fas fa-user';
                        }
                    @endphp
                    <div class="role-badge-premium {{ $roleClass }}">
                        <i class="{{ $roleIcon }}"></i> {{ ucfirst($role) }}
                    </div>
                </div>
            </div>
            <div class="col-md-4 d-none d-md-flex justify-content-end">
                <div class="user-avatar-large shadow-lg">
                    <i class="fas fa-user-circle"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- MAIN STATISTICS --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="stat-card card-primary">
                <div class="stat-icon pulse-animation">
                    <i class="fas fa-users text-white"></i>
                </div>
                <div class="stat-number" id="total-santri">0</div>
                <div class="stat-title">Total Santri</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card card-success">
                <div class="stat-icon">
                    <i class="fas fa-user-tie text-white"></i>
                </div>
                <div class="stat-number" id="total-musyrif">0</div>
                <div class="stat-title">Musyrif</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card card-warning">
                <div class="stat-icon">
                    <i class="fas fa-school text-white"></i>
                </div>
                <div class="stat-number" id="total-halaqah">0</div>
                <div class="stat-title">Total Halaqah</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card card-danger">
                <div class="stat-icon">
                    <i class="fas fa-heartbeat text-white"></i>
                </div>
                <div class="stat-number" id="total-perawatan">0</div>
                <div class="stat-title">Dalam Perawatan</div>
            </div>
        </div>
    </div>

    {{-- SECONDARY STATISTICS --}}
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="premium-card p-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-info text-white mb-0 me-3">
                        <i class="fas fa-clipboard-check"></i>
                    </div>
                    <h6 class="mb-0 fw-bold">Kegiatan</h6>
                </div>
                <h3 class="fw-bold" id="total-kegiatan">0</h3>
                <p class="small text-muted mb-0">Rencana kegiatan hari ini</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="premium-card p-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-primary text-white mb-0 me-3">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <h6 class="mb-0 fw-bold">Absensi</h6>
                </div>
                <h3 class="fw-bold" id="total-absensi">0</h3>
                <p class="small text-muted mb-0">Santri yang sudah absen</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="premium-card p-4 h-100">
                <div class="d-flex align-items-center mb-3">
                    <div class="stat-icon bg-success text-white mb-0 me-3">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h6 class="mb-0 fw-bold">Kehadiran</h6>
                </div>
                <h3 class="fw-bold text-success" id="percentage">0%</h3>
                <div class="progress mt-2" style="height: 6px;">
                    <div id="attendance-progress" class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="premium-card p-4 h-100 bg-light">
                <div class="text-center py-2">
                    <small class="text-muted d-block mb-1">Status Sistem</small>
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                        <i class="fas fa-check-circle me-1"></i> Terhubung
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- INFO HAK AKSES BERDASARKAN ROLE --}}
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="premium-card overflow-hidden">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-shield-alt text-primary me-2"></i>Hak Akses 
                        <span class="badge {{ $roleClass }} ms-2 rounded-pill px-3">{{ ucfirst($role) }}</span>
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        @if(auth()->user()->hasRole('admin'))
                        <div class="col-md-3">
                            <div class="p-3 rounded-4 bg-light h-100 border border-white">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="bg-success-subtle p-2 rounded-3 me-3">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </div>
                                    <h6 class="mb-0 fw-bold">Semua Halaman</h6>
                                </div>
                                <p class="text-muted mb-0 small">Akses penuh ke seluruh modul sistem tanpa batasan.</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 rounded-4 bg-light h-100 border border-white">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="bg-success-subtle p-2 rounded-3 me-3">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </div>
                                    <h6 class="mb-0 fw-bold">Manajemen User</h6>
                                </div>
                                <p class="text-muted mb-0 small">Kelola akun, role, dan izin akses pengguna.</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 rounded-4 bg-light h-100 border border-white">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="bg-success-subtle p-2 rounded-3 me-3">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </div>
                                    <h6 class="mb-0 fw-bold">Master Data</h4>
                                </div>
                                <p class="text-muted mb-0 small">Konfigurasi data dasar pesantren dan halaqah.</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="p-3 rounded-4 bg-light h-100 border border-white">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="bg-success-subtle p-2 rounded-3 me-3">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </div>
                                    <h6 class="mb-0 fw-bold">Laporan Lengkap</h4>
                                </div>
                                <p class="text-muted mb-0 small">Analisis data statistik dari seluruh departemen.</p>
                            </div>
                        </div>
                        
                        @elseif(auth()->user()->hasRole('musyrif'))
                        <div class="col-md-4">
                            <div class="p-3 rounded-4 bg-light h-100 border border-white">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="bg-success-subtle p-2 rounded-3 me-3">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </div>
                                    <h6 class="mb-0 fw-bold">Input Kegiatan</h6>
                                </div>
                                <p class="text-muted mb-0 small">Catat keberhasilan harian santri di setiap halaqah.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-4 bg-light h-100 border border-white">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="bg-success-subtle p-2 rounded-3 me-3">
                                        <i class="fas fa-check-circle text-success"></i>
                                    </div>
                                    <h6 class="mb-0 fw-bold">Absensi & Kesehatan</h6>
                                </div>
                                <p class="text-muted mb-0 small">Monitor kehadiran dan kondisi fisik santri.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-4 bg-light h-100 border border-white">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="bg-danger-subtle p-2 rounded-3 me-3">
                                        <i class="fas fa-times-circle text-danger"></i>
                                    </div>
                                    <h6 class="mb-0 fw-bold">Manajemen User</h6>
                                </div>
                                <p class="text-muted mb-0 small">Fitur ini dibatasi hanya untuk Administrator.</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="premium-card h-100">
                <div class="card-header bg-transparent border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-bolt text-warning me-2"></i>Aktivitas Terbaru</h5>
                    <button class="btn btn-sm btn-light rounded-pill px-3" onclick="loadAktivitas()">
                        <i class="fas fa-sync-alt me-1"></i> Refresh
                    </button>
                </div>
                <div class="card-body p-4">
                    <div id="aktivitas-list">
                        <div class="text-center py-5">
                            <div class="loading-shimmer mx-auto mb-3" style="width: 50px; height: 50px; border-radius: 50%;"></div>
                            <div class="loading-shimmer mx-auto mb-2" style="width: 200px; height: 20px;"></div>
                            <div class="loading-shimmer mx-auto" style="width: 150px; height: 15px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="premium-card mb-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-bell text-info me-2"></i>Notifikasi</h5>
                </div>
                <div class="card-body p-4">
                    <div id="notifikasi-list">
                        <div class="text-center py-4">
                            <div class="loading-shimmer mb-3" style="width: 100%; height: 60px;"></div>
                            <div class="loading-shimmer" style="width: 100%; height: 60px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="premium-card bg-gradient-light">
                <div class="card-body p-4 text-center">
                    <div class="mb-3">
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-4 py-2 fs-6" id="current-day">--</span>
                    </div>
                    <h1 class="display-3 fw-bold mb-0" id="current-date">--</h1>
                    <div class="mt-2 text-muted fw-bold fs-4" id="current-time">--:--:--</div>
                    <hr class="my-4 opacity-10">
                    <div class="d-flex align-items-center justify-content-center gap-3">
                        <div class="flex-shrink-0">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div class="text-start">
                            <small class="text-muted d-block">Waktu Server</small>
                            <span class="fw-bold">Asia/Jakarta (GMT+7)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Pastikan CSRF token ada untuk semua request AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Update tanggal dan waktu real-time
        function updateDateTime() {
            const now = new Date();
            $('#current-date').text(now.toLocaleDateString('id-ID', { 
                day: '2-digit', 
                month: '2-digit', 
                year: 'numeric' 
            }));
            $('#current-day').text(now.toLocaleDateString('id-ID', { 
                weekday: 'long' 
            }));
            $('#current-time').text(now.toLocaleTimeString('id-ID', { 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit' 
            }));
        }
        
        updateDateTime();
        setInterval(updateDateTime, 1000);
        
        // Load statistik dari database
        function loadStatistik() {
            $.ajax({
                url: '{{ route("dashboard.statistik") }}',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#total-santri').text(response.data.total_santri || 0);
                        $('#total-musyrif').text(response.data.total_musyrif || 0);
                        $('#total-halaqah').text(response.data.total_halaqah || 0);
                        $('#total-perawatan').text(response.data.total_perawatan || 0);
                        
                        const totalSantri = response.data.total_santri || 0;
                        const totalPerawatan = response.data.total_perawatan || 0;
                        if (totalSantri > 0) {
                            const persentase = Math.round(((totalSantri - totalPerawatan) / totalSantri) * 100);
                            $('#percentage').text(persentase + '%');
                            $('#attendance-progress').css('width', persentase + '%');
                        }
                    }
                }
            });
        }
        
        // Load aktivitas dari database
        function loadAktivitas() {
            $.ajax({
                url: '{{ route("dashboard.aktivitas") }}',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        let html = '';
                        if (response.data && response.data.length > 0) {
                            response.data.forEach(function(item) {
                                let dotColor = '#6366f1';
                                if(item.jenis === 'Kesehatan') dotColor = '#ef4444';
                                else if(item.jenis === 'Absensi') dotColor = '#3b82f6';
                                else if(item.jenis === 'Ceklist Kegiatan') dotColor = '#10b981';

                                html += `
                                    <div class="timeline-item">
                                        <div class="timeline-dot" style="border-color: ${dotColor}"></div>
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <span class="badge rounded-pill px-2 py-1 mb-1" style="background-color: ${dotColor}20; color: ${dotColor}; font-size: 0.7rem;">${item.jenis}</span>
                                            <small class="text-muted">${item.waktu}</small>
                                        </div>
                                        <p class="mb-0 text-dark small fw-medium">${item.detail}</p>
                                    </div>
                                `;
                            });
                        } else {
                            html = `
                                <div class="text-center text-muted py-4">
                                    <i class="fas fa-history fa-2x mb-2 opacity-20"></i>
                                    <p class="small">Belum ada aktivitas hari ini</p>
                                </div>
                            `;
                        }
                        $('#aktivitas-list').html(html);
                    }
                }
            });
        }
        
        // Load notifikasi dari database
        function loadNotifikasi() {
            $.ajax({
                url: '{{ route("dashboard.notifikasi") }}',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        let html = '';
                        if (response.data && response.data.length > 0) {
                            response.data.forEach(function(item) {
                                let borderClass = 'border-primary';
                                if(item.tipe === 'danger') borderClass = 'border-danger';
                                else if(item.tipe === 'warning') borderClass = 'border-warning';
                                else if(item.tipe === 'success') borderClass = 'border-success';

                                html += `
                                    <div class="notification-item border-start border-4 ${borderClass}">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <span class="fw-bold small">${item.judul}</span>
                                            <small class="text-muted" style="font-size: 0.65rem;">${item.waktu}</small>
                                        </div>
                                        <p class="mb-0 small text-muted lh-sm">${item.pesan}</p>
                                    </div>
                                `;
                            });
                        } else {
                            html = `
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-bell-slash fa-2x mb-2 opacity-20"></i>
                                    <p class="small">Tidak ada notifikasi</p>
                                </div>
                            `;
                        }
                        $('#notifikasi-list').html(html);
                    }
                }
            });
        }
        
        // Load semua data pertama kali
        loadStatistik();
        loadAktivitas();
        loadNotifikasi();
        
        // Refresh data setiap 60 detik
        setInterval(function() {
            loadStatistik();
            loadAktivitas();
            loadNotifikasi();
        }, 60000);
        
        // Tampilkan welcome message berdasarkan role
        setTimeout(function() {
            const role = "{{ strtolower(auth()->user()->getRoleNames()->first() ?? 'pengguna') }}";
            let message = '';
            
            switch(role) {
                case 'admin':
                    message = 'Selamat datang, Administrator! Anda memiliki akses penuh ke sistem.';
                    break;
                case 'musyrif':
                    message = 'Selamat datang, Musyrif! Silakan kelola kegiatan, absensi, dan kesehatan santri.';
                    break;
                case 'santri':
                    message = 'Selamat datang, Santri! Anda bisa melihat laporan dan profil pribadi.';
                    break;
                default:
                    message = 'Selamat datang di Sistem Boarding Management!';
            }
            
            if (message && typeof Swal !== 'undefined') {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer);
                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                });
                
                Toast.fire({
                    icon: 'info',
                    title: message
                });
            }
        }, 1000);
    });
</script>
@endpush