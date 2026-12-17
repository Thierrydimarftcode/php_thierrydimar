<?php
    include 'koneksi.php';

    // Menangkap ID yang dikirim lewat URL (menggunakan GET, bukan POST)
    $id_yang_dihapus = $_GET['id'];

    // Siapkan perintah sakti DELETE (Wajib pakai WHERE!)
    $query_hapus = "DELETE FROM users WHERE id_user = $id_yang_dihapus";

    // Eksekusi
    mysqli_query($koneksi, $query_hapus);

    // Kembalikan ke halaman tabel
    header("location: data_users.php");
?>
