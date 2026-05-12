<?php
include('connection.php');
$id = $_GET['id'];
$query = mysqli_query($connect,
"SELECT * FROM karyawan WHERE id='$id' LIMIT 1");
$result = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>

<html>
<body>
<h2>Edit Data</h2>
<form action="update.php" method="POST">
<input type="hidden"
name="id"
value="<?php echo $result[0]['id']; ?>">

Nama <br>

<input type="text"
name="nama"
value="<?php echo $result[0]['nama']; ?>">
<br><br>

Alamat <br>
<textarea name="alamat"><?php echo $result[0]['alamat']; ?></textarea>
<br><br>

Tanggal Lahir <br>
<input type="date"
name="tanggal_lahir"
value="<?php echo $result[0]['tanggal_lahir']; ?>">
<br><br>

Jenis Kelamin <br>
<select name="jenis_kelamin">
<option value="Laki-laki"
<?php if($result[0]['jenis_kelamin']=="Laki-laki") echo "selected"; ?>>
Laki-laki
</option>
<option value="Perempuan"
<?php if($result[0]['jenis_kelamin']=="Perempuan") echo "selected"; ?>>
Perempuan
</option>
</select>
<br><br>

<button type="submit">
Update
</button>

</form>

</body>
</html>