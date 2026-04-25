<!DOCTYPE html>
<html>
<head>
    <title>Tambah Penyewa</title>
</head>
<body>

    <h1>Tambah Penyewa</h1>

    <form action="/penyewa" method="POST">
        @csrf

        <input type="text" name="nama" placeholder="Nama">
        <br><br>

        <input type="text" name="alamat" placeholder="Alamat">
        <br><br>

        <button type="submit">Simpan</button>
    </form>

</body>
</html>