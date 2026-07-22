<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - TVRI Kalsel AMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .report-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .report-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .report-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }
        
        .report-1 { border-top: 4px solid #0054A6; }
        .report-2 { border-top: 4px solid #28a745; }
        .report-3 { border-top: 4px solid #ffc107; }
        .report-4 { border-top: 4px solid #dc3545; }
        .report-5 { border-top: 4px solid #6c757d; }
    </style>
</head>
<body>
    <div class="container py-5">
        <!-- TAMBAH TOMBOL KEMBALI DI SINI -->
        <div class="row mb-4">
            <div class="col-12">
                @php
                    $user = auth()->user();
                    if ($user->isAdmin()) {
                        $backRoute = route('admin.dashboard');
                    } elseif ($user->isStaff()) {
                        $backRoute = route('staff.dashboard');
                    } elseif ($user->isViewer()) {
                        $backRoute = route('viewer.dashboard');
                    } else {
                        $backRoute = route('dashboard');
                    }
                @endphp
                
                <a href="{{ $backRoute }}" class="btn btn-outline-secondary mb-3">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
                
                <h1 class="h3 fw-bold">
                    <i class="fas fa-chart-bar me-2"></i>Laporan Sistem
                </h1>
                <p class="text-muted">Pilih jenis laporan yang ingin di-generate</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Laporan 1: Semua Penugasan per Periode -->
            <div class="col-md-4">
                <div class="card report-card report-1 h-100">
                    <div class="card-body text-center p-4">
                        <div class="report-icon text-primary">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h5 class="card-title fw-bold">Penugasan per Periode</h5>
                        <p class="card-text text-muted small">
                            Laporan semua penugasan dalam periode tertentu dengan filter divisi dan status
                        </p>
                        <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#modalReport1">
                            <i class="fas fa-download me-2"></i>Generate
                        </button>
                    </div>
                </div>
            </div>

            <!-- Laporan 2: Penugasan per Divisi -->
            <div class="col-md-4">
                <div class="card report-card report-2 h-100">
                    <div class="card-body text-center p-4">
                        <div class="report-icon text-success">
                            <i class="fas fa-sitemap"></i>
                        </div>
                        <h5 class="card-title fw-bold">Penugasan per Divisi</h5>
                        <p class="card-text text-muted small">
                            Laporan detail penugasan berdasarkan divisi tertentu dalam periode tertentu
                        </p>
                        <button class="btn btn-outline-success w-100" data-bs-toggle="modal" data-bs-target="#modalReport2">
                            <i class="fas fa-download me-2"></i>Generate
                        </button>
                    </div>
                </div>
            </div>

            <!-- Laporan 3: Kinerja Staff -->
            <div class="col-md-4">
                <div class="card report-card report-3 h-100">
                    <div class="card-body text-center p-4">
                        <div class="report-icon text-warning">
                            <i class="fas fa-users"></i>
                        </div>
                        <h5 class="card-title fw-bold">Kinerja Staff</h5>
                        <p class="card-text text-muted small">
                            Laporan performa staff berdasarkan penyelesaian tugas dalam periode tertentu
                        </p>
                        <button class="btn btn-outline-warning w-100" data-bs-toggle="modal" data-bs-target="#modalReport3">
                            <i class="fas fa-download me-2"></i>Generate
                        </button>
                    </div>
                </div>
            </div>

            <!-- Laporan 4: Tugas Terlambat -->
            <div class="col-md-4">
                <div class="card report-card report-4 h-100">
                    <div class="card-body text-center p-4">
                        <div class="report-icon text-danger">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h5 class="card-title fw-bold">Tugas Terlambat</h5>
                        <p class="card-text text-muted small">
                            Laporan tugas yang melewati deadline dan belum selesai dalam periode tertentu
                        </p>
                        <button class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#modalReport4">
                            <i class="fas fa-download me-2"></i>Generate
                        </button>
                    </div>
                </div>
            </div>

            <!-- Laporan 5: Tugas Selesai -->
            <div class="col-md-4">
                <div class="card report-card report-5 h-100">
                    <div class="card-body text-center p-4">
                        <div class="report-icon text-secondary">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h5 class="card-title fw-bold">Tugas Selesai</h5>
                        <p class="card-text text-muted small">
                            Laporan tugas yang telah diselesaikan dalam periode tertentu dengan statistik
                        </p>
                        <button class="btn btn-outline-secondary w-100" data-bs-toggle="modal" data-bs-target="#modalReport5">
                            <i class="fas fa-download me-2"></i>Generate
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Laporan 1 -->
    <div class="modal fade" id="modalReport1" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-calendar-alt me-2"></i>Laporan Penugasan per Periode
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('reports.assignments-by-period') }}" method="GET">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d', strtotime('-1 month')) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Divisi (Opsional)</label>
                            <select name="division_id" class="form-select">
                                <option value="">Semua Divisi</option>
                                @foreach($divisions as $division)
                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status (Opsional)</label>
                            <select name="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="created">Dibuat</option>
                                <option value="assigned">Ditugaskan</option>
                                <option value="shooting">Proses Liputan/Shooting</option>
                                <option value="editing">Proses Editing</option>
                                <option value="revision">Revisi</option>
                                <option value="ready_to_air">Siap Tayang</option>
                                <option value="on_air">Tayang</option>
                                <option value="completed">Selesai</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-download me-2"></i>Generate PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Laporan 2 -->
    <div class="modal fade" id="modalReport2" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-sitemap me-2"></i>Laporan Penugasan per Divisi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('reports.assignments-by-division') }}" method="GET">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Divisi</label>
                            <select name="division_id" class="form-select" required>
                                <option value="">Pilih Divisi</option>
                                @foreach($divisions as $division)
                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai (Opsional)</label>
                            <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d', strtotime('-1 month')) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Akhir (Opsional)</label>
                            <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-download me-2"></i>Generate PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Laporan 3 -->
    <div class="modal fade" id="modalReport3" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-users me-2"></i>Laporan Kinerja Staff
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('reports.staff-performance') }}" method="GET">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d', strtotime('-1 month')) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-download me-2"></i>Generate PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Laporan 4 -->
    <div class="modal fade" id="modalReport4" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-exclamation-triangle me-2"></i>Laporan Tugas Terlambat
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('reports.overdue-assignments') }}" method="GET">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai (Opsional)</label>
                            <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d', strtotime('-1 month')) }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Akhir (Opsional)</label>
                            <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-download me-2"></i>Generate PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Laporan 5 -->
    <div class="modal fade" id="modalReport5" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-check-circle me-2"></i>Laporan Tugas Selesai
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('reports.completed-assignments') }}" method="GET">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" value="{{ date('Y-m-d', strtotime('-1 month')) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Akhir</label>
                            <input type="date" name="end_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Divisi (Opsional)</label>
                            <select name="division_id" class="form-select">
                                <option value="">Semua Divisi</option>
                                @foreach($divisions as $division)
                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-dark">
                            <i class="fas fa-download me-2"></i>Generate PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>