<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penugasan - TVRI Kalsel AMS</title>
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

        /* Sidebar Minimalis - SAMA DENGAN INDEX */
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

        /* Card Styling */
        .detail-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .detail-card .card-title {
            color: var(--primary);
            border-bottom: 2px solid var(--border);
            padding-bottom: 0.75rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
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

        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 2rem;
            margin: 2rem 0;
        }

        .timeline:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: var(--border);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .timeline-item:before {
            content: '';
            position: absolute;
            left: -2.5rem;
            top: 0.5rem;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background-color: var(--primary);
            border: 3px solid white;
            box-shadow: 0 0 0 2px var(--primary);
        }

        .timeline-item.completed:before {
            background-color: var(--success);
            box-shadow: 0 0 0 2px var(--success);
        }

        .timeline-item.warning:before {
            background-color: var(--warning);
            box-shadow: 0 0 0 2px var(--warning);
        }

        .timeline-item.danger:before {
            background-color: var(--danger);
            box-shadow: 0 0 0 2px var(--danger);
        }

        .timeline-content {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 6px;
            border-left: 3px solid var(--primary);
        }

        /* Output Files */
        .output-file {
            display: flex;
            align-items: center;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 6px;
            margin-bottom: 1rem;
            border: 1px solid var(--border);
            transition: all 0.2s;
        }

        .output-file:hover {
            background: #e9ecef;
            transform: translateY(-2px);
        }

        .file-icon {
            width: 50px;
            height: 50px;
            background-color: var(--primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            margin-right: 1rem;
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

        /* Modal */
        .modal-content {
            border: none;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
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

            .timeline {
                padding-left: 1.5rem;
            }

            .timeline-item:before {
                left: -2rem;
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
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">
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
                    <a class="nav-link active" href="{{ route('admin.assignments.index') }}">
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
                        <h1 class="h3 mb-2 fw-bold">Detail Penugasan</h1>
                        <p class="text-muted mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            Informasi lengkap penugasan #{{ $assignment->id }}
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#statusModal">
                            <i class="fas fa-exchange-alt me-1"></i> Ubah Status
                        </button>
                        <!-- TAMBAHKAN TOMBOL INI: Tombol Selesaikan Tugas -->
                        @if($assignment->status != 'completed')
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#completeAssignmentModal">
                            <i class="fas fa-check-circle me-1"></i> Selesaikan Tugas
                        </button>
                        @endif
                        <a href="{{ route('admin.assignments.edit', $assignment) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                        <a href="{{ route('admin.assignments.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            <!-- Status & Action Bar -->
            <div class="detail-card">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="fw-bold">{{ $assignment->title }}</h5>
                        <div class="d-flex align-items-center gap-3 mt-2">
                            <span class="badge {{ $assignment->status }}">
                                {{ $assignment->status_text }}
                            </span>
                            <span class="badge priority-{{ $assignment->priority }}">
                                {{ $assignment->priority_text }}
                            </span>
                            @if($assignment->deadline < now() && !in_array($assignment->status, ['completed', 'on_air']))
                                <span class="badge bg-danger">
                                    <i class="fas fa-exclamation-triangle me-1"></i> Terlambat
                                </span>
                                @endif
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <small class="text-muted">Deadline:</small>
                        <div class="fw-bold {{ $assignment->deadline < now() && !in_array($assignment->status, ['completed', 'on_air']) ? 'text-danger' : 'text-dark' }}">
                            {{ $assignment->deadline->format('d F Y') }}
                            @if($assignment->deadline < now() && !in_array($assignment->status, ['completed', 'on_air']))
                                <br><small>(Terlambat {{ $assignment->deadline->diffForHumans() }})</small>
                                @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Left Column: Detail Information -->
                <div class="col-lg-8">
                    <!-- Assignment Details -->
                    <div class="detail-card">
                        <h5 class="card-title">
                            <i class="fas fa-info-circle me-2"></i>Informasi Penugasan
                        </h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Divisi</small>
                                <div class="fw-bold">{{ $assignment->division->name }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Tanggal Penugasan</small>
                                <div class="fw-bold">{{ $assignment->assignment_date->format('d F Y') }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Dibuat Oleh</small>
                                <div class="fw-bold">{{ $assignment->creator->name }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <small class="text-muted">Tanggal Dibuat</small>
                                <div class="fw-bold">{{ $assignment->created_at->format('d F Y H:i') }}</div>
                            </div>
                        </div>
                        <hr>
                        <div class="mb-3">
                            <small class="text-muted">Deskripsi</small>
                            <div class="mt-2">{{ $assignment->description }}</div>
                        </div>
                    </div>

                    <!-- Assigned Staff -->
                    <div class="detail-card">
                        <h5 class="card-title">
                            <i class="fas fa-users me-2"></i>Staff yang Ditugaskan
                        </h5>
                        <div class="row">
                            @foreach($assignment->members as $member)
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar" style="width: 40px; height: 40px; font-size: 1rem;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $member->user->name }}</div>
                                        <small class="text-muted">{{ $member->user->email }}</small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Output Files -->
                    <div class="detail-card">
                        <h5 class="card-title">
                            <i class="fas fa-file-upload me-2"></i>Output & Hasil Kerja
                        </h5>

                        @if($assignment->outputs->count() > 0)
                        @foreach($assignment->outputs as $output)
                        <div class="output-file">
                            <div class="file-icon">
                                @if($output->type === 'file')
                                @if(in_array(pathinfo($output->file_name, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif']))
                                <i class="fas fa-image"></i>
                                @elseif(in_array(pathinfo($output->file_name, PATHINFO_EXTENSION), ['mp4', 'mov', 'avi']))
                                <i class="fas fa-video"></i>
                                @elseif(in_array(pathinfo($output->file_name, PATHINFO_EXTENSION), ['pdf']))
                                <i class="fas fa-file-pdf"></i>
                                @else
                                <i class="fas fa-file"></i>
                                @endif
                                @else
                                <i class="fas fa-link"></i>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold">
                                    @if($output->type === 'file')
                                    {{ $output->file_name }}
                                    <small class="text-muted ms-2">({{ round($output->file_size / 1024, 1) }} KB)</small>
                                    @else
                                    <a href="{{ $output->link_url }}" target="_blank" class="text-primary">
                                        {{ $output->link_url }}
                                    </a>
                                    @endif
                                </div>
                                <div class="text-muted small">
                                    Diupload oleh {{ $output->uploadedBy->name }} •
                                    {{ $output->created_at->format('d/m/Y H:i') }}
                                    @if($output->description)
                                    <br>{{ $output->description }}
                                    @endif
                                </div>
                            </div>
                            <div>
                                @if($output->type === 'file')
                                <a href="{{ Storage::url($output->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-download"></i>
                                </a>
                                @endif
                                <form action="{{ route('admin.assignments.delete-output', $output) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus output ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada output yang diupload</p>
                        </div>
                        @endif

                        <!-- Upload Form -->
                        <hr class="my-4">
                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Output Baru
                        </h6>
                        <form action="{{ route('admin.assignments.store-output', $assignment) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tipe Output</label>
                                    <div class="btn-group w-100" role="group">
                                        <input type="radio" class="btn-check" name="type" id="type_file" value="file" autocomplete="off" checked>
                                        <label class="btn btn-outline-primary" for="type_file">
                                            <i class="fas fa-file me-2"></i>File
                                        </label>

                                        <input type="radio" class="btn-check" name="type" id="type_link" value="link" autocomplete="off">
                                        <label class="btn btn-outline-primary" for="type_link">
                                            <i class="fas fa-link me-2"></i>Link
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label for="description" class="form-label">Keterangan (Opsional)</label>
                                    <textarea class="form-control" id="description" name="description" rows="2" placeholder="Deskripsi output..."></textarea>
                                </div>
                            </div>

                            <!-- File Upload Section -->
                            <div id="fileSection">
                                <div class="mb-3">
                                    <label for="file" class="form-label">Pilih File</label>
                                    <input type="file" class="form-control" id="file" name="file" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.mp4,.mov,.avi">
                                    <div class="form-text">Maksimal 20MB. Format: JPG, PNG, PDF, DOC, MP4</div>
                                </div>
                            </div>

                            <!-- Link Input Section (hidden by default) -->
                            <div id="linkSection" style="display: none;">
                                <div class="mb-3">
                                    <label for="link" class="form-label">URL/Link</label>
                                    <input type="url" class="form-control" id="link" name="link" placeholder="https://...">
                                    <div class="form-text">Contoh: Google Drive, YouTube, Vimeo, dll.</div>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload me-2"></i>Upload Output
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right Column: Timeline & Status -->
                <div class="col-lg-4">
                    <!-- Status Timeline -->
                    <div class="detail-card">
                        <h5 class="card-title">
                            <i class="fas fa-history me-2"></i>Riwayat Status
                        </h5>

                        @if($assignment->statusLogs->count() > 0)
                        <div class="timeline">
                            @foreach($assignment->statusLogs->sortByDesc('created_at') as $log)
                            <div class="timeline-item 
                                @if($log->new_status == 'completed') completed
                                @elseif(in_array($log->new_status, ['revision', 'created'])) danger
                                @elseif(in_array($log->new_status, ['shooting', 'editing'])) warning
                                @endif">
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between">
                                        <div class="fw-bold">{{ $log->new_status_text }}</div>
                                        <small class="text-muted">{{ $log->created_at->format('H:i') }}</small>
                                    </div>
                                    <small class="text-muted">
                                        {{ $log->created_at->format('d/m/Y') }}
                                    </small>
                                    <div class="mt-2">
                                        <small class="text-muted">Oleh: {{ $log->changer->name }}</small>
                                        @if($log->notes)
                                        <div class="mt-1 small">{{ $log->notes }}</div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-4">
                            <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada riwayat status</p>
                        </div>
                        @endif
                    </div>

                    <!-- Quick Actions -->
                    <div class="detail-card">
                        <h5 class="card-title">
                            <i class="fas fa-bolt me-2"></i>Aksi Cepat
                        </h5>
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#statusModal">
                                <i class="fas fa-exchange-alt me-2"></i> Ubah Status
                            </button>
                            <!-- TAMBAHKAN TOMBOL INI JUGA DI SINI -->
                            @if($assignment->status != 'completed')
                            <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#completeAssignmentModal">
                                <i class="fas fa-check-circle me-2"></i> Tandai Selesai
                            </button>
                            @endif
                            <a href="{{ route('admin.assignments.edit', $assignment) }}" class="btn btn-outline-warning">
                                <i class="fas fa-edit me-2"></i> Edit Penugasan
                            </a>
                            <form action="{{ route('admin.assignments.destroy', $assignment) }}" method="POST" onsubmit="return confirm('Hapus penugasan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100">
                                    <i class="fas fa-trash me-2"></i> Hapus Penugasan
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Status Information -->
                    <div class="detail-card">
                        <h5 class="card-title">
                            <i class="fas fa-chart-line me-2"></i>Informasi Status
                        </h5>
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Status Saat Ini</span>
                                <span class="badge {{ $assignment->status }}">{{ $assignment->status_text }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Prioritas</span>
                                <span class="badge priority-{{ $assignment->priority }}">{{ $assignment->priority_text }}</span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Sisa Waktu</span>
                                <span class="fw-bold {{ $assignment->deadline < now() ? 'text-danger' : 'text-success' }}">
                                    @if($assignment->deadline < now())
                                        Terlambat {{ $assignment->deadline->diffForHumans() }}
                                        @else
                                        {{ $assignment->deadline->diffForHumans(['parts' => 2]) }}
                                        @endif
                                        </span>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Jumlah Output</span>
                                <span class="fw-bold">{{ $assignment->outputs->count() }}</span>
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

    <!-- Status Modal -->
    <div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel">
                        <i class="fas fa-exchange-alt me-2"></i>Ubah Status Penugasan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.assignments.update-status', $assignment) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="status" class="form-label">Status Baru</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="created" {{ $assignment->status == 'created' ? 'selected' : '' }}>Dibuat</option>
                                <option value="assigned" {{ $assignment->status == 'assigned' ? 'selected' : '' }}>Ditugaskan</option>
                                <option value="shooting" {{ $assignment->status == 'shooting' ? 'selected' : '' }}>Proses Liputan/Shooting</option>
                                <option value="editing" {{ $assignment->status == 'editing' ? 'selected' : '' }}>Proses Editing</option>
                                <option value="revision" {{ $assignment->status == 'revision' ? 'selected' : '' }}>Revisi</option>
                                <option value="ready_to_air" {{ $assignment->status == 'ready_to_air' ? 'selected' : '' }}>Siap Tayang</option>
                                <option value="on_air" {{ $assignment->status == 'on_air' ? 'selected' : '' }}>Tayang</option>
                                <option value="completed" {{ $assignment->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan (Opsional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Tambahkan catatan perubahan status..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal untuk Menyelesaikan Tugas -->
    <div class="modal fade" id="completeAssignmentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle me-2"></i>Konfirmasi Penyelesaian Tugas
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('admin.assignments.update-status', $assignment) }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menandai tugas ini sebagai <strong>Selesai</strong>?</p>
                        <p><strong>{{ $assignment->title }}</strong></p>
                        
                        <div class="mb-3">
                            <label class="form-label">Catatan (Opsional)</label>
                            <textarea name="notes" class="form-control" rows="3" 
                                      placeholder="Tambahkan catatan tentang penyelesaian tugas..."></textarea>
                        </div>
                        
                        <input type="hidden" name="status" value="completed">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check me-1"></i> Ya, Selesaikan Tugas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle antara file dan link upload
        document.addEventListener('DOMContentLoaded', function() {
            const fileRadio = document.getElementById('type_file');
            const linkRadio = document.getElementById('type_link');
            const fileSection = document.getElementById('fileSection');
            const linkSection = document.getElementById('linkSection');
            const fileInput = document.getElementById('file');
            const linkInput = document.getElementById('link');

            function toggleUploadType() {
                if (fileRadio.checked) {
                    fileSection.style.display = 'block';
                    linkSection.style.display = 'none';
                    fileInput.required = true;
                    linkInput.required = false;
                } else {
                    fileSection.style.display = 'none';
                    linkSection.style.display = 'block';
                    fileInput.required = false;
                    linkInput.required = true;
                }
            }

            fileRadio.addEventListener('change', toggleUploadType);
            linkRadio.addEventListener('change', toggleUploadType);

            // Inisialisasi awal
            toggleUploadType();

            // Auto-hide alerts after 5 seconds
            setTimeout(function() {
                const alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });
    </script>
</body>
</html>