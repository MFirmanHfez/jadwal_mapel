<!DOCTYPE html>
<html>
<head>
    <title>Edit Jadwal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Edit Jadwal Mata Pelajaran</h2>

    <form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Pelajaran</label>
            <input type="text" name="pelajaran" class="form-control" value="{{ $jadwal->pelajaran }}" required>
        </div>

        <div class="mb-3">
            <label>Nama Guru</label>
            <input type="text" name="nama_guru" class="form-control" value="{{ $jadwal->nama_guru }}" required>
        </div>

        <div class="mb-3">
            <label>Kelas</label>
            <input type="text" name="kelas" class="form-control" value="{{ $jadwal->kelas }}" required>
        </div>

        <div class="mb-3">
            <label>Hari</label>
            <select name="hari" class="form-control" required>
                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                    <option value="{{ $hari }}" @if($jadwal->hari == $hari) selected @endif>{{ $hari }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jam Awal</label>
            <input type="time" name="jam_awal" class="form-control" value="{{ $jadwal->jam_awal }}" required>
        </div>

        <div class="mb-3">
            <label>Jam Akhir</label>
            <input type="time" name="jam_akhir" class="form-control" value="{{ $jadwal->jam_akhir }}" required>
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>
