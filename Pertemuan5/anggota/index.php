<?php
//Bagian Logika//

//1.Panggil mesin koneksi yg sudah dibuat//
require "../koneksi.php";

//2.Siapkan perintah Query//
$query = "SELECT * FROM anggota";

//3.Suruh pdo untuk eksekusi perintah Query//
$stmt = $pdo->query($query);

//4.Ambil semua datanya dan tampung ke variable data_anggota//
$data_anggota = $stmt->fetchAll(PDO::FETCH_ASSOC);

//var_dump($data_anggota);
?>

<!--Bagian Tampilan-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row mt-3">
            <div class="col-md">
                <div class="col-md-2">
                <a href="../index.php" class="btn btn-secondary">kembali</a>
            </div>
                <h1>Data Anggota</h1>
            </div>
            <div class="col-md-2">
                <a href="tambah.php" class="btn btn-primary">Tambah Data</a>
            </div>
        </div>


        <table border="1" class="table table-bordered border-primary">
            <tr class="table-primary">
                <th width="5px">No</th>
                <th width="50px">Nama</th>
                <th width="50px">Jurusan</th>
                <th width="30px">Jenis Kelamin</th>
                <th width="50px">Alamat</th>
                <th width="50px">Aksi</th>
            </tr>
            <?php $no = 1;
            foreach ($data_anggota as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['jurusan'] ?></td>
                    <td><?= $row['JK'] ?></td>
                    <td><?= $row['alamat'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning">Edit</a>
                        <a href="proses_hapus.php?id=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tr>
        </table>
    </div>
</body>

</html>