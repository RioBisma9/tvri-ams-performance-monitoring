<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Penugasan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <h2>Buat Penugasan Baru</h2>

        <hr>

        <form action="{{ route('kepala_divisi.assignments.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label class="form-label">
                    Judul Penugasan
                </label>

                <input
                    type="text"
                    name="title"
                    class="form-control"
                    placeholder="Masukkan judul penugasan">
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Deskripsi Penugasan
                </label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="5"
                    placeholder="Masukkan deskripsi penugasan"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Prioritas
                </label>

                <select name="priority" class="form-select">
                    <option value="">Pilih Prioritas</option>
                    <option value="low">Rendah</option>
                    <option value="medium">Sedang</option>
                    <option value="high">Tinggi</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Tanggal Penugasan
                </label>

                <input
                    type="date"
                    class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">
                    Deadline
                </label>

                <input
                    type="date"
                    name="deadline"
                    class="form-control">
            </div>

        <div class="mb-3">
    <label class="form-label">
        Pilih Staff
    </label>

    @forelse($staffs as $staff)

        <div class="form-check">
            <input
                class="form-check-input"
                type="checkbox"
                name="members[]"
                value="{{ $staff->id }}"
                id="staff{{ $staff->id }}">

            <label
                class="form-check-label"
                for="staff{{ $staff->id }}">

                {{ $staff->name }}

            </label>
        </div>

    @empty

        <p class="text-danger">
            Belum ada staff pada divisi ini.
        </p>

    @endforelse
</div>

            <button class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('kepala_divisi.assignments.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</body>

</html>