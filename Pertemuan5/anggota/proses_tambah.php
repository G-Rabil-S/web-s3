<?php
//Bagian Logika//
//1.PANGGIL KONEKSI
require "../koneksi.php";

//2.TANGKAP DATA DARI FORMI(PAKAI POST)
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $JK = $_POST['JK'];
    $alamat = $_POST['alamat'];

    //3.SIAPKAN PERINTAH QUERY UNTUK TAMBAH/INSERT
    $sql = "INSERT INTO anggota (nama, jurusan, JK, alamat) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    //4. EKSEKUSI QUERY DENGAN MEMASUKKAN DATA DARI FORM
    $stmt->execute([$nama, $jurusan, $JK, $alamat]);

    //5. REDIRECT KE HALAMAN INDEX.PHP
    header("Location: index.php");
    exit();
}

?>