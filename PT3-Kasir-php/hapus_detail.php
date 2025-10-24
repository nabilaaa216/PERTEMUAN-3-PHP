<?php
// hapus_detail.php
session_start();
include "koneksi.php";

if (!isset($_SESSION['tb_user'])) {
    header('Location: login.php');
    exit;
}

$iddetail = isset($_GET['iddetail']) ? intval($_GET['iddetail']) : 0;
$idpen = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($iddetail <= 0) {
    echo "<script>alert('ID detail tidak valid'); location.href='index.php?page=penjualan';</script>";
    exit;
}

$q = "DELETE FROM tb_detail_penjualan WHERE id_detail = $iddetail";
$r = mysqli_query($koneksi, $q);

if ($r) {
    echo "<script>alert('Item berhasil dihapus'); location.href='index.php?page=detail_penjualan&id=$idpen';</script>";
} else {
    echo "<script>alert('Gagal menghapus item'); location.href='index.php?page=detail_penjualan&id=$idpen';</script>";
}
