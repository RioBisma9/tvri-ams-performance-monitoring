@extends('layouts.viewer')

@section('title', 'Dashboard Viewer - TVRI Kalsel AMS')

@section('content')
    <!-- Header -->
    <div class="dashboard-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h3 mb-2 fw-bold">Dashboard Pimpinan</h1>
                <p class="text-muted mb-0">
                    <i class="fas fa-calendar me-2"></i>
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('reports.index') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-chart-bar me-1"></i> Lihat Laporan
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="stat-card total">
                <div class="stat-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="stat-number">{{ $stats['totalAssignments'] }}</div>
                <div class="stat-title">Total Penugasan</div>
                <small class="text-muted">Seluruh sistem</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="stat-card active">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number">{{ $stats['activeAssignments'] }}</div>
                <div class="stat-title">Tugas Aktif</div>
                <small class="text-muted">Sedang berjalan</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="stat-card completed">
                <div class="stat-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-number">{{ $stats['completedAssignments'] }}</div>
                <div class="stat-title">Tugas Selesai</div>
                <small class="text-muted">Telah diselesaikan</small>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="stat-card overdue">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-number">{{ $stats['overdueAssignments'] }}</div>
                <div class="stat-title">Tugas Terlambat</div>
                <small class="text-muted">Perlu perhatian</small>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">{{ $stats['totalUsers'] }}</div>
                <div class="stat-title">Total Pengguna</div>
                <small class="text-muted">Admin, Staff, Viewer</small>
            </div>
        </div>
        <div class="col-md-6">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-sitemap"></i>
                </div>
                <div class="stat-number">{{ $stats['totalDivisions'] }}</div>
                <div class="stat-title">Total Divisi</div>
                <small class="text-muted">Divisi aktif</small>
            </div>
        </div>
    </div>

    <!-- Recent Assignments -->
    <div class="card mb-4">
        <div class="card-header bg-white border-bottom-0">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-history me-2"></i>Penugasan Terbaru
            </h5>
        </div>
        <div class="card-body">
            @if($recentAssignments->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Divisi</th>
                            <th>Status</th>
                            <th>Prioritas</th>
                            <th>Deadline</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentAssignments as $assignment)
                        <tr>
                            <td>
                                <strong>{{ $assignment->title }}</strong>
                                <div class="text-muted small">
                                    #{{ $assignment->id }} • {{ $assignment->created_at->format('d/m/Y') }}
                                </div>
                            </td>
                            <td>{{ $assignment->division->name }}</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'created' => 'secondary',
                                        'assigned' => 'info',
                                        'shooting' => 'warning',
                                        'editing' => 'primary',
                                        'revision' => 'danger',
                                        'ready_to_air' => 'success',
                                        'on_air' => 'success',
                                        'completed' => 'dark'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$assignment->status] ?? 'secondary' }}">
                                    {{ $assignment->status_text }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $priorityColors = [
                                        'low' => 'success',
                                        'medium' => 'warning',
                                        'high' => 'danger'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $priorityColors[$assignment->priority] ?? 'secondary' }}">
                                    {{ $assignment->priority_text }}
                                </span>
                            </td>
                            <td>
                                {{ $assignment->deadline->format('d/m/Y') }}
                                @if($assignment->deadline < now() && !in_array($assignment->status, ['completed', 'on_air']))
                                    <div class="text-danger small">
                                        <i class="fas fa-exclamation-triangle"></i> Terlambat
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center py-4">
                <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                <h5>Belum ada penugasan</h5>
                <p class="text-muted">Sistem masih kosong</p>
            </div>
            @endif
        </div>
    </div>

    <!-- System Info -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-info-circle me-2"></i>Informasi Sistem
                    </h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-light border">
                        <h6 class="fw-bold">
                            <i class="fas fa-user-tie me-2"></i>Selamat datang, {{ auth()->user()->name }}!
                        </h6>
                        <p class="mb-0">
                            Anda login sebagai <strong>Pimpinan/Viewer</strong>. Dashboard ini memberikan gambaran umum tentang aktivitas dan kinerja sistem manajemen penugasan TVRI Kalimantan Selatan. 
                            Gunakan menu <strong>Laporan</strong> untuk mendapatkan data dan analisis yang lebih detail.
                        </p>
                    </div>
                    
                    <div class="row text-center mt-3">
                        <div class="col-md-3">
                            <div class="h4 fw-bold text-primary">{{ $stats['totalAssignments'] }}</div>
                            <div class="text-muted">Total Penugasan</div>
                        </div>
                        <div class="col-md-3">
                            <div class="h4 fw-bold text-success">{{ $stats['completedAssignments'] }}</div>
                            <div class="text-muted">Tugas Selesai</div>
                        </div>
                        <div class="col-md-3">
                            <div class="h4 fw-bold text-warning">{{ $stats['activeAssignments'] }}</div>
                            <div class="text-muted">Tugas Aktif</div>
                        </div>
                        <div class="col-md-3">
                            <div class="h4 fw-bold text-danger">{{ $stats['overdueAssignments'] }}</div>
                            <div class="text-muted">Tugas Terlambat</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="dashboard-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                TVRI Kalimantan Selatan &copy; {{ date('Y') }} - Assignment Management System v1.0
            </div>
            <div class="text-muted small">
                <i class="fas fa-circle text-success me-1" style="font-size: 8px;"></i>
                Sistem Online • {{ \Carbon\Carbon::now()->format('H:i') }}
            </div>
        </div>
    </div>
@endsection