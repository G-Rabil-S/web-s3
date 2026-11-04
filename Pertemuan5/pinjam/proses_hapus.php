<?php
//Bagian Logika//
//1.KONEKSI
require "../koneksi.php";

//2.TANGKAP ID DATA YANG AKAN DIHAPUS
if(isset($_GET['id'])){
    $id = $_GET['id'];

    //3.SIAPKAN PERINTAH QUERY UNTUK MENGHAPUS DATA BERDASARKAN ID
    $sql = "DELETE FROM anggota WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    //4. EKSEKUSI QUERY DENGAN MEMASUKKAN ID
    $stmt->execute([$id]);
}

    //5. KEMBALI KE HALAMAN INDEX.PHP
    header("Location: index.php");
    exit();
?>