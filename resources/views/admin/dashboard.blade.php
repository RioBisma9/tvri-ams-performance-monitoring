<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TVRI Kalsel AMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0054A6;
            /* Biru TVRI */
            --primary-dark: #003d7a;
            --secondary: #6c757d;
            /* Abu-abu netral */
            --light: #f8f9fa;
            --dark: #343a40;
            --border: #e9ecef;
            --success: #28a745;
            --warning: #ffc107;
            --danger: #dc3545;
            --info: #17a2b8;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light);
            color: var(--dark);
        }

        /* Sidebar Minimalis */
        #sidebar {
            background-color: #2c3e50;
            /* Warna dark profesional */
            color: white;
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 250px;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .sidebar-brand h4 {
            font-weight: 600;
            margin: 0;
            color: white;
        }

        .sidebar-brand small {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.8rem 1.5rem;
            border-left: 3px solid transparent;
            transition: all 0.2s;
            margin: 0.2rem 0;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            border-left: 3px solid var(--primary);
        }

        .nav-link i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            padding: 2rem;
            background-color: var(--light);
        }

        /* Header */
        .dashboard-header {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-left: 4px solid var(--primary);
        }

        /* Stat Cards - Minimalis */
        .stat-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border-top: 4px solid var(--primary);
            transition: transform 0.2s;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .stat-card.total {
            border-top-color: var(--primary);
        }

        .stat-card.today {
            border-top-color: var(--success);
        }

        .stat-card.pending {
            border-top-color: var(--warning);
        }

        .stat-card.overdue {
            border-top-color: var(--danger);
        }

        .stat-icon {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .stat-title {
            color: var(--secondary);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        /* Table */
        .data-table {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .table-header {
            background-color: white;
            padding: 1.5rem;
            border-bottom: 1px solid var(--border);
        }

        .table th {
            font-weight: 600;
            color: var(--dark);
            border-top: none;
            border-bottom: 1px solid var(--border);
            padding: 1rem;
            background-color: #f8f9fa;
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border);
        }

        .table tr:hover {
            background-color: #f8f9fa;
        }

        /* Badge Minimalis */
        .badge {
            padding: 0.5rem 1rem;
            font-weight: 500;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .badge.created {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .badge.assigned {
            background-color: #e8f5e9;
            color: #388e3c;
        }

        .badge.shooting {
            background-color: #fff3e0;
            color: #f57c00;
        }

        .badge.editing {
            background-color: #f3e5f5;
            color: #7b1fa2;
        }

        .badge.revision {
            background-color: #ffebee;
            color: #d32f2f;
        }

        .badge.ready_to_air {
            background-color: #e8f5e9;
            color: #388e3c;
        }

        .badge.on_air {
            background-color: #e3f2fd;
            color: #1976d2;
        }

        .badge.completed {
            background-color: #f5f5f5;
            color: #616161;
        }

        .badge.priority-low {
            background-color: #e8f5e9;
            color: #388e3c;
        }

        .badge.priority-medium {
            background-color: #fff3e0;
            color: #f57c00;
        }

        .badge.priority-high {
            background-color: #ffebee;
            color: #d32f2f;
        }

        /* User Info */
        .user-info {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background-color: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            margin-right: 10px;
        }

        /* Logout Button */
        .btn-logout {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.75rem;
            border-radius: 6px;
            transition: all 0.2s;
            width: 100%;
        }

        .btn-logout:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
        }

        /* Footer */
        .dashboard-footer {
            margin-top: 3rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
            color: var(--secondary);
            font-size: 0.9rem;
        }

        /* Empty State */
        .empty-state {
            padding: 3rem;
            text-align: center;
            color: var(--secondary);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                width: 100%;
                position: relative;
                min-height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="container-fluid p-0">
        <!-- Sidebar -->
        <div id="sidebar">
            <!-- Brand -->
            <div class="sidebar-brand">
                <h4><i class="fas fa-tv me-2"></i>TVRI KALSEL</h4>
                <small>Assignment Management System</small>
            </div>

            <!-- Navigation -->
            <ul class="nav flex-column mt-3">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.divisions.index') }}">
                        <i class="fas fa-sitemap"></i> Manajemen Divisi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('admin.users.index') }}">
                        <i class="fas fa-users"></i> Manajemen Pengguna
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.assignments.*') ? 'active' : '' }}" href="{{ route('admin.assignments.index') }}">
                        <i class="fas fa-tasks"></i> Manajemen Penugasan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('reports.index') }}">
                        <i class="fas fa-chart-bar"></i> Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="fas fa-cog"></i> Pengaturan
                    </a>
                </li>
            </ul>

            <!-- User Info & Logout -->
            <div class="user-info">
                <div class="d-flex align-items-center mb-3">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="text-white">{{ auth()->user()->name }}</div>
                        <small class="text-white-50">Administrator</small>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-logout">
                        <i class="fas fa-sign-out-alt me-2"></i> Keluar Sistem
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Header -->
            <div class="dashboard-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-2 fw-bold">Dashboard Admin</h1>
                        <p class="text-muted mb-0">
                            <i class="fas fa-calendar me-2"></i>
                            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-download me-1"></i> Export
                        </button>
                        <a href="{{ route('admin.assignments.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i> Tugas Baru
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
                    <div class="stat-card today">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                        <div class="stat-number">{{ $stats['assignmentsToday'] }}</div>
                        <div class="stat-title">Tugas Hari Ini</div>
                        <small class="text-muted">Terjadwal hari ini</small>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="stat-card pending">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-number">{{ $stats['pendingAssignments'] }}</div>
                        <div class="stat-title">Tugas Pending</div>
                        <small class="text-muted">Belum selesai</small>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="stat-card overdue">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="stat-number">{{ $stats['overdueAssignments'] }}</div>
                        <div class="stat-title">Tugas Terlambat</div>
                        <small class="text-muted">Lewat deadline</small>
                    </div>
                </div>
            </div>

            <!-- Recent Assignments -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="data-table">
                        <div class="table-header">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-history me-2"></i>Penugasan Terbaru
                            </h5>
                        </div>

                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th width="35%">Judul Penugasan</th>
                                        <th width="15%">Divisi</th>
                                        <th width="15%">Status</th>
                                        <th width="15%">Deadline</th>
                                        <th width="15%">Prioritas</th>
                                        <th width="5%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentAssignments as $assignment)
                                    <tr>
                                        <td>
                                            <strong>{{ $assignment->title }}</strong>
                                            <div class="text-muted small mt-1">
                                                #{{ $assignment->id }} • Dibuat: {{ $assignment->created_at->format('d/m/Y') }}
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark">
                                                {{ $assignment->division->name }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $assignment->status }}">
                                                {{ $assignment->status_text }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="text-dark">{{ $assignment->deadline->format('d/m/Y') }}</div>
                                            @if($assignment->deadline < now() && !in_array($assignment->status, ['completed', 'on_air']))
                                                <small class="text-danger">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>Terlambat
                                                </small>
                                                @endif
                                        </td>
                                        <td>
                                            <span class="badge priority-{{ $assignment->priority }}">
                                                {{ $assignment->priority_text }}
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <i class="fas fa-inbox"></i>
                                                <h5 class="mt-3">Belum ada penugasan</h5>
                                                <p class="text-muted">Mulai buat penugasan pertama Anda</p>
                                                <button class="btn btn-primary mt-2">
                                                    <i class="fas fa-plus me-1"></i> Buat Penugasan
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($recentAssignments->count() > 0)
                        <div class="p-3 border-top">
                            <a href="{{ route('admin.assignments.index') }}" class="text-primary text-decoration-none">
                                <i class="fas fa-eye me-1"></i> Lihat semua penugasan
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="row">
                <div class="col-md-8 mb-4">
                    <div class="data-table">
                        <div class="table-header">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-info-circle me-2"></i>Informasi Sistem
                            </h5>
                        </div>
                        <div class="p-3">
                            <div class="row text-center">
                                <div class="col-md-3 mb-3">
                                    <div class="h4 fw-bold">{{ $stats['totalUsers'] }}</div>
                                    <div class="text-muted small">Total Pengguna</div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="h4 fw-bold">{{ $stats['totalDivisions'] }}</div>
                                    <div class="text-muted small">Total Divisi</div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="h4 fw-bold">{{ $recentAssignments->count() }}</div>
                                    <div class="text-muted small">Penugasan Aktif</div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <div class="h4 fw-bold">100%</div>
                                    <div class="text-muted small">Sistem Aktif</div>
                                </div>
                            </div>
                            <hr>
                            <div class="alert alert-light border">
                                <h6 class="fw-bold">
                                    <i class="fas fa-user-circle me-2"></i>Selamat datang, {{ auth()->user()->name }}!
                                </h6>
                                <p class="mb-0 small text-muted">
                                    Anda login sebagai Administrator. Sistem Manajemen Penugasan TVRI Kalimantan Selatan siap membantu Anda mengelola semua tugas dan aktivitas.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="data-table">
                        <div class="table-header">
                            <h5 class="mb-0 fw-bold">
                                <i class="fas fa-bell me-2"></i>Aktivitas Terbaru
                            </h5>
                        </div>
                        <div class="p-3">
                            <div class="d-flex align-items-start mb-3">
                                <div class="text-primary me-3">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div>
                                    <div class="small fw-bold">Sistem berjalan normal</div>
                                    <small class="text-muted">Baru saja</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start mb-3">
                                <div class="text-warning me-3">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <div class="small fw-bold">{{ $stats['pendingAssignments'] }} tugas pending</div>
                                    <small class="text-muted">Perlu perhatian</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <div class="text-danger me-3">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div>
                                    <div class="small fw-bold">{{ $stats['overdueAssignments'] }} tugas terlambat</div>
                                    <small class="text-muted">Perlu tindakan cepat</small>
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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>