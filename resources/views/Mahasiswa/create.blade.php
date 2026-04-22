<!DOCTYPE html>
<html>
    <head>
        <title>Tambah Mahasiswa</title>
</head>
<body>
    <h2>Form Mahasiswa</h2>
    <form action="{{ route('mahasiswa.store') }}" method="POST">

    <label>Nama Lengkap</label><br>
    <input type="text" name="nama_lengkap"><br><br>

    <label>Nomor Induk Mahasiswa</label><br>
    <input type="text" name="nim"><br><br>

    <label>Nomor Induk Mahasiswa Nasional</label><br>
    <input type="text" name="nisn"><br><br>

    <label>Tempat Lahir</label><br>
    <input type="text" name="Tempat_Lahir"><br><br>

    <label>Tanggal Lahir</label><br>
    <input type="date" name="tanggal_lahir"><br><br>

    <label>Alamat</label><br>
    <textarea name"alamat"></textarea><br><br>

    <button type="submit">Simpan</button>
</from>
</body>
</html>

