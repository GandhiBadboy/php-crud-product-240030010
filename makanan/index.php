<?php
require_once 'Database.php';
$db = new Database();

$stmt = $db->conn->prepare("SELECT * FROM makanan ORDER BY id_makanan DESC");
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Data Makanan</h2>
<a href="add.php">+ Tambah Makanan</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nama Makanan</th>
        <th>Jenis</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($data as $row): ?>
    <tr>
        <td><?= $row['id_makanan'] ?></td>
        <td><?= $row['nama_makanan'] ?></td>
        <td><?= $row['jenis'] ?></td>
        <td><?= number_format($row['harga']) ?></td>
        <td>
            <a href="edit.php?id=<?= $row['id_makanan'] ?>">Edit</a> | 
            <a href="delete.php?id=<?= $row['id_makanan'] ?>"
               onclick="return confirm('Yakin menghapus data ini?')">
               Hapus
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
