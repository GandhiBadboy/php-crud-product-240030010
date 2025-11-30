<?php
require_once 'Database.php';
$db = new Database();

$id = $_POST['id_makanan'];
$nama = $_POST['nama_makanan'];
$jenis = $_POST['jenis'];
$harga = $_POST['harga'];

$sql = "UPDATE makanan SET 
            nama_makanan = :nama,
            jenis = :jenis,
            harga = :harga
        WHERE id_makanan = :id";

$stmt = $db->conn->prepare($sql);

$stmt->bindParam(':nama', $nama);
$stmt->bindParam(':jenis', $jenis);
$stmt->bindParam(':harga', $harga);
$stmt->bindParam(':id', $id);

$stmt->execute();

header("Location: index.php");
exit;
?>
