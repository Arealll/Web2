<?php
include('connection.php');
$keyword = $_GET['keyword'];
$query = mysqli_query($connect,
"SELECT * FROM karyawan
WHERE nama LIKE '%$keyword%' ");
$results = mysqli_fetch_all($query, MYSQLI_ASSOC);
?>

<html>
<body>
<h2>Hasil Search</h2>
<a href="list.php">Kembali</a>
<br><br>
<table border="1" cellpadding="10">
<tr>

<th>Nama</th>
<th>Alamat</th>
<th>Tanggal Lahir</th>
<th>Jenis Kelamin</th>

</tr>

<?php foreach($results as $result) : ?>
<tr>
<td><?php echo $result['nama']; ?></td>
<td><?php echo $result['alamat']; ?></td>
<td><?php echo $result['tanggal_lahir']; ?></td>
<td><?php echo $result['jenis_kelamin']; ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>