<?php
$id = $_GET['id'];

if (isset($_POST['Nama_Produk'])) {
    $nama = $_POST['Nama_Produk'];
    $harga = $_POST['Harga_Produk'];
    $stok = $_POST['Stok_Produk'];

    $query = mysqli_query($koneksi, "UPDATE tb_produk SET Nama_Produk = '$nama', Harga_Produk = '$harga', Stok_Produk = '$stok' WHERE Id_Produk = $id");

    if ($query) {
        echo '<script>alert("Data berhasil diubah"); location.href="?page=produk";</script>';
    } else {
        echo '<script>alert("Gagal mengubah data");</script>';
    }
}

$query = mysqli_query($koneksi, "SELECT * FROM tb_produk WHERE id_produk = $id");
$data = mysqli_fetch_array($query);
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Ubah Produk</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Ubah Produk</li>
    </ol>
    <a href="?page=produk" class="btn btn-warning">Kembali</a>
    <hr>
    <form action="" method="post">
        <table class="table table-bordered">
            <tr>
                <td>Nama Produk</td>
                <td><input class="form-control" type="text" name="Nama_Produk" value="<?php echo $data['Nama_Produk']; ?>" required></td>
            </tr>
            <tr>
                <td>Harga Produk</td>
                <td><input class="form-control" type="number" name="Harga_Produk" value="<?php echo $data['Harga_Produk']; ?>" required></td>
            </tr>
            <tr>
                <td>Stok Produk</td>
                <td><input class="form-control" type="number" name="Stok_Produk" value="<?php echo $data['Stok_Produk']; ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Cancel</button>
                </td>
            </tr>
        </table>
    </form>
</div>