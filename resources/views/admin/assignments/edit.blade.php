<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penugasan - TVRI Kalsel AMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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

        /* Form Card */
        .form-card {
            background: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        /* Form Styling */
        .form-label {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select {
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 0.75rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(0, 84, 166, 0.25);
        }

        .required:after {
            content: " *";
            color: var(--danger);
        }

        /* Assignment Info Box */
        .assignment-info-box {
            background: #f8f9fa;
            border-left: 4px solid var(--primary);
            padding: 1rem;
            border-radius: 6px;
            margin-bottom: 2rem;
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

        /* Select2 Custom */
        .select2-container--default .select2-selection--multiple {
            border: 1px solid var(--border);
            border-radius: 6px;
            min-height: 45px;
            padding: 5px;
        }

        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(0, 84, 166, 0.25);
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
                        <h1 class="h3 mb-2 fw-bold">Edit Penugasan</h1>
                        <p class="text-muted mb-0">
                            <i class="fas fa-edit me-2"></i>
                            Edit data penugasan #{{ $assignment->id }}
                        </p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.assignments.show', $assignment) }}" class="btn btn-outline-info">
                            <i class="fas fa-eye me-1"></i> Lihat Detail
                        </a>
                        <a href="{{ route('admin.assignments.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            <!-- Assignment Info Box -->
            <div class="assignment-info-box">
                <div class="row">
                    <div class="col-md-3">
                        <small class="text-muted">Status</small>
                        <div>
                            <span class="badge {{ $assignment->status }}">
                                {{ $assignment->status_text }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Dibuat Oleh</small>
                        <div class="fw-bold">{{ $assignment->creator->name }}</div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Tanggal Dibuat</small>
                        <div class="fw-bold">{{ $assignment->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Terakhir Diupdate</small>
                        <div class="fw-bold">{{ $assignment->updated_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <div class="form-card">
                <form action="{{ route('admin.assignments.update', $assignment) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @if($errors->any())
                    <div class="alert alert-danger">
                        <h5><i class="fas fa-exclamation-triangle me-2"></i> Terdapat kesalahan:</h5>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Row 1: Judul dan Divisi -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title" class="form-label required">Judul Penugasan</label>
                                <input type="text" class="form-control" id="title" name="title"
                                    value="{{ old('title', $assignment->title) }}"
                                    placeholder="Contoh: Liputan Acara HUT Kota Banjarmasin" required>
                                <div class="form-text">Berikan judul yang jelas dan deskriptif.</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="division_id" class="form-label required">Divisi</label>
                                <select class="form-select" id="division_id" name="division_id" required>
                                    <option value="">Pilih Divisi</option>
                                    @foreach($divisions as $division)
                                    <option value="{{ $division->id }}"
                                        {{ old('division_id', $assignment->division_id) == $division->id ? 'selected' : '' }}>
                                        {{ $division->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Deskripsi -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="description" class="form-label required">Deskripsi Penugasan</label>
                                <textarea class="form-control" id="description" name="description"
                                    rows="4" placeholder="Jelaskan detail penugasan..." required>{{ old('description', $assignment->description) }}</textarea>
                                <div class="form-text">Jelaskan tugas, lokasi, peralatan yang dibutuhkan, dll.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Prioritas dan Tanggal -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="priority" class="form-label required">Prioritas</label>
                                <select class="form-select" id="priority" name="priority" required>
                                    <option value="">Pilih Prioritas</option>
                                    <option value="low" {{ old('priority', $assignment->priority) == 'low' ? 'selected' : '' }}>Rendah</option>
                                    <option value="medium" {{ old('priority', $assignment->priority) == 'medium' ? 'selected' : '' }}>Sedang</option>
                                    <option value="high" {{ old('priority', $assignment->priority) == 'high' ? 'selected' : '' }}>Tinggi</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="assignment_date" class="form-label required">Tanggal Penugasan</label>
                                <input type="date" class="form-control" id="assignment_date" name="assignment_date"
                                    value="{{ old('assignment_date', $assignment->assignment_date->format('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="deadline" class="form-label required">Deadline</label>
                                <input type="date" class="form-control" id="deadline" name="deadline"
                                    value="{{ old('deadline', $assignment->deadline->format('Y-m-d')) }}" required>
                                <div class="form-text">Batas waktu penyelesaian tugas.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Pilih Anggota Staff -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="members" class="form-label required">Pilih Anggota Staff</label>
                                <select class="form-select select2-multiple" id="members" name="members[]" multiple="multiple" required>
                                    @foreach($staffUsers as $divisionName => $users)
                                    <optgroup label="Divisi {{ $divisionName }}">
                                        @foreach($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ in_array($user->id, old('members', $selectedMembers)) ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                        @endforeach
                                    </optgroup>
                                    @endforeach
                                </select>
                                <div class="form-text">Pilih satu atau lebih staff yang akan ditugaskan.</div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="row">
                        <div class="col-12">
                            <hr>
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('admin.assignments.show', $assignment) }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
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

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // Inisialisasi Select2
        $(document).ready(function() {
            $('.select2-multiple').select2({
                placeholder: "Pilih staff...",
                allowClear: true,
                width: '100%'
            });

            // Validasi tanggal
            const assignmentDate = document.getElementById('assignment_date');
            const deadline = document.getElementById('deadline');

            assignmentDate.addEventListener('change', function() {
                deadline.min = this.value;
                if (deadline.value && deadline.value < this.value) {
                    deadline.value = this.value;
                }
            });

            deadline.addEventListener('change', function() {
                if (assignmentDate.value && this.value < assignmentDate.value) {
                    alert('Deadline tidak boleh sebelum tanggal penugasan!');
                    this.value = assignmentDate.value;
                }
            });
        });
    </script>
</body>

</html>