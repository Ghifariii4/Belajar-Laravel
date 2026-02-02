<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Laravel</title>
</head>

<body>
    <h2>Tambah Mahasiswa</h2>

    @if(session('pesan'))

        <p style="color: green;">{{ session('pesan') }}</p>

    @endif

    <form action="{{ url('/simpan-mahasiswa') }}" method="POST">

        @csrf <label>Nama:</label><br>

        <input type="text" name="nama" required><br><br>

        <label>NIM:</label><br>

        <input type="text" name="nim" required><br><br>

        <button type="submit">Simpan</button>

    </form>
</body>

</html>