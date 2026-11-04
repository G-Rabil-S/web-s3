<?php
//Bagian Logika//

//1.Panggil mesin koneksi yg sudah dibuat//
require "../koneksi.php";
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
                <h1>Tambah Data Peminjaman</h1>
            </div>
        </div>


        <form action="proses_tambah.php" method="POST">
            <div class="mb-3 mt-3">
                <label for="Nama Peminjam" class="form-label">Nama Peminjam</label>
                <input type="text" name="peminjam" class="form-control" id="Nama Peminjam">
            </div>

            <div class="mb-3">
                <label for="Nama Barang" class="form-label">Nama Barang</label>
                <input type="text" name="nm_barang" class="form-control" id="Nama Barang">
            </div>

            <div class="mb-3">
                <label for="Ruang" class="form-label">Ruang</label>
                <input type="text" name="ruang" class="form-control" id="Ruang">
            </div>

            <div class="mb-3">
                <label for="Tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tgl" class="form-control" id="Tanggal">
            </div>

            <div class="mb-3">
                <label for="Waktu Pinjam" class="form-label">Waktu Pinjam</label>
                <input type="time" name="jam" class="form-control" id="Waktu Pinjam">
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <div class="form-check">

                    <input class="form-check-input" type="radio" name="status" value="Dipinjam" id="Dipinjam">
                    <label class="form-check-label" for="Dipinjam">
                        Dipinjam
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" value="Pending" id="Pending">
                    <label class="form-check-label" for="Pending">
                        Pending
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" value="Dikembalikan" id="Dikembalikan">
                    <label class="form-check-label" for="Dikembalikan">
                        Dikembalikan
                    </label>
                </div>
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="index.php" class="btn btn-primary">Kembali</a>
        </form>
    </div>

    </div>






</body>

</html>