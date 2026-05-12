<?php

include('connection.php');

$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];

$insert = mysqli_query($connect,
"INSERT INTO karyawan
SET
nama='$nama',
alamat='$alamat',
tanggal_lahir='$tanggal_lahir',
jenis_kelamin='$jenis_kelamin'
");

if($insert){
    header("Location:list.php");
}else{
    echo "Input gagal";
}

?>