<?php
include 'lib/koneksi.php';

$id = $_GET['id'];

$hapus = $pdo->prepare("DELETE FROM buku WHERE id = ?");
$hapus->execute([$id]);

header("Location: tampil.php");
exit;
?>
