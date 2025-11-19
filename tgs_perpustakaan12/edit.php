<?php
include 'lib/koneksi.php';

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Data tidak ditemukan");
}

$pesan = "";

if (isset($_POST['update'])) {

    if (
        empty($_POST['judul']) ||
        empty($_POST['pengarang']) ||
        empty($_POST['penerbit']) ||
        empty($_POST['tahun']) ||
        empty($_POST['kategori'])
    ) {
        $pesan = "<div class='alert alert-danger'>Semua kolom wajib diisi!</div>";
    } else {
        $update = $pdo->prepare("UPDATE buku SET judul=?, pengarang=?, penerbit=?, tahun=?, kategori=? WHERE id=?");
        $update->execute([
            $_POST['judul'],
            $_POST['pengarang'],
            $_POST['penerbit'],
            $_POST['tahun'],
            $_POST['kategori'],
            $id
        ]);

        header("Location: index.php");
        exit;

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-warning">
            <h4>Edit Buku</h4>
        </div>
        <div class="card-body">

            <?php echo $pesan; ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Judul Buku</label>
                    <input type="text" class="form-control" name="judul" value="<?php echo $data['judul']; ?>">
                </div>

                <div class="mb-3">
                    <label>Pengarang</label>
                    <input type="text" class="form-control" name="pengarang" value="<?php echo $data['pengarang']; ?>">
                </div>

                <div class="mb-3">
                    <label>Penerbit</label>
                    <input type="text" class="form-control" name="penerbit" value="<?php echo $data['penerbit']; ?>">
                </div>

                <div class="mb-3">
                    <label>Tahun</label>
                    <input type="number" class="form-control" name="tahun" value="<?php echo $data['tahun']; ?>">
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <input type="text" class="form-control" name="kategori" value="<?php echo $data['kategori']; ?>">
                </div>

                <button class="btn btn-warning" type="submit" name="update">Update</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>

</div>

</body>
</html>
