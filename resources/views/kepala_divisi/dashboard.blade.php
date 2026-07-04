<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala Divisi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Dashboard Kepala Divisi</h2>
                <p class="text-muted mb-0">
                    Selamat datang,
                    <strong>{{ auth()->user()->name }}</strong>
                </p>
            </div>

            <a href="{{ route('kepala_divisi.assignments.index') }}"
                class="btn btn-primary">
                Kelola Penugasan
            </a>
        </div>

        <div class="row g-3">

            <div class="col-md-3">
                <div class="card border-primary shadow-sm">
                    <div class="card-body">
                        <h6>Total Penugasan</h6>
                        <h2>{{ $totalAssignments }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-warning shadow-sm">
                    <div class="card-body">
                        <h6>Penugasan Aktif</h6>
                        <h2>{{ $activeAssignments }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-success shadow-sm">
                    <div class="card-body">
                        <h6>Selesai</h6>
                        <h2>{{ $completedAssignments }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-danger shadow-sm">
                    <div class="card-body">
                        <h6>Terlambat</h6>
                        <h2>{{ $overdueAssignments }}</h2>
                    </div>
                </div>
            </div>

        </div>

        <div class="row mt-4">

            <div class="col-md-4">

                <div class="card shadow-sm">
                    <div class="card-header">
                        Informasi Divisi
                    </div>

                    <div class="card-body">

                        <p>
                            <strong>Jumlah Staff</strong><br>
                            {{ $totalStaff }} orang
                        </p>

                        <p class="mb-0">
                            <strong>Divisi</strong><br>
                            {{ auth()->user()->division->name }}
                        </p>

                    </div>

                </div>

            </div>

            <div class="col-md-8">

                <div class="card shadow-sm">

                    <div class="card-header">
                        5 Penugasan Terbaru
                    </div>

                    <div class="card-body p-0">

                        <table class="table table-hover mb-0">

                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Prioritas</th>
                                    <th>Status</th>
                                    <th>Deadline</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($latestAssignments as $assignment)

                                <tr>

                                    <td>
                                        <a href="{{ route('kepala_divisi.assignments.show', $assignment) }}"
                                            class="text-decoration-none fw-semibold">
                                            {{ $assignment->title }}
                                        </a>
                                    </td>

                                    <td>
                                        <span class="badge bg-{{ $assignment->priority_color }}">
                                            {{ $assignment->priority_text }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="badge bg-{{ $assignment->status_color }}">
                                            {{ $assignment->status_text }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $assignment->deadline->format('d M Y') }}
                                    </td>

                                </tr>

                                @empty

                                <tr>
                                    <td colspan="3" class="text-center py-4">
                                        Belum ada penugasan.
                                    </td>
                                </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

        </div>

    </div>

    <div class="card shadow-sm mt-4">

        <div class="card-header">
            Progress Penugasan
        </div>

        <div class="card-body">

            <div class="row text-center">

                <div class="col">
                    <h6>Dibuat</h6>
                    <span class="badge bg-secondary fs-6">
                        {{ $statusSummary['created'] }}
                    </span>
                </div>

                <div class="col">
                    <h6>Ditugaskan</h6>
                    <span class="badge bg-info fs-6">
                        {{ $statusSummary['assigned'] }}
                    </span>
                </div>

                <div class="col">
                    <h6>Shooting</h6>
                    <span class="badge bg-warning text-dark fs-6">
                        {{ $statusSummary['shooting'] }}
                    </span>
                </div>

                <div class="col">
                    <h6>Editing</h6>
                    <span class="badge bg-primary fs-6">
                        {{ $statusSummary['editing'] }}
                    </span>
                </div>

                <div class="col">
                    <h6>Revisi</h6>
                    <span class="badge bg-danger fs-6">
                        {{ $statusSummary['revision'] }}
                    </span>
                </div>

                <div class="col">
                    <h6>Siap Tayang</h6>
                    <span class="badge bg-success fs-6">
                        {{ $statusSummary['ready_to_air'] }}
                    </span>
                </div>

                <div class="col">
                    <h6>Tayang</h6>
                    <span class="badge bg-success fs-6">
                        {{ $statusSummary['on_air'] }}
                    </span>
                </div>

                <div class="col">
                    <h6>Selesai</h6>
                    <span class="badge bg-dark fs-6">
                        {{ $statusSummary['completed'] }}
                    </span>
                </div>

            </div>

               </div>

    </div>

    <div class="card shadow-sm mt-4">

        <div class="card-header">
            Grafik Progress Penugasan
        </div>

        <div class="card-body">
            <canvas id="statusChart"></canvas>
        </div>

    </div>
    
    <div class="card shadow-sm mt-4">

    <div class="card-header">
        Aksi Cepat
    </div>

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-4">
                <a href="{{ route('kepala_divisi.assignments.create') }}"
                   class="btn btn-primary w-100">
                    + Buat Penugasan
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('kepala_divisi.assignments.index') }}"
                   class="btn btn-success w-100">
                    Semua Penugasan
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('profile.edit') }}"
                   class="btn btn-secondary w-100">
                    Profil Saya
                </a>
            </div>

        </div>

    </div>

</div>
    

</div>



<script>
const ctx = document.getElementById('statusChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [
            'Dibuat',
            'Ditugaskan',
            'Shooting',
            'Editing',
            'Revisi',
            'Siap Tayang',
            'Tayang',
            'Selesai'
        ],
        datasets: [{
            label: 'Jumlah Penugasan',
            data: [
                {{ $statusSummary['created'] }},
                {{ $statusSummary['assigned'] }},
                {{ $statusSummary['shooting'] }},
                {{ $statusSummary['editing'] }},
                {{ $statusSummary['revision'] }},
                {{ $statusSummary['ready_to_air'] }},
                {{ $statusSummary['on_air'] }},
                {{ $statusSummary['completed'] }}
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>

</body>
</html>