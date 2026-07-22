<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas Saya - TVRI Kalsel AMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Gunakan style yang sama dengan staff dashboard */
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

        /* Sidebar - SAMA DENGAN STAFF DASHBOARD */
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
                    <a class="nav-link" href="{{ route('staff.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard Staff
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('staff.assignments.index') }}">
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
                        <h1 class="h3 mb-2 fw-bold">Tugas Saya</h1>
                        <p class="text-muted mb-0">
                            <i class="fas fa-list me-2"></i>
                            Daftar penugasan yang diberikan kepada Anda
                        </p>
                    </div>
                </div>
            </div>

            <!-- Filter -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('staff.assignments.index') }}" class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Cari judul/deskripsi..."
                                value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                @foreach($statuses as $key => $label)
                                <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="priority" class="form-select">
                                <option value="">Semua Prioritas</option>
                                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Rendah</option>
                                <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Sedang</option>
                                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>Tinggi</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-2"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tabel Tugas -->
            <div class="data-table">
                <div class="table-header">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-list-check me-2"></i>Daftar Tugas Anda
                    </h5>
                </div>

                <div class="table-responsive">
                    @if($assignments->count() > 0)
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Judul Tugas</th>
                                <th>Divisi</th>
                                <th>Status</th>
                                <th>Prioritas</th>
                                <th>Deadline</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($assignments as $assignment)
                            <tr>
                                <td>#{{ $assignment->id }}</td>
                                <td>
                                    <strong>{{ $assignment->title }}</strong>
                                    <div class="text-muted small">
                                        {{ Str::limit($assignment->description, 50) }}
                                    </div>
                                </td>
                                <td>{{ $assignment->division->name }}</td>
                                <td>
                                    <span class="badge {{ $assignment->status }}">
                                        {{ $assignment->status_text }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge priority-{{ $assignment->priority }}">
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
                                <td>
                                    <a href="{{ route('staff.assignments.show', $assignment) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                        <h5>Belum ada tugas yang ditugaskan kepada Anda</h5>
                        <p class="text-muted">Silakan tunggu administrator untuk menugaskan tugas kepada Anda.</p>
                    </div>
                    @endif
                </div>

                @if($assignments->count() > 0)
                <div class="p-3 border-top">
                    {{ $assignments->links() }}
                </div>
                @endif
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