<?php
include 'koneksi.php';
//mengambil nilai post

$nama_pemain = $_POST['nama_pemain'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$asal_negara = $_POST['asal_negara'];
$nomor_wa = $_POST['nomor_wa'];
$nomor_punggung = $_POST['nomor_punggung'];

//query
$query_simpan = "INSERT INTO pemain_bola (nama_pemain, jenis_kelamin, asal_negara, nomor_wa, nomor_punggung) 
				values ('$nama_pemain','$jenis_kelamin','$asal_negara', '$nomor_wa', '$nomor_punggung') ";

$simpan = mysqli_query($db, $query_simpan);

//cek
if ($simpan) {
	header("location: ../index.php");
} else {
	echo "gagal";
}
