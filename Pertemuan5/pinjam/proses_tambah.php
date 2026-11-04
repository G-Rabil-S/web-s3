<?php
//Bagian Logika//
//1.PANGGIL KONEKSI
require "../koneksi.php";

//2.TANGKAP DATA DARI FORMI(PAKAI POST)
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $Nama Peminjam = $_POST['peminjam'];
    $Nama Barang = $_POST['nm_barang'];
    $Ruang = $_POST['ruang'];
    $Tanggal = $_POST['tgl'];
    $Waktu Pinjam = $_POST['jam'];
    $status = $_POST['status'];

    //3.SIAPKAN PERINTAH QUERY UNTUK TAMBAH/INSERT
    $sql = "INSERT INTO pinjam (nama_peminjam, nama_barang, ruang, tanggal, waktu_pinjam, status) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    //4. EKSEKUSI QUERY DENGAN MEMASUKKAN DATA DARI FORM
    $stmt->execute([$Nama Peminjam, $Nama Barang, $Ruang, $Tanggal, $Waktu Pinjam, $status]);

    //5. REDIRECT KE HALAMAN INDEX.PHP
    header("Location: index.php");
    exit();
}

?>