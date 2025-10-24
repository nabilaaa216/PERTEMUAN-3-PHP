<?php
$id = $_GET['id'];
$query = mysqli_query($koneksi, "DELETE FROM tb_produk WHERE Id_produk = $id");

if ($query) {
    echo '<script>alert("Data berhasil dihapus"); location.href="?page=produk";</script>';
} else {
    echo '<script>alert("Gagal menghapus data");</script>';
}
?>