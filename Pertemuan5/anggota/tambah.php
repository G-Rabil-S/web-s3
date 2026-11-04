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
                <h1>Tambah Data Anggota</h1>
            </div>
        </div>


        <form action="proses_tambah.php" method="POST">
            <div class="mb-3 mt-3">
                <label for="Nama Anggota" class="form-label">Nama Anggota</label>
                <input type="text" name="nama" class="form-control" id="Nama Anggota">
            </div>

            <div class="mb-3">
                <label for="Jurusan" class="form-label">Jurusan</label>
                <input type="text" name="jurusan" class="form-control" id="Jurusan">
            </div>

            <div class="mb-3">
                <label for="JK" class="form-label">Jenis Kelamin</label>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="JK" value="laki-laki" id="Laki-Laki">
                    <label class="form-check-label" for="Laki-Laki">
                        Laki-laki
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="JK" value="perempuan" id="Perempuan">
                    <label class="form-check-label" for="Perempuan">
                        Perempuan
                    </label>
                </div>
            </div>

            <div class="mb-3">
                <label for="Alamat" class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" id="Alamat">
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
             <a href="index.php" class="btn btn-primary">Kembali</a>
        </form>
    </div>



</body>

</html>