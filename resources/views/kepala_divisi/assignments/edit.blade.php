<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penugasan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <h2>Edit Penugasan</h2>

        <hr>

        <form action="{{ route('kepala_divisi.assignments.update', $assignment->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul Penugasan</label>

                <<input
                    type="text"
                    name="title"
                    class="form-control"
                    value="{{ old('title', $assignment->title) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="5">{{ old('description', $assignment->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Prioritas</label>

                <select name="priority" class="form-select">

                    <option value="low" {{ $assignment->priority == 'low' ? 'selected' : '' }}>
                        Rendah
                    </option>

                    <option value="medium" {{ $assignment->priority == 'medium' ? 'selected' : '' }}>
                        Sedang
                    </option>

                    <option value="high" {{ $assignment->priority == 'high' ? 'selected' : '' }}>
                        Tinggi
                    </option>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Deadline</label>

                <input
                    type="date"
                    name="deadline"
                    class="form-control"
                    value="{{ old('deadline', $assignment->deadline->format('Y-m-d')) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Anggota</label>

                @foreach($staffs as $staff)

                <div class="form-check">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="members[]"
                        value="{{ $staff->id }}"
                        {{ $assignment->members->contains('user_id', $staff->id) ? 'checked' : '' }}>

                    <label class="form-check-label">

                        {{ $staff->name }}

                    </label>

                </div>

                @endforeach

            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('kepala_divisi.assignments.index') }}"
                class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</body>

</html>