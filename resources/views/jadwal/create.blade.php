<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jadwal Mapel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
<div class="container mt-5">
    <h2>Tambah Jadwal Mata Pelajaran</h2>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tombol Kembali -->
    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary mb-3">Kembali ke Daftar Jadwal</a>

    <!-- Form Tambah -->
    <form action="{{ route('jadwal.store') }}" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col-md-6">
                <label>Pelajaran</label>
                <input type="text" name="pelajaran" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Nama Guru</label>
                <input type="text" name="nama_guru" class="form-control" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label>Kelas</label>
                <input type="text" name="kelas" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label>Hari</label>
                <select name="hari" class="form-control" required>
                    <option value="">Pilih Hari</option>
                    <option>Senin</option>
                    <option>Selasa</option>
                    <option>Rabu</option>
                    <option>Kamis</option>
                    <option>Jumat</option>
                    <option>Sabtu</option>
                </select>
            </div>
            <div class="col-md-2">
                <label>Jam Awal</label>
                <input type="time" name="jam_awal" class="form-control" required>
            </div>
            <div class="col-md-2">
                <label>Jam Akhir</label>
                <input type="time" name="jam_akhir" class="form-control" required>
            </div>
        </div>

        <button class="btn btn-primary">Simpan Jadwal</button>
    </form>
</div>
</body>
</html>
