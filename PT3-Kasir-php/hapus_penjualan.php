<?php
// hapus_penjualan.php
session_start();
include "koneksi.php";

if (!isset($_SESSION['tb_user'])) {
    header('Location: login.php');
    exit;
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID tidak valid'); location.href='index.php?page=penjualan';</script>";
    exit;
}

// hapus detail dulu
$q1 = "DELETE FROM tb_detailpenjualan WHERE Id_Penjualan = $id";
$r1 = mysqli_query($koneksi, $q1);

// hapus penjualan
$q2 = "DELETE FROM tb_penjualan WHERE Id_Penjualan = $id";
$r2 = mysqli_query($koneksi, $q2);

if ($r2) {
    echo "<script>alert('Penjualan dan detail berhasil dihapus'); location.href='index.php?page=penjualan';</script>";
} else {
    echo "<script>alert('Gagal menghapus penjualan'); location.href='index.php?page=penjualan';</script>";
}
