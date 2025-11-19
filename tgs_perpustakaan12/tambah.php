<?php include 'lib/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Tambah Buku Perpustakaan</h4>
        </div>
        <div class="card-body">

            <?php
            $pesan = "";

            if (isset($_POST['simpan'])) {

                if (
                    empty($_POST['judul']) ||
                    empty($_POST['pengarang']) ||
                    empty($_POST['penerbit']) ||
                    empty($_POST['tahun']) ||
                    empty($_POST['kategori'])
                ) {
                    $pesan = "<div class='alert alert-danger'>Semua kolom wajib diisi!</div>";
                } else {

                    $query = $pdo->prepare("INSERT INTO buku (judul, pengarang, penerbit, tahun, kategori) VALUES (?, ?, ?, ?, ?)");
                    $query->execute([
                        $_POST['judul'],
                        $_POST['pengarang'],
                        $_POST['penerbit'],
                        $_POST['tahun'],
                        $_POST['kategori']
                    ]);

                    header("Location: index.php");
                    exit;

                }
            }

            echo $pesan;
            ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Judul Buku</label>
                    <input type="text" class="form-control" name="judul">
                </div>

                <div class="mb-3">
                    <label>Pengarang</label>
                    <input type="text" class="form-control" name="pengarang">
                </div>

                <div class="mb-3">
                    <label>Penerbit</label>
                    <input type="text" class="form-control" name="penerbit">
                </div>

                <div class="mb-3">
                    <label>Tahun Terbit</label>
                    <input type="number" class="form-control" name="tahun">
                </div>

                <div class="mb-3">
                    <label>Kategori</label>
                    <input type="text" class="form-control" name="kategori">
                </div>

                <button class="btn btn-primary" type="submit" name="simpan">Simpan</button>
                <a href="index.php" class="btn btn-secondary">Kembali</a>

            </form>
        </div>
    </div>
</div>

</body>
</html>
