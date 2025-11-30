<?php
require_once 'Database.php';
$db = new Database();

$id = $_GET['id'];

$stmt = $db->conn->prepare("DELETE FROM makanan WHERE id_makanan = :id");
$stmt->bindParam(':id', $id);
$stmt->execute();

header("Location: index.php");
exit;
?>
