<!DOCTYPE html>
<html>
<head>
    <title>Data Jadwal Mapel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Data Jadwal Mata Pelajaran</h2>

    <!-- Tombol Tambah -->
    <a href="{{ route('jadwal.create') }}" class="btn btn-success mb-3">+ Tambah Jadwal Mapel</a>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Tabel Jadwal -->
    <table class="table table-bordered">
        <thead class="table-dark">
        <tr>
            <th>Pelajaran</th>
            <th>Guru</th>
            <th>Kelas</th>
            <th>Hari</th>
            <th>Jam Awal</th>
            <th>Jam Akhir</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        @forelse($jadwal as $item)
            <tr>
                <td>{{ $item->pelajaran }}</td>
                <td>{{ $item->nama_guru }}</td>
                <td>{{ $item->kelas }}</td>
                <td>{{ $item->hari }}</td>
                <td>{{ $item->jam_awal }}</td>
                <td>{{ $item->jam_akhir }}</td>
                <td>
                    <!-- Tombol Edit -->
                    <a href="{{ route('jadwal.edit', $item->id) }}" class="btn btn-warning btn-sm mb-1">Edit</a>

                    <!-- Tombol Hapus -->
                    <form action="{{ route('jadwal.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada jadwal.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
