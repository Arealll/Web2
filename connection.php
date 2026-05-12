<?php
$connect = mysqli_connect('localhost','root','','praktikum4a');

if($connect)
    echo 'Terkoneksi ke database';
else
    exit('Gagal konek ke database')
?>