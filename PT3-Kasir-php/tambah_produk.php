<?php
include "koneksi.php";
if (isset($_POST['simpan']))  {
    $nama = $_POST['Nama_Produk'];
    $harga = $_POST['Harga_Produk'];
    $stok = $_POST['Stok_Produk'];

    $query = mysqli_query($koneksi, "INSERT INTO tb_produk (Nama_Produk, Harga_Produk, Stok_Produk) VALUES ('$nama', '$harga', '$stok')");

    if ($query) {
        echo '<script>alert("Data berhasil disimpan"); location.href="?page=produk";</script>';
    } else {
        echo '<script>alert("Gagal menyimpan data");</script>';
    }
}
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Produk</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tambah Produk</li>
    </ol>
    <a href="?page=produk" class="btn btn-warning">Kembali</a>
    <hr>
    <form action="" method="post">
        <table class="table table-bordered">
            <tr>
                <td>Nama Produk</td>
                <td><input class="form-control" type="text" name="Nama_Produk" required></td>
            </tr>
            <tr>
                <td>Harga Produk</td>
                <td><input class="form-control" type="number" name="Harga_Produk" required></td>
            </tr>
            <tr>
                <td>Stok Produk</td>
                <td><input class="form-control" type="number" name="Stok_Produk" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Cancel</button>
                </td>
            </tr>
        </table>
    </form>
</div>