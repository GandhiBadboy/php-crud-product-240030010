<?php
require_once 'Database.php';
$db = new Database();

$nama = $_POST['nama_makanan'];
$jenis = $_POST['jenis'];
$harga = $_POST['harga'];

$sql = "INSERT INTO makanan (nama_makanan, jenis, harga)
        VALUES (:nama, :jenis, :harga)";

$stmt = $db->conn->prepare($sql);

$stmt->bindParam(':nama', $nama);
$stmt->bindParam(':jenis', $jenis);
$stmt->bindParam(':harga', $harga);

$stmt->execute();

header("Location: index.php");
exit;
?>
