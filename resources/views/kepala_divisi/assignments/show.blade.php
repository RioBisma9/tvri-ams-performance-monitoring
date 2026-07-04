<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Detail Penugasan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <a href="{{ route('kepala_divisi.assignments.index') }}"
            class="btn btn-secondary mb-4">
            ← Kembali
        </a>

        <div class="card shadow-sm">

            <div class="card-header">
                <h4 class="mb-0">
                    {{ $assignment->title }}
                </h4>
            </div>

            <div class="card-body">

                <p>
                    <strong>Deskripsi</strong>
                </p>

                <p>
                    {{ $assignment->description }}
                </p>

                <hr>

                <h5 class="mt-4">Anggota Penugasan</h5>

                <table class="table table-bordered mt-3">

                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Peran</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($assignment->members as $member)

                        <tr>
                            <td>{{ $member->user->name }}</td>
                            <td>{{ $member->role_in_assignment }}</td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="2" class="text-center">
                                Belum ada anggota.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

                <div class="row">

                    <div class="col-md-6">

                        <p>
                            <strong>Status</strong><br>

                            <span class="badge bg-{{ $assignment->status_color }}">
                                {{ $assignment->status_text }}
                            </span>
                        </p>

                        <p>
                            <strong>Prioritas</strong><br>

                            <span class="badge bg-{{ $assignment->priority_color }}">
                                {{ $assignment->priority_text }}
                            </span>
                        </p>

                    </div>

                    <div class="col-md-6">

                        <p>
                            <strong>Deadline</strong><br>
                            {{ $assignment->deadline->format('d M Y') }}
                        </p>

                        <p>
                            <strong>Dibuat Oleh</strong><br>
                            {{ $assignment->creator->name }}
                        </p>

                        <hr>

                        <h5>Timeline Progress</h5>

                        <ul class="list-group">

                            @foreach($assignment->histories as $history)

                            <li class="list-group-item d-flex justify-content-between">

                                <div>
                                    <strong>{{ \App\Models\Assignment::getStatusText($history->status) }}</strong>
                                    <br>
                                    <small>{{ $history->user->name }}</small>
                                </div>

                                <small>
                                    {{ $history->created_at->format('d M Y H:i') }}
                                </small>

                            </li>

                            @endforeach

                        </ul>

                        <hr>

                        <form action="{{ route('kepala_divisi.assignments.update-status', $assignment) }}"
                            method="POST">

                            @csrf
                            @method('PATCH')

                            <label class="form-label">
                                <strong>Ubah Status</strong>
                            </label>

                            <select name="status" class="form-select">

                                @if($assignment->status == 'created')
                                <option value="assigned">Ditugaskan</option>

                                @elseif($assignment->status == 'assigned')
                                <option value="shooting">Shooting</option>

                                @elseif($assignment->status == 'shooting')
                                <option value="editing">Editing</option>

                                @elseif($assignment->status == 'editing')
                                <option value="revision">Revisi</option>
                                <option value="ready_to_air">Siap Tayang</option>

                                @elseif($assignment->status == 'revision')
                                <option value="editing">Editing</option>

                                @elseif($assignment->status == 'ready_to_air')
                                <option value="on_air">Tayang</option>

                                @elseif($assignment->status == 'on_air')
                                <option value="completed">Selesai</option>

                                @elseif($assignment->status == 'completed')
                                <option disabled selected>Penugasan telah selesai</option>
                                @endif

                            </select>

                            <button class="btn btn-primary mt-3">
                                Simpan Status
                            </button>

                        </form>

                    </div>

                </div>

            </div>

            <hr>

            <hr>

            <h5>Output Penugasan</h5>

            @forelse($assignment->outputs as $output)

            <div class="border rounded p-3 mb-2">

                <strong>{{ $output->description }}</strong><br>

                @if($output->type == 'file')

                <a href="{{ asset('storage/' . $output->file_path) }}" target="_blank">
                    {{ $output->file_name }}
                </a>

                @else

                <a href="{{ $output->link_url }}" target="_blank">
                    {{ $output->link_url }}
                </a>

                @endif

                <br>

                <small class="text-muted">
                    Upload oleh {{ $output->uploadedBy->name }}
                </small>

            </div>

            @empty

            <p class="text-muted">
                Belum ada output yang diupload.
            </p>

            @endforelse

            <div class="card-footer d-flex gap-2">

                <a href="{{ route('kepala_divisi.assignments.edit', $assignment) }}"
                    class="btn btn-warning">
                    Edit Penugasan
                </a>

                <form action="{{ route('kepala_divisi.assignments.destroy', $assignment) }}"
                    method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus penugasan ini?')">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Hapus Penugasan
                    </button>

                </form>

                <hr>

                <h5>Riwayat Status</h5>

                <table class="table table-sm table-bordered mt-3">

                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Status</th>
                            <th>Diubah Oleh</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($assignment->histories as $history)

                        <tr>
                            <td>{{ $history->created_at->format('d M Y H:i') }}</td>
                            <td>{{ App\Models\Assignment::getStatusText($history->status) }}</td>
                            <td>{{ $history->user->name }}</td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="3" class="text-center">
                                Belum ada riwayat.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


        </div>


    </div>

</body>

</html>