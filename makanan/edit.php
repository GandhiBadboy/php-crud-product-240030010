<?php
require_once 'Database.php';
$db = new Database();

$id = $_GET['id'];

$stmt = $db->conn->prepare("SELECT * FROM makanan WHERE id_makanan = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();

$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<h2>Edit Data Makanan</h2>

<form action="update.php" method="POST">
    <input type="hidden" name="id_makanan" value="<?= $row['id_makanan'] ?>">

    Nama Makanan:
    <input type="text" name="nama_makanan" value="<?= $row['nama_makanan'] ?>"><br><br>

    Jenis:
    <select name="jenis">
        <option <?= $row['jenis']=="Makanan Berat"?"selected":"" ?>>Makanan Berat</option>
        <option <?= $row['jenis']=="Cemilan"?"selected":"" ?>>Cemilan</option>
        <option <?= $row['jenis']=="Minuman"?"selected":"" ?>>Minuman</option>
    </select><br><br>

    Harga:
    <input type="number" name="harga" value="<?= $row['harga'] ?>"><br><br>

    <button type="submit">Update</button>
</form>
