<?php
include 'koneksi.php';

//mengambil Nilai Post
$id = $_POST['id'];
$nama_pemain = $_POST['nama_pemain'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$asal_negara = $_POST['asal_negara'];
$nomor_wa = $_POST['nomor_wa'];
$nomor_punggung = $_POST['nomor_punggung'];

//query 
$query_update = "UPDATE pemain_bola SET 
				nama_pemain='$nama_pemain',
				jenis_kelamin='$jenis_kelamin',
				asal_negara='$asal_negara',
				nomor_wa=$nomor_Wa,
				nomor_punggung='$nomor_punggung'
				WHERE id=$id";
$update = mysqli_query($db, $query_update);

if ($update) {
	header("location: ../index.php");
} else {
	echo "gagal";
}
?>
