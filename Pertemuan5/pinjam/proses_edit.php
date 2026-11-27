<?php
//Bagian Logika//
//1.PANGGIL KONEKSI
require "../koneksi.php";

//2.TANGKAP DATA DARI FORMI(PAKAI POST)
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $id = $_POST['id'];
    $peminjam = $_POST['peminjam'];
    $nama_barang = $_POST['nm_barang'];
    $ruang = $_POST['ruang'];
    $tanggal = $_POST['tgl'];
    $waktu_pinjam = $_POST['jam'];
    $status = $_POST['status'];


    //3.SIAPKAN PERINTAH QUERY UNTUK TAMBAH/INSERT
    $sql = "UPDATE pinjam SET peminjam = ?, nm_barang = ?, ruang = ?, tgl = ?, jam = ?, status = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    //4. EKSEKUSI QUERY DENGAN MEMASUKKAN DATA DARI FORM
    $stmt->execute([$peminjam, $nama_barang, $ruang, $tanggal, $waktu_pinjam, $status, $id]);

    //5. REDIRECT KE HALAMAN INDEX.PHP
    header("Location: index.php");
    exit();
}

?>