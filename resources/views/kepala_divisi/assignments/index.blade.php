<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penugasan Kepala Divisi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Penugasan Kepala Divisi</h2>

            <a href="{{ route('kepala_divisi.assignments.create') }}"
                class="btn btn-primary">
                + Buat Penugasan
            </a>
        </div>

        <hr>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Anggota</th>
                    <th>Status</th>
                    <th>Deadline</th>
                </tr>
            </thead>

            <tbody>

                @forelse($assignments as $assignment)

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        <a href="{{ route('kepala_divisi.assignments.show', $assignment->id) }}">
                            {{ $assignment->title }}
                        </a>
                    </td>

                    <td>

                        @foreach($assignment->members as $member)

                        <span class="badge bg-primary">
                            {{ $member->user->name }}
                        </span>

                        @endforeach

                    </td>

                    <td>{{ $assignment->status }}</td>

                    <td>{{ $assignment->deadline }}</td>
                </tr>

                @empty

                <tr>
                    <td colspan="4" class="text-center">
                        Belum ada penugasan.
                    </td>
                </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</body>

</html>