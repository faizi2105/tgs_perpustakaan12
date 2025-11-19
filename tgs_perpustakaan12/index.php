<?php include 'lib/koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Buku Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-between mb-3">
        <h2>Daftar Buku</h2>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Buku</a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Kategori</th>
                        <th>Waktu Input</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    $no = 1;
                    $stmt = $pdo->query("SELECT * FROM buku ORDER BY id DESC");

                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "
                        <tr>
                            <td>{$no}</td>
                            <td>{$row['judul']}</td>
                            <td>{$row['pengarang']}</td>
                            <td>{$row['penerbit']}</td>
                            <td>{$row['tahun']}</td>
                            <td>{$row['kategori']}</td>
                            <td>{$row['waktu_input']}</td>
                            <td>
                                <a class='btn btn-warning btn-sm' href='edit.php?id={$row['id']}'>Edit</a>
                                <a class='btn btn-danger btn-sm' href='hapus.php?id={$row['id']}' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                            </td>
                        </tr>";
                        $no++;
                    }
                    ?>
                </tbody>

            </table>

        </div>
    </div>
</div>

</body>
</html>
