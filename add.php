<html>
<body>

<h2>Tambah Data</h2>
<form action="insert.php" method="POST">
Nama <br>
<input type="text" name="nama">
<br><br>

Alamat <br>
<textarea name="alamat"></textarea>
<br><br>

Tanggal Lahir <br>
<input type="date" name="tanggal_lahir">
<br><br>

Jenis Kelamin <br>
<select name="jenis_kelamin">
    <option value="Laki-laki">
        Laki-laki
    </option>
    <option value="Perempuan">
        Perempuan
    </option>
</select>

<button type="submit">Tambah</button>

</form>

</body>
</html>