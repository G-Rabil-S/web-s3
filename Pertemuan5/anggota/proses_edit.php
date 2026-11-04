<?php
//Bagian Logika//
//1.PANGGIL KONEKSI
require "../koneksi.php";

//2.TANGKAP DATA DARI FORMI(PAKAI POST)
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $jurusan = $_POST['jurusan'];
    $JK = $_POST['JK'];
    $alamat = $_POST['alamat'];

    //3.SIAPKAN PERINTAH QUERY UNTUK TAMBAH/INSERT
    $sql = "UPDATE anggota SET nama = ?, jurusan = ?, JK = ?, alamat = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    //4. EKSEKUSI QUERY DENGAN MEMASUKKAN DATA DARI FORM
    $stmt->execute([$nama, $jurusan, $JK, $alamat, $id]);

    //5. REDIRECT KE HALAMAN INDEX.PHP
    header("Location: index.php");
    exit();
}

?>