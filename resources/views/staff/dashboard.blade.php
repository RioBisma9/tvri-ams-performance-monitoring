<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Staff - TVRI Kalsel AMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0054A6;
            --primary-dark: #003d7a;
            --secondary: #6c757d;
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

        /* Sidebar */
        #sidebar {
            background-color: #2c3e50;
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

        /* Stat Cards */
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

        .stat-card.active {
            border-top-color: var(--warning);
        }

        .stat-card.overdue {
            border-top-color: var(--danger);
        }

        .stat-card.revision {
            border-top-color: var(--secondary);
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

        /* Badge */
        .badge {
            padding: 0.5rem 1rem;
            font-weight: 500;
            border-radius: 20px;
            font-size: 0.85rem;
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
                    <a class="nav-link active" href="{{ route('staff.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard Staff
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('staff.assignments.index') }}">
                        <i class="fas fa-tasks"></i> Tugas Saya
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('staff.assignments.index', ['status' => 'completed']) }}">
                        <i class="fas fa-history"></i> Riwayat Selesai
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
                        <small class="text-white-50">Staff</small>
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
                        <h1 class="h3 mb-2 fw-bold">Dashboard Staff</h1>
                        <p class="text-muted mb-0">
                            <i class="fas fa-calendar me-2"></i>
                            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                        </p>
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
                        <div class="stat-number">{{ $stats['myAssignments'] ?? 0 }}</div>
                        <div class="stat-title">Total Tugas Saya</div>
                        <small class="text-muted">Tugas yang ditugaskan</small>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="stat-card active">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-number">{{ $stats['activeAssignments'] ?? 0 }}</div>
                        <div class="stat-title">Tugas Aktif</div>
                        <small class="text-muted">Sedang dikerjakan</small>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="stat-card overdue">
                        <div class="stat-icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="stat-number">{{ $stats['overdueAssignments'] ?? 0 }}</div>
                        <div class="stat-title">Tugas Terlambat</div>
                        <small class="text-muted">Lewat deadline</small>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-3">
                    <div class="stat-card revision">
                        <div class="stat-icon">
                            <i class="fas fa-edit"></i>
                        </div>
                        <div class="stat-number">{{ $stats['needRevision'] ?? 0 }}</div>
                        <div class="stat-title">Perlu Revisi</div>
                        <small class="text-muted">Tugas butuh perbaikan</small>
                    </div>
                </div>
            </div>

            <!-- Welcome Message -->
            <div class="alert alert-info mb-4">
                <h4>Selamat datang, {{ auth()->user()->name }}!</h4>
                <p>Ini adalah dashboard staff untuk sistem manajemen penugasan TVRI Kalimantan Selatan.</p>
                <hr>
                <p class="mb-0">
                    <strong>Login sebagai:</strong> {{ auth()->user()->name }} ({{ auth()->user()->email }})<br>
                    <strong>Role:</strong> {{ auth()->user()->role_text }}<br>
                    <strong>Divisi:</strong> {{ auth()->user()->division_name }}
                </p>
            </div>

            <!-- Tugas Terbaru -->
            @if(isset($recentAssignments) && $recentAssignments->count() > 0)
            <div class="data-table mb-4">
                <div class="table-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-history me-2"></i>Tugas Terbaru Anda
                    </h5>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th width="40%">Judul Tugas</th>
                                <th width="20%">Status</th>
                                <th width="20%">Deadline</th>
                                <th width="20%">Prioritas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAssignments as $assignment)
                            <tr>
                                <td>
                                    <strong>{{ $assignment->title }}</strong>
                                    <div class="text-muted small mt-1">
                                        #{{ $assignment->id }} • Divisi: {{ $assignment->division->name }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: #e3f2fd; color: #1976d2;">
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
                                    <span class="badge" style="background-color: {{ $assignment->priority == 'high' ? '#ffebee' : ($assignment->priority == 'medium' ? '#fff3e0' : '#e8f5e9') }}; color: {{ $assignment->priority == 'high' ? '#d32f2f' : ($assignment->priority == 'medium' ? '#f57c00' : '#388e3c') }};">
                                        {{ $assignment->priority_text }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <div class="alert alert-warning">
                <h5><i class="fas fa-inbox me-2"></i>Belum ada tugas yang ditugaskan kepada Anda</h5>
                <p>Silakan tunggu administrator untuk menugaskan tugas kepada Anda.</p>
            </div>
            @endif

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